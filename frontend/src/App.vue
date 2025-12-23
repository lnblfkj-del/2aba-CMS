<template>
  <el-config-provider namespace="el">
    <div class="app-shell">
      <el-container style="height: 100vh">
        <el-aside width="220px">
          <el-menu :default-active="activePath" class="el-menu-vertical-demo" router>
            <el-menu-item index="/admin/dashboard">仪表盘</el-menu-item>
            <el-sub-menu index="content">
              <template #title>内容管理</template>
              <el-menu-item index="/admin/articles">文章管理</el-menu-item>
              <el-menu-item index="/admin/categories">分类管理</el-menu-item>
              <el-menu-item index="/admin/tags">标签管理</el-menu-item>
              <el-menu-item index="/admin/comments">评论管理</el-menu-item>
            </el-sub-menu>
            <el-sub-menu index="users">
              <template #title>用户管理</template>
              <el-menu-item index="/admin/admins">管理员</el-menu-item>
              <el-menu-item index="/admin/roles">角色权限</el-menu-item>
              <el-menu-item index="/admin/front-users">前台用户</el-menu-item>
            </el-sub-menu>
            <el-sub-menu index="settings">
              <template #title>系统设置</template>
              <el-menu-item index="/admin/settings/site">站点信息</el-menu-item>
              <el-menu-item index="/admin/settings/upload">上传配置</el-menu-item>
              <el-menu-item index="/admin/settings/seo">SEO 设置</el-menu-item>
            </el-sub-menu>
            <el-menu-item index="/admin/media">媒体管理</el-menu-item>
            <el-menu-item index="/admin/templates">模板管理</el-menu-item>
            <el-sub-menu index="logs">
              <template #title>日志管理</template>
              <el-menu-item index="/admin/logs/operations">操作日志</el-menu-item>
              <el-menu-item index="/admin/logs/logins">登录日志</el-menu-item>
            </el-sub-menu>
          </el-menu>
        </el-aside>
        <el-container>
          <el-header class="layout-header">2aba CMS 后台</el-header>
          <el-main class="layout-content">
            <router-view />
          </el-main>
        </el-container>
      </el-container>
    </div>
  </el-config-provider>
</template>

<script setup>
import { computed } from 'vue';
import { useRoute } from 'vue-router';

const route = useRoute();
const activePath = computed(() => route.path);
</script>

<style scoped>
.app-shell {
  min-height: 100vh;
}
</style>
