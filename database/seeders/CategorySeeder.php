<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Psy\Util\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $electronics = Category::create(['name' => 'Electronics', 'slug' => 'electronics']);
        $clothes = Category::create(['name' => 'Clothes', 'slug' => 'clothes']);
        $carsTools = Category::create(['name' => 'Cars & Tools', 'slug' => 'car-tools']);
        $furniture = Category::create(['name' => 'Furniture', 'slug' => 'furniture']);
        $sports = Category::create(['name' => 'Sports', 'slug' => 'sports']);

        $electronics->attributes()->createMany([
            ['name' => 'Monitors'],
            ['name' => 'Laptops'],
            ['name' => 'Mobile Phones'],
            ['name' => 'Tvs'],
            ['name' => 'Accessories'],
            ['name' => 'Different'],
        ]);

        $clothes->attributes()->createMany([
            ['name' => 'T-Shirts'],
            ['name' => 'Jeans'],
            ['name' => 'Jackets'],
            ['name' => 'Dresses'],
            ['name' => 'Shorts'],
            ['name' => 'Shoes'],
            ['name' => 'Accessories'],
        ]);

        $carsTools->attributes()->createMany([
            ['name' => 'Car Parts'],
            ['name' => 'Car Accessories'],
            ['name' => 'Car Electronics'],
            ['name' => 'Motor Oils & Fluids'],
            ['name' => 'Tools & Equipment'],
            ['name' => 'Tires & Wheels'],
            ['name' => 'Cleaning & Detailing'],
            ['name' => 'Safety & Security'],
            ['name' => 'Garage Accessories'],
            ['name' => 'Performance Upgrades'],
        ]);

        $furniture->attributes()->createMany([
            ['name' => 'Living Room Furniture'],
            ['name' => 'Bedroom Furniture'],
            ['name' => 'Office Furniture'],
            ['name' => 'Outdoor Furniture'],
            ['name' => 'Kitchen & Dining Furniture'],
            ['name' => 'Storage & Organization'],
            ['name' => 'Tables'],
            ['name' => 'Chairs'],
            ['name' => 'Sofas & Couches'],
            ['name' => 'Beds & Mattresses'],
        ]);

        $sports->attributes()->createMany([
            ['name' => 'Fitness Equipment'],
            ['name' => 'Outdoor Recreation'],
            ['name' => 'Cycling'],
            ['name' => 'Running & Training'],
            ['name' => 'Water Sports'],
            ['name' => 'Winter Sports'],
            ['name' => 'Racquet Sports'],
            ['name' => 'Camping & Hiking'],
            ['name' => 'Sportswear & Accessories'],
        ]);
    }
}
