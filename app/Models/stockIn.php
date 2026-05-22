<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class stockIn extends Model
{
        public function store(Request $request){
    $stock=stock::find($request->stock_id);
    if($stock){
        $stock->quantity-=$request->quantity;
        $stock->save();
    }
    return response()->json([
        "message"=>"stock decreased"
    ]);
   }
}
