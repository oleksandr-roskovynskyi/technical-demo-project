<?php

declare(strict_types=1);

namespace Modules\Catalog\Infrastructure\Persistence\Models;


use Illuminate\Database\Eloquent\Model;

class CatalogCurrencyUsage extends Model
{
    public const TABLE = 'catalog_currency_usages';

    protected $table = self::TABLE;

    public $timestamps = false;

    protected $fillable = [
        'currency',
        'requested_at',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
    ];
}
