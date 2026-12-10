<?php

namespace App\Services;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;

class RichTextSanitizer
{
    private const ALLOWED_ELEMENTS = [
        'a', 'b', 'blockquote', 'br', 'col', 'colgroup', 'div', 'em', 'h2', 'h3', 'h4', 'hr', 'i',
        'img', 'li', 'ol', 'p', 's', 'span', 'strong', 'table', 'tbody', 'td',
        'th', 'thead', 'tr', 'u', 'ul', 'pre',
    ];

    private const DROP_CONTENT_ELEMENTS = [
        'audio', 'base', 'button', 'embed', 'form', 'iframe', 'input', 'link', 'math',
        'meta', 'object', 'script', 'select', 'source', 'style', 'svg', 'template',
        'textarea', 'video',
    ];

    public function sanitize(string $html): string
    {
        if (trim($html) === '') {
            return '';
        }

        $document = new DOMDocument('1.0', 'UTF-8');
        $previousErrorMode = libxml_use_internal_errors(true);

        try {
            $document->loadHTML(
                '<!DOCTYPE html><html><head><meta charset="utf-8"></head><body>'.$html.'</body></html>',
                LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING,
            );

            $body = $document->getElementsByTagName('body')->item(0);
            if (! $body) {
                return '';
            }

            $this->sanitizeChildren($body);
            $output = '';
            foreach ($body->childNodes as $child) {
                $output .= $document->saveHTML($child);
            }

            $plainText = html_entity_decode(strip_tags($output), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            if (! preg_match('/[^\s\x{00A0}\x{200B}\x{FEFF}]/u', $plainText) && ! str_contains($output, '<img')) {
                return '';
            }

            return $output;
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousErrorMode);
        }
    }

    private function sanitizeChildren(DOMNode $parent): void
    {
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if ($child instanceof DOMText) {
                continue;
            }

            if (! $child instanceof DOMElement) {
                $parent->removeChild($child);
                continue;
            }

            $tag = strtolower($child->tagName);
            if (in_array($tag, self::DROP_CONTENT_ELEMENTS, true)) {
                $parent->removeChild($child);
                continue;
            }

            $this->sanitizeChildren($child);

            if (! in_array($tag, self::ALLOWED_ELEMENTS, true)) {
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            $this->sanitizeAttributes($child, $tag);
            if ($tag === 'img' && ! $child->hasAttribute('src')) {
                $parent->removeChild($child);
            }
        }
    }

    private function sanitizeAttributes(DOMElement $element, string $tag): void
    {
        $original = [];
        foreach ($element->attributes as $attribute) {
            $original[strtolower($attribute->name)] = $attribute->value;
        }

        while ($element->attributes->length > 0) {
            $element->removeAttributeNode($element->attributes->item(0));
        }

        if (in_array($tag, ['a', 'img'], true) && isset($original[$tag === 'a' ? 'href' : 'src'])) {
            $attribute = $tag === 'a' ? 'href' : 'src';
            $url = $this->safeUrl($original[$attribute], $tag === 'img');
            if ($url !== null) {
                $element->setAttribute($attribute, $url);
            }
        }

        foreach (['alt', 'title'] as $attribute) {
            if (in_array($tag, ['a', 'img'], true) && isset($original[$attribute])) {
                $element->setAttribute($attribute, mb_substr(strip_tags($original[$attribute]), 0, 300));
            }
        }

        if ($tag === 'a' && isset($original['target']) && in_array($original['target'], ['_blank', '_self'], true)) {
            $element->setAttribute('target', $original['target']);
            if ($original['target'] === '_blank') {
                $element->setAttribute('rel', 'noopener noreferrer');
            }
        }

        if (isset($original['dir']) && in_array($original['dir'], ['ltr', 'rtl', 'auto'], true)) {
            $element->setAttribute('dir', $original['dir']);
        }

        if ($tag === 'img') {
            foreach (['width', 'height'] as $attribute) {
                if (isset($original[$attribute]) && ctype_digit($original[$attribute])) {
                    $element->setAttribute($attribute, (string) min(2000, max(1, (int) $original[$attribute])));
                }
            }
        }

        if (in_array($tag, ['td', 'th'], true)) {
            foreach (['colspan', 'rowspan'] as $attribute) {
                if (isset($original[$attribute]) && ctype_digit($original[$attribute])) {
                    $element->setAttribute($attribute, (string) min(30, max(1, (int) $original[$attribute])));
                }
            }
        }

        if (isset($original['style']) && preg_match('/(?:^|;)\s*text-align\s*:\s*(left|right|center|justify)\s*(?:;|$)/i', $original['style'], $match)) {
            $element->setAttribute('style', 'text-align: '.strtolower($match[1]));
        }
    }

    private function safeUrl(string $url, bool $image): ?string
    {
        $url = trim($url);
        if ($url === '' || preg_match('/[\x00-\x20\\\\]/', $url)) {
            return null;
        }

        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
        if ($scheme === '') {
            if ($image) {
                return str_starts_with($url, '/') && ! str_starts_with($url, '//') ? $url : null;
            }

            return str_starts_with($url, '//') ? null : $url;
        }

        if ($image) {
            return in_array($scheme, ['http', 'https'], true) && filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
        }

        if (in_array($scheme, ['http', 'https'], true)) {
            return filter_var($url, FILTER_VALIDATE_URL) ? $url : null;
        }

        if ($scheme === 'mailto' && filter_var(substr($url, 7), FILTER_VALIDATE_EMAIL)) {
            return $url;
        }

        return $scheme === 'tel' && preg_match('/\Atel:\+?[0-9 ()-]{5,32}\z/i', $url) ? $url : null;
    }
}
