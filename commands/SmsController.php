<?php

namespace app\commands;

use Yii;
use yii\console\Controller;
use yii\console\ExitCode;
use app\models\Subscription;

/**
 * Управление SMS уведомлениями
 */
class SmsController extends Controller
{
    /**
     * Тестовая отправка SMS
     *
     * @param string $phone Номер телефона
     * @param string $message Текст сообщения
     * @return int Exit code
     */
    public function actionTest($phone = '+79991234567', $message = 'Тестовое сообщение от каталога книг')
    {
        $this->stdout("=== Тест отправки SMS ===\n\n", \yii\helpers\Console::BOLD);

        $this->stdout("Телефон: {$phone}\n");
        $this->stdout("Сообщение: {$message}\n\n");

        $smsPilot = Yii::$app->smsPilot;
        $result = $smsPilot->sendSms($phone, $message);

        if ($result['success']) {
            $this->stdout("✓ SMS успешно отправлено!\n", \yii\helpers\Console::FG_GREEN);
            if (isset($result['response'])) {
                $this->stdout("\nОтвет API:\n");
                $this->stdout(json_encode($result['response'], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) . "\n");
            }
            return ExitCode::OK;
        } else {
            $this->stdout("✗ Ошибка отправки SMS\n", \yii\helpers\Console::FG_RED);
            if (isset($result['error'])) {
                $this->stdout("Ошибка: {$result['error']}\n");
            }
            return ExitCode::UNSPECIFIED_ERROR;
        }
    }

    /**
     * Проверка всех подписок и отправка тестовых уведомлений
     *
     * @return int Exit code
     */
    public function actionCheckSubscriptions()
    {
        $this->stdout("=== Проверка подписок ===\n\n", \yii\helpers\Console::BOLD);

        $subscriptions = Subscription::find()->with('author')->all();
        $count = count($subscriptions);

        $this->stdout("Найдено подписок: {$count}\n\n");

        if ($count === 0) {
            $this->stdout("ℹ️  Подписок нет.\n", \yii\helpers\Console::FG_YELLOW);
            $this->stdout("Создайте подписку через веб-интерфейс: /subscription/subscribe\n");
            return ExitCode::OK;
        }

        foreach ($subscriptions as $i => $subscription) {
            $this->stdout("[" . ($i + 1) . "/{$count}] ", \yii\helpers\Console::FG_CYAN);
            $this->stdout("Подписка #{$subscription->id}\n");
            $this->stdout("  Телефон: {$subscription->phone}\n");
            $this->stdout("  Автор: {$subscription->author->full_name}\n");

            $message = "Тестовое уведомление: новая книга от автора {$subscription->author->full_name}";
            $result = Yii::$app->smsPilot->sendSms($subscription->phone, $message);

            if ($result['success']) {
                $this->stdout("  ✓ SMS отправлено\n", \yii\helpers\Console::FG_GREEN);
            } else {
                $this->stdout("  ✗ Ошибка отправки\n", \yii\helpers\Console::FG_RED);
            }
            $this->stdout("\n");
        }

        return ExitCode::OK;
    }

    /**
     * Показать последние SMS логи
     *
     * @param int $lines Количество строк
     * @return int Exit code
     */
    public function actionLogs($lines = 20)
    {
        $this->stdout("=== Последние SMS логи ===\n\n", \yii\helpers\Console::BOLD);

        $logFile = Yii::getAlias('@app/runtime/logs/app.log');

        if (!file_exists($logFile)) {
            $this->stdout("✗ Файл логов не найден\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $logs = file_get_contents($logFile);

        // Ищем все строки с SMS
        preg_match_all('/^.*\[sms\].*$/m', $logs, $matches);

        if (empty($matches[0])) {
            $this->stdout("ℹ️  SMS логов пока нет\n", \yii\helpers\Console::FG_YELLOW);
            return ExitCode::OK;
        }

        $smsLogs = array_slice($matches[0], -$lines);

        $this->stdout("Найдено логов: " . count($matches[0]) . "\n");
        $this->stdout("Показано последних: " . count($smsLogs) . "\n\n");

        foreach ($smsLogs as $log) {
            // Подсветка важных частей
            if (strpos($log, 'SMS отправлено') !== false) {
                $this->stdout($log . "\n", \yii\helpers\Console::FG_GREEN);
            } else {
                $this->stdout($log . "\n");
            }
        }

        return ExitCode::OK;
    }

    /**
     * Показать статистику по SMS
     *
     * @return int Exit code
     */
    public function actionStats()
    {
        $this->stdout("=== Статистика SMS ===\n\n", \yii\helpers\Console::BOLD);

        $logFile = Yii::getAlias('@app/runtime/logs/app.log');

        if (!file_exists($logFile)) {
            $this->stdout("✗ Файл логов не найден\n", \yii\helpers\Console::FG_RED);
            return ExitCode::UNSPECIFIED_ERROR;
        }

        $logs = file_get_contents($logFile);

        preg_match_all('/SMS отправлено на номер ([\+\d]+)/', $logs, $matches);

        $totalSms = count($matches[0]);
        $uniquePhones = array_unique($matches[1]);

        $this->stdout("Всего отправлено SMS: {$totalSms}\n");
        $this->stdout("Уникальных номеров: " . count($uniquePhones) . "\n\n");

        if ($totalSms > 0) {
            $this->stdout("Распределение по номерам:\n");
            $phoneStats = array_count_values($matches[1]);
            arsort($phoneStats);

            foreach ($phoneStats as $phone => $count) {
                $this->stdout("  {$phone}: {$count} SMS\n", \yii\helpers\Console::FG_CYAN);
            }
        }

        // Статистика подписок
        $this->stdout("\n");
        $subscriptions = Subscription::find()->count();
        $this->stdout("Активных подписок: {$subscriptions}\n");

        return ExitCode::OK;
    }
}
