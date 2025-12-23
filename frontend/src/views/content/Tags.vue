<template>
  <el-page-header content="标签管理" />
  <el-card shadow="never" style="margin-top: 12px">
    <div class="table-toolbar">
      <el-button type="primary" @click="openDialog()">新增标签</el-button>
      <el-button @click="loadPopular">热门标签</el-button>
    </div>
    <el-table :data="list">
      <el-table-column prop="name" label="名称" />
      <el-table-column prop="articleCount" label="关联文章数" />
      <el-table-column label="操作" width="160">
        <template #default="scope">
          <el-button link type="primary" @click="openDialog(scope.row)">编辑</el-button>
          <el-button link type="danger" @click="remove(scope.row)">删除</el-button>
        </template>
      </el-table-column>
    </el-table>
  </el-card>

  <el-dialog v-model="visible" :title="dialogTitle">
    <el-form :model="form" :rules="rules" ref="formRef" label-width="80px">
      <el-form-item label="名称" prop="name">
        <el-input v-model="form.name" />
      </el-form-item>
    </el-form>
    <template #footer>
      <el-button @click="visible = false">取消</el-button>
      <el-button type="primary" @click="submit">保存</el-button>
    </template>
  </el-dialog>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { ElMessage, ElMessageBox } from 'element-plus';
import { api } from '../../api';

const list = ref([]);
const visible = ref(false);
const dialogTitle = ref('新增标签');
const formRef = ref();
const form = reactive({ id: null, name: '' });
const rules = { name: [{ required: true, message: '请输入标签名称', trigger: 'blur' }] };

const fetchData = async () => {
  const res = await api.tags();
  list.value = res.data;
};

const loadPopular = async () => {
  const res = await api.popularTags();
  list.value = res.data;
};

const openDialog = (row) => {
  dialogTitle.value = row ? '编辑标签' : '新增标签';
  Object.assign(form, row || { id: null, name: '' });
  visible.value = true;
};

const submit = () => {
  formRef.value.validate(async (valid) => {
    if (!valid) return;
    if (form.id) {
      await api.updateTag(form.id, form);
    } else {
      await api.createTag(form);
    }
    ElMessage.success('保存成功');
    visible.value = false;
    fetchData();
  });
};

const remove = (row) => {
  ElMessageBox.confirm('确认删除该标签吗？', '警告').then(async () => {
    await api.deleteTag(row.id);
    ElMessage.success('删除成功');
    fetchData();
  });
};

onMounted(fetchData);
</script>
