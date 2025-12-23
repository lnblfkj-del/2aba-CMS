<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class CategoryController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            ['id' => 1, 'name' => '产品动态', 'parentId' => 0, 'display' => true, 'sort' => 1],
            ['id' => 2, 'name' => '技术分享', 'parentId' => 0, 'display' => true, 'sort' => 2],
            ['id' => 3, 'name' => '版本发布', 'parentId' => 1, 'display' => true, 'sort' => 3],
        ]);
    }

    public function save(): array
    {
        return $this->success(['id' => 4], 'Category created');
    }

    public function update(int $id): array
    {
        return $this->success(['id' => $id], 'Category updated');
    }

    public function delete(int $id): array
    {
        return $this->success(['id' => $id], 'Category deleted');
    }
}
