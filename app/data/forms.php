<?php

declare(strict_types=1);

use Core\Config;
use Core\Db;
use Core\Mail;
use Core\Request;
use Core\View;

/*
 * The taxi and VIP escort request forms (POST /api/taxi and /api/vip, sent by public/assets/js/site.js): the spam
 * checks (hidden field, rate limit, hCaptcha), storing the request (transfer_requests, listed in the admin under
 * Requests), the email to the office and the customer's confirmation. Bookings for rental cars go through HQ
 * Rentals, not through here.
 */

const FORM_HONEYPOT = 'h826r2whj4fi_cjz8jxs2zuwahhhk6';

/** The two request forms: [scope => [office email subject, what the customer asked for, customer email subject]]. */
const TRANSFER_KINDS = [
    'taxi' => ['Taxi Request - BigsCarRental.Com', 'a Taxi', 'Your Taxi Request - Bigs Car Rental'],
    'vip' => ['VIP Escort Request - BigsCarRental.Com', 'a VIP Escort', 'Your VIP Escort Request - Bigs Car Rental'],
];

/** What the office can mark a stored request as (the admin's Requests screens). */
const REQUEST_STATUSES = ['new' => 'New', 'confirmed' => 'Confirmed', 'cancelled' => 'Cancelled'];

/** How the admin names each kind of request. */
const REQUEST_KINDS = ['taxi' => 'Taxi', 'vip' => 'VIP escort'];

/** Addresses from config notify.<which> (comma-separated in .env). @return list<string> */
function notify_addresses(string $which): array
{
    $list = array_map('trim', explode(',', (string) Config::get('notify.' . $which, '')));
    return array_values(array_filter($list, [Mail::class, 'isEmail']));
}

/** A trimmed text field from a JSON body, cut to $max characters ('' when missing or not text). */
function form_field(array $data, string $key, int $max): string
{
    return is_scalar($data[$key] ?? null) ? mb_substr(trim((string) $data[$key]), 0, $max) : '';
}

/**
 * The spam checks every public form runs before anything else. Returns null when the submission may go on,
 * or [message, HTTP status] when it is refused.
 * @return array{0: string, 1: int}|null
 */
function form_guard(Request $request, array $data, string $scope): ?array
{
    if (($data[FORM_HONEYPOT] ?? null) !== '') {
        return ['error', 400];
    }
    if (!rate_limit_allow($scope, $request->ip(), (int) Config::get('forms.max_per_window', 15), (int) Config::get('forms.window_seconds', 900))) {
        return ['Too many requests. Please try again later, or call us.', 429];
    }
    if (captcha_enabled() && !captcha_verify(form_field($data, 'captchaToken', 4096), $request->ip())) {
        return ['Captcha verification failed. Please try again.', 403];
    }
    return null;
}

/**
 * Counts one attempt for this scope and IP in form_attempts; false when the IP has already made $max within
 * the last $windowSeconds. Old rows are cleared as it goes.
 */
function rate_limit_allow(string $scope, string $ip, int $max, int $windowSeconds): bool
{
    $since = date('Y-m-d H:i:s', time() - $windowSeconds);
    $count = (int) Db::value('SELECT COUNT(*) FROM form_attempts WHERE scope = ? AND ip = ? AND attempted_at > ?', [$scope, $ip, $since]);
    if ($count >= max(1, $max)) {
        return false;
    }
    Db::exec('INSERT INTO form_attempts (scope, ip, attempted_at) VALUES (?, ?, ?)', [$scope, $ip, date('Y-m-d H:i:s')]);
    if (random_int(1, 50) === 1) {
        Db::exec('DELETE FROM form_attempts WHERE attempted_at < ?', [date('Y-m-d H:i:s', time() - 86400)]);
    }
    return true;
}

/**
 * Checks a taxi or VIP escort request, stores it, emails it to the office and sends the customer a confirmation. Returns null when done, or a message
 * for the customer. The rules are the old site's: name, email, both places, date and time and 1 to 99 passengers
 * are required; the phone is optional; the earliest date is tomorrow (call to book for today), the latest a year
 * ahead. Once stored, the request is not lost if the email fails: the office sees it in the admin.
 */
function transfer_request_send(string $kind, array $data, string $ip = ''): ?string
{
    [$subject, $what, $customerSubject] = TRANSFER_KINDS[$kind];
    $name = form_field($data, 'name', 120);
    $email = form_field($data, 'email', 190);
    $phone = form_field($data, 'phone', 30);
    $from = form_field($data, 'from', 200);
    $to = form_field($data, 'to', 200);
    $details = form_field($data, 'details', 2000);
    $passengers = filter_var($data['passengers'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 99]]);
    $date = DateTimeImmutable::createFromFormat('!Y-m-d', form_field($data, 'date', 10)) ?: null;
    $time = DateTimeImmutable::createFromFormat('!H:i', form_field($data, 'time', 5)) ?: null;

    $problems = [];
    if (mb_strlen($name) < 2) {
        $problems[] = 'your name';
    }
    if (!Mail::isEmail($email)) {
        $problems[] = 'a valid email address';
    }
    if ($phone !== '' && !preg_match('/^[0-9+\s().-]{7,30}$/', $phone)) {
        $problems[] = 'a valid phone number (or leave it empty)';
    }
    if (mb_strlen($from) < 2 || mb_strlen($to) < 2) {
        $problems[] = 'where to pick you up and your destination';
    }
    if ($date === null || $time === null) {
        $problems[] = 'the date and time';
    }
    if ($passengers === false) {
        $problems[] = 'the number of passengers (1 to 99)';
    }
    if ($problems !== []) {
        $last = array_pop($problems);
        return 'Please fill in ' . ($problems === [] ? $last : implode(', ', $problems) . ' and ' . $last) . '.';
    }
    $today = new DateTimeImmutable('today');
    if ($date <= $today) {
        return 'The earliest online booking is tomorrow. Call us to book for today.';
    }
    if ($date > $today->modify('+1 year')) {
        return 'Please choose a date within the next year.';
    }

    Db::exec(
        'INSERT INTO transfer_requests (created_at, kind, status, name, email, phone, pickup_from, destination, ride_date,
            ride_time, passengers, details, ip) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)',
        [date('Y-m-d H:i:s'), $kind, 'new', $name, $email, $phone, $from, $to, $date->format('Y-m-d'),
            $time->format('H:i:s'), $passengers, $details, mb_substr($ip, 0, 45)]
    );
    $id = Db::insertId();

    $emailData = [
        'what' => $what,
        'name' => $name,
        'email' => $email,
        'phone' => $phone,
        'from' => $from,
        'to' => $to,
        'when' => $date->format('l j F, Y'),
        'time' => $time->format('H:i'),
        'passengers' => $passengers,
        'details' => $details,
    ];
    $recipients = notify_addresses('requests');
    if ($recipients === []) {
        error_log('Request form: ' . $kind . ' request #' . $id . ' stored, but CONTACT_EMAIL is not set so the office was not emailed');
    } elseif (!Mail::send($recipients, $subject, View::render(BASE_PATH . '/app/partials/emails/transfer.php', $emailData), replyTo: $email)) {
        error_log('Request form: ' . $kind . ' request #' . $id . ' stored, but the email could not be sent');
        // Stored, so the office can still see it in the admin; tell the customer to make sure. No confirmation
        // email then: it would say the opposite.
        return 'Your request was saved, but we could not email it. Please call us on +1 (268) 772-9900 to make sure we have it.';
    }

    // The customer's copy: what they asked for, and that the office will confirm. Replies go to the office.
    $customerHtml = View::render(BASE_PATH . '/app/partials/emails/transfer-customer.php', $emailData);
    if (!Mail::send($email, $customerSubject, $customerHtml, replyTo: $recipients[0] ?? null)) {
        error_log('Request form: ' . $kind . ' request #' . $id . ' stored and sent to the office, but the customer\'s confirmation could not be sent');
    }
    return null;
}

// ---------------------------------------------------------------------------------------------------------
// hCaptcha (https://www.hcaptcha.com). On when HCAPTCHA_SITE_KEY and HCAPTCHA_SECRET_KEY are both set.

function captcha_enabled(): bool
{
    return Config::get('captcha.site_key', '') !== '' && Config::get('captcha.secret_key', '') !== '';
}

/** The hCaptcha script, for pages with a form (empty when the captcha is off). @return list<string> */
function captcha_script(): array
{
    return captcha_enabled() ? ['https://js.hcaptcha.com/1/api.js'] : [];
}

/** Asks hCaptcha whether the token from the widget is good. Fails closed when hCaptcha cannot be reached. */
function captcha_verify(string $token, string $ip): bool
{
    if ($token === '') {
        return false;
    }
    $body = http_build_query([
        'secret' => (string) Config::get('captcha.secret_key'),
        'response' => $token,
        'remoteip' => $ip,
        'sitekey' => (string) Config::get('captcha.site_key'),
    ]);
    // curl, not file_get_contents(): the server has allow_url_fopen off.
    $curl = curl_init('https://api.hcaptcha.com/siteverify');
    curl_setopt_array($curl, [
        CURLOPT_POST => true,
        CURLOPT_POSTFIELDS => $body,
        CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_CONNECTTIMEOUT => 5,
        CURLOPT_TIMEOUT => 8,
    ]);
    $response = curl_exec($curl);
    $error = curl_error($curl);
    if (!is_string($response)) {
        error_log('hCaptcha: siteverify could not be reached (' . $error . ')');
        return false;
    }
    $result = json_decode($response, true);
    return is_array($result) && ($result['success'] ?? false) === true;
}
