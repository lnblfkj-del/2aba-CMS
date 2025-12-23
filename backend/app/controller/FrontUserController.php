<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class FrontUserController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            ['id' => 1, 'nickname' => '访客A', 'status' => 'enabled', 'articles' => 2, 'comments' => 5],
            ['id' => 2, 'nickname' => '访客B', 'status' => 'disabled', 'articles' => 0, 'comments' => 1],
        ]);
    }

    public function toggle(int $id): array
    {
        return $this->success(['id' => $id], 'User status toggled');
    }

    public function articles(int $id): array
    {
        return $this->success([
            ['id' => 1, 'title' => '访客投稿示例', 'status' => 'published'],
        ], 'User articles');
    }

    public function comments(int $id): array
    {
        return $this->success([
            ['id' => 1, 'article' => '示例文章', 'content' => '反馈'],
        ], 'User comments');
    }
}
