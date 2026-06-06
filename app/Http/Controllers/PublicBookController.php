<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PublicBookController extends Controller
{
    public function index()
    {
        $books = Book::all();
        return view('public.index', compact('books'));
    }

    public function show(Book $book)
    {
        return view('public.show', compact('book'));
    }

    public function download(Book $book)
    {
        if ($book->file_path && Storage::disk('public')->exists($book->file_path)) {
            return response()->download(storage_path('app/public/' . $book->file_path));
        }

        return redirect()->back()->with('error', 'El archivo del libro no está disponible.');
    }
}
