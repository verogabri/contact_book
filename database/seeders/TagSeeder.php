<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //
        \App\Models\Tag::create(['tag_name' => 'collegue']);
        \App\Models\Tag::create(['tag_name' => 'client']);
        \App\Models\Tag::create(['tag_name' => 'partner']);
        \App\Models\Tag::create(['tag_name' => 'fans']);
        \App\Models\Tag::create(['tag_name' => 'follower']);
        \App\Models\Tag::create(['tag_name' => 'external']);
    }
}
