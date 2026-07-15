<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Read-only mapping onto FloraNepal's existing `nurseries` table.
 * This app has no migration for this table and must never write to it.
 */
class Nursery extends Model
{
    protected $table = 'nurseries';

    protected $guarded = ['*'];

    public function plants(): HasMany
    {
        return $this->hasMany(Plant::class);
    }
}
