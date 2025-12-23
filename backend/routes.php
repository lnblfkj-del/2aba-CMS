<?php

declare(strict_types=1);

use app\controller\AdminController;
use app\controller\ArticleController;
use app\controller\CategoryController;
use app\controller\CommentController;
use app\controller\DashboardController;
use app\controller\FrontUserController;
use app\controller\LogController;
use app\controller\MediaController;
use app\controller\RoleController;
use app\controller\SettingController;
use app\controller\TagController;
use app\controller\TemplateController;

return [
    'GET /api/admin/dashboard/stats' => [DashboardController::class, 'stats'],

    'GET /api/admin/articles' => [ArticleController::class, 'index'],
    'POST /api/admin/articles' => [ArticleController::class, 'save'],
    'PUT /api/admin/articles' => [ArticleController::class, 'update'],
    'DELETE /api/admin/articles' => [ArticleController::class, 'delete'],
    'POST /api/admin/articles/batch' => [ArticleController::class, 'batch'],

    'GET /api/admin/categories' => [CategoryController::class, 'index'],
    'POST /api/admin/categories' => [CategoryController::class, 'save'],
    'PUT /api/admin/categories' => [CategoryController::class, 'update'],
    'DELETE /api/admin/categories' => [CategoryController::class, 'delete'],

    'GET /api/admin/tags' => [TagController::class, 'index'],
    'GET /api/admin/tags/popular' => [TagController::class, 'popular'],
    'POST /api/admin/tags' => [TagController::class, 'save'],
    'PUT /api/admin/tags' => [TagController::class, 'update'],
    'DELETE /api/admin/tags' => [TagController::class, 'delete'],

    'GET /api/admin/comments' => [CommentController::class, 'index'],
    'POST /api/admin/comments/audit' => [CommentController::class, 'audit'],
    'POST /api/admin/comments/reply' => [CommentController::class, 'reply'],
    'DELETE /api/admin/comments' => [CommentController::class, 'delete'],

    'GET /api/admin/admins' => [AdminController::class, 'index'],
    'POST /api/admin/admins' => [AdminController::class, 'save'],
    'PUT /api/admin/admins' => [AdminController::class, 'update'],
    'POST /api/admin/admins/reset' => [AdminController::class, 'resetPassword'],
    'POST /api/admin/admins/toggle' => [AdminController::class, 'toggle'],

    'GET /api/admin/roles' => [RoleController::class, 'index'],
    'POST /api/admin/roles' => [RoleController::class, 'save'],
    'PUT /api/admin/roles' => [RoleController::class, 'update'],
    'DELETE /api/admin/roles' => [RoleController::class, 'delete'],

    'GET /api/admin/front-users' => [FrontUserController::class, 'index'],
    'POST /api/admin/front-users/toggle' => [FrontUserController::class, 'toggle'],
    'GET /api/admin/front-users/articles' => [FrontUserController::class, 'articles'],
    'GET /api/admin/front-users/comments' => [FrontUserController::class, 'comments'],

    'GET /api/admin/settings/site' => [SettingController::class, 'site'],
    'PUT /api/admin/settings/site' => [SettingController::class, 'updateSite'],
    'GET /api/admin/settings/upload' => [SettingController::class, 'upload'],
    'PUT /api/admin/settings/upload' => [SettingController::class, 'updateUpload'],
    'GET /api/admin/settings/seo' => [SettingController::class, 'seo'],
    'PUT /api/admin/settings/seo' => [SettingController::class, 'updateSeo'],

    'GET /api/admin/media' => [MediaController::class, 'index'],
    'POST /api/admin/media/upload' => [MediaController::class, 'upload'],
    'DELETE /api/admin/media' => [MediaController::class, 'delete'],

    'GET /api/admin/templates' => [TemplateController::class, 'index'],
    'POST /api/admin/templates/settings' => [TemplateController::class, 'updateSettings'],
    'POST /api/admin/templates/toggle' => [TemplateController::class, 'toggle'],

    'GET /api/admin/logs/operations' => [LogController::class, 'operations'],
    'GET /api/admin/logs/logins' => [LogController::class, 'logins'],
];
