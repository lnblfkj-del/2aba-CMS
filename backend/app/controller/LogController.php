<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class LogController extends BaseController
{
    public function operations(): array
    {
        return $this->success([
            ['id' => 1, 'username' => 'superadmin', 'ip' => '127.0.0.1', 'action' => '更新文章', 'result' => 'success', 'time' => '2024-01-01 13:00:00'],
        ]);
    }

    public function logins(): array
    {
        return $this->success([
            ['id' => 1, 'username' => 'editor', 'ip' => '10.0.0.10', 'success' => false, 'time' => '2024-01-02 08:00:00', 'remark' => '密码错误'],
        ]);
    }
}
