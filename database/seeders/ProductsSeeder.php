<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

//Seeder is send data to database about your TableName 

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        $products=[

            [
                "name" => "I phone 13 pro max",
                "price" => 600,
                "qty" => 10,
                "created_at" => now(),
                "updated_at" => now()
            ],

            [
                "name" => "I phone 15 pro max",
                "price" => 900,
                "qty" => 5,
                "created_at" => now(),
                "updated_at" => now()
            ],

            [
                "name" => "Samsung Galaxy Ultra",
                "price" => 400,
                "qty" => 15,
                "created_at" => now(),
                "updated_at" => now()
            ]
        ];

        DB::table('products')->insert($products);


        
    }
}
