<?php
/*
 * The taxi / VIP escort request form (sent as JSON to /api/<kind> by public/assets/js/site.js; checked and emailed
 * by transfer_request_send() in app/data/forms.php).
 * @var string $kind taxi|vip @var string $label "Taxi" or "VIP Escort" @var string $detailsHint placeholder of Details
 */
$id = static fn (string $field): string => $kind . '-form-' . $field;
$tomorrow = new DateTimeImmutable('tomorrow');
?>
<form id="<?= e($kind) ?>-form" class="request-form" action="/api/<?= e($kind) ?>" method="post" data-request-form data-label="<?= e($label) ?>" novalidate>
    <label for="<?= e($id('name')) ?>">Contact Name:</label>
    <input type="text" id="<?= e($id('name')) ?>" name="name" placeholder="John Green" maxlength="120" autocomplete="name" required>
    <label for="<?= e($id('email')) ?>">Email - Phone:</label>
    <input type="email" id="<?= e($id('email')) ?>" name="email" placeholder="john@gmail.com" maxlength="190" autocomplete="email" required> - <input type="tel" id="<?= e($id('phone')) ?>" name="phone" class="phone" placeholder="7621234" maxlength="30" autocomplete="tel" aria-label="Phone (optional)">
    <label for="<?= e($id('pickup')) ?>">From - To:</label>
    <input type="text" id="<?= e($id('pickup')) ?>" name="from" placeholder="Pickup Location" maxlength="200" required> - <input type="text" id="<?= e($id('destination')) ?>" name="to" placeholder="Destination" maxlength="200" aria-label="Destination" required>
    <label for="<?= e($id('date')) ?>">Date - Time:</label>
    <input type="date" id="<?= e($id('date')) ?>" name="date" class="date" min="<?= e($tomorrow->format('Y-m-d')) ?>" max="<?= e($tomorrow->modify('+1 year -1 day')->format('Y-m-d')) ?>" required> - <input type="time" id="<?= e($id('time')) ?>" name="time" class="time" step="900" aria-label="Time" required>
    <label for="<?= e($id('passengers')) ?>"># of Passengers:</label>
    <input type="number" id="<?= e($id('passengers')) ?>" name="passengers" class="passengers" value="2" min="1" max="99" required>
    <label for="<?= e($id('details')) ?>">Details:</label>
    <textarea id="<?= e($id('details')) ?>" name="details" placeholder="<?= e($detailsHint) ?>" maxlength="2000"></textarea>
    <div class="form-hp" aria-hidden="true"><input type="text" name="<?= e(FORM_HONEYPOT) ?>" value="" tabindex="-1" autocomplete="off"></div>
    <?php include __DIR__ . '/captcha.php'; ?>
    <p class="smallprint form-note">The earliest online booking is tomorrow. Call us to book for today.</p>
    <button type="submit" class="button submit"<?= captcha_enabled() ? ' disabled' : '' ?>>Submit Request</button>
    <div class="form-status" role="status" aria-live="polite"></div>
</form>
