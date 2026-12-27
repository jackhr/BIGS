<?php
/**
 * Taxi / VIP escort request: the customer's confirmation that we have it (same details as the office's email in
 * transfer.php). Replies go to the office.
 * @var string $what "a Taxi" or "a VIP Escort" @var string $name @var string $email @var string $phone @var string $from
 * @var string $to @var string $when @var string $time @var int $passengers @var string $details
 */
$font = 'font-family:Helvetica,Arial,sans-serif;';
$link = 'color:#3684B2';
$rows = [
    ['From', e($from)],
    ['To', e($to)],
    ['On', e($when)],
    ['At', e($time)],
    ['Passengers', e($passengers)],
    ['Phone', $phone === '' ? '<i>Not given</i>' : e($phone)],
    ['Details', trim($details) === '' ? '<i>None</i>' : nl2br(e($details))],
];
?>
<div style="<?= $font ?>color:#333;font-size:15px;line-height:1.5">
    <p style="margin:0 0 12px">Hi <?= e($name) ?>,</p>
    <p style="margin:0 0 12px">Thank you for your request for <?= e($what) ?>. We have received it and will get back to you as soon as possible to confirm. Your ride is not booked until we confirm it.</p>
    <p style="margin:0 0 16px">Here is what you sent us:</p>
    <table cellspacing="0" cellpadding="8" style="border-collapse:collapse;<?= $font ?>font-size:15px">
<?php foreach ($rows as [$label, $value]) { ?>
        <tr><th align="left" valign="top" style="padding:8px 16px 8px 0;color:#777;font-weight:normal;border-bottom:1px solid #eee"><?= e($label) ?></th><td style="padding:8px 0;border-bottom:1px solid #eee"><?= $value ?></td></tr>
<?php } ?>
    </table>
    <p style="margin:20px 0 0">If anything needs changing, reply to this email or call us on <a href="tel:+12687729900" style="<?= $link ?>">+1 (268) 772-9900</a>. For a ride today, please call.</p>
    <p style="margin:16px 0 0">Bigs Car Rental &amp; Taxi Service<br><a href="<?= e(url('/')) ?>" style="<?= $link ?>"><?= e(parse_url(url('/'), PHP_URL_HOST) ?: 'bigscarrental.com') ?></a></p>
</div>
