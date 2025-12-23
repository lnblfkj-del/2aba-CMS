<template>
  <el-page-header content="评论管理" />
  <el-card shadow="never" style="margin-top: 12px">
    <el-table :data="list" @selection-change="handleSelection">
      <el-table-column type="selection" width="55" />
      <el-table-column prop="article" label="文章" />
      <el-table-column prop="author" label="作者" width="120" />
      <el-table-column prop="content" label="内容" min-width="200" />
      <el-table-column prop="status" label="状态" width="100" />
      <el-table-column prop="createdAt" label="时间" width="180" />
      <el-table-column label="操作" width="200">
        <template #default="scope">
          <el-button type="success" link @click="audit(scope.row)">审核</el-button>
          <el-button type="primary" link @click="reply(scope.row)">回复</el-button>
          <el-button type="danger" link @click="remove(scope.row)">删除</el-button>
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
  const res = await api.comments();
  list.value = res.data.list;
};

const handleSelection = (val) => {
  selection.value = val;
};

const audit = async (row) => {
  await api.auditComment(row.id, { status: 'approved' });
  ElMessage.success('已审核');
  fetchData();
};

const reply = (row) => {
  ElMessageBox.prompt('请输入回复内容', '回复').then(async ({ value }) => {
    await api.replyComment(row.id, { reply: value });
    ElMessage.success('已回复');
  });
};

const remove = (row) => {
  ElMessageBox.confirm('确认删除该评论？', '警告').then(async () => {
    await api.deleteComment(row.id);
    ElMessage.success('已删除');
    fetchData();
  });
};

onMounted(fetchData);
</script>
