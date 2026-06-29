<?php

namespace app\components;

use app\models\Notification;
use Yii;

class NotificationService
{
    public static function create(int $userId, string $type, string $title, string $message): bool
    {
        $n = new Notification();
        $n->user_id = $userId;
        $n->type = $type;
        $n->title = $title;
        $n->message = $message;
        $n->is_read = false;
        $n->created_at = time();
        return $n->save(false);
    }

    public static function markRead(int $id, int $userId): bool
    {
        $n = Notification::findOne(['id' => $id, 'user_id' => $userId]);
        if (!$n) {
            return false;
        }
        $n->is_read = true;
        return $n->save(false);
    }

    public static function markAllRead(int $userId): int
    {
        return Notification::updateAll(['is_read' => true], ['user_id' => $userId, 'is_read' => false]);
    }

    public static function getUnread(int $userId, int $limit = 10): array
    {
        return Notification::find()
            ->where(['user_id' => $userId, 'is_read' => false])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit($limit)
            ->all();
    }

    public static function getUnreadCount(int $userId): int
    {
        return (int) Notification::find()->where(['user_id' => $userId, 'is_read' => false])->count();
    }
}
