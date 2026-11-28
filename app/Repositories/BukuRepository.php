<?php

namespace App\Repositories;

use App\Models\Book;

class BookRepository
{
    public function getAll()
    {
        return Book::all();
    }

    public function search($keyword)
    {
        return Book::where('deskripsi', 'like', "%{$keyword}%")
                   ->orWhere('penerbit', 'like', "%{$keyword}%")
                   ->orWhere('penulis', 'like', "%{$keyword}%")
                   ->get();
    }

    public function findById($id)
    {
        return Book::find($id);
    }

    public function create(array $data)
    {
        return Book::create($data);
    }

    public function update(Book $book, array $data)
    {
        $book->update($data);
        return $book;
    }

    public function delete(Book $book)
    {
        return $book->delete();
    }
}