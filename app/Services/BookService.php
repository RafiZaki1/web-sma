<?php

namespace App\Services;

use App\Repositories\BookRepository;

class BookService
{
    protected $bookRepository;

    public function __construct(BookRepository $bookRepository)
    {
        $this->bookRepository = $bookRepository;
    }

    public function getAllBooks()
    {
        return $this->bookRepository->getAll();
    }

    public function searchBooks($keyword)
    {
        return $this->bookRepository->search($keyword);
    }

    public function getBookById($id)
    {
        $book = $this->bookRepository->findById($id);
        if (!$book) {
            throw new \Exception('Buku Tidak Ditemukan');
        }

        return $book;
    }

    public function createBook($userId, array $data)
    {
        $data['user_id'] = $userId;
        return $this->bookRepository->create($data);
    }

    public function updateBook($id, array $data)
    {
        $book = $this->getBookById($id);
        return $this->bookRepository->delete($book);
    }
}
