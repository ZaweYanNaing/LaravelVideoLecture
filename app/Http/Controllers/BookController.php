<?php

namespace App\Http\Controllers;
use App\Models\Book;

use Illuminate\Http\Request;

class BookController extends Controller
{
    public function insert($title, $price, $image, $release_date, $author_id)
    {
        $book = new Book();
        $book->book_title = $title;
        $book->price = $price;
        $book->image = $image;
        $book->release_date = $release_date;
        $book->author_id = $author_id;
        $book->save();
        $insertedId = $book->id;

        return "Inserted book with ID: " . $insertedId;
    }

    public function index()
    {
        $books = Book::all();
        return view('book')->with('books', $books);
    }

    public function setCategory($bookId, $categoryId)
    {
        $book = Book::find($bookId);
        if (!$book) {
            return "Book not found.";
        }

        $book->categories()->attach([$categoryId]);

        return "Category assigned to book successfully.";
    }
}
