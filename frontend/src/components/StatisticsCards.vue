<template>
  <div class="card-grid">
    <el-card v-for="item in items" :key="item.key" shadow="hover">
      <div class="stat-title">{{ item.label }}</div>
      <el-statistic :value="item.value" :value-style="{ color: item.color }" />
      <div class="stat-desc">{{ item.desc }}</div>
    </el-card>
  </div>
</template>

<script setup>
defineProps({
  items: {
    type: Array,
    default: () => []
  }
});
</script>

<style scoped>
.stat-title {
  font-size: 14px;
  color: #909399;
}

.stat-desc {
  margin-top: 8px;
  font-size: 12px;
  color: #c0c4cc;
}
</style>
