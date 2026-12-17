<?php

namespace App\Story;

use App\Entity\Genre;
use App\Factory\AuthorFactory;
use App\Factory\BookFactory;
use App\Factory\GenreFactory;
use App\Factory\UserFactory;
use Zenstruck\Foundry\Attribute\AsFixture;
use Zenstruck\Foundry\Story;

#[AsFixture(name: 'catalog')]
final class LibraryCatalogStory extends Story
{
    public function build(): void
    {
        UserFactory::createReader();
        UserFactory::createAdmin();

        $books = [
            [
                'title' => 'The Lord of the Rings',
                'author' => 'J.R.R. Tolkien',
                'publicationDate' => 1954,
                'genre' => 'Fantasy',
                'summary' => 'The epic quest of the Fellowship to destroy the One Ring and defeat the dark lord Sauron in Middle-earth.',
            ],
            [
                'title' => 'The Eye of the World',
                'author' => 'Robert Jordan',
                'publicationDate' => 1990,
                'genre' => 'Fantasy',
                'summary' => 'The first book of the Wheel of Time series, following farm boy Rand al\'Thor as destiny pulls him far from his village.',
            ],
            [
                'title' => 'Promise of Blood',
                'author' => 'Brian McClellan',
                'publicationDate' => 2013,
                'genre' => 'Fantasy',
                'summary' => 'A revolution has just overthrown the king — but the new government discovers a terrifying prophecy written in the blood of the dead.',
            ],
            [
                'title' => 'Magician',
                'author' => 'Raymond E. Feist',
                'publicationDate' => 1982,
                'genre' => 'Fantasy',
                'summary' => 'A kitchen boy discovers his remarkable magical abilities as his world is invaded by warriors from another realm.',
            ],
            [
                'title' => 'A Brief History of Time',
                'author' => 'Stephen Hawking',
                'publicationDate' => 1988,
                'genre' => 'Non-Fiction',
                'summary' => 'An exploration of cosmology — black holes, the Big Bang, and the nature of time — written for the general reader.',
            ],
        ];

        $genres = ['Fantasy', 'Science Fiction', 'Young Adult', 'Gothic', 'Non-Fiction'];

        BookFactory::createMany(\count($books), static function (int $i) use ($books, $genres) {
            $book = $books[$i - 1];

            return [
                'title'           => $book['title'],
                'isbn'            => $book['isbn'] ?? null,
                'publicationDate' => \DateTimeImmutable::createFromFormat('Y', $books[$i - 1]['publicationDate']),
                'authors'         => [AuthorFactory::findOrCreate(['name' => $book['author']])],
                'genres'          => array_map(
                    static fn (string $name): Genre => GenreFactory::findOrCreate(['name' => $name]),
                    $genres,
                ),
            ];
        });
    }
}
