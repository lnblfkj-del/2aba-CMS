<template>
  <el-page-header content="媒体库" />
  <el-card shadow="never" style="margin-top: 12px">
    <div class="table-toolbar">
      <el-upload
        action="/api/admin/media/upload"
        :auto-upload="false"
        multiple
        :on-change="handleChange"
      >
        <el-button type="primary">选择文件</el-button>
      </el-upload>
      <el-button type="danger" @click="batchDelete">批量删除</el-button>
    </div>
    <el-table :data="list" @selection-change="handleSelection">
      <el-table-column type="selection" width="55" />
      <el-table-column prop="name" label="名称" />
      <el-table-column prop="type" label="类型" width="120" />
      <el-table-column prop="category" label="分类" width="120" />
      <el-table-column label="预览" width="160">
        <template #default="scope">
          <img v-if="scope.row.type === 'image'" :src="scope.row.url" style="height: 48px" />
          <el-tag v-else type="info">文件</el-tag>
        </template>
      </el-table-column>
      <el-table-column label="操作" width="140">
        <template #default="scope">
          <el-button link type="danger" @click="remove(scope.row)">删除</el-button>
        </template>
      </el-table-column>
    </el-table>
  </el-card>
</template>

<script setup>
import { onMounted, ref } from 'vue';
import { ElMessage, ElMessageBox } from 'element-plus';
import { api } from '../../api';

const list = ref([]);
const selection = ref([]);

const fetchData = async () => {
  const res = await api.media();
  list.value = res.data;
};

const handleChange = () => {
  ElMessage.success('选择成功，实际上传需后端支持');
};

const handleSelection = (val) => {
  selection.value = val;
};

const batchDelete = () => {
  if (!selection.value.length) return ElMessage.warning('请选择文件');
  ElMessageBox.confirm('确认批量删除？', '提示').then(async () => {
    await Promise.all(selection.value.map((item) => api.deleteMedia(item.id)));
    ElMessage.success('删除成功');
    fetchData();
  });
};

const remove = (row) => {
  ElMessageBox.confirm('确认删除该文件？', '提示').then(async () => {
    await api.deleteMedia(row.id);
    ElMessage.success('删除成功');
    fetchData();
  });
};

onMounted(fetchData);
</script>
