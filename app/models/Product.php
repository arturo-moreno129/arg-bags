<?php

class Product extends Model
{
    public function getFeatured()
    {
        return [
            [
                'name' => 'Heritage Tote',
                'description' => 'Classic leather tote',
                'price' => '$189',
                'image' => 'assets/images/togBag.jpg',
            ],
            [
                'name' => 'Urban Backpack',
                'description' => 'Minimalist daily carry',
                'price' => '$159',
                'image' => 'assets/images/togBagCats.jpeg',
            ],
            [
                'name' => 'Explorer Messenger',
                'description' => 'Canvas adventure bag',
                'price' => '$139',
                'image' => 'assets/images/togBagCAt.png',
            ],
        ];
    }
}
