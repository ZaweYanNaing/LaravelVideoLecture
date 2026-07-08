<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function insert($category_name)
    {
        $category = new Category();
        $category->category_name = $category_name;
        $category->save();
        $insertedId = $category->id;

        return "Inserted category with ID: " . $insertedId;
    }   
}
