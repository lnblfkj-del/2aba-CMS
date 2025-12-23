<template>
  <el-page-header content="模板管理" />
  <el-card shadow="never" style="margin-top: 12px">
    <el-table :data="list">
      <el-table-column prop="name" label="模板" />
      <el-table-column prop="path" label="路径" />
      <el-table-column prop="status" label="状态" width="120">
        <template #default="scope">
          <el-tag :type="scope.row.status === 'enabled' ? 'success' : 'info'">{{ scope.row.status === 'enabled' ? '启用' : '禁用' }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column label="操作" width="200">
        <template #default="scope">
          <el-button link type="primary" @click="editSettings(scope.row)">设置</el-button>
          <el-button link type="warning" @click="toggle(scope.row)">启用/禁用</el-button>
        </template>
      </el-table-column>
    </el-table>
  </el-card>

  <el-dialog v-model="visible" title="模板设置">
    <el-form :model="form" label-width="120px">
      <el-form-item label="首页轮播图">
        <el-input v-model="form.banner" placeholder="图片 URL，逗号分隔" />
      </el-form-item>
      <el-form-item label="侧边栏内容">
        <el-input type="textarea" v-model="form.sidebar" />
      </el-form-item>
      <el-form-item label="版权信息">
        <el-input v-model="form.footer" />
      </el-form-item>
    </el-form>
    <template #footer>
      <el-button @click="visible = false">取消</el-button>
      <el-button type="primary" @click="save">保存</el-button>
    </template>
  </el-dialog>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { ElMessage } from 'element-plus';
import { api } from '../../api';

const list = ref([]);
const visible = ref(false);
const form = reactive({ banner: '', sidebar: '', footer: '' });

const fetchData = async () => {
  const res = await api.templates();
  list.value = res.data;
};

const editSettings = (row) => {
  Object.assign(form, row.settings || { banner: '', sidebar: '', footer: '' });
  visible.value = true;
};

const save = async () => {
  await api.updateTemplateSettings(form);
  ElMessage.success('已保存');
  visible.value = false;
};

const toggle = async (row) => {
  await api.toggleTemplate(row.id);
  ElMessage.success('状态已切换');
  fetchData();
};

onMounted(fetchData);
</script>
