<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'plan',
        'starts_at',
        'subscription_expiry_date',
        'auto_renew',
        'subscription_id',
        'amount',
        'last4',
        'expiry_date',
        'customer_id',
        'business_id',
        'address_id',
        // 'transaction_id',
    ];
}