<?php
/** @var array<string,mixed> $faq */
$isNew = $faq['id'] === null;
?>
<p><a href="/admin/faq">← FAQ</a></p>
<section class="card wide-ish">
    <h1><?= $isNew ? 'New question' : 'Edit question' ?></h1>
    <form method="post" action="<?= e($isNew ? '/admin/faq' : '/admin/faq/' . $faq['id']) ?>">
        <?= csrf_field() ?>
        <label>Question <input type="text" name="question" value="<?= e($faq['question']) ?>" maxlength="255" required></label>
        <?php $name = 'answer'; $label = 'Answer'; $value = rich_text_clean((string) $faq['answer']); $hint = ''; $headings = false; include __DIR__ . '/../_rich.php'; ?>
        <div class="checks">
            <label class="check"><input type="checkbox" name="starred" value="1"<?= (int) $faq['starred'] === 1 ? ' checked' : '' ?>> ★ Also on the home page (“Things to Know About Your Rental”)</label>
        </div>
        <button type="submit"><?= $isNew ? 'Add question' : 'Save' ?></button>
        <?php if ($isNew) { ?><span class="muted">&nbsp; New questions go at the end; drag them into place on the FAQ list.</span><?php } ?>
    </form>
</section>
<?php if (!$isNew) { ?>
<section class="card wide-ish danger-zone">
    <form method="post" action="/admin/faq/<?= e($faq['id']) ?>/delete" data-confirm="Delete this question? This cannot be undone.">
        <?= csrf_field() ?><button type="submit" class="danger">Delete this question</button>
    </form>
</section>
<?php } ?>
