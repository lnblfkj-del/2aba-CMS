<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class TemplateController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            ['id' => 1, 'name' => '默认模板', 'path' => '/templates/default', 'status' => 'enabled'],
            ['id' => 2, 'name' => '科技风', 'path' => '/templates/tech', 'status' => 'disabled'],
        ]);
    }

    public function updateSettings(): array
    {
        return $this->success(null, 'Template settings updated');
    }

    public function toggle(int $id): array
    {
        return $this->success(['id' => $id], 'Template status toggled');
    }
}
