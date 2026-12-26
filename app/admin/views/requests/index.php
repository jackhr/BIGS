<?php
/**
 * @var list<array<string,mixed>> $rows @var array{key: string, dir: string, sql: string, columns: array} $sort
 * @var string $show all|new|confirmed|cancelled @var string $kind all|taxi|vip
 * @var array<string,int|string> $counts requests per status (of this kind) @var int $page @var int $pages
 * @var int $total @var int $from @var int $to
 */
$badge = static fn (string $status): string => '<span class="badge ' . (['new' => 'new', 'confirmed' => 'ok', 'cancelled' => 'off'][$status] ?? '') . '">' . e(REQUEST_STATUSES[$status] ?? $status) . '</span>';
$listUrl = static function (string $show, string $kind): string {
    $query = http_build_query(array_filter(['show' => $show, 'kind' => $kind], static fn (string $v): bool => $v !== 'all'));
    return '/admin/requests' . ($query !== '' ? '?' . $query : '');
};
$base = $listUrl($show, $kind);
?>
<section class="card">
    <div class="card-head">
        <h1>Taxi &amp; VIP requests</h1>
        <nav class="tabs">
            <a href="<?= e($listUrl('all', $kind)) ?>" class="<?= $show === 'all' ? 'current' : '' ?>">All <span class="count"><?= e(array_sum(array_map('intval', $counts))) ?></span></a>
<?php foreach (REQUEST_STATUSES as $key => $label) { ?>
            <a href="<?= e($listUrl($key, $kind)) ?>" class="<?= $show === $key ? 'current' : '' ?>"><?= e($label) ?> <span class="count"><?= e((int) ($counts[$key] ?? 0)) ?></span></a>
<?php } ?>
        </nav>
    </div>
    <p class="muted">Every request sent through the taxi and VIP escort forms, newest first (click a column heading to sort). Each one was also emailed to the office. Open one to see the customer's details, then mark it confirmed or cancelled. Rental bookings are in HQ Rentals.</p>
    <p class="kind-filter">
        Show:
        <a href="<?= e($listUrl($show, 'all')) ?>" class="<?= $kind === 'all' ? 'current' : '' ?>">Taxi and VIP</a>
<?php foreach (REQUEST_KINDS as $key => $label) { ?>
        <a href="<?= e($listUrl($show, $key)) ?>" class="<?= $kind === $key ? 'current' : '' ?>"><?= e($label) ?> only</a>
<?php } ?>
    </p>
    <table>
        <thead><tr>
<?php foreach (['id' => '#', 'customer' => 'Customer', 'kind' => 'Request', 'when' => 'Date and time', 'route' => 'From → to', 'passengers' => 'Passengers', 'status' => 'Status'] as $key => $label) { ?>
            <?= admin_sort_th($label, $key, $sort, $base) ?>
<?php } ?>
        </tr></thead>
        <tbody>
<?php foreach ($rows as $row) { ?>
            <tr class="<?= $row['status'] === 'cancelled' ? 'is-off' : '' ?>">
                <td><a href="/admin/requests/<?= e($row['id']) ?>"><?= e($row['id']) ?></a></td>
                <td><a href="/admin/requests/<?= e($row['id']) ?>"><?= e($row['name']) ?></a><br><span class="muted">sent <?= e(date('j M Y, g:i a', strtotime((string) $row['created_at']))) ?></span></td>
                <td><span class="badge fleet-<?= e($row['kind']) ?>"><?= e(REQUEST_KINDS[$row['kind']] ?? $row['kind']) ?></span></td>
                <td><?= e(date('D j M Y', strtotime((string) $row['ride_date']))) ?><br><span class="muted"><?= e(substr((string) $row['ride_time'], 0, 5)) ?></span></td>
                <td><?= e($row['pickup_from']) ?><br><span class="muted">→ <?= e($row['destination']) ?></span></td>
                <td><?= e($row['passengers']) ?></td>
                <td><?= $badge((string) $row['status']) ?></td>
            </tr>
<?php } ?>
        </tbody>
    </table>
<?php if ($total === 0) { ?>
    <p class="muted">No <?= $show === 'all' ? '' : e(strtolower(REQUEST_STATUSES[$show])) . ' ' ?>requests<?= $show === 'all' && $kind === 'all' ? ' yet' : '' ?>.</p>
<?php } else { ?>
    <?php $pageUrl = admin_sorted_page_url($base, $sort); include __DIR__ . '/../_pager.php'; ?>
<?php } ?>
</section>
