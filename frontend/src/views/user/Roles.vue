<template>
  <el-page-header content="角色与权限" />
  <el-card shadow="never" style="margin-top: 12px">
    <div class="table-toolbar">
      <el-button type="primary" @click="openDialog()">新增角色</el-button>
    </div>
    <el-table :data="list">
      <el-table-column prop="name" label="角色" />
      <el-table-column label="权限" min-width="240">
        <template #default="scope">
          <el-tag v-for="p in scope.row.permissions" :key="p" style="margin-right: 6px">{{ p }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column label="操作" width="160">
        <template #default="scope">
          <el-button link type="primary" @click="openDialog(scope.row)">编辑</el-button>
          <el-button link type="danger" @click="remove(scope.row)">删除</el-button>
        </template>
      </el-table-column>
    </el-table>
  </el-card>

  <el-dialog v-model="visible" :title="dialogTitle">
    <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
      <el-form-item label="角色名称" prop="name">
        <el-input v-model="form.name" />
      </el-form-item>
      <el-form-item label="权限">
        <el-checkbox-group v-model="form.permissions">
          <el-checkbox label="article.*">文章</el-checkbox>
          <el-checkbox label="comment.review">评论审核</el-checkbox>
          <el-checkbox label="media.manage">媒体管理</el-checkbox>
          <el-checkbox label="settings.manage">系统设置</el-checkbox>
        </el-checkbox-group>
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
const dialogTitle = ref('新增角色');
const formRef = ref();
const form = reactive({ id: null, name: '', permissions: [] });
const rules = { name: [{ required: true, message: '请输入角色名称', trigger: 'blur' }] };

const fetchData = async () => {
  const res = await api.roles();
  list.value = res.data;
};

const openDialog = (row) => {
  dialogTitle.value = row ? '编辑角色' : '新增角色';
  Object.assign(form, row || { id: null, name: '', permissions: [] });
  visible.value = true;
};

const submit = () => {
  formRef.value.validate(async (valid) => {
    if (!valid) return;
    if (form.id) {
      await api.updateRole(form.id, form);
    } else {
      await api.createRole(form);
    }
    ElMessage.success('保存成功');
    visible.value = false;
    fetchData();
  });
};

const remove = (row) => {
  ElMessageBox.confirm('删除该角色？', '提示').then(async () => {
    await api.deleteRole(row.id);
    ElMessage.success('删除成功');
    fetchData();
  });
};

onMounted(fetchData);
</script>
