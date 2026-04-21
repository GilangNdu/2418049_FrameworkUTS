<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\news;
use App\Models\Categories;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123'),
            'role' => 'admin'
        ]);

        $category = Categories::create([
            'name' => 'Politik'
        ]);

        news::create([
            'Title' => 'Ada KSDKg sadkJF',
            'slug' => 'ada-ksdkg-sadkjf',
            'content' => 'askd fewoi adkfvcs aiefja....',
            'image' => 'gambar.jpg',
            'user_id' => $admin->id,
            'category_id' => $category->id
        ]);
    }
}
