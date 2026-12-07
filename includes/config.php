<?php
/**
 * Site settings and navigation for the zooporo.com landing page.
 *
 * Every page other than Home still lives on the existing Weebly site, so
 * internal links resolve against WEEBLY_BASE.
 */

const SITE_NAME   = 'ZOOPORO';
const SITE_URL    = 'https://zooporo.com';
const WEEBLY_BASE = 'https://zooporo.weebly.com';
const ASSET_VER   = '1';

/** Link to a page on the existing Weebly site, e.g. weebly('archive.html'). */
function weebly(string $path): string
{
    return WEEBLY_BASE . '/' . ltrim($path, '/');
}

/** Escape for HTML output. */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/** Encode every character as an HTML entity (keeps the address away from simple scrapers). */
function obfuscate(string $value): string
{
    $out = '';
    foreach (mb_str_split($value) as $char) {
        $out .= '&#' . mb_ord($char) . ';';
    }
    return $out;
}

/** Versioned asset URL. */
function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/') . '?v=' . ASSET_VER;
}

const CONTACT_EMAIL = 'zooporo.world@gmail.com';

/**
 * Main navigation, mirroring the Weebly menu (ids kept so the theme styles match).
 * Keys: id, title, url (null = not clickable), target, children, sub_id.
 */
function nav_items(): array
{
    $years = [];
    $yearIds = [
        2015 => '875565952687839076', 2016 => '200737811826751436', 2017 => '860260825399144120',
        2018 => '503147813437158869', 2019 => '682347749495197852', 2020 => '500435841306915554',
        2021 => '711804597788230365', 2022 => '572705180309416747', 2023 => '805832729859172345',
        2024 => '270500620268984019', 2025 => '172552257816967952', 2026 => '746473740763320631',
    ];
    foreach ($yearIds as $year => $id) {
        $years[] = ['id' => 'wsite-nav-' . $id, 'title' => (string) $year, 'url' => weebly($year . '.html')];
    }

    return [
        ['id' => 'active', 'title' => 'Home', 'url' => '/'],
        ['id' => 'pg562954499423590232', 'title' => 'Portfolio', 'url' => null, 'children' => [
            ['id' => 'wsite-nav-937527821304114561', 'title' => 'Art', 'url' => weebly('art.html'), 'children' => [
                ['id' => 'wsite-nav-921450032294035620', 'title' => 'Music', 'url' => 'https://rainbowsmoothie.bandcamp.com'],
            ]],
        ]],
        ['id' => 'pg988419582143336514', 'title' => 'Commissions', 'url' => 'https://artistree.io/zooporo', 'target' => '_blank'],
        ['id' => 'pg965975889802875498', 'title' => 'Shop', 'url' => 'http://zooporo.etsy.com', 'target' => '_blank'],
        ['id' => 'pg369321582221545904', 'title' => 'Archive', 'url' => weebly('archive.html'), 'children' => $years],
        ['id' => 'pg156324304620716324', 'title' => 'Terms', 'url' => weebly('terms.html')],
        ['id' => 'pg342254178878926774', 'title' => 'About', 'url' => weebly('about.html'), 'children' => [
            ['id' => 'wsite-nav-202516299578567450', 'title' => 'faq', 'url' => weebly('faq.html')],
            ['id' => 'wsite-nav-542630138180414672', 'title' => 'Contact', 'url' => weebly('contact.html')],
            ['id' => 'wsite-nav-682045691417861266', 'title' => 'Links', 'url' => weebly('links.html')],
        ]],
    ];
}

/** Social icons row. */
function social_links(): array
{
    return [
        ['class' => 'instagram', 'label' => 'Instagram', 'url' => 'https://instagram.com/zooporo'],
        ['class' => 'twitter',   'label' => 'Twitter',   'url' => 'https://twitter.com/zooporoart'],
        ['class' => 'tumblr',    'label' => 'Tumblr',    'url' => 'https://zooporo.tumblr.com'],
        ['class' => 'youtube',   'label' => 'Youtube',   'url' => 'https://www.youtube.com/channel/UCKclWXSEGhzo5gSZZJrKeGw?view_as=subscriber'],
        ['class' => 'mail',      'label' => 'Mail',      'url' => 'mailto:' . CONTACT_EMAIL],
    ];
}
