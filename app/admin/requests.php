<?php

declare(strict_types=1);

use Core\Audit;
use Core\Db;
use Core\Request;
use Core\Response;

/*
 * Taxi and VIP escort requests sent from the site (transfer_requests, stored by app/data/forms.php): list, details,
 * and the status (New → Confirmed or Cancelled). Rental bookings are in HQ Rentals, not here. Customers' details are
 * personal data: shown here only, never written to the audit log.
 */

function admin_requests(Request $request): Response
{
    $show = $request->query('show');
    $show = isset(REQUEST_STATUSES[$show]) ? $show : 'all';
    $kind = $request->query('kind');
    $kind = isset(REQUEST_KINDS[$kind]) ? $kind : 'all';
    $conditions = [];
    $whereParams = [];
    if ($show !== 'all') {
        $conditions[] = 'status = ?';
        $whereParams[] = $show;
    }
    if ($kind !== 'all') {
        $conditions[] = 'kind = ?';
        $whereParams[] = $kind;
    }
    $where = $conditions === [] ? '' : 'WHERE ' . implode(' AND ', $conditions);
    $perPage = 50;
    $total = (int) Db::value("SELECT COUNT(*) FROM transfer_requests $where", $whereParams);
    $pages = max(1, (int) ceil($total / $perPage));
    $page = min(max(1, (int) $request->query('page')), $pages);
    $sort = admin_sort($request, [
        'id' => [['id'], 'desc'],
        'customer' => [['name'], 'asc'],
        'kind' => [['kind'], 'asc'],
        'when' => [['ride_date', 'ride_time'], 'desc'],
        'route' => [['pickup_from'], 'asc'],
        'passengers' => [['passengers'], 'desc'],
        'status' => [["FIELD(status, 'new', 'confirmed', 'cancelled')"], 'asc'],   // New first
    ], 'id', 'id DESC');
    $rows = Db::all(
        "SELECT id, created_at, kind, status, name, pickup_from, destination, ride_date, ride_time, passengers
           FROM transfer_requests $where ORDER BY {$sort['sql']} LIMIT ? OFFSET ?",
        [...$whereParams, $perPage, ($page - 1) * $perPage]
    );
    $countWhere = $kind === 'all' ? '' : 'WHERE kind = ?';
    $counts = array_column(Db::all("SELECT status, COUNT(*) AS n FROM transfer_requests $countWhere GROUP BY status", $kind === 'all' ? [] : [$kind]), 'n', 'status');
    return admin_render('requests/index', [
        'rows' => $rows,
        'sort' => $sort,
        'show' => $show,
        'kind' => $kind,
        'counts' => $counts,
        'page' => $page,
        'pages' => $pages,
        'total' => $total,
        'from' => $total === 0 ? 0 : ($page - 1) * $perPage + 1,
        'to' => min($total, $page * $perPage),
    ], 'Requests');
}

/** @param array<string, string> $params */
function admin_request(Request $request, array $params): Response
{
    $row = Db::one('SELECT * FROM transfer_requests WHERE id = ?', [(int) $params['id']]);
    if ($row === null) {
        return admin_back('/admin/requests', 'That request no longer exists.', 'error');
    }
    return admin_render('requests/show', ['r' => $row], 'Request #' . $row['id']);
}

/** Set a request's status (new, confirmed, cancelled). @param array<string, string> $params */
function admin_request_status(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $status = $request->input('status');
    if (!isset(REQUEST_STATUSES[$status])) {
        return admin_back('/admin/requests/' . $id, 'Please choose a status.', 'error');
    }
    $before = Db::value('SELECT status FROM transfer_requests WHERE id = ?', [$id]);
    if ($before === null) {
        return admin_back('/admin/requests', 'That request no longer exists.', 'error');
    }
    if ($before !== $status) {
        // PHP's clock, as created_at: MySQL's NOW() can be on another time zone.
        Db::exec('UPDATE transfer_requests SET status = ?, status_changed_at = ? WHERE id = ?', [$status, date('Y-m-d H:i:s'), $id]);
        Audit::log('request_status_changed', 'transfer_request', $id, ['changes' => ['Status' => [REQUEST_STATUSES[$before] ?? $before, REQUEST_STATUSES[$status]]]]);
    }
    return admin_back('/admin/requests/' . $id, 'Marked as ' . strtolower(REQUEST_STATUSES[$status]) . '.');
}

/** How many requests are still New (shown next to Requests in the menu). */
function admin_new_request_count(): int
{
    return (int) Db::value("SELECT COUNT(*) FROM transfer_requests WHERE status = 'new'");
}
