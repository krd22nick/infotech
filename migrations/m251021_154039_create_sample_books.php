<?php

use yii\db\Migration;

class m251021_154039_create_sample_books extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        // Вставка авторов
        $authors = [
            ['full_name' => 'John Smith'],
            ['full_name' => 'Emily Johnson'],
            ['full_name' => 'Michael Brown'],
            ['full_name' => 'Sarah Davis'],
            ['full_name' => 'David Wilson'],
        ];

        $this->batchInsert('author', ['full_name'], $authors);

        // Получение ID добавленных авторов
        $authorIds = (new \yii\db\Query())
            ->select('id')
            ->from('author')
            ->column();

        // Генерация 100 книг
        $books = [];
        $bookAuthors = [];
        $faker = \Faker\Factory::create();

        for ($i = 0; $i < 100; $i++) {
            $books[] = [
                'title' => $faker->sentence(3),
                'year' => $faker->year,
                'description' => $faker->paragraph,
                'isbn' => $faker->isbn13,
                'photo' => $faker->imageUrl(200, 300, 'book cover'),
            ];

            // Связываем каждую книгу с 1-3 случайными авторами
            $randomAuthorCount = rand(1, 3);
            $randomAuthors = array_rand($authorIds, $randomAuthorCount);
            if (!is_array($randomAuthors)) {
                $randomAuthors = [$randomAuthors];
            }

            foreach ($randomAuthors as $index) {
                $bookAuthors[] = [
                    'book_id' => $i + 1, // ID книги (будет автоинкремент)
                    'author_id' => $authorIds[$index],
                ];
            }
        }

        // Вставка книг
        $this->batchInsert('book',
            ['title', 'year', 'description', 'isbn', 'photo'],
            $books
        );

        // Вставка связей в book_author
        $this->batchInsert('book_author',
            ['book_id', 'author_id'],
            $bookAuthors
        );
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        // Удаление данных из book_author
        $this->delete('book_author');

        // Удаление книг
        $this->delete('book');

        // Удаление авторов
        $this->delete('author');
    }

}
