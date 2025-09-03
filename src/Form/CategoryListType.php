<?php

namespace App\Form;

use Symfony\Component\Form\AbstractType;

class CategoryListType extends AbstractType
{
    static $categories = [
        [
            'id' => 1,
            'name' => 'Travel & Adventure',
        ],
        [
            'id' => 2,
            'name' => 'Sport',
        ],
        [
            'id' => 3,
            'name' => 'Entertainment',
        ],
        [
            'id' => 4,
            'name' => 'Human Relations',
        ],
        [
            'id' => 5,
            'name' => 'Others',
        ],
    ];
}
