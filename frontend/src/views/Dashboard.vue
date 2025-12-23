<template>
  <el-page-header content="仪表盘" />
  <StatisticsCards :items="statCards" />
  <el-card style="margin-top: 16px" shadow="never">
    <template #header>访问趋势 (预留 ECharts 挂载点)</template>
    <div style="height: 240px; display: grid; place-items: center; color: #c0c4cc">
      ECharts 容器 placeholder
    </div>
  </el-card>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { api } from '../api';
import StatisticsCards from '../components/StatisticsCards.vue';

const statCards = ref([
  { key: 'articles', label: '文章总数', value: 0, color: '#409eff', desc: '全部文章数量' },
  { key: 'pendingComments', label: '待审核评论', value: 0, color: '#f56c6c', desc: '需要审核的评论' },
  { key: 'todayPV', label: '今日访问量', value: 0, color: '#67c23a', desc: 'PV 统计' },
  { key: 'adminTodos', label: '管理员待办', value: 0, color: '#e6a23c', desc: '任务提示' }
]);

onMounted(async () => {
  try {
    const res = await api.dashboard();
    statCards.value = statCards.value.map((item) => ({
      ...item,
      value: res.data?.[item.key] ?? 0
    }));
  } catch (error) {
    console.error(error);
  }
});
</script>
