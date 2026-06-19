<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quotation extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'order_reference',
        'customer_name',
        'company',
        'email',
        'phone',
        'message',
        'request_category',
        'preferred_contact_method',
        'attachment_path',
        'fulfillment_method',
        'delivery_address',
        'payment_method',
        'payment_status',
        'payment_provider',
        'payment_reference',
        'payment_phone',
        'proof_of_payment',
        'payment_payload',
        'status',
        'total',
        'source',
    ];

    protected $casts = [
        'total' => 'decimal:2',
        'payment_payload' => 'array',
    ];

    public function items(): HasMany
    {
        return $this->hasMany(QuotationItem::class);
    }
}
