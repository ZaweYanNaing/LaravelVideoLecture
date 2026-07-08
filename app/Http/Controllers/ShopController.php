<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Shop;

class ShopController extends Controller
{
    public function index()
    {
        $shops = Shop::all();
        return $shops;
    } 
    
    public function insert($name, $city)
    {
        $shop = new Shop();
        $shop->name = $name;
        $shop->city = $city;
        $shop->save();
        $insertedId = $shop->id;

        return "Inserted shop with ID: " . $insertedId;
    }

    
}
