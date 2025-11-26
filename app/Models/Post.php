<?php

namespace App\Models;

class Post
{
    public int $id;
    public string $title;
    public string $sizediscount;
    public int $pricenow;
    public int $priceold;
    public string $cover_image;

    public function __construct(
        int $id,
        string $title,
        int $sizediscount,
        int $pricenow,
        int $priceold,
        string $cover_image,
    ) {
        $this->id = $id;
        $this->title = $title;
        $this->pricenow = $pricenow;
        $this->priceold = $priceold;
        $this->sizediscount = $sizediscount;
        $this->cover_image = $cover_image;
    }
}

