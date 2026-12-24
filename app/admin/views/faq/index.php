<?php
/** @var list<array<string,mixed>> $faqs */
$starredCount = count(array_filter($faqs, static fn (array $f): bool => (int) $f['starred'] === 1));
?>
<section class="card">
    <div class="card-head">
        <h1>FAQ</h1>
        <div class="card-head-actions">
            <a href="/faq" target="_blank">View the page ↗</a>
            <a class="button" href="/admin/faq/new">Add a question</a>
        </div>
    </div>
    <p class="muted">The questions on the FAQ page, in this order. ★ = also on the home page under “Things to Know About Your Rental” (<?= e($starredCount) ?> now), in the same order: click a star to add or remove one. Drag ⠿ to reorder (or focus it and use the arrow keys); it saves by itself.</p>
    <form method="post" action="/admin/faq/order" id="faq-order-form" hidden><?= csrf_field() ?></form>
<?php if ($faqs === []) { ?>
    <p class="muted">No questions yet.</p>
<?php } else { ?>
    <ol class="sort-list" data-sortable data-order-form="faq-order-form">
<?php foreach ($faqs as $faq) { $on = (int) $faq['starred'] === 1; ?>
        <li data-id="<?= e($faq['id']) ?>" class="<?= $on ? 'is-starred' : '' ?>">
            <button type="button" class="drag-handle" aria-label="Move this question (drag, or use the arrow keys)" title="Drag to reorder"><span aria-hidden="true">⠿</span></button>
            <form method="post" action="/admin/faq/<?= e($faq['id']) ?>/star" class="inline">
                <?= csrf_field() ?>
                <button type="submit" class="star<?= $on ? ' is-on' : '' ?>" aria-pressed="<?= $on ? 'true' : 'false' ?>" title="<?= $on ? 'On the home page. Click to take it off.' : 'Not on the home page. Click to add it.' ?>" aria-label="<?= e($faq['question']) ?>: <?= $on ? 'on the home page' : 'not on the home page' ?>"><?= $on ? '★' : '☆' ?></button>
            </form>
            <span class="grow"><a href="/admin/faq/<?= e($faq['id']) ?>"><?= e($faq['question']) ?></a><br><span class="muted"><?= e(rich_text_plain((string) $faq['answer'], 140)) ?></span></span>
            <a class="button secondary small-button" href="/admin/faq/<?= e($faq['id']) ?>">Edit</a>
        </li>
<?php } ?>
    </ol>
<?php } ?>
</section>
