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

    public function updateById($id,$name,$city)
    {
        $shop= Shop::find($id);
        $shop->name=$name;
        $shop->city=$city;
        $shop->save();

        return $shop;
    }

    public function updateByName($name,$newCity)
    {
        $shop= Shop::where("name",$name);
        $shop->city=$newCity;
        $shop->save();
    }

    public function insertUpdate()
    {
        Shop::upsert(
            [
                ["name"=>"branch2","city"=>"Mandalay"],
                ["name"=>"branch3","city"=>"Yangon"]
            ],
            ["name"],
            ["city"]

        );

        return Shop::all();
    }

    
}
