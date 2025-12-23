<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class MediaController extends BaseController
{
    public function index(): array
    {
        return $this->success([
            ['id' => 1, 'name' => 'cover.jpg', 'type' => 'image', 'category' => 'covers', 'url' => '/uploads/covers/demo.jpg'],
            ['id' => 2, 'name' => 'doc.pdf', 'type' => 'file', 'category' => 'attachments', 'url' => '/uploads/docs/doc.pdf'],
        ]);
    }

    public function upload(): array
    {
        return $this->success(['url' => '/uploads/tmp/uploaded.png'], 'File uploaded (mock)');
    }

    public function delete(): array
    {
        return $this->success(null, 'Media removed');
    }
}
