<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class ArticleController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            'list' => [
                [
                    'id' => 1,
                    'title' => '示例文章',
                    'status' => 'published',
                    'category' => '产品动态',
                    'tags' => ['CMS', 'Product'],
                    'isTop' => true,
                    'isRecommend' => false,
                    'cover' => '/uploads/covers/demo.jpg',
                ],
            ],
            'pagination' => [
                'page' => 1,
                'pageSize' => 10,
                'total' => 1,
            ],
        ]);
    }

    public function save(): array
    {
        return $this->success(['id' => 2], 'Article created');
    }

    public function update(int $id): array
    {
        return $this->success(['id' => $id], 'Article updated');
    }

    public function delete(int $id): array
    {
        return $this->success(['id' => $id], 'Article moved to recycle bin');
    }

    public function batch(): array
    {
        return $this->success(null, 'Batch action acknowledged');
    }
}
