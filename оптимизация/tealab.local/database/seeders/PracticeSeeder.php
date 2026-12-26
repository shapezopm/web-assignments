<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class PracticeSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();
        $email = 'tealab-demo@example.test';
        if (! DB::table('users')->where('email', $email)->exists()) {
            DB::table('users')->insert(['name' => 'TeaLab', 'email' => $email, 'password' => Hash::make(bin2hex(random_bytes(24))), 'created_at' => $now, 'updated_at' => $now]);
        }
        $userId = DB::table('users')->where('email', $email)->value('id');
        foreach (['Зелёный чай', 'Чёрный чай', 'Травяные сборы'] as $name) {
            DB::table('categories')->updateOrInsert(['name' => $name], ['created_at' => $now, 'updated_at' => $now]);
        }
        foreach (['Сенча', 'Мята', 'Лимонная цедра', 'Чёрный чай', 'Имбирь', 'Корица', 'Ромашка', 'Мелисса', 'Лаванда'] as $name) {
            DB::table('ingredients')->updateOrInsert(['name' => $name], ['created_at' => $now, 'updated_at' => $now]);
        }
        $blends = [
            ['Мятное утро', 'Освежающий зелёный чай с мятой и цитрусовой нотой.', 'Зелёный чай', 3, ['Сенча','Мята','Лимонная цедра'], 'recipes/tea-green.svg'],
            ['Пряный уют', 'Тёплый чёрный чай с имбирём и корицей.', 'Чёрный чай', 5, ['Чёрный чай','Имбирь','Корица'], 'recipes/tea-spice.svg'],
            ['Вечерний сад', 'Мягкий травяной настой из ромашки и мелиссы.', 'Травяные сборы', 7, ['Ромашка','Мелисса','Лаванда'], 'recipes/tea-flower.svg'],
        ];
        foreach ($blends as [$title, $description, $category, $time, $ingredients, $imagePath]) {
            $categoryId = DB::table('categories')->where('name', $category)->value('id');
            DB::table('recipes')->updateOrInsert(['title' => $title], ['description' => $description, 'category_id' => $categoryId, 'user_id' => $userId, 'cooking_time' => $time, 'image_path' => $imagePath, 'created_at' => $now,'updated_at' => $now]);
            $recipeId = DB::table('recipes')->where('title', $title)->value('id');
            foreach ($ingredients as $ingredient) {
                $id = DB::table('ingredients')->where('name', $ingredient)->value('id');
                DB::table('ingredient_recipe')->updateOrInsert(['ingredient_id' => $id, 'recipe_id' => $recipeId], ['created_at' => $now, 'updated_at' => $now]);
            }
        }
    }
}
