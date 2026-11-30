<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Business extends Model
{
    protected $fillable = [
        'business_name',
        'city',
        'description',
        'website_url',
        'social_links',
        'google_business_url',
        'generated_html',
    ];
}