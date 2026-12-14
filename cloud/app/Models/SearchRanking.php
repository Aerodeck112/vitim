<?php

declare(strict_types=1);

namespace App\Models;

use App\Tenancy\BelongsToOrganization;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Clasamentul unui site în Google pe o fereastră de 7 zile (din Google Search Console): un rând pe căutare,
 * plus un rând cu `query` gol pentru totalul site-ului. `position` este poziția medie; mai mic înseamnă mai sus.
 */
#[Fillable(['site_id', 'day', 'query', 'clicks', 'impressions', 'position'])]
class SearchRanking extends Model
{
    use BelongsToOrganization;

    protected function casts(): array
    {
        return ['day' => 'date', 'clicks' => 'integer', 'impressions' => 'integer', 'position' => 'float'];
    }

    /** @param  Builder<self>  $query */
    public function scopeTotals(Builder $query): void
    {
        $query->where('query', '');
    }

    /** @param  Builder<self>  $query */
    public function scopeQueries(Builder $query): void
    {
        $query->where('query', '!=', '');
    }
}
