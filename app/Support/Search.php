<?php

namespace App\Support;

use Illuminate\Contracts\Database\Query\Builder;

/** Case-insensitive "contains" search that behaves the same on SQLite, MySQL and PostgreSQL. */
class Search
{
    public static function any($query, array $columns, string $term)
    {
        $needle = '%'.mb_strtolower(trim($term)).'%';

        return $query->where(function ($w) use ($columns, $needle) {
            foreach ($columns as $col) {
                $w->orWhereRaw('LOWER('.$w->getGrammar()->wrap($col).') LIKE ?', [$needle]);
            }
        });
    }
}
