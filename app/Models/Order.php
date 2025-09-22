<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
   
     protected $fillable = [
        'user_id',
        'ref',
         'grand_total',
        'method',
        'status'
      
        
        
    ];
}
