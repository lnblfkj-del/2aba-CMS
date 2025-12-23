<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class RoleController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            ['id' => 1, 'name' => 'Super Admin', 'permissions' => ['*']],
            ['id' => 2, 'name' => 'Editor', 'permissions' => ['article.*', 'comment.review']],
            ['id' => 3, 'name' => 'Reviewer', 'permissions' => ['comment.review']],
        ]);
    }

    public function save(): array
    {
        return $this->success(['id' => 4], 'Role created');
    }

    public function update(int $id): array
    {
        return $this->success(['id' => $id], 'Role updated');
    }

    public function delete(int $id): array
    {
        return $this->success(['id' => $id], 'Role deleted');
    }
}
