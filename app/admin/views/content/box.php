<?php
/** A feature box on the home page. @var array<string,mixed> $box */
$isNew = $box['id'] === null;
?>
<p><a href="/admin/home-page">← Home page</a></p>
<section class="card wide-ish">
    <h1><?= $isNew ? 'New box' : 'Edit box' ?></h1>
    <form method="post" action="<?= e($isNew ? '/admin/home-page/boxes' : '/admin/home-page/boxes/' . $box['id']) ?>">
        <?= csrf_field() ?>
        <fieldset class="icon-choices">
            <legend>Icon</legend>
<?php foreach (FEATURE_ICONS as $icon => [$iconLabel, $w, $h]) { ?>
            <label class="icon-choice" title="<?= e($iconLabel) ?>">
                <input type="radio" name="icon" value="<?= e($icon) ?>"<?= $box['icon'] === $icon ? ' checked' : '' ?> required>
                <img src="<?= e(asset('img/icon/' . $icon . '.png')) ?>" width="<?= e($w) ?>" height="<?= e($h) ?>" alt="<?= e($iconLabel) ?>">
            </label>
<?php } ?>
        </fieldset>
        <label>Title <input type="text" name="title" value="<?= e($box['title']) ?>" maxlength="120" required></label>
        <?php $name = 'body'; $label = 'Text'; $value = rich_text_clean((string) $box['body']); $hint = 'A sentence or two.'; $headings = false; include __DIR__ . '/../_rich.php'; ?>
        <button type="submit"><?= $isNew ? 'Add box' : 'Save' ?></button>
    </form>
</section>
<?php if (!$isNew) { ?>
<section class="card wide-ish danger-zone">
    <form method="post" action="/admin/home-page/boxes/<?= e($box['id']) ?>/delete" data-confirm="Delete the box “<?= e($box['title']) ?>”?">
        <?= csrf_field() ?><button type="submit" class="danger">Delete this box</button>
    </form>
</section>
<?php } ?>
