<?php

declare(strict_types=1);

namespace App\Seo;

use RuntimeException;

/** Citirea clasamentului din Google Search Console nu a reușit; mesajul este pe înțelesul omului. */
final class RankError extends RuntimeException {}
