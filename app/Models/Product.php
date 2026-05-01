<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'country_id',
        'name',
        'category',
        'price',
        'description',
        'cultural_story',
        'image'
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
