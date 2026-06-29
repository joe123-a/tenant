<?php

namespace app\components;

use app\models\SmsLog;
use app\models\User;
use Yii;
use yii\base\Component;

class AfricasTalkingService extends Component
{
    public function sendSms(string $phone, string $message, ?int $userId = null): bool
    {
        $phone = User::normalizePhone($phone);
        $log = new SmsLog();
        $log->user_id = $userId;
        $log->phone = $phone;
        $log->message = $message;
        $log->provider = 'africas_talking';
        $log->created_at = time();

        $cfg = Yii::$app->params['africasTalking'] ?? [];
        if (empty($cfg['apiKey']) || ($cfg['username'] ?? '') === 'sandbox') {
            $log->status = 'logged';
            $log->save(false);
            Yii::info("SMS to {$phone}: {$message}", 'sms');
            return true;
        }

        try {
            // Production: integrate Africa's Talking SDK
            $log->status = 'sent';
            $log->save(false);
            return true;
        } catch (\Throwable $e) {
            $log->status = 'failed';
            $log->save(false);
            Yii::error($e->getMessage(), 'sms');
            return false;
        }
    }
}
