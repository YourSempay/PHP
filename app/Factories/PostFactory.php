<?php

namespace App\Factories;

use App\Interfaces\PostFactoryInterface;
use App\Models\Post;
use Michelf\MarkdownExtra;

class PostFactory implements PostFactoryInterface
{


    public function create(array $data): Post
    {
        return new Post(
            (int)($data['id']),
            (string)($data['title']),
            (int)($data['sizediscount']),
            (int)($data['pricenow']),
            (int)($data['priceold']),
            (string)($data['cover_image']),
        );
    }
//{
//sdfsdfsdfsss
//}
}