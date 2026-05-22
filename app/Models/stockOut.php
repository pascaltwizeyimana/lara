<?php

namespace App\Models;

use GuzzleHttp\Psr7\Request;
use Illuminate\Database\Eloquent\Model;

class stockOut extends Model
{
   public function store(Request $request){
    $stock=stock::find($request->stock_id);
    if($stock){
        $stock->quantity-=$request->quantity;
        $stock->save();
    }
    return response()->json([
        "message"=>"stock updated"
    ]);
   }
}
