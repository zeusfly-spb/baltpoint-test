<?php

namespace Database\Seeders;

use App\Models\Author;
use App\Models\Book;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            ['name' => 'Лев Толстой', 'country' => 'Россия'],
            ['name' => 'Фёдор Достоевский', 'country' => 'Россия'],
            ['name' => 'Антон Чехов', 'country' => 'Россия'],
            ['name' => 'Джордж Оруэлл', 'country' => 'Великобритания'],
            ['name' => 'Габриэль Гарсиа Маркес', 'country' => 'Колумбия'],
        ];

        $authorModels = [];
        foreach ($authors as $author) {
            $authorModels[] = Author::create($author);
        }

        $books = [
            ['author' => 0, 'title' => 'Война и мир', 'year' => 1869, 'description' => 'Эпический роман о русском обществе в эпоху наполеоновских войн.'],
            ['author' => 0, 'title' => 'Анна Каренина', 'year' => 1877, 'description' => 'Роман о любви, долге и трагическом выборе.'],
            ['author' => 1, 'title' => 'Преступление и наказание', 'year' => 1866, 'description' => 'Психологический роман о Раскольникове.'],
            ['author' => 1, 'title' => 'Идиот', 'year' => 1869, 'description' => 'История князя Мышкина в светском обществе.'],
            ['author' => 2, 'title' => 'Вишнёвый сад', 'year' => 1904, 'description' => 'Пьеса о семье Раневской и уходящей эпохе.'],
            ['author' => 2, 'title' => 'Чайка', 'year' => 1896, 'description' => 'Пьеса о театре, искусстве и разочаровании.'],
            ['author' => 3, 'title' => '1984', 'year' => 1949, 'description' => 'Антиутопия о тоталитарном обществе.'],
            ['author' => 3, 'title' => 'Скотный двор', 'year' => 1945, 'description' => 'Сатира на революцию и власть.'],
            ['author' => 4, 'title' => 'Столетие одиночества', 'year' => 1967, 'description' => 'Сага семьи Буэндиа в Макондо.'],
            ['author' => 4, 'title' => 'Осень патриарха', 'year' => 1975, 'description' => 'Роман о диктаторе и его окружении.'],
        ];

        foreach ($books as $book) {
            Book::create([
                'author_id' => $authorModels[$book['author']]->id,
                'title' => $book['title'],
                'year' => $book['year'],
                'description' => $book['description'],
            ]);
        }
    }
}
