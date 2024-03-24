<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BusinessInformation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'vat',
        'company_name',
        'contact_name',
        'company_number',
        'street',
        'city',
        'country',
        'postal_code',
        'region'
    ];
}
