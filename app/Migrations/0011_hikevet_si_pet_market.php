<?php
declare(strict_types=1);

use App\Core\Cache;
use App\Core\ProjectSync;

/** v1.12: studiul HiKeVet adus la zi (platforma nouă, hikevet.ro) și proiectul nou Pet Market, cu capturile site-urilor. */
return function (): void {
    ProjectSync::run();
    Cache::clear();
};
