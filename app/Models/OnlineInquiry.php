<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OnlineInquiry extends Model
{
    protected $fillable = [
        'product_id',
        'full_name',
        'phone_number',
        'email',
        'category',
        'item_service',
        'quantity',
        'delivery_method',
        'required_date',
        'order_details',
    ];

    protected function casts(): array
    {
        return [
            'product_id' => 'integer',
            'quantity' => 'integer',
            'required_date' => 'date',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
