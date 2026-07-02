<?php

namespace App\Http\Controllers;

use App\Models\Author;

use Illuminate\Http\Request;

class AuthorController extends Controller
{

    public function index()
    {
        $authors = Author::all();
        return view('author')->with('authors', $authors);
    }
    public function insert($name)
    {
        $author = new Author();
        $author->author_name = $name;
        $author->save();
        $insertedId = $author->id;

        return "Inserted author with ID: " . $insertedId;
    }
}
