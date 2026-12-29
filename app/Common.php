<?php

use App\Libraries\RichTextSanitizer;

/**
 * The goal of this file is to allow developers a location
 * where they can overwrite core procedural functions and
 * replace them with their own. This file is loaded during
 * the bootstrap process and is called during the framework's
 * execution.
 *
 * This can be looked at as a `master helper` file that is
 * loaded early on, and may also contain additional functions
 * that you'd like to use throughout your entire application
 *
 * @see: https://codeigniter.com/user_guide/extending/common.html
 */

if (! function_exists('render_richtext')) {
    /**
     * Render teks polos atau HTML dari CKEditor secara aman (anti-XSS).
     */
    function render_richtext(?string $content, string $fallback = ''): string
    {
        return RichTextSanitizer::render($content, $fallback);
    }
}

if (! function_exists('richtext_plain')) {
    /**
     * Konversi teks rich-text menjadi teks polos bersih (untuk CSV dan ringkasan 1 baris).
     */
    function richtext_plain(?string $content, string $fallback = ''): string
    {
        $plain = RichTextSanitizer::toPlainText($content);

        return $plain !== '' ? $plain : $fallback;
    }
}
