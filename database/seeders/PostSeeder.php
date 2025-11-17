<?php

namespace Database\Seeders;

use App\Models\Post;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Post::truncate();

        Post::created([
            'title' => 'Judul Pertama',
            'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat, repellat.'
        ]);

        Post::created([
            'title' => 'Judul Kedua',
            'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat, repellat.'
        ]);

        Post::created([
            'title' => 'Judul Ketiga',
            'body' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quaerat, repellat.'
        ]);
    }
}
