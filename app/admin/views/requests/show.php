<?php
/** @var array<string,mixed> $r the request (a transfer_requests row) */
$status = (string) $r['status'];
$kindLabel = REQUEST_KINDS[$r['kind']] ?? (string) $r['kind'];
?>
<p><a href="/admin/requests">← All requests</a></p>
<section class="card">
    <div class="card-head">
        <h1>Request #<?= e($r['id']) ?>: <?= e($r['name']) ?></h1>
        <span class="badge <?= e(['new' => 'new', 'confirmed' => 'ok', 'cancelled' => 'off'][$status] ?? '') ?>"><?= e(REQUEST_STATUSES[$status] ?? $status) ?></span>
    </div>
    <p class="muted">Sent <?= e(date('l j F Y, g:i a', strtotime((string) $r['created_at']))) ?> from the <?= e($r['kind'] === 'vip' ? 'VIP escort' : 'taxi') ?> form<?php if ($r['status_changed_at'] !== null) { ?> · marked <?= e(strtolower(REQUEST_STATUSES[$status] ?? $status)) ?> <?= e(date('j F Y, g:i a', strtotime((string) $r['status_changed_at']))) ?><?php } ?>.</p>

    <div class="columns">
        <div>
            <h2><?= e($kindLabel) ?></h2>
            <dl>
                <dt>Date</dt><dd><?= e(date('l, j F Y', strtotime((string) $r['ride_date']))) ?></dd>
                <dt>Time</dt><dd><?= e(substr((string) $r['ride_time'], 0, 5)) ?></dd>
                <dt>Pick up from</dt><dd><?= e($r['pickup_from']) ?></dd>
                <dt>Going to</dt><dd><?= e($r['destination']) ?></dd>
                <dt>Passengers</dt><dd><?= e($r['passengers']) ?></dd>
            </dl>
        </div>
        <div>
            <h2>Customer</h2>
            <dl>
                <dt>Name</dt><dd><?= e($r['name']) ?></dd>
                <dt>Email</dt><dd><a href="mailto:<?= e($r['email']) ?>"><?= e($r['email']) ?></a></dd>
                <dt>Phone</dt><dd><?= $r['phone'] === '' ? '<span class="muted">Not given</span>' : '<a href="tel:' . e(preg_replace('/[^\d+]/', '', (string) $r['phone'])) . '">' . e($r['phone']) . '</a>' ?></dd>
            </dl>
        </div>
    </div>

    <h2>Details</h2>
<?php if (trim((string) $r['details']) === '') { ?>
    <p class="muted">None given.</p>
<?php } else { ?>
    <p class="request-details"><?= nl2br(e($r['details'])) ?></p>
<?php } ?>

    <form method="post" action="/admin/requests/<?= e($r['id']) ?>/status" class="actions-row status-form">
        <?= csrf_field() ?>
        <span class="muted">Mark as:</span>
<?php foreach (REQUEST_STATUSES as $key => $label) { ?>
        <button type="submit" name="status" value="<?= e($key) ?>" class="<?= $key === 'cancelled' ? 'secondary' : '' ?><?= $key === $status ? ' is-current' : '' ?>"<?= $key === $status ? ' disabled' : '' ?>><?= e($label) ?></button>
<?php } ?>
    </form>
</section>
