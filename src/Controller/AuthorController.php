<?php

namespace App\Controller;

use App\Entity\Author;
use App\Repository\AuthorRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class AuthorController extends AbstractController
{
    #[Route('/authors', name: 'app_author_index')]
    public function index(AuthorRepository $authorRepository): Response
    {
        return $this->render('author/list.html.twig', [
            'authors' => $authorRepository->findAll(),
        ]);
    }

    #[Route('/authors/{id}', name: 'app_authors_show', requirements: ['id' => '\d+'], methods: ['GET', 'POST'])]
    public function show(int $id, AuthorRepository $authorRepository): Response
    {
        $author = $authorRepository->retrieveAuthorById($id);

        if (!$author instanceof Author) {
            throw $this->createNotFoundException('');
        }

        return $this->render('author/show.html.twig', [
            'author' => $author,
        ]);
    }
}
