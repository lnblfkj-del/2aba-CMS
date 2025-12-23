<template>
  <el-page-header content="SEO 设置" />
  <el-card shadow="never" style="margin-top: 12px">
    <el-form :model="form" label-width="140px" ref="formRef" style="max-width: 720px">
      <el-form-item label="全局标题">
        <el-input v-model="form.title" />
      </el-form-item>
      <el-form-item label="关键词">
        <el-input v-model="form.keywords" />
      </el-form-item>
      <el-form-item label="描述">
        <el-input type="textarea" v-model="form.description" />
      </el-form-item>
      <el-form-item label="404 文案">
        <el-input type="textarea" v-model="form.notFoundContent" />
      </el-form-item>
      <el-divider>首页 SEO</el-divider>
      <el-form-item label="首页标题">
        <el-input v-model="form.homeSeo.title" />
      </el-form-item>
      <el-form-item label="首页关键词">
        <el-input v-model="form.homeSeo.keywords" />
      </el-form-item>
      <el-form-item label="首页描述">
        <el-input type="textarea" v-model="form.homeSeo.description" />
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
const form = reactive({
  title: '',
  keywords: '',
  description: '',
  notFoundContent: '',
  homeSeo: { title: '', keywords: '', description: '' }
});

const load = async () => {
  const res = await api.seoSettings();
  Object.assign(form, res.data);
};

const submit = async () => {
  await api.updateSeo(form);
  ElMessage.success('保存成功');
};

onMounted(load);
</script>
