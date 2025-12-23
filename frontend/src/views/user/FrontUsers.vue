<template>
  <el-page-header content="前台用户" />
  <el-card shadow="never" style="margin-top: 12px">
    <el-table :data="list">
      <el-table-column prop="nickname" label="昵称" />
      <el-table-column prop="status" label="状态" width="120">
        <template #default="scope">
          <el-tag :type="scope.row.status === 'enabled' ? 'success' : 'info'">{{ scope.row.status === 'enabled' ? '启用' : '禁用' }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column prop="articles" label="文章数" width="100" />
      <el-table-column prop="comments" label="评论数" width="100" />
      <el-table-column label="操作" width="240">
        <template #default="scope">
          <el-button link type="primary" @click="viewArticles(scope.row)">文章</el-button>
          <el-button link type="primary" @click="viewComments(scope.row)">评论</el-button>
          <el-button link type="warning" @click="toggle(scope.row)">禁用/启用</el-button>
        </template>
      </el-table-column>
    </el-table>
  </el-card>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { ElMessage } from 'element-plus';
import { api } from '../../api';

const list = ref([]);

const fetchData = async () => {
  const res = await api.frontUsers();
  list.value = res.data;
};

const toggle = async (row) => {
  await api.toggleFrontUser(row.id);
  ElMessage.success('状态已更新');
  fetchData();
};

const viewArticles = async (row) => {
  const res = await api.userArticles(row.id);
  console.table(res.data);
};

const viewComments = async (row) => {
  const res = await api.userComments(row.id);
  console.table(res.data);
};

onMounted(fetchData);
</script>
