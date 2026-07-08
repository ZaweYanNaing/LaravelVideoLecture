<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Manager;

class ManagerController extends Controller
{
    public function index()
    {
        $managers = Manager::all();
        return $managers;
    }   

    public function insert($name, $email, $phone, $shop_id)
    {
        $manager = new Manager();
        $manager->name = $name;
        $manager->email = $email;
        $manager->phone = $phone;
        $manager->shop_id = $shop_id;
        $manager->save();
        $insertedId = $manager->id;

        return "Inserted manager with ID: " . $insertedId;
    }
}
