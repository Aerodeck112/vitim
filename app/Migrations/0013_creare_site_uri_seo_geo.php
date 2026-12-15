<?php
declare(strict_types=1);

use App\Core\Cache;
use App\Core\DB;
use App\Core\Settings;

/**
 * v1.14: serviciul „Creare site-uri web” rescris (WordPress și cod propriu), trei servicii noi și trei articole.
 * Textul vechi al serviciului se salvează în setarea `backup_site_uri_web_v113` (se poate recupera din baza de date).
 */
return function (): void {
    $now = DB::now();
    $new = ['site-uri-web', 'creare-site-wordpress', 'site-uri-custom-cod-propriu', 'creare-magazin-online'];
    $base = (int)(DB::val("SELECT sort FROM services WHERE slug = 'site-uri-web'") ?: 130);
    foreach (require APP_PATH . '/Data/seed_services.php' as $s) {
        $pos = array_search($s['slug'], $new, true);
        if ($pos === false) {
            continue;
        }
        $row = [
            'category' => $s['category'], 'title' => $s['title'], 'h1' => $s['h1'] ?? null, 'tagline' => $s['tagline'] ?? null, 'icon' => $s['icon'] ?? null,
            'excerpt' => $s['excerpt'], 'body' => trim($s['body']), 'features' => json_encode($s['features'] ?? [], JSON_UNESCAPED_UNICODE),
            'process' => json_encode($s['process'] ?? [], JSON_UNESCAPED_UNICODE), 'faq' => json_encode($s['faq'] ?? [], JSON_UNESCAPED_UNICODE),
            'keywords' => $s['keywords'] ?? '', 'onsite' => (int)($s['onsite'] ?? 0), 'featured' => (int)($s['featured'] ?? 0),
            'meta_title' => $s['meta_title'] ?? null, 'meta_description' => $s['meta_description'] ?? '', 'updated_at' => $now,
        ];
        $old = DB::row('SELECT * FROM services WHERE slug = ?', [$s['slug']]);
        if ($old) {
            if ($s['slug'] !== 'site-uri-web') {
                continue; // un serviciu cu aceeași adresă, creat deja din panou, rămâne neschimbat
            }
            if ((string)Settings::get('backup_site_uri_web_v113', '') === '') {
                Settings::set('backup_site_uri_web_v113', json_encode(array_intersect_key($old, $row), JSON_UNESCAPED_UNICODE));
            }
            DB::update('services', $row, 'id = :id', ['id' => $old['id']]);
        } else {
            DB::insert('services', $row + ['slug' => $s['slug'], 'sort' => $base + (int)$pos, 'published' => 1, 'noindex' => 0, 'created_at' => $now]);
        }
    }

    $author = DB::val('SELECT id FROM users ORDER BY id LIMIT 1');
    foreach (require APP_PATH . '/Data/seed_posts.php' as $p) {
        if (!in_array($p['slug'], ['wordpress-sau-site-pe-cod-propriu', 'cum-alegi-firma-care-iti-face-site-ul', 'geo-cum-ajunge-firma-ta-in-raspunsurile-asistentilor-ai'], true)
            || DB::val('SELECT id FROM posts WHERE slug = ?', [$p['slug']])) {
            continue;
        }
        DB::insert('posts', [
            'slug' => $p['slug'], 'title' => $p['title'], 'excerpt' => $p['excerpt'], 'body' => trim($p['body']),
            'category' => $p['category'], 'tags' => $p['tags'], 'author_id' => $author ?: null, 'status' => 'published',
            'published_at' => $p['published_at'], 'faq' => json_encode($p['faq'], JSON_UNESCAPED_UNICODE),
            'meta_description' => '', 'noindex' => 0, 'created_at' => $now, 'updated_at' => $p['published_at'],
        ]);
    }
    Cache::clear();
};
