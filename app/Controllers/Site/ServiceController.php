<?php
declare(strict_types=1);

namespace App\Controllers\Site;

use App\Core\DB;
use App\Core\Sanitizer;
use App\Core\Seo;
use App\Core\Settings;
use App\Core\Site;

final class ServiceController extends SiteController
{
    public function index(): string
    {
        $seo = $this->seo(
            'Servicii IT, securitate, marketing și AI pentru firme',
            'Mentenanță IT, suport remote, reparații, recuperări de date, securitate cibernetică, SEO, Google & Meta Ads, Google Workspace, agenți AI și automatizări. Mureș, Bistrița-Năsăud, Alba și remote în toată țara.',
            [['Servicii', '/servicii']]
        );
        $seo->pageType = 'CollectionPage';
        $items = [];
        $pos = 1;
        foreach (Site::services() as $s) {
            $items[] = ['@type' => 'ListItem', 'position' => $pos++, 'url' => abs_url('/servicii/' . $s['slug']), 'name' => $s['title']];
        }
        $seo->schema[] = ['@type' => 'ItemList', 'name' => 'Servicii VITIM', 'itemListElement' => $items];
        return $this->view('services', ['groups' => Site::servicesByCategory()], $seo);
    }

    public function show(string $slug): string
    {
        $s = DB::row('SELECT * FROM services WHERE slug = ? AND published = 1', [$slug]);
        if (!$s) {
            return $this->notFound();
        }
        $cats = Site::categories();
        $cat = $cats[$s['category']] ?? ['name' => 'Servicii', 'short' => 'Servicii'];
        $url = abs_url('/servicii/' . $s['slug']);
        $seo = $this->seo($s['title'], $s['excerpt'], [['Servicii', '/servicii'], [$s['title'], '/servicii/' . $s['slug']]]);
        $seo->image = abs_url('/og/serviciu/' . $s['slug'] . '.png');
        $this->applyMeta($seo, $s);

        $faq = json_list($s['faq']);
        $areas = [];
        foreach (Site::counties() as $c) {
            $areas[] = ['@type' => 'AdministrativeArea', 'name' => 'Județul ' . $c['name']];
        }
        if (!$s['onsite']) {
            $areas[] = ['@type' => 'Country', 'name' => 'România'];
        }
        $service = [
            '@type' => 'Service',
            '@id' => $url . '#serviciu',
            'name' => $s['title'],
            'serviceType' => $s['title'],
            'description' => $s['excerpt'],
            'url' => $url,
            'provider' => ['@id' => Seo::orgId()],
            'areaServed' => $areas,
            'category' => $cat['name'],
            'availableChannel' => ['@type' => 'ServiceChannel', 'servicePhone' => (string)Settings::get('phone'), 'serviceUrl' => abs_url('/contact')],
        ];
        $features = json_list($s['features']);
        if ($features) {
            $service['hasOfferCatalog'] = [
                '@type' => 'OfferCatalog',
                'name' => $s['title'],
                'itemListElement' => array_map(fn($f) => ['@type' => 'Offer', 'itemOffered' => ['@type' => 'Service', 'name' => $f['title'] ?? '']], $features),
            ];
        }
        if (!empty($s['price_from']) && preg_match('/(\d[\d.]*)/', (string)$s['price_from'], $pm)) {
            $service['offers'] = ['@type' => 'Offer', 'priceCurrency' => 'RON', 'price' => str_replace('.', '', $pm[1]), 'priceSpecification' => ['@type' => 'PriceSpecification', 'priceCurrency' => 'RON', 'minPrice' => str_replace('.', '', $pm[1])]];
        }
        $seo->schema[] = $service;
        if ($f = Seo::faqSchema($faq, $url)) {
            $seo->schema[] = $f;
        }

        [$body, $toc] = Sanitizer::withToc((string)$s['body']);
        $related = DB::all('SELECT slug, title, icon, excerpt, image FROM services WHERE published = 1 AND category = ? AND id <> ? ORDER BY sort LIMIT 3', [$s['category'], $s['id']]);
        if (count($related) < 3) {
            $more = DB::all('SELECT slug, title, icon, excerpt, image FROM services WHERE published = 1 AND category <> ? AND id <> ? ORDER BY featured DESC, sort LIMIT ' . (3 - count($related)), [$s['category'], $s['id']]);
            $related = array_merge($related, $more);
        }
        $testimonials = DB::all('SELECT * FROM testimonials WHERE published = 1 AND (service_id = ? OR service_id IS NULL) ORDER BY service_id DESC, sort LIMIT 3', [$s['id']]);
        $projects = DB::all('SELECT slug, title, summary, client FROM projects WHERE published = 1 AND service_id = ? ORDER BY sort LIMIT 3', [$s['id']]);

        return $this->view('service', [
            's' => $s,
            'cat' => $cat,
            'body' => $body,
            'toc' => $toc,
            'features' => $features,
            'process' => json_list($s['process']) ?: Settings::json('home_process'),
            'faq' => $faq,
            'related' => $related,
            'testimonials' => $testimonials,
            'projects' => $projects,
        ], $seo);
    }

    /** „Creare site web în {oraș}”: pagină locală a serviciului de creare site-uri, doar cu date reale despre zonă. */
    public function webCity(string $slug): string
    {
        $cities = require APP_PATH . '/Data/web_cities.php';
        $city = null;
        foreach ($cities as $c) {
            if ($c['slug'] === $slug) {
                $city = $c;
            }
        }
        if (!$city || !DB::val("SELECT id FROM services WHERE slug = 'site-uri-web' AND published = 1")) {
            return $this->notFound();
        }
        $n = $city['name'];
        $path = '/creare-site-web/' . $city['slug'];
        $url = abs_url($path);
        $meet = $city['hq']
            ? 'Sediul VITIM este în Târgu Mureș, deci ne putem vedea oricând față în față.'
            : ($city['onsite']
                ? 'Județul ' . $city['county'] . ' este în zona în care VITIM lucrează și la sediul clientului, deci ne putem întâlni față în față.'
                : 'Lucrăm la distanță: discuții video, adresă de test pentru site și instruire online. Sediul VITIM este în Târgu Mureș.');
        $seo = $this->seo(
            'Creare site web ' . $n . ' | WordPress și cod propriu',
            'Creare site web ' . $city['in'] . ': site de prezentare, magazin online sau platformă pe cod propriu, cu SEO tehnic din start și mentenanță. ' . ($city['onsite'] ? 'Ne întâlnim și la sediul tău.' : 'Lucrăm online, cu firme din toată țara.'),
            [['Servicii', '/servicii'], ['Creare site-uri web', '/servicii/site-uri-web'], [$n, $path]]
        );
        $seo->rawTitle = true;
        $faq = [
            ['q' => 'Faceți site-uri pentru firme din ' . $n . '?', 'a' => 'Da. ' . $meet . ' Tot ce ține de site (analiză, design, programare, lansare, instruire) se poate face fără drumuri din partea ta.'],
            ['q' => 'Aveți birou ' . $city['in'] . '?', 'a' => $city['hq'] ? 'Da, sediul VITIM este în Târgu Mureș.' : 'Nu. VITIM are sediul în Târgu Mureș. ' . ($city['onsite'] ? 'Venim însă la sediul tău din județul ' . $city['county'] . ' când e nevoie.' : 'Cu firmele din ' . $n . ' lucrăm la distanță.')],
            ['q' => 'WordPress sau site pe cod propriu?', 'a' => 'Depinde de ce trebuie să facă site-ul. Pentru un site de prezentare sau un magazin obișnuit recomandăm WordPress. Pentru programări, abonamente, configuratoare sau portal pentru clienți recomandăm cod propriu. Le facem pe amândouă.'],
            ['q' => 'Cât costă un site?', 'a' => 'Primești o ofertă fixă, în scris, după o discuție scurtă despre pagini, funcții și conținut. Consultanța inițială și oferta sunt gratuite.'],
            ['q' => 'Site-ul va apărea în Google la căutările din ' . $n . '?', 'a' => 'Îl construim cu SEO tehnic din start și cu datele firmei completate corect pentru căutările locale. Poziția în Google nu poate fi garantată de nimeni; se poate însă pregăti corect și urmări în timp.'],
        ];
        $seo->schema[] = [
            '@type' => 'Service', '@id' => $url . '#serviciu', 'name' => 'Creare site web ' . $n, 'serviceType' => 'Creare site-uri web',
            'description' => 'Creare site-uri web în WordPress și pe cod propriu pentru firme din ' . $n . '.', 'url' => $url,
            'provider' => ['@id' => Seo::orgId()], 'areaServed' => ['@type' => 'City', 'name' => $n],
        ];
        if ($f = Seo::faqSchema($faq, $url)) {
            $seo->schema[] = $f;
        }
        $projects = [];
        $local = (bool)$city['projects'];
        $slugs = $city['projects'] ?: ['hikevet-platforma-abonamente-clinica-veterinara', 'dental-arena-site-si-crm', 'optoplus-magazin-cu-configurator-de-ochelari'];
        foreach (array_slice($slugs, 0, 6) as $ps) {
            if ($p = DB::row('SELECT slug, title, summary, client, tag, cover, cover_mobile, site FROM projects WHERE slug = ? AND published = 1', [$ps])) {
                $projects[] = $p;
            }
        }
        return $this->view('web_city', ['city' => $city, 'meet' => $meet, 'faq' => $faq, 'projects' => $projects, 'local' => $local, 'cities' => $cities], $seo);
    }
}
