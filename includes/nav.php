<?php
/** Renders the menu with the same markup Weebly publishes, so the theme CSS applies unchanged. */

function attrs_for_link(array $item): string
{
    $out = '';
    if (!empty($item['url'])) {
        $out .= ' href="' . e($item['url']) . '"';
    }
    if (!empty($item['target'])) {
        $out .= ' target="' . e($item['target']) . '"';
        if ($item['target'] === '_blank') {
            $out .= ' rel="noopener"';
        }
    }
    return $out;
}

function render_submenu(array $children): string
{
    $html = '<div class="wsite-menu-wrap" style="display:none"><ul class="wsite-menu">';
    foreach ($children as $child) {
        $hasKids = !empty($child['children']);
        $html .= '<li id="' . e($child['id']) . '" class="wsite-menu-subitem-wrap ">';
        $html .= '<a' . attrs_for_link($child) . ' class="wsite-menu-subitem">';
        $html .= '<span class="wsite-menu-title">' . e($child['title']) . '</span>';
        if ($hasKids) {
            $html .= '<span class="wsite-menu-arrow">&gt;</span>';
        }
        $html .= '</a>';
        if ($hasKids) {
            $html .= render_submenu($child['children']);
        }
        $html .= '</li>';
    }
    return $html . '</ul></div>';
}

function render_menu(): string
{
    $html = '<ul class="wsite-menu-default">';
    foreach (nav_items() as $item) {
        // The whitespace inside <a> and between <li>s is deliberate: the theme's
        // inline-block menu spacing depends on it, as in the Weebly markup.
        $html .= "\n\t<li id=\"" . e($item['id']) . '" class="wsite-menu-item-wrap">';
        $html .= "\n\t\t<a" . attrs_for_link($item) . " class=\"wsite-menu-item\">\n\t\t\t" . e($item['title']) . "\n\t\t</a>\n\t\t";
        if (!empty($item['children'])) {
            $html .= render_submenu($item['children']);
        }
        $html .= "\n\t</li>";
    }
    return $html . "\n</ul>";
}
