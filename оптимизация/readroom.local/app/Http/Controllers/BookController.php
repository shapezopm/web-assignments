<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use App\Mail\BookCreated;
use Illuminate\Http\Request;
use App\Models\Book;
use App\Models\Author;


class BookController extends Controller
{
    public function index() {
        $books = Book::paginate(2);
        return view('books.index', compact('books'));
    }
    
    public function create() {
        $authors = Author::all();
        return view('books.create', compact('authors'));

    }

    public function store(Request $request) {
        $validated = $request->validate( [
        'name' => 'required|max:100|string',
        'description' => 'required|max:255|string',
        'price' => 'required|integer',
        'author_id' => 'required|exists:authors,id',
        'avatar' => 'required|file|mimes:jpg,jpeg,bmp,png'
        ]);

        if ($request->hasFile('avatar')) {
            $file = $request->file('avatar');
            $name = $request->file('avatar')->getClientOriginalName();
            $file->move(public_path('uploads'), $name);
            $validated['avatar'] = $name;
    
            }
       $book = Book::create($validated);
        Mail::to(config('mail.from.address'))->send(new BookCreated($book));
        return redirect()->route('books.index')->with ('успешно', 'Книга добавлена');
    }


    public function n1() {
    $books = Book::with('author')->get();
    return view('books.index', compact('books'));
    }
}