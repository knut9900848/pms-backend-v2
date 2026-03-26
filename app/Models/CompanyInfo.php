<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyInfo extends Model
{
    protected $table = 'company_info';

    protected $fillable = [
        'name',
        'name_en',
        'representative_name',
        'phone',
        'email',
        'fax',
        'address',
        'address_en',
        'website',
        'logo',
    ];
}
