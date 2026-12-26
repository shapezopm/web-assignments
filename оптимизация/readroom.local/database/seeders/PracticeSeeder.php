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
        foreach (['Александр Пушкин', 'Антон Чехов', 'Николай Гоголь'] as $name) {
            DB::table('authors')->updateOrInsert(['name' => $name], ['created_at' => $now, 'updated_at' => $now]);
        }
        $books = [
            ['Капитанская дочка', 'Повесть о судьбе молодого офицера на фоне восстания.', 450, 'Александр Пушкин', 'readroom-captain.svg'],
            ['Вишнёвый сад', 'Пьеса об уходящей эпохе и судьбе старого имения.', 320, 'Антон Чехов', 'readroom-orchard.svg'],
            ['Мёртвые души', 'Сатирическая поэма о путешествии Чичикова.', 510, 'Николай Гоголь', 'readroom-road.svg'],
        ];
        foreach ($books as [$name, $description, $price, $author, $avatar]) {
            $authorId = DB::table('authors')->where('name', $author)->value('id');
            DB::table('books')->updateOrInsert(['name' => $name], compact('description', 'price', 'avatar') + ['author_id' => $authorId, 'created_at' => $now, 'updated_at' => $now]);
        }
    }
}
