<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;

class HtmlSanitizer
{
    /**
     * Allowed HTML tags for RichEditor content.
     */
    protected const ALLOWED_TAGS = [
        'p', 'br', 'strong', 'b', 'em', 'i', 'u', 's', 'del', 'sub', 'sup',
        'ul', 'ol', 'li', 'h1', 'h2', 'h3', 'h4', 'h5', 'h6',
        'blockquote', 'pre', 'code', 'hr',
        'a', 'img', 'figure', 'figcaption',
        'table', 'thead', 'tbody', 'tfoot', 'tr', 'th', 'td',
        'div', 'span',
    ];

    /**
     * Allowed attributes per tag (plus global safe attributes).
     */
    protected const GLOBAL_ATTRS = ['class', 'title'];

    protected const TAG_ATTRS = [
        'a'   => ['href', 'target', 'rel'],
        'img' => ['src', 'alt', 'width', 'height'],
        'td'  => ['colspan', 'rowspan'],
        'th'  => ['colspan', 'rowspan'],
    ];

    /**
     * Sanitize HTML string by removing dangerous tags, event handlers, and unsafe URLs.
     */
    public static function clean(?string $html): ?string
    {
        if ($html === null) {
            return null;
        }

        $trimmed = trim($html);
        if ($trimmed === '') {
            return '';
        }

        $prev = libxml_use_internal_errors(true);

        $doc = new DOMDocument('1.0', 'UTF-8');
        $wrapped = '<!DOCTYPE html><html><head><meta http-equiv="Content-Type" content="text/html; charset=utf-8"></head><body><div id="__sanitizer_root__">' . $trimmed . '</div></body></html>';
        $doc->loadHTML($wrapped, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        libxml_clear_errors();
        libxml_use_internal_errors($prev);

        $root = $doc->getElementById('__sanitizer_root__');
        if (!$root) {
            return strip_tags($trimmed);
        }

        self::sanitizeNode($root);

        $output = '';
        foreach ($root->childNodes as $child) {
            $output .= $doc->saveHTML($child);
        }

        return $output;
    }

    protected static function sanitizeNode(DOMNode $node): void
    {
        if (!$node->hasChildNodes()) {
            return;
        }

        // Collect children first because we may remove/replace during iteration
        $children = [];
        foreach ($node->childNodes as $child) {
            $children[] = $child;
        }

        foreach ($children as $child) {
            if ($child instanceof DOMElement) {
                $tag = strtolower($child->tagName);

                // Completely drop script/style/iframe/object/embed/form/svg/math nodes and their contents
                if (in_array($tag, ['script', 'style', 'iframe', 'object', 'embed', 'form', 'input', 'button', 'textarea', 'select', 'svg', 'math', 'meta', 'link', 'base'], true)) {
                    $node->removeChild($child);
                    continue;
                }

                // If tag is not in allowlist, unwrap its children (or remove if empty)
                if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                    self::sanitizeNode($child);
                    while ($child->firstChild) {
                        $node->insertBefore($child->firstChild, $child);
                    }
                    $node->removeChild($child);
                    continue;
                }

                // Sanitize attributes
                $allowedForTag = array_merge(self::GLOBAL_ATTRS, self::TAG_ATTRS[$tag] ?? []);
                $attrsToRemove = [];

                foreach ($child->attributes as $attr) {
                    $attrName = strtolower($attr->nodeName);
                    $attrVal  = trim($attr->nodeValue);

                    // Drop all event handlers (on*) or disallowed attributes
                    if (str_starts_with($attrName, 'on') || !in_array($attrName, $allowedForTag, true)) {
                        $attrsToRemove[] = $attrName;
                        continue;
                    }

                    // Validate URLs in href / src
                    if (in_array($attrName, ['href', 'src'], true)) {
                        if (!self::isSafeUrl($attrVal, $attrName === 'src')) {
                            $attrsToRemove[] = $attrName;
                        }
                    }
                }

                foreach ($attrsToRemove as $attrName) {
                    $child->removeAttribute($attrName);
                }

                // Enforce rel="noopener noreferrer" on external target="_blank" links
                if ($tag === 'a' && strtolower($child->getAttribute('target')) === '_blank') {
                    $child->setAttribute('rel', 'noopener noreferrer');
                }

                self::sanitizeNode($child);
            }
        }
    }

    protected static function isSafeUrl(string $url, bool $isImageSrc = false): bool
    {
        if ($url === '') {
            return false;
        }

        // Allow relative URLs (/uploads/..., #section)
        if (str_starts_with($url, '/') || str_starts_with($url, '#')) {
            return !str_starts_with($url, '//');
        }

        // Allow safe data:image/* base64 only for <img> src (never data:text/html or data:image/svg+xml)
        if ($isImageSrc && preg_match('/^data:image\/(png|jpeg|jpg|gif|webp);base64,/i', $url)) {
            return true;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        return in_array($scheme, ['http', 'https', 'mailto', 'tel'], true);
    }
}
