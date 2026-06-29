<?php

namespace app\modules\admin\controllers;

trait PlaceholderTrait
{
    protected function renderPlaceholder(string $title, string $description, array $features = []): string
    {
        return $this->render('@app/modules/admin/views/placeholder/index', [
            'title' => $title,
            'description' => $description,
            'features' => $features,
        ]);
    }
}
