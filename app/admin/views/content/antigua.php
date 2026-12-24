<?php
/** @var string $body @var list<array<string,mixed>> $links */
?>
<section class="card wide-ish">
    <div class="card-head">
        <h1>Antigua page</h1>
        <a href="/antigua" target="_blank">View the page ↗</a>
    </div>
    <form method="post" action="/admin/antigua">
        <?= csrf_field() ?>
        <?php $name = 'antigua_body'; $label = 'Text'; $value = $body; $hint = 'Shown above the links.'; $headings = true; include __DIR__ . '/../_rich.php'; ?>
        <button type="submit">Save text</button>
    </form>
</section>

<section class="card wide-ish">
    <h2>Links</h2>
    <p class="muted">Shown under the text, in this order; each opens in a new tab. Drag ⠿ to reorder (it saves by itself); change a link's text or address and press Save on its row.</p>
    <form method="post" action="/admin/antigua/links/order" id="link-order-form" hidden><?= csrf_field() ?></form>
<?php if ($links !== []) { ?>
    <ol class="sort-list link-rows" data-sortable data-order-form="link-order-form">
<?php foreach ($links as $link) { ?>
        <li data-id="<?= e($link['id']) ?>">
            <button type="button" class="drag-handle" aria-label="Move the link <?= e($link['label']) ?> (drag, or use the arrow keys)" title="Drag to reorder"><span aria-hidden="true">⠿</span></button>
            <form method="post" action="/admin/antigua/links/<?= e($link['id']) ?>" class="link-row">
                <?= csrf_field() ?>
                <input type="text" name="label" value="<?= e($link['label']) ?>" maxlength="120" aria-label="Link text" required>
                <input type="url" name="url" value="<?= e($link['url']) ?>" maxlength="500" aria-label="Address" required>
                <button type="submit" class="small">Save</button>
            </form>
            <a class="open-link" href="<?= e(safe_url($link['url'])) ?>" target="_blank" rel="noopener" title="Open the address">↗</a>
            <form method="post" action="/admin/antigua/links/<?= e($link['id']) ?>/delete" class="inline" data-confirm="Delete the link <?= e($link['label']) ?>?">
                <?= csrf_field() ?><button type="submit" class="danger small" aria-label="Delete <?= e($link['label']) ?>">Delete</button>
            </form>
        </li>
<?php } ?>
    </ol>
<?php } ?>
    <h2>Add a link</h2>
    <form method="post" action="/admin/antigua/links" class="link-row add">
        <?= csrf_field() ?>
        <input type="text" name="label" placeholder="Text, e.g. SailingWeek.com" maxlength="120" aria-label="Link text" required>
        <input type="text" name="url" placeholder="Address, e.g. https://sailingweek.com" maxlength="500" aria-label="Address" required>
        <button type="submit" class="small">Add at the end</button>
    </form>
</section>
