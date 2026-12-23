<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HomepageServiceCategoryItem extends Model
{
    protected $fillable = [
        'homepage_service_category_id',
        'service_type',
        'service_id',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'homepage_service_category_id' => 'integer',
            'service_id' => 'integer',
            'sort_order' => 'integer',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(HomepageServiceCategory::class, 'homepage_service_category_id');
    }

    /**
     * Resolve the selected service from its original service table.
     */
    public function resolveService(): ?object
    {
        $models = [
            'ecitizen' => ECitizen::class,
            'government' => Government::class,
            'education' => Education::class,
            'tsc' => TSC::class,
        ];

        $model = $models[$this->service_type] ?? null;

        if (!$model) {
            return null;
        }

        return $model::find($this->service_id);
    }
}
