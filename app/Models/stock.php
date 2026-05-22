<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stock extends Model
{
      use HasFactory;
    protected $table=stocks;
    protected $fillable =['product_name','quantity','price'];

}
