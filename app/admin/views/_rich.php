<?php
/**
 * A rich text field: the Word-like editor from public/admin/assets/editor.js (it hides the textarea and keeps it
 * filled). Without JavaScript the textarea shows the HTML, which still saves.
 * @var string $name field name @var string $label @var string $value cleaned HTML @var string $hint (optional)
 * @var bool $headings (optional) offer the two subheading levels (long texts only)
 */
$fieldId = 'rich-' . preg_replace('/[^a-z0-9_-]/i', '-', $name);
?>
<div class="rich-field">
    <label for="<?= e($fieldId) ?>"><?= e($label) ?></label>
    <div class="rich-editor" data-rich-editor<?= !empty($headings) ? ' data-headings' : '' ?>>
        <textarea id="<?= e($fieldId) ?>" name="<?= e($name) ?>" rows="8"><?= e($value) ?></textarea>
    </div>
<?php if (!empty($hint)) { ?>
    <p class="muted"><?= e($hint) ?></p>
<?php } ?>
</div>
