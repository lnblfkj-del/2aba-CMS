# 2aba CMS 开发与使用说明

本项目提供基于 ThinkPHP 8 + Vue3 + Element Plus 的企业官网 CMS 后台脚手架，包含后端接口定义、前端管理界面和 MySQL 数据结构。当前仓库未内置第三方依赖，请在联网环境下执行安装命令。

## 目录结构
- `backend/`：ThinkPHP 风格的接口路由、控制器示例和简单演示路由器。
- `frontend/`：Vue3 + Element Plus 后台界面源码（Vite 构建）。
- `database/schema.sql`：MySQL 8.0 初始化脚本（含字段注释与索引）。
- `README.md`：项目概述。
- `USAGE.md`：本文件，详细说明。

## 后端（ThinkPHP 风格）
1. 安装依赖（需可访问 packagist）：
   ```bash
   cd backend
   composer install
   ```
2. 配置环境：复制 `.env.example`（可自行新建）并填充数据库连接、日志、缓存等配置。`config/app.php` 记录了统一前缀 `/api/admin`。
3. 启动（演示模式，无数据库）：
   ```bash
   composer start
   ```
   访问 `http://localhost:8000/api/admin/dashboard/stats` 可获得示例 JSON。生产环境请使用 ThinkPHP 原生路由与中间件替换 `public/index.php` 中的演示路由。
4. 模块概览：
   - 仪表盘：`DashboardController@stats` 返回卡片数据。
   - 内容管理：`ArticleController`、`CategoryController`、`TagController`、`CommentController` 提供 CRUD 与批量接口示例。
   - 用户与权限：`AdminController`、`RoleController`、`FrontUserController` 体现 RBAC 与前台用户操作。
   - 系统设置：`SettingController` 处理站点、上传、SEO 配置。
   - 媒体与模板：`MediaController`、`TemplateController`。
   - 日志：`LogController`。

## 前端（Vue3 + Element Plus）
1. 安装依赖：
   ```bash
   cd frontend
   npm install
   ```
2. 开发调试：
   ```bash
   npm run dev
   ```
   默认路由前缀为 `/admin/`，Vite 代理将 `/api/admin` 指向 `http://localhost:8000`（可在 `vite.config.js` 修改）。
3. 代码要点：
   - 使用 `setup` 语法糖与组合式 API。
   - 路由定义见 `src/router/index.js`，菜单与路由前缀 `/admin/` 已对应。
   - Element Plus 表单校验、分页、批量操作、二次确认弹窗等示例已覆盖。
   - 富文本编辑器基于 `@wangeditor/editor-for-vue`，组件 `src/components/RichTextEditor.vue`。
   - 统计卡片组件 `src/components/StatisticsCards.vue`，仪表盘中预留 ECharts 容器。

## 数据库
- 脚本位置：`database/schema.sql`。
- 覆盖表：文章、分类、标签、文章标签关联、评论、管理员、角色、权限、角色-权限、管理员-角色、前台用户、系统设置、媒体、模板、操作日志、登录日志。
- 已包含示例超级管理员与基础角色插入语句。

## 部署建议
- 使用 Nginx + PHP-FPM 托管 ThinkPHP，`public/` 作为入口。
- 前端使用 `npm run build` 产物部署到 `/admin/` 路径，并将接口代理到 `/api/admin`。
- 按需接入 OSS、本地存储与 RBAC 权限校验，替换演示控制器中的假数据逻辑，接入数据库 CRUD、日志记录与异常处理。
