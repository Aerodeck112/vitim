<?php
declare(strict_types=1);

/**
 * Paginile „Creare site web în {oraș}” (/creare-site-web/{slug}). Fiecare oraș are doar date reale:
 * `onsite` = ne putem întâlni la sediul clientului (județele în care VITIM intervine la sediu);
 * `projects` = proiecte VITIM pentru firme din zonă (slug-uri din seed_projects.php); gol = se arată exemple generale.
 * Fără cifre, clienți sau birouri inventate. VITIM are sediul doar în Târgu Mureș.
 */
$mures = ['fumuri-platforma-de-comenzi-si-rezervari', 'sevalia-site-clinica-recuperare', 'dental-arena-site-si-crm', 'elgarom-site-in-patru-limbi-si-cereri-de-oferta', 'benuti-company-site-si-crm-transport', 'optoplus-magazin-cu-configurator-de-ochelari'];

return [
    ['slug' => 'targu-mures', 'name' => 'Târgu Mureș', 'in' => 'în Târgu Mureș', 'county' => 'Mureș', 'onsite' => true, 'hq' => true, 'projects' => $mures],
    ['slug' => 'reghin', 'name' => 'Reghin', 'in' => 'în Reghin', 'county' => 'Mureș', 'onsite' => true, 'hq' => false, 'projects' => $mures],
    ['slug' => 'sighisoara', 'name' => 'Sighișoara', 'in' => 'în Sighișoara', 'county' => 'Mureș', 'onsite' => true, 'hq' => false, 'projects' => $mures],
    ['slug' => 'bistrita', 'name' => 'Bistrița', 'in' => 'în Bistrița', 'county' => 'Bistrița-Năsăud', 'onsite' => true, 'hq' => false, 'projects' => []],
    ['slug' => 'alba-iulia', 'name' => 'Alba Iulia', 'in' => 'în Alba Iulia', 'county' => 'Alba', 'onsite' => true, 'hq' => false, 'projects' => []],
    ['slug' => 'cluj-napoca', 'name' => 'Cluj-Napoca', 'in' => 'în Cluj-Napoca', 'county' => 'Cluj', 'onsite' => false, 'hq' => false, 'projects' => ['another-world-cluj-site-si-rezervari']],
    ['slug' => 'brasov', 'name' => 'Brașov', 'in' => 'în Brașov', 'county' => 'Brașov', 'onsite' => false, 'hq' => false, 'projects' => []],
    ['slug' => 'sibiu', 'name' => 'Sibiu', 'in' => 'în Sibiu', 'county' => 'Sibiu', 'onsite' => false, 'hq' => false, 'projects' => []],
    ['slug' => 'bucuresti', 'name' => 'București', 'in' => 'în București', 'county' => 'București', 'onsite' => false, 'hq' => false, 'projects' => []],
    ['slug' => 'timisoara', 'name' => 'Timișoara', 'in' => 'în Timișoara', 'county' => 'Timiș', 'onsite' => false, 'hq' => false, 'projects' => []],
];
