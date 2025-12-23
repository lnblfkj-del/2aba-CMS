<template>
  <el-page-header content="操作日志" />
  <el-card shadow="never" style="margin-top: 12px">
    <el-table :data="list">
      <el-table-column prop="username" label="用户" />
      <el-table-column prop="ip" label="IP" width="140" />
      <el-table-column prop="action" label="操作" />
      <el-table-column prop="result" label="结果" width="120" />
      <el-table-column prop="time" label="时间" width="180" />
    </el-table>
  </el-card>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../../api';

const list = ref([]);

const fetchData = async () => {
  const res = await api.operationLogs();
  list.value = res.data;
};

onMounted(fetchData);
</script>
