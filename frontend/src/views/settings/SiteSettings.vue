<template>
  <el-page-header content="站点信息" />
  <el-card shadow="never" style="margin-top: 12px">
    <el-form ref="formRef" :model="form" :rules="rules" label-width="120px" style="max-width: 640px">
      <el-form-item label="网站名称" prop="name">
        <el-input v-model="form.name" />
      </el-form-item>
      <el-form-item label="LOGO">
        <el-input v-model="form.logo" placeholder="上传后填写 URL" />
      </el-form-item>
      <el-form-item label="副标题">
        <el-input v-model="form.subtitle" />
      </el-form-item>
      <el-form-item label="联系方式" prop="contact">
        <el-input v-model="form.contact" />
      </el-form-item>
      <el-form-item label="备案号">
        <el-input v-model="form.icp" />
      </el-form-item>
      <el-form-item label="网站开关">
        <el-switch v-model="form.isOpen" />
      </el-form-item>
      <el-form-item>
        <el-button type="primary" @click="submit">保存</el-button>
      </el-form-item>
    </el-form>
  </el-card>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { ElMessage } from 'element-plus';
import { api } from '../../api';

const formRef = ref();
const form = reactive({ name: '', logo: '', subtitle: '', contact: '', icp: '', isOpen: true });

const rules = {
  name: [{ required: true, message: '请输入网站名称', trigger: 'blur' }],
  contact: [{ required: true, message: '请输入联系方式', trigger: 'blur' }]
};

const load = async () => {
  const res = await api.siteSettings();
  Object.assign(form, res.data);
};

const submit = () => {
  formRef.value.validate(async (valid) => {
    if (!valid) return;
    await api.updateSite(form);
    ElMessage.success('保存成功');
  });
};

onMounted(load);
</script>
