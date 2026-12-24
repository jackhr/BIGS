<?php

declare(strict_types=1);

use Core\Audit;
use Core\Db;
use Core\Request;
use Core\Response;

/*
 * The page content (app/data/content.php): the home page intro and its feature boxes, the FAQ (starred = also on
 * the home page) and the Antigua page's text and links. Rich texts come from the editor in
 * public/admin/assets/editor.js and are cleaned by rich_text_clean() before they are saved.
 */

/** Saves page texts (key => value) that changed; returns the audit "changes". @param array<string, string> $values */
function admin_save_page_texts(array $values): array
{
    $changes = [];
    foreach ($values as $key => $value) {
        $old = (string) (Db::value('SELECT value FROM page_texts WHERE `key` = ?', [$key]) ?? '');
        if ($old === $value) {
            continue;
        }
        Db::exec('INSERT INTO page_texts (`key`, value, updated_at) VALUES (?, ?, NOW()) ON DUPLICATE KEY UPDATE value = VALUES(value), updated_at = NOW()', [$key, $value]);
        $changes[PAGE_TEXTS[$key][0]] = [rich_text_plain($old, 80) ?: '—', rich_text_plain($value, 80) ?: '—'];
    }
    return $changes;
}

/** A rich text field from the form, cleaned; null when longer than $max characters. */
function admin_rich_input(Request $request, string $field, int $max = 60000): ?string
{
    $html = rich_text_clean($request->input($field));
    return strlen($html) > $max ? null : $html;
}

// ---------------------------------------------------------------------------------------------------------
// Home page

function admin_home_page(Request $request): Response
{
    $texts = [];
    foreach (['home_intro_heading', 'home_intro_subheading', 'home_intro_body'] as $key) {
        $texts[$key] = page_text($key);
    }
    return admin_render('content/home', ['texts' => $texts, 'boxes' => feature_boxes(), 'starred' => faqs(true)], 'Home page');
}

function admin_home_page_save(Request $request): Response
{
    $heading = $request->input('home_intro_heading');
    $subheading = $request->input('home_intro_subheading');
    $body = admin_rich_input($request, 'home_intro_body');
    if ($heading === '' || mb_strlen($heading) > 120 || mb_strlen($subheading) > 120) {
        return admin_back('/admin/home-page', 'Please enter a heading (up to 120 characters; the subheading too).', 'error');
    }
    if ($body === null) {
        return admin_back('/admin/home-page', 'The text is too long.', 'error');
    }
    $changes = admin_save_page_texts(['home_intro_heading' => $heading, 'home_intro_subheading' => $subheading, 'home_intro_body' => $body]);
    if ($changes !== []) {
        Audit::log('home_page_updated', 'page_text', null, ['changes' => $changes]);
    }
    return admin_back('/admin/home-page', $changes === [] ? 'Nothing had changed.' : 'Home page saved.');
}

// Feature boxes

function admin_box_order(Request $request): Response
{
    $before = feature_boxes();
    $order = admin_posted_order($request, array_map('intval', array_column($before, 'id')));
    Db::transaction(static fn () => admin_renumber('feature_boxes', 'position', $order));
    $titles = array_column($before, 'title', 'id');
    Audit::log('feature_boxes_reordered', 'feature_box', null, ['changes' => ['Order' => [
        admin_names(array_values($titles)), admin_names(array_map(static fn (int $id): string => (string) $titles[$id], $order)),
    ]]]);
    return admin_back('/admin/home-page', 'Order saved.');
}

function admin_box_new(Request $request): Response
{
    return admin_render('content/box', ['box' => ['id' => null, 'icon' => '81-dashboard', 'title' => '', 'body' => '']], 'New box');
}

function admin_box_edit(Request $request, array $params): Response
{
    $box = Db::one('SELECT * FROM feature_boxes WHERE id = ?', [(int) $params['id']]);
    return $box === null
        ? admin_back('/admin/home-page', 'That box no longer exists.', 'error')
        : admin_render('content/box', ['box' => $box], $box['title']);
}

/** @return array{0: ?array<string, string>, 1: ?string} */
function admin_box_fields(Request $request): array
{
    $icon = $request->input('icon');
    $title = $request->input('title');
    $body = admin_rich_input($request, 'body', 5000);
    if (!isset(FEATURE_ICONS[$icon])) {
        return [null, 'Please choose an icon.'];
    }
    if ($title === '' || mb_strlen($title) > 120) {
        return [null, 'Please enter a title (up to 120 characters).'];
    }
    if ($body === null) {
        return [null, 'The text is too long for a box.'];
    }
    return [['icon' => $icon, 'title' => $title, 'body' => $body], null];
}

function admin_box_create(Request $request): Response
{
    [$fields, $error] = admin_box_fields($request);
    if ($error !== null) {
        return admin_back('/admin/home-page/boxes/new', $error, 'error');
    }
    $position = (int) Db::value('SELECT COALESCE(MAX(position), 0) FROM feature_boxes') + 1;
    Db::exec('INSERT INTO feature_boxes (icon, title, body, position, updated_at) VALUES (?, ?, ?, ?, NOW())', [$fields['icon'], $fields['title'], $fields['body'], $position]);
    $id = Db::insertId();
    Audit::log('feature_box_added', 'feature_box', $id, ['title' => $fields['title']]);
    return admin_back('/admin/home-page', 'Added the box "' . $fields['title'] . '" (at the end).');
}

function admin_box_update(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $before = Db::one('SELECT * FROM feature_boxes WHERE id = ?', [$id]);
    if ($before === null) {
        return admin_back('/admin/home-page', 'That box no longer exists.', 'error');
    }
    [$fields, $error] = admin_box_fields($request);
    if ($error !== null) {
        return admin_back('/admin/home-page/boxes/' . $id, $error, 'error');
    }
    Db::exec('UPDATE feature_boxes SET icon = ?, title = ?, body = ?, updated_at = NOW() WHERE id = ?', [$fields['icon'], $fields['title'], $fields['body'], $id]);
    $changes = admin_changes(
        [...$before, 'body' => rich_text_plain((string) $before['body'])],
        [...$fields, 'body' => rich_text_plain($fields['body'])],
        ['icon' => 'Icon', 'title' => 'Title', 'body' => 'Text']
    );
    if ($changes !== []) {
        Audit::log('feature_box_updated', 'feature_box', $id, ['title' => $fields['title'], 'changes' => $changes]);
    }
    return admin_back('/admin/home-page', 'Saved the box "' . $fields['title'] . '".');
}

function admin_box_delete(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $box = Db::one('SELECT * FROM feature_boxes WHERE id = ?', [$id]);
    if ($box === null) {
        return admin_back('/admin/home-page');
    }
    Db::transaction(static function () use ($id): void {
        Db::exec('DELETE FROM feature_boxes WHERE id = ?', [$id]);
        admin_renumber('feature_boxes', 'position', array_map('intval', array_column(feature_boxes(), 'id')));
    });
    Audit::log('feature_box_deleted', 'feature_box', $id, ['title' => $box['title'], 'text' => rich_text_plain((string) $box['body'], 200)]);
    return admin_back('/admin/home-page', 'Deleted the box "' . $box['title'] . '".');
}

// ---------------------------------------------------------------------------------------------------------
// FAQ

function admin_faqs(Request $request): Response
{
    return admin_render('faq/index', ['faqs' => faqs()], 'FAQ');
}

function admin_faq_order(Request $request): Response
{
    $before = faqs();
    $order = admin_posted_order($request, array_map('intval', array_column($before, 'id')));
    Db::transaction(static fn () => admin_renumber('faqs', 'position', $order));
    Audit::log('faqs_reordered', 'faq', null, ['order' => implode(', ', $order)]);
    return admin_back('/admin/faq', 'Order saved.');
}

function admin_faq_new(Request $request): Response
{
    return admin_render('faq/edit', ['faq' => ['id' => null, 'question' => '', 'answer' => '', 'starred' => 0]], 'New question');
}

function admin_faq_edit(Request $request, array $params): Response
{
    $faq = Db::one('SELECT * FROM faqs WHERE id = ?', [(int) $params['id']]);
    return $faq === null
        ? admin_back('/admin/faq', 'That question no longer exists.', 'error')
        : admin_render('faq/edit', ['faq' => $faq], 'Edit question');
}

/** @return array{0: ?array<string, mixed>, 1: ?string} */
function admin_faq_fields(Request $request): array
{
    $question = $request->input('question');
    $answer = admin_rich_input($request, 'answer', 20000);
    if ($question === '' || mb_strlen($question) > 255) {
        return [null, 'Please enter the question (up to 255 characters).'];
    }
    if ($answer === null) {
        return [null, 'The answer is too long.'];
    }
    if ($answer === '') {
        return [null, 'Please enter the answer.'];
    }
    return [['question' => $question, 'answer' => $answer, 'starred' => $request->input('starred') === '1' ? 1 : 0], null];
}

function admin_faq_create(Request $request): Response
{
    [$fields, $error] = admin_faq_fields($request);
    if ($error !== null) {
        return admin_back('/admin/faq/new', $error, 'error');
    }
    $position = (int) Db::value('SELECT COALESCE(MAX(position), 0) FROM faqs') + 1;
    Db::exec('INSERT INTO faqs (question, answer, starred, position, updated_at) VALUES (?, ?, ?, ?, NOW())', [$fields['question'], $fields['answer'], $fields['starred'], $position]);
    $id = Db::insertId();
    Audit::log('faq_added', 'faq', $id, ['question' => $fields['question'], 'on home page' => $fields['starred'] ? 'yes' : 'no']);
    return admin_back('/admin/faq', 'Added the question (at the end).');
}

function admin_faq_update(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $before = Db::one('SELECT * FROM faqs WHERE id = ?', [$id]);
    if ($before === null) {
        return admin_back('/admin/faq', 'That question no longer exists.', 'error');
    }
    [$fields, $error] = admin_faq_fields($request);
    if ($error !== null) {
        return admin_back('/admin/faq/' . $id, $error, 'error');
    }
    Db::exec('UPDATE faqs SET question = ?, answer = ?, starred = ?, updated_at = NOW() WHERE id = ?', [$fields['question'], $fields['answer'], $fields['starred'], $id]);
    $changes = admin_changes(
        [...$before, 'answer' => rich_text_plain((string) $before['answer'])],
        [...$fields, 'answer' => rich_text_plain($fields['answer'])],
        ['question' => 'Question', 'answer' => 'Answer', 'starred' => 'On the home page'],
        ['starred']
    );
    if ($changes !== []) {
        Audit::log('faq_updated', 'faq', $id, ['question' => $fields['question'], 'changes' => $changes]);
    }
    return admin_back('/admin/faq', 'Saved.');
}

/** The star: on or off the home page ("Things to Know"). */
function admin_faq_star(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $faq = Db::one('SELECT * FROM faqs WHERE id = ?', [$id]);
    if ($faq === null) {
        return admin_back('/admin/faq', 'That question no longer exists.', 'error');
    }
    $on = (int) $faq['starred'] === 1 ? 0 : 1;
    Db::exec('UPDATE faqs SET starred = ?, updated_at = NOW() WHERE id = ?', [$on, $id]);
    Audit::log('faq_updated', 'faq', $id, ['question' => $faq['question'], 'changes' => ['On the home page' => [$on ? 'No' : 'Yes', $on ? 'Yes' : 'No']]]);
    return admin_back('/admin/faq', $on ? 'Now on the home page too.' : 'Taken off the home page (still on the FAQ page).');
}

function admin_faq_delete(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $faq = Db::one('SELECT * FROM faqs WHERE id = ?', [$id]);
    if ($faq === null) {
        return admin_back('/admin/faq');
    }
    Db::transaction(static function () use ($id): void {
        Db::exec('DELETE FROM faqs WHERE id = ?', [$id]);
        admin_renumber('faqs', 'position', array_map('intval', array_column(faqs(), 'id')));
    });
    Audit::log('faq_deleted', 'faq', $id, ['question' => $faq['question'], 'answer' => rich_text_plain((string) $faq['answer'], 300)]);
    return admin_back('/admin/faq', 'Deleted the question.');
}

// ---------------------------------------------------------------------------------------------------------
// Antigua

function admin_antigua(Request $request): Response
{
    return admin_render('content/antigua', ['body' => page_text('antigua_body'), 'links' => antigua_links()], 'Antigua page');
}

function admin_antigua_save(Request $request): Response
{
    $body = admin_rich_input($request, 'antigua_body');
    if ($body === null) {
        return admin_back('/admin/antigua', 'The text is too long.', 'error');
    }
    $changes = admin_save_page_texts(['antigua_body' => $body]);
    if ($changes !== []) {
        Audit::log('antigua_page_updated', 'page_text', null, ['changes' => $changes]);
    }
    return admin_back('/admin/antigua', $changes === [] ? 'Nothing had changed.' : 'Text saved.');
}

/** @return array{0: ?array<string, string>, 1: ?string} */
function admin_link_fields(Request $request): array
{
    $label = $request->input('label');
    $url = $request->input('url');
    if ($url !== '' && !preg_match('~^[a-z][a-z0-9+.-]*:~i', $url)) {
        $url = 'https://' . $url;   // "sailingweek.com" → https://sailingweek.com
    }
    if ($label === '' || mb_strlen($label) > 120) {
        return [null, 'Please enter the text of the link (up to 120 characters).'];
    }
    if (!preg_match('~^https?://[^\s<>"]+\.[^\s<>"]+$~i', $url) || strlen($url) > 500) {
        return [null, 'Please enter a web address such as https://sailingweek.com.'];
    }
    return [['label' => $label, 'url' => $url], null];
}

function admin_link_order(Request $request): Response
{
    $before = antigua_links();
    $order = admin_posted_order($request, array_map('intval', array_column($before, 'id')));
    Db::transaction(static fn () => admin_renumber('antigua_links', 'position', $order));
    $labels = array_column($before, 'label', 'id');
    Audit::log('antigua_links_reordered', 'antigua_link', null, ['changes' => ['Order' => [
        admin_names(array_values($labels)), admin_names(array_map(static fn (int $id): string => (string) $labels[$id], $order)),
    ]]]);
    return admin_back('/admin/antigua', 'Order saved.');
}

function admin_link_create(Request $request): Response
{
    [$fields, $error] = admin_link_fields($request);
    if ($error !== null) {
        return admin_back('/admin/antigua', $error, 'error');
    }
    $position = (int) Db::value('SELECT COALESCE(MAX(position), 0) FROM antigua_links') + 1;
    Db::exec('INSERT INTO antigua_links (label, url, position, updated_at) VALUES (?, ?, ?, NOW())', [$fields['label'], $fields['url'], $position]);
    $id = Db::insertId();
    Audit::log('antigua_link_added', 'antigua_link', $id, $fields);
    return admin_back('/admin/antigua', 'Added ' . $fields['label'] . ' (at the end).');
}

function admin_link_update(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $before = Db::one('SELECT * FROM antigua_links WHERE id = ?', [$id]);
    if ($before === null) {
        return admin_back('/admin/antigua', 'That link no longer exists.', 'error');
    }
    [$fields, $error] = admin_link_fields($request);
    if ($error !== null) {
        return admin_back('/admin/antigua', $error, 'error');
    }
    Db::exec('UPDATE antigua_links SET label = ?, url = ?, updated_at = NOW() WHERE id = ?', [$fields['label'], $fields['url'], $id]);
    $changes = admin_changes($before, $fields, ['label' => 'Text', 'url' => 'Address']);
    if ($changes !== []) {
        Audit::log('antigua_link_updated', 'antigua_link', $id, ['label' => $fields['label'], 'changes' => $changes]);
    }
    return admin_back('/admin/antigua', $changes === [] ? 'Nothing had changed.' : 'Saved ' . $fields['label'] . '.');
}

function admin_link_delete(Request $request, array $params): Response
{
    $id = (int) $params['id'];
    $link = Db::one('SELECT * FROM antigua_links WHERE id = ?', [$id]);
    if ($link === null) {
        return admin_back('/admin/antigua');
    }
    Db::transaction(static function () use ($id): void {
        Db::exec('DELETE FROM antigua_links WHERE id = ?', [$id]);
        admin_renumber('antigua_links', 'position', array_map('intval', array_column(antigua_links(), 'id')));
    });
    Audit::log('antigua_link_deleted', 'antigua_link', $id, ['label' => $link['label'], 'url' => $link['url']]);
    return admin_back('/admin/antigua', 'Deleted ' . $link['label'] . '.');
}
