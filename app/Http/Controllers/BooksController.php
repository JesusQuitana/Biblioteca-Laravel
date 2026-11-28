<?php

namespace App\Http\Controllers;
use App\Models\Categories as C;
use Illuminate\Http\Request;
use App\Models\Books as B;
use App\Http\Requests\BooksRequest;
use App\Models\Books;

class BooksController extends Controller
{
    public function index() {
        $books = B::with('category:id,name')
                ->get([
                    'id',
                    'author',
                    'title',
                    'description',
                    'published_year',
                    'category_id'
                ]);
        $categories = C::all('id', 'name');
        return view('layouts.books.books_index', compact('books', 'categories'));
    }

    public function create() {
        $categories = C::all('id', 'name');
        return view('layouts.books.books_create', compact('categories'));
    }

    public function store(BooksRequest $request) {
        $validated = $request->validated();

        B::create($validated);

        return redirect()->route('books.index');
    }

    public function edit(Books $book) {
        $categories = C::all('id', 'name');
        return view('layouts.books.books_edit', compact('categories', 'book'));
    }

    public function update(BooksRequest $request, Books $book) {
        $validated = $request->validated();

        $book->update($validated);

        return redirect()->route('books.index');
    }

    public function destroy(Books $book) {
        $bookToDelete = B::find($book->id);
        if($bookToDelete != null) {
            $bookToDelete->delete();
            return redirect()->route('books.index')
            ->with('succes', 'Register Delete');
        }
    }
}
