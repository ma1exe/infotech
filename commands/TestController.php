<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use app\models\Author;
use app\models\Book;
use app\models\Subscription;

/**
 * Тесты полного цикла работы приложения
 */
class TestController extends Controller
{
    /**
     * Полный тест: создание автора, подписка, создание книги с уведомлением
     *
     * @return int Exit code
     */
    public function actionFullCycle()
    {
        $this->stdout("\n=== ТЕСТ ПОЛНОГО ЦИКЛА: Подписка и уведомление ===\n\n", \yii\helpers\Console::BOLD);

        // Шаг 1: Создание автора
        $this->stdout("Шаг 1: Создание автора...\n", \yii\helpers\Console::FG_CYAN);

        $author = new Author();
        $author->full_name = 'Тестовый Автор ' . date('H:i:s');

        if (!$author->save()) {
            $this->stdout("✗ Ошибка создания автора\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $this->stdout("✓ Автор создан: {$author->full_name} (ID: {$author->id})\n", \yii\helpers\Console::FG_GREEN);
        $this->stdout("\n");

        // Шаг 2: Создание подписки
        $this->stdout("Шаг 2: Создание подписки на автора...\n", \yii\helpers\Console::FG_CYAN);

        $phone = '+7999' . rand(1000000, 9999999);
        $subscription = new Subscription();
        $subscription->phone = $phone;
        $subscription->author_id = $author->id;

        if (!$subscription->save()) {
            $this->stdout("✗ Ошибка создания подписки\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $this->stdout("✓ Подписка создана для номера: {$phone}\n", \yii\helpers\Console::FG_GREEN);
        $this->stdout("\n");

        // Шаг 3: Создание книги с отправкой SMS
        $this->stdout("Шаг 3: Создание книги (должна отправиться SMS)...\n", \yii\helpers\Console::FG_CYAN);

        $book = new Book();
        $book->title = 'Тестовая книга ' . date('H:i:s');
        $book->year = 2025;
        $book->description = 'Тестовое описание для проверки отправки SMS';
        $book->isbn = 'TEST-' . time();
        $book->author_ids = [$author->id];

        if (!$book->save()) {
            $this->stdout("✗ Ошибка создания книги\n", \yii\helpers\Console::FG_RED);
            print_r($book->errors);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $this->stdout("✓ Книга создана: {$book->title} (ID: {$book->id})\n", \yii\helpers\Console::FG_GREEN);
        $this->stdout("\n");

        // Шаг 4: Проверка логов
        $this->stdout("Шаг 4: Проверка отправки SMS...\n", \yii\helpers\Console::FG_CYAN);

        $logFile = Yii::getAlias('@app/runtime/logs/app.log');
        $logs = file_get_contents($logFile);

        // Ищем последние SMS для нашего номера
        $phoneEscaped = preg_quote($phone, '/');
        preg_match_all("/SMS отправлено на номер {$phoneEscaped}:.*$/m", $logs, $matches);

        if (!empty($matches[0])) {
            $lastSms = end($matches[0]);
            $this->stdout("✓ SMS успешно отправлено!\n", \yii\helpers\Console::FG_GREEN);
            $this->stdout("  Лог: {$lastSms}\n", \yii\helpers\Console::FG_YELLOW);

            // Проверяем что в сообщении есть название книги
            if (strpos($lastSms, $book->title) !== false) {
                $this->stdout("  ✓ Сообщение содержит название книги\n", \yii\helpers\Console::FG_GREEN);
            }
        } else {
            $this->stdout("✗ SMS не найдено в логах\n", \yii\helpers\Console::FG_RED);
            $this->stdout("  Проверим логи отладки...\n");

            // Ищем отладочные логи
            preg_match_all("/Начинаем отправку уведомлений.*$/m", $logs, $debugMatches);
            if (!empty($debugMatches[0])) {
                $lastDebug = end($debugMatches[0]);
                $this->stdout("  Отладка: {$lastDebug}\n", \yii\helpers\Console::FG_YELLOW);
            }
        }

        $this->stdout("\n");

        // Итоги
        $this->stdout("=== ИТОГИ ТЕСТА ===\n\n", \yii\helpers\Console::BOLD);
        $this->stdout("Создано:\n");
        $this->stdout("  - Автор: {$author->full_name} (ID: {$author->id})\n");
        $this->stdout("  - Подписка: {$phone}\n");
        $this->stdout("  - Книга: {$book->title} (ID: {$book->id})\n");
        $this->stdout("\n");
        $this->stdout("Для просмотра последних SMS выполните:\n", \yii\helpers\Console::FG_CYAN);
        $this->stdout("  php yii sms/logs 5\n\n");

        return ExitCode::OK;
    }

    /**
     * Очистка тестовых данных
     *
     * @return int Exit code
     */
    public function actionCleanup()
    {
        $this->stdout("\n=== Очистка тестовых данных ===\n\n", \yii\helpers\Console::BOLD);

        // Удаление тестовых книг
        $books = Book::find()->where(['like', 'title', 'Тестовая книга'])->all();
        $booksCount = count($books);
        foreach ($books as $book) {
            $book->delete();
        }
        $this->stdout("✓ Удалено тестовых книг: {$booksCount}\n", \yii\helpers\Console::FG_GREEN);

        // Удаление тестовых авторов
        $authors = Author::find()->where(['like', 'full_name', 'Тестовый Автор'])->all();
        $authorsCount = count($authors);
        foreach ($authors as $author) {
            $author->delete();
        }
        $this->stdout("✓ Удалено тестовых авторов: {$authorsCount}\n", \yii\helpers\Console::FG_GREEN);

        // Удаление тестовых подписок
        $subscriptions = Subscription::find()->where(['like', 'phone', '+7999'])->all();
        $subsCount = count($subscriptions);
        foreach ($subscriptions as $subscription) {
            $subscription->delete();
        }
        $this->stdout("✓ Удалено тестовых подписок: {$subsCount}\n", \yii\helpers\Console::FG_GREEN);

        $this->stdout("\n");
        return ExitCode::OK;
    }

    /**
     * Проверка текущего состояния базы данных
     *
     * @return int Exit code
     */
    public function actionStatus()
    {
        $this->stdout("\n=== Статус базы данных ===\n\n", \yii\helpers\Console::BOLD);

        $authorsCount = Author::find()->count();
        $booksCount = Book::find()->count();
        $subscriptionsCount = Subscription::find()->count();

        $this->stdout("Авторов: {$authorsCount}\n");
        $this->stdout("Книг: {$booksCount}\n");
        $this->stdout("Подписок: {$subscriptionsCount}\n");
        $this->stdout("\n");

        // Показать авторов с подписками
        $authorsWithSubs = Author::find()
            ->joinWith('subscriptions')
            ->groupBy('authors.id')
            ->having('COUNT(subscriptions.id) > 0')
            ->all();

        if (!empty($authorsWithSubs)) {
            $this->stdout("Авторы с подписками:\n", \yii\helpers\Console::FG_CYAN);
            foreach ($authorsWithSubs as $author) {
                $subsCount = count($author->subscriptions);
                $this->stdout("  - {$author->full_name}: {$subsCount} подписок\n");
            }
        }

        $this->stdout("\n");
        return ExitCode::OK;
    }
}
