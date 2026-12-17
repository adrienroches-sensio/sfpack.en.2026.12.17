<?php

namespace App\Controller\Admin;

use App\Entity\Book;
use App\Form\BookType;
use App\Repository\BookRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

#[IsGranted('ROLE_ADMIN')]
final class BookController extends AbstractController
{
    #[Route(
        path: '/admin/books',
        name: 'admin_book_index',
        methods: ['GET'],
    )]
    public function index(BookRepository $bookRepository): Response
    {
        $books = $bookRepository->retrieveAllBooks();

        return $this->render('admin/book/index.html.twig', [
            'books' => $books,
        ]);
    }

    #[Route('/admin/book/new', name: 'app_books_admin_create', methods: ['GET', 'POST'])]
    #[Route('/admin/book/{id}/edit', name: 'app_books_admin_edit', methods: ['GET', 'POST'])]
    public function newOrEdit(
        Request $request,
        BookRepository $bookRepository,
        ?Book $book = null,
    ): Response {
        $book ??= new Book();

        $form = $this->createForm(BookType::class, $book);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $bookRepository->save($book);

            $this->addFlash('success', 'The book has been create.');

            return $this->redirectToRoute('app_books_list');
        }

        return $this->render('admin/book/new_or_edit.html.twig', [
            'form' => $form,
        ]);
    }
}
