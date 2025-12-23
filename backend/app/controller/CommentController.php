<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class CommentController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            'list' => [
                [
                    'id' => 1,
                    'article' => '示例文章',
                    'author' => '访客A',
                    'content' => '很棒的文章！',
                    'status' => 'pending',
                    'createdAt' => '2024-01-01 12:00:00',
                ],
            ],
            'pagination' => ['page' => 1, 'pageSize' => 10, 'total' => 1],
        ]);
    }

    public function audit(int $id): array
    {
        return $this->success(['id' => $id], 'Comment reviewed');
    }

    public function reply(int $id): array
    {
        return $this->success(['id' => $id], 'Reply recorded');
    }

    public function delete(int $id): array
    {
        return $this->success(['id' => $id], 'Comment deleted');
    }
}
