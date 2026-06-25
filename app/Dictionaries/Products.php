<?php

namespace App\Dictionaries;

use Statamic\Dictionaries\BasicDictionary;

class Products extends BasicDictionary
{
    protected string $valueKey = 'id';
    protected string $labelKey = 'description';

    protected function getItems(): array
    {
        return [
            ['id' => '123', 'description' => '123 Shoes'],
            ['id' => '1', 'description' => '1 Shirt'],
            ['id' => '7', 'description' => '7 Hats'],
            ['id' => '5', 'description' => '5 Pants'],
        ];
    }
}
