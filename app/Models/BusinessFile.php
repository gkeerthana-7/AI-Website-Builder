<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BusinessFile extends Model
{
    protected $fillable = [
        'business_id',
        'file_name',
        'file_path',
        'file_type',
    ];
}
