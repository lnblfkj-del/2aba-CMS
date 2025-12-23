<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class AdminController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            ['id' => 1, 'username' => 'superadmin', 'role' => 'Super Admin', 'status' => 'enabled'],
            ['id' => 2, 'username' => 'editor', 'role' => 'Editor', 'status' => 'disabled'],
        ]);
    }

    public function save(): array
    {
        return $this->success(['id' => 3], 'Administrator created');
    }

    public function update(int $id): array
    {
        return $this->success(['id' => $id], 'Administrator updated');
    }

    public function resetPassword(int $id): array
    {
        return $this->success(['id' => $id], 'Password reset');
    }

    public function toggle(int $id): array
    {
        return $this->success(['id' => $id], 'Status toggled');
    }
}
