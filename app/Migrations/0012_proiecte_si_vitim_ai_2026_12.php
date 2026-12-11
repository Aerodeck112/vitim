<?php
declare(strict_types=1);

use App\Core\Cache;
use App\Core\DB;
use App\Core\ProjectSync;

/**
 * v1.13: proiecte noi (FUMURI, Benuti Company, ELGAROM, ARGENTO GROUP) și studii de caz aduse la zi.
 * Optoplus are adresă nouă (platformă proprie, nu WooCommerce); adresa veche trimite spre cea nouă.
 */
return function (): void {
    ProjectSync::run();
    $old = 'optoplus-woocommerce-module-personalizate';
    $new = 'optoplus-magazin-cu-configurator-de-ochelari';
    DB::delete('projects', 'slug = ?', [$old]);
    $from = '/proiecte/' . $old;
    if (!DB::val('SELECT id FROM redirects WHERE from_path = ?', [$from])) {
        DB::insert('redirects', ['from_path' => $from, 'to_path' => '/proiecte/' . $new, 'code' => 301, 'hits' => 0, 'created_at' => DB::now()]);
    }
    Cache::clear();
};
