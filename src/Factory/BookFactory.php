<?php

namespace App\Factory;

use App\Entity\Book;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Book>
 */
final class BookFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Book::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        return [
            'available' => self::faker()->boolean(),
            'title' => self::faker()->text(255),
            'isbn' => self::faker()->isbn13(),
        ];
    }
}
