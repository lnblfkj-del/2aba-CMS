<template>
  <el-page-header content="管理员管理" />
  <el-card shadow="never" style="margin-top: 12px">
    <div class="table-toolbar">
      <el-button type="primary" @click="openDialog()">新增管理员</el-button>
    </div>
    <el-table :data="list">
      <el-table-column prop="username" label="账号" />
      <el-table-column prop="role" label="角色" />
      <el-table-column prop="status" label="状态" width="120">
        <template #default="scope">
          <el-tag :type="scope.row.status === 'enabled' ? 'success' : 'info'">{{ scope.row.status === 'enabled' ? '启用' : '禁用' }}</el-tag>
        </template>
      </el-table-column>
      <el-table-column label="操作" width="240">
        <template #default="scope">
          <el-button link type="primary" @click="openDialog(scope.row)">编辑</el-button>
          <el-button link @click="reset(scope.row)">重置密码</el-button>
          <el-button link type="warning" @click="toggle(scope.row)">启用/禁用</el-button>
        </template>
      </el-table-column>
    </el-table>
  </el-card>

  <el-dialog v-model="visible" :title="dialogTitle">
    <el-form :model="form" :rules="rules" ref="formRef" label-width="100px">
      <el-form-item label="账号" prop="username">
        <el-input v-model="form.username" />
      </el-form-item>
      <el-form-item label="角色" prop="role">
        <el-select v-model="form.role">
          <el-option label="Super Admin" value="Super Admin" />
          <el-option label="Editor" value="Editor" />
          <el-option label="Reviewer" value="Reviewer" />
        </el-select>
      </el-form-item>
      <el-form-item label="状态">
        <el-switch v-model="form.status" active-value="enabled" inactive-value="disabled" />
      </el-form-item>
      <el-form-item label="密码" v-if="!form.id">
        <el-input v-model="form.password" type="password" />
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
import { ElMessage } from 'element-plus';
import { api } from '../../api';

const list = ref([]);
const visible = ref(false);
const dialogTitle = ref('新增管理员');
const formRef = ref();
const form = reactive({ id: null, username: '', role: '', status: 'enabled', password: '' });

const rules = {
  username: [{ required: true, message: '请输入账号', trigger: 'blur' }],
  role: [{ required: true, message: '请选择角色', trigger: 'change' }]
};

const fetchData = async () => {
  const res = await api.admins();
  list.value = res.data;
};

const openDialog = (row) => {
  dialogTitle.value = row ? '编辑管理员' : '新增管理员';
  Object.assign(form, row || { id: null, username: '', role: '', status: 'enabled', password: '' });
  visible.value = true;
};

const submit = () => {
  formRef.value.validate(async (valid) => {
    if (!valid) return;
    if (form.id) {
      await api.updateAdmin(form.id, form);
    } else {
      await api.createAdmin(form);
    }
    ElMessage.success('保存成功');
    visible.value = false;
    fetchData();
  });
};

const reset = async (row) => {
  await api.resetAdminPwd(row.id);
  ElMessage.success('已重置密码');
};

const toggle = async (row) => {
  await api.toggleAdmin(row.id);
  ElMessage.success('状态已切换');
  fetchData();
};

onMounted(fetchData);
</script>
