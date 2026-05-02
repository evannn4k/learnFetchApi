<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $book = Book::all();

        return response()->json([
            'data' => $book,
            'status' => 'success',
            'message' => 'berhasil mendapatkan data buku dari api',
        ], 200);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required',
            'publisher' => 'required',
            'author' => 'required',
            'language' => 'required',
            'stock' => 'required',
            'category' => 'required',
            'publication_year' => 'required',
            'description' => 'required',
        ]);

        Book::create($data);

        return response()->json([
            'status' => 'success',
            'message' => 'berhasil menambahkan data buku',
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(Book $book)
    {
        return response()->json([
            'data' => $book,
            'status' => 'success',
            'message' => 'berhasil mendapatkan data buku dari api',
        ], 200);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Book $book)
    {
        $data = $request->validate([
            'title' => 'required',
            'publisher' => 'required',
            'author' => 'required',
            'language' => 'required',
            'stock' => 'required',
            'category' => 'required',
            'publication_year' => 'required',
            'description' => 'required',
        ]);

        $book->update($data);

        return response()->json([
            'status' => 'success',
            'message' => 'berhasil mengubah data buku',
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Book $book)
    {
        $book->delete();

        return response()->json([
            'status' => 'success',
            'message' => 'berhasil menghapus data buku',
        ]);
    }
}
