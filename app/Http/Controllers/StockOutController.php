<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\stock;

class StockOutController extends Controller
{
    public function store(Request $request){
        $stock=stock::find($request->stock_id);
        if($stock){
            $stock->quantity-= $request->quanity;
            $stock->save();
        }
         return response()->json(["message"=>"stock decreases"]);
    }
}