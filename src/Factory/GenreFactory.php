<?php

namespace App\Factory;

use App\Entity\Genre;
use Zenstruck\Foundry\Persistence\PersistentObjectFactory;

/**
 * @extends PersistentObjectFactory<Genre>
 */
final class GenreFactory extends PersistentObjectFactory
{
    #[\Override]
    public static function class(): string
    {
        return Genre::class;
    }

    #[\Override]
    protected function defaults(): array|callable
    {
        $names = ['Fantasy', 'Science Fiction', 'Young Adult', 'Gothic', 'Non-Fiction'];

        return [
            'name' => self::faker()->randomElement($names),
        ];
    }
}
