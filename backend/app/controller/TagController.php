<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class TagController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            ['id' => 1, 'name' => 'CMS', 'articleCount' => 12],
            ['id' => 2, 'name' => 'Vue3', 'articleCount' => 6],
        ]);
    }

    public function save(): array
    {
        return $this->success(['id' => 3], 'Tag created');
    }

    public function update(int $id): array
    {
        return $this->success(['id' => $id], 'Tag updated');
    }

    public function delete(int $id): array
    {
        return $this->success(['id' => $id], 'Tag deleted');
    }

    public function popular(): array
    {
        return $this->success([
            ['id' => 1, 'name' => 'CMS', 'articleCount' => 12],
            ['id' => 2, 'name' => 'Vue3', 'articleCount' => 6],
        ], 'Top tags by article count');
    }
}
