<?php

namespace App\Controller;

use App\Entity\Book;
use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class BookController extends AbstractController
{
    #[Route('/books', name: 'app_books_list', methods: ['GET'])]
    public function list(BookRepository $bookRepository): Response
    {
        return $this->render('books/list.html.twig', [
            'books' => $bookRepository->retrieveAllBooks(),
        ]);
    }

    #[Route('/books/{id}', name: 'app_books_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function show(Book $book, BookRepository $bookRepository): Response
    {
        return $this->render('books/show.html.twig', [
            'book' => $book,
        ]);
    }
}
