<?php
/** @var array<string,string> $texts @var list<array<string,mixed>> $boxes @var list<array<string,mixed>> $starred */
?>
<section class="card wide-ish">
    <div class="card-head">
        <h1>Home page</h1>
        <a href="/" target="_blank">View the page ↗</a>
    </div>
    <h2>“Need a Rental Car…?”</h2>
    <p class="muted">The section under the booking box: a heading, a subheading, the boxes below and a text under them.</p>
    <form method="post" action="/admin/home-page">
        <?= csrf_field() ?>
        <div class="grid two">
            <label>Heading <input type="text" name="home_intro_heading" value="<?= e($texts['home_intro_heading']) ?>" maxlength="120" required></label>
            <label>Subheading (optional) <input type="text" name="home_intro_subheading" value="<?= e($texts['home_intro_subheading']) ?>" maxlength="120"></label>
        </div>
        <?php $name = 'home_intro_body'; $label = 'Text under the boxes'; $value = $texts['home_intro_body']; $hint = ''; $headings = false; include __DIR__ . '/../_rich.php'; ?>
        <button type="submit">Save</button>
    </form>
</section>

<section class="card wide-ish">
    <div class="card-head">
        <h2>Boxes</h2>
        <a class="button small-button" href="/admin/home-page/boxes/new">Add a box</a>
    </div>
    <p class="muted">Shown two by two, in this order. Drag ⠿ to reorder (or focus it and use the arrow keys); it saves by itself.</p>
    <form method="post" action="/admin/home-page/boxes/order" id="box-order-form" hidden><?= csrf_field() ?></form>
<?php if ($boxes === []) { ?>
    <p class="muted">No boxes: the section shows only its heading and text.</p>
<?php } else { ?>
    <ol class="sort-list" data-sortable data-order-form="box-order-form">
<?php foreach ($boxes as $box) { [$src, $w, $h] = feature_icon((string) $box['icon']); ?>
        <li data-id="<?= e($box['id']) ?>">
            <button type="button" class="drag-handle" aria-label="Move the box <?= e($box['title']) ?> (drag, or use the arrow keys)" title="Drag to reorder"><span aria-hidden="true">⠿</span></button>
            <img class="icon" src="<?= e($src) ?>" width="<?= e($w) ?>" height="<?= e($h) ?>" alt="">
            <span class="grow"><a href="/admin/home-page/boxes/<?= e($box['id']) ?>"><?= e($box['title']) ?></a><br><span class="muted"><?= e(rich_text_plain((string) $box['body'], 110)) ?></span></span>
            <a class="button secondary small-button" href="/admin/home-page/boxes/<?= e($box['id']) ?>">Edit</a>
        </li>
<?php } ?>
    </ol>
<?php } ?>
</section>

<section class="card wide-ish">
    <h2>“Things to Know About Your Rental”</h2>
    <p class="muted">The starred questions from the <a href="/admin/faq">FAQ</a>, in the FAQ's order (<?= e(count($starred)) ?> now). Star or unstar them there.</p>
<?php if ($starred !== []) { ?>
    <ol class="plain-list">
<?php foreach ($starred as $faq) { ?>
        <li><?= e($faq['question']) ?></li>
<?php } ?>
    </ol>
<?php } ?>
    <h2>“Our Rental Fleet”</h2>
    <p class="muted">Managed under <a href="/admin/vehicles?fleet=rental">Vehicles → Rental fleet</a>.</p>
</section>
