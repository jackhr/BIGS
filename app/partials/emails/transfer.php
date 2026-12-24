<?php
/**
 * Taxi / VIP escort request email to the office (the old site's plain text, laid out as a table).
 * @var string $what "a Taxi" or "a VIP Escort" @var string $name @var string $email @var string $phone @var string $from
 * @var string $to @var string $when @var string $time @var int $passengers @var string $details
 */
$font = 'font-family:Helvetica,Arial,sans-serif;';
$link = 'color:#3684B2';
$rows = [
    ['Passengers', e($passengers)],
    ['From', e($from)],
    ['To', e($to)],
    ['On', e($when)],
    ['At', e($time)],
    ['Email', '<a href="mailto:' . e($email) . '" style="' . $link . '">' . e($email) . '</a>'],
    ['Phone', $phone === '' ? '<i>Not given</i>' : '<a href="tel:' . e(preg_replace('/[^0-9+]/', '', $phone)) . '" style="' . $link . '">' . e($phone) . '</a>'],
    ['Details', trim($details) === '' ? '<i>None</i>' : nl2br(e($details))],
];
?>
<div style="<?= $font ?>color:#333;font-size:15px;line-height:1.5">
    <p style="margin:0 0 16px"><b><?= e($name) ?></b> has sent a request for <?= e($what) ?>. Details below:</p>
    <table cellspacing="0" cellpadding="8" style="border-collapse:collapse;<?= $font ?>font-size:15px">
<?php foreach ($rows as [$label, $value]) { ?>
        <tr><th align="left" valign="top" style="padding:8px 16px 8px 0;color:#777;font-weight:normal;border-bottom:1px solid #eee"><?= e($label) ?></th><td style="padding:8px 0;border-bottom:1px solid #eee"><?= $value ?></td></tr>
<?php } ?>
    </table>
    <p style="margin:20px 0 0;color:#777;font-size:13px">Sent from the <?= e($what === 'a Taxi' ? 'taxi' : 'VIP') ?> form on <a href="<?= e(url('/')) ?>" style="<?= $link ?>"><?= e(parse_url(url('/'), PHP_URL_HOST) ?: 'the website') ?></a>. Reply to this email to answer the customer.</p>
</div>
