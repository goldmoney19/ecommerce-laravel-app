<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

     protected $fillable = [
        'title',
        'category',
         'short_description',
        'description',
        'price',
        'image_path'
    ];




}
