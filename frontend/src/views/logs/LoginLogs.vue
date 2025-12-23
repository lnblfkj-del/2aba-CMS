<template>
  <el-page-header content="登录日志" />
  <el-card shadow="never" style="margin-top: 12px">
    <el-table :data="list">
      <el-table-column prop="username" label="账号" />
      <el-table-column prop="ip" label="IP" width="140" />
      <el-table-column prop="success" label="是否成功" width="120">
        <template #default="scope">
          <el-tag :type="scope.row.success ? 'success' : 'danger'">{{ scope.row.success ? '成功' : '失败' }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column prop="remark" label="备注" />
      <el-table-column prop="time" label="时间" width="180" />
    </el-table>
  </el-card>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../../api';

const list = ref([]);

const fetchData = async () => {
  const res = await api.loginLogs();
  list.value = res.data;
};

onMounted(fetchData);
</script>
