<?php

namespace app\components;

use Yii;
use yii\base\Component;

/**
 * SMS Pilot API component
 * Использует эмулятор для тестирования
 */
class SmsPilot extends Component
{
    public $apiKey = 'XXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZXXXXXXXXXXXXYYYYYYYYYYYYZZZZZZZZ';
    public $apiUrl = 'https://smspilot.ru/api.php';

    /**
     * Отправка SMS через API SMS Pilot
     * @param string $phone Номер телефона
     * @param string $message Текст сообщения
     * @return array Результат отправки
     */
    public function sendSms($phone, $message)
    {
        $params = [
            'send' => $message,
            'to' => $phone,
            'apikey' => $this->apiKey,
            'format' => 'json',
        ];

        try {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $this->apiUrl);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($params));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_TIMEOUT, 30);

            $response = curl_exec($ch);
            $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);

            $result = json_decode($response, true);

            Yii::info("SMS отправлено на номер {$phone}: {$message}", 'sms');
            Yii::info("Ответ от SMS Pilot: " . print_r($result, true), 'sms');

            return [
                'success' => $httpCode === 200,
                'response' => $result,
            ];
        } catch (\Exception $e) {
            Yii::error("Ошибка отправки SMS: " . $e->getMessage(), 'sms');
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}
