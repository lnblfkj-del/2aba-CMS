<?php

declare(strict_types=1);

namespace app\controller;

use app\BaseController;

class SettingController extends BaseController
{
    public function site(): array
    {
        return $this->success([
            'name' => '2aba CMS',
            'logo' => '/uploads/logo.png',
            'subtitle' => '企业内容管理系统',
            'contact' => '400-000-0000',
            'icp' => '粤ICP备000000号',
            'isOpen' => true,
        ]);
    }

    public function updateSite(): array
    {
        return $this->success(null, 'Site settings updated');
    }

    public function upload(): array
    {
        return $this->success([
            'imageTypes' => ['jpg', 'png'],
            'fileTypes' => ['pdf', 'docx'],
            'maxSizeMB' => 10,
            'storage' => 'local',
            'path' => 'uploads/',
        ]);
    }

    public function updateUpload(): array
    {
        return $this->success(null, 'Upload settings updated');
    }

    public function seo(): array
    {
        return $this->success([
            'title' => '2aba CMS',
            'keywords' => 'CMS, 企业站点',
            'description' => '基于 ThinkPHP + Vue3 的企业 CMS',
            'notFoundContent' => '页面不存在',
            'homeSeo' => [
                'title' => '首页',
                'keywords' => '首页, 公司',
                'description' => '首页描述',
            ],
        ]);
    }

    public function updateSeo(): array
    {
        return $this->success(null, 'SEO settings updated');
    }
}
