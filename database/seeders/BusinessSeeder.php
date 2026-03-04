<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BusinessSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        \App\Models\BusinessCategory::create(['category_name' => 'Food']);
        \App\Models\BusinessCategory::create(['category_name' => 'Medical']);
        \App\Models\BusinessCategory::create(['category_name' => 'Finance']);
        \App\Models\BusinessCategory::create(['category_name' => 'IT']);
        \App\Models\BusinessCategory::create(['category_name' => 'Telco']);
        \App\Models\BusinessCategory::create(['category_name' => 'Sport']);

        // creo 70 dummy business, con le regole definite nel file sotto factory/BusinessFactory.php
        \App\Models\Business::factory(70)->create();
    }
}
