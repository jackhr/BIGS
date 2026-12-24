<?php

declare(strict_types=1);

/*
 * Rich text: the formatted texts edited in the admin (FAQ answers, the home page intro, the feature boxes, the
 * Antigua text). The admin's editor (public/admin/assets/editor.js) sends HTML; rich_text_clean() keeps only
 * what the site styles and drops everything else, so pasted Word or web content cannot bring in scripts, styles,
 * frames or layout. It runs when a text is saved and again when it is shown.
 *
 * Kept: paragraphs, line breaks, bold, italics, underline, bulleted and numbered lists, two levels of subheading
 * (h3, h4) and links (http, https, mailto, tel, or a page of this site). Links to other sites open in a new tab.
 * Anything else is removed but its text is kept (a <span> or <font> disappears, a <div> becomes a paragraph,
 * h1/h2 become h3, h5/h6 become h4). Paragraphs with no text are dropped.
 */

const RICH_TEXT_DROP = ['script', 'style', 'iframe', 'object', 'embed', 'noscript', 'template', 'head', 'title',
    'meta', 'link', 'svg', 'math', 'form', 'input', 'button', 'select', 'textarea', 'img', 'video', 'audio',
    'canvas', 'picture', 'source', 'frame', 'frameset'];
const RICH_TEXT_BLOCKS = ['p' => 'p', 'div' => 'p', 'blockquote' => 'p', 'section' => 'p', 'article' => 'p',
    'h1' => 'h3', 'h2' => 'h3', 'h3' => 'h3', 'h4' => 'h4', 'h5' => 'h4', 'h6' => 'h4', 'ul' => 'ul', 'ol' => 'ol',
    'table' => 'p', 'tr' => 'p', 'pre' => 'p'];
const RICH_TEXT_INLINE = ['strong' => 'strong', 'b' => 'strong', 'em' => 'em', 'i' => 'em', 'u' => 'u'];

/** The cleaned HTML ('' when there is no text left). */
function rich_text_clean(string $html): string
{
    if (trim($html) === '') {
        return '';
    }
    $doc = new DOMDocument();
    $previous = libxml_use_internal_errors(true);
    $doc->loadHTML('<?xml encoding="utf-8"?><body>' . $html . '</body>', LIBXML_NONET);
    libxml_clear_errors();
    libxml_use_internal_errors($previous);
    $body = $doc->getElementsByTagName('body')->item(0);
    return $body === null ? '' : trim(rich_text_blocks($body));
}

/** Plain text of rich text, for previews in the admin. */
function rich_text_plain(string $html, int $max = 0): string
{
    $text = trim((string) preg_replace('/\s+/u', ' ', html_entity_decode(strip_tags(str_replace(['</p>', '<br>', '</li>', '</h3>', '</h4>'], ' ', $html)), ENT_QUOTES | ENT_HTML5, 'UTF-8')));
    return $max > 0 && mb_strlen($text) > $max ? rtrim(mb_substr($text, 0, $max - 1)) . '…' : $text;
}

/** The children of $parent as a run of blocks; loose text and inline elements are gathered into paragraphs. */
function rich_text_blocks(DOMNode $parent): string
{
    $out = '';
    $loose = '';
    $flush = static function () use (&$out, &$loose): void {
        $out .= rich_text_wrap('p', $loose);
        $loose = '';
    };
    foreach ($parent->childNodes as $node) {
        $tag = $node instanceof DOMElement ? strtolower($node->tagName) : '';
        if ($tag !== '' && in_array($tag, RICH_TEXT_DROP, true)) {
            continue;
        }
        if ($tag === '' || !isset(RICH_TEXT_BLOCKS[$tag]) && $tag !== 'li') {
            $loose .= rich_text_inline($node);
            continue;
        }
        $flush();
        $to = RICH_TEXT_BLOCKS[$tag] ?? 'ul';
        if ($to === 'ul' || $to === 'ol') {
            $out .= rich_text_list($node, $to);
        } elseif ($to === 'p' && rich_text_has_block($node)) {
            $out .= rich_text_blocks($node);   // a <div> holding paragraphs: its paragraphs stand on their own
        } else {
            $out .= rich_text_wrap($to, rich_text_inline_children($node));
        }
    }
    $flush();
    return $out;
}

/** A list: its <li> items (anything else inside becomes an item of its own). */
function rich_text_list(DOMNode $list, string $tag): string
{
    if (strtolower($list->nodeName) === 'li') {
        return rich_text_wrap($tag, rich_text_item($list));
    }
    $items = '';
    $loose = '';
    foreach ($list->childNodes as $node) {
        $name = $node instanceof DOMElement ? strtolower($node->tagName) : '';
        if ($name === 'li') {
            $items .= rich_text_wrap('li', $loose);
            $loose = '';
            $items .= rich_text_item($node);
        } elseif ($name === 'ul' || $name === 'ol') {
            $items .= rich_text_list($node, $name);   // a list straight inside a list (old editors do this)
        } elseif (!in_array($name, RICH_TEXT_DROP, true)) {
            $loose .= rich_text_inline($node);
        }
    }
    $items .= rich_text_wrap('li', $loose);
    return $items === '' ? '' : "<$tag>$items</$tag>";
}

/** One list item: its text, and any list nested in it. */
function rich_text_item(DOMNode $li): string
{
    $text = '';
    $nested = '';
    foreach ($li->childNodes as $node) {
        $name = $node instanceof DOMElement ? strtolower($node->tagName) : '';
        if ($name === 'ul' || $name === 'ol') {
            $nested .= rich_text_list($node, $name);
        } elseif (!in_array($name, RICH_TEXT_DROP, true)) {
            $text .= rich_text_inline($node);
        }
    }
    $text = rich_text_trim($text);
    return $text === '' && $nested === '' ? '' : '<li>' . $text . $nested . '</li>';
}

function rich_text_inline_children(DOMNode $parent, bool $inLink = false): string
{
    $out = '';
    foreach ($parent->childNodes as $node) {
        $out .= rich_text_inline($node, $inLink);
    }
    return $out;
}

/** A node inside a paragraph, heading or list item. */
function rich_text_inline(DOMNode $node, bool $inLink = false): string
{
    if ($node instanceof DOMText) {
        return htmlspecialchars($node->textContent, ENT_NOQUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
    if (!$node instanceof DOMElement) {
        return '';   // comments, processing instructions
    }
    $tag = strtolower($node->tagName);
    if (in_array($tag, RICH_TEXT_DROP, true)) {
        return '';
    }
    if ($tag === 'br') {
        return '<br>';
    }
    if (isset(RICH_TEXT_INLINE[$tag])) {
        $to = RICH_TEXT_INLINE[$tag];
        $inner = rich_text_inline_children($node, $inLink);
        return trim($inner) === '' ? $inner : "<$to>$inner</$to>";
    }
    if ($tag === 'a' && !$inLink) {
        $inner = rich_text_inline_children($node, true);
        $href = rich_text_href($node->getAttribute('href'));
        if ($href === null || trim(strip_tags($inner)) === '') {
            return $inner;
        }
        $external = preg_match('~^https?://~i', $href) === 1;
        return '<a href="' . htmlspecialchars($href, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"'
            . ($external ? ' target="_blank" rel="noopener"' : '') . '>' . $inner . '</a>';
    }
    // Blocks met inside a paragraph (a <p> pasted into a list item, say) and anything unknown: keep the text.
    $inner = rich_text_inline_children($node, $inLink);
    return isset(RICH_TEXT_BLOCKS[$tag]) || $tag === 'li' ? $inner . ' ' : $inner;
}

/** A link address the site accepts, or null. */
function rich_text_href(string $href): ?string
{
    $href = trim($href);
    if (preg_match('~^(https?://[^\s<>"]+|mailto:[^\s<>"]+|tel:[0-9+().\s-]+)$~i', $href)) {
        return $href;
    }
    if (preg_match('~^/(?!/)[^\s<>"]*$~', $href) || preg_match('~^#[A-Za-z0-9_-]+$~', $href)) {
        return $href;   // a page of this site
    }
    return null;
}

function rich_text_has_block(DOMNode $node): bool
{
    foreach ($node->childNodes as $child) {
        if ($child instanceof DOMElement && (isset(RICH_TEXT_BLOCKS[strtolower($child->tagName)]) || strtolower($child->tagName) === 'li')) {
            return true;
        }
    }
    return false;
}

/** <tag>content</tag>, or '' when the content has no text. */
function rich_text_wrap(string $tag, string $content): string
{
    $content = rich_text_trim($content);
    return $content === '' ? '' : "<$tag>$content</$tag>";
}

/** Drops leading and trailing spaces and line breaks; '' when nothing but those is left. */
function rich_text_trim(string $html): string
{
    $html = (string) preg_replace('~^(\s|&nbsp;|\x{00A0}|<br>)+|(\s|&nbsp;|\x{00A0}|<br>)+$~u', '', $html);
    return trim(html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8'), " \t\n\r\0\x0B\u{00A0}") === '' ? '' : $html;
}
