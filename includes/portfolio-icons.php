<?php
function portfolio_icon(string $name): string {
    $icons = [
        'email' => '<rect x="3" y="5" width="18" height="14" rx="3" fill="none" stroke="currentColor" stroke-width="1.6"/><path d="m4 7 8 6 8-6" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"/>',
        'linkedin' => '<rect x="3" y="3" width="18" height="18" rx="3" fill="none" stroke="currentColor" stroke-width="1.5"/><circle cx="7.5" cy="7.5" r="1.2"/><path d="M6.3 10h2.4v8H6.3zm4.7 0h2.3v1.1c.6-.9 1.4-1.3 2.6-1.3 2.2 0 2.8 1.4 2.8 3.5V18h-2.4v-4.2c0-1.1-.2-1.9-1.4-1.9s-1.5.9-1.5 1.9V18H11z"/>',
        'github' => '<path d="M12 .8a11.5 11.5 0 0 0-3.64 22.41c.57.11.79-.25.79-.56v-2.23c-3.2.7-3.88-1.36-3.88-1.36-.52-1.33-1.28-1.68-1.28-1.68-1.05-.72.08-.71.08-.71 1.16.08 1.77 1.19 1.77 1.19 1.03 1.76 2.69 1.25 3.35.95.1-.74.4-1.25.73-1.54-2.55-.29-5.24-1.28-5.24-5.68 0-1.26.45-2.28 1.18-3.08-.12-.29-.51-1.46.11-3.05 0 0 .97-.31 3.16 1.18a10.99 10.99 0 0 1 5.75 0c2.2-1.49 3.16-1.18 3.16-1.18.63 1.59.24 2.76.12 3.05.74.8 1.18 1.82 1.18 3.08 0 4.41-2.69 5.39-5.25 5.68.41.36.78 1.06.78 2.14v3.24c0 .31.21.68.79.56A11.5 11.5 0 0 0 12 .8Z"/>',
        'whatsapp' => '<path d="M20.7 11.5a8.7 8.7 0 0 1-13 7.6L3 20.5l1.3-4.6a8.7 8.7 0 1 1 16.4-4.4Z" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linejoin="round"/><path d="M8.2 6.9c.3-.1.6 0 .8.5l.9 2c.1.3.1.5-.1.7l-.7.8c-.2.2-.1.4 0 .6.9 1.5 2.1 2.5 3.7 3.1.3.1.5.1.7-.1l1-1.2c.2-.2.4-.3.7-.1l2 1c.3.2.5.3.4.6-.1 1.3-1.1 2.1-2.2 2.1-1.5 0-4.2-1.1-6.3-3.1C7 11.8 6.5 10 6.5 8.9c0-.9.5-1.7 1.1-2 .2 0 .4-.1.6 0Z"/>',
        'instagram' => '<rect x="3" y="3" width="18" height="18" rx="5" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="4.1" fill="none" stroke="currentColor" stroke-width="1.7"/><circle cx="17.5" cy="6.6" r="1.1"/>',
    ];
    if (!isset($icons[$name])) return '';
    return '<svg class="contact-icon" viewBox="0 0 24 24" width="24" height="24" fill="currentColor" aria-hidden="true" focusable="false">' . $icons[$name] . '</svg>';
}

function portfolio_tech_icon(string $name): string {
    $name = mb_strtolower($name, 'UTF-8');
    if (strpos($name, 'git') !== false) return portfolio_icon('github');
    $shape = '<path d="m8 6-6 6 6 6m8-12 6 6-6 6m-3-16-2 20"/>';
    if (strpos($name, 'react') !== false) {
        $shape = '<ellipse cx="12" cy="12" rx="11" ry="4.3"/><ellipse cx="12" cy="12" rx="11" ry="4.3" transform="rotate(60 12 12)"/><ellipse cx="12" cy="12" rx="11" ry="4.3" transform="rotate(120 12 12)"/><circle cx="12" cy="12" r="1.7" fill="currentColor" stroke="none"/>';
    } elseif (strpos($name, 'html') !== false || strpos($name, 'css') !== false && strpos($name, 'tailwind') === false) {
        $shape = '<path d="m3 2 1.7 18L12 22l7.3-2L21 2Z"/><path d="M16.5 6.5h-9L8 11h8l-.5 5-3.5 1-3.5-1-.2-2"/>';
    } elseif (strpos($name, 'tailwind') !== false) {
        $shape = '<path d="M1 10c2-6 6-6 10-3 3 3 6 3 9-1-2 6-6 6-10 3-3-3-6-3-9 1Zm3 8c2-6 6-6 10-3 3 3 6 3 9-1-2 6-6 6-10 3-3-3-6-3-9 1Z" fill="currentColor" stroke="none"/>';
    } elseif (strpos($name, 'sql') !== false) {
        $shape = '<ellipse cx="12" cy="5" rx="9" ry="3"/><path d="M3 5v14c0 4 18 4 18 0V5M3 12c0 4 18 4 18 0"/>';
    } elseif (strpos($name, 'node') !== false) {
        $shape = '<path d="m12 1.8 9 5.1v10.2l-9 5.1-9-5.1V6.9Z"/><path d="M9 8v7c0 2-3 2-3 0m11-6c-4-3-7 2-3 3 5 1 3 6-1 3"/>';
    } elseif (strpos($name, 'php') !== false) {
        $shape = '<ellipse cx="12" cy="12" rx="11" ry="7"/><path d="m5 10-1 7m.8-3h1.8c3 0 3.5-4 1-4H5m5 4 1.5-7m-.7 4c3-2 3.5-1 3 1l-.5 2m3-4-1 7m.8-3h1.8c3 0 3.5-4 1-4h-2.6"/>';
    } elseif (strpos($name, 'flutter') !== false || strpos($name, 'dart') !== false) {
        $shape = '<path d="m14 2-11 11 4 4L22 2Zm1 10-6 6 4 4h8l-8-8m0 8 4-4"/>';
    } elseif (strpos($name, 'unity') !== false) {
        $shape = '<path d="m12 2 9 5v10l-9 5-9-5V7Zm0 0v6m9-1-9 5-9-5m9 5v10m-9-5 5-3m13 3-5-3"/>';
    }
    return '<svg class="technology-icon" viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $shape . '</svg>';
}
