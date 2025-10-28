<?php

namespace app\controllers;

use Yii;
use app\models\Author;
use yii\web\Controller;
use yii\db\Query;

class ReportController extends Controller
{
    /**
     * ТОП-10 авторов по количеству книг за год
     * Доступен всем (гостям и пользователям)
     */
    public function actionTopAuthors($year = null)
    {
        if ($year === null) {
            $year = date('Y');
        }

        $query = new Query();
        $topAuthors = $query
            ->select([
                'a.id',
                'a.full_name',
                'COUNT(b.id) as books_count'
            ])
            ->from('authors a')
            ->leftJoin('book_author ba', 'a.id = ba.author_id')
            ->leftJoin('books b', 'ba.book_id = b.id AND b.year = :year', [':year' => $year])
            ->groupBy('a.id')
            ->orderBy(['books_count' => SORT_DESC, 'a.full_name' => SORT_ASC])
            ->limit(10)
            ->all();

        return $this->render('top-authors', [
            'topAuthors' => $topAuthors,
            'year' => $year,
        ]);
    }
}
