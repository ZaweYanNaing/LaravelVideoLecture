<?php

namespace App\Http\Controllers\Products;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PlantController extends Controller
{
    public function index()
    {
        return view('Product/plant');
    }

    public function getPlantsByType(String $type)
    {
        return "Show all $type Plants";
    }
}
