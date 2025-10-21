<?php

namespace app\models;

use Yii;
use yii\db\Query;

/**
 * Report is the model behind the contact form.
 */
class Report
{
    static function getTopAuthors($year = null)
    {
        if ($year === null) {
            $year = date('Y');
        }

        $query = (new Query())
            ->select(['author.id', 'author.full_name', 'COUNT(book.id) as book_count'])
            ->from('author')
            ->join('JOIN', 'book_author', 'author.id = book_author.author_id')
            ->join('JOIN', 'book', 'book.id = book_author.book_id')
            ->where(['book.year' => $year])
            ->groupBy('author.id')
            ->orderBy(['book_count' => SORT_DESC])
            ->limit(10);

        return $query->all();
    }

}
