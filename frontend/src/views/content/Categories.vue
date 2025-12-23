<template>
  <el-page-header content="分类管理" />
  <el-card shadow="never" style="margin-top: 12px">
    <div class="table-toolbar">
      <el-button type="primary" @click="openDialog()">新增分类</el-button>
    </div>
    <el-table :data="list" row-key="id" default-expand-all>
      <el-table-column prop="name" label="名称" />
      <el-table-column prop="display" label="前台显示" width="120">
        <template #default="scope">
          <el-tag :type="scope.row.display ? 'success' : 'info'">{{ scope.row.display ? '显示' : '隐藏' }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column prop="sort" label="排序" width="100" />
      <el-table-column label="操作" width="200">
        <template #default="scope">
          <el-button link type="primary" @click="openDialog(scope.row)">编辑</el-button>
          <el-button link type="danger" @click="remove(scope.row)">删除</el-button>
        </template>
      </el-table-column>
    </el-table>
  </el-card>

  <el-dialog v-model="visible" :title="dialogTitle">
    <el-form :model="form" :rules="rules" label-width="100px" ref="formRef">
      <el-form-item label="名称" prop="name">
        <el-input v-model="form.name" />
      </el-form-item>
      <el-form-item label="上级分类">
        <el-select v-model="form.parentId" placeholder="选择上级">
          <el-option label="顶级" :value="0" />
          <el-option v-for="item in list" :key="item.id" :label="item.name" :value="item.id" />
        </el-select>
      </el-form-item>
      <el-form-item label="排序">
        <el-input-number v-model="form.sort" :min="0" />
      </el-form-item>
      <el-form-item label="前台显示">
        <el-switch v-model="form.display" />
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
const dialogTitle = ref('新增分类');
const formRef = ref();
const form = reactive({ id: null, name: '', parentId: 0, display: true, sort: 0 });

const rules = {
  name: [{ required: true, message: '请输入分类名称', trigger: 'blur' }]
};

const fetchData = async () => {
  const res = await api.categories();
  list.value = res.data;
};

const openDialog = (row) => {
  dialogTitle.value = row ? '编辑分类' : '新增分类';
  Object.assign(form, row || { id: null, name: '', parentId: 0, display: true, sort: 0 });
  visible.value = true;
};

const submit = () => {
  formRef.value.validate(async (valid) => {
    if (!valid) return;
    if (form.id) {
      await api.updateCategory(form.id, form);
    } else {
      await api.createCategory(form);
    }
    ElMessage.success('保存成功');
    visible.value = false;
    fetchData();
  });
};

const remove = (row) => {
  ElMessageBox.confirm('确定删除该分类吗？', '提醒').then(async () => {
    await api.deleteCategory(row.id);
    ElMessage.success('删除成功');
    fetchData();
  });
};

onMounted(fetchData);
</script>
