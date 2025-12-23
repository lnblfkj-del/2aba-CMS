<template>
  <el-page-header content="上传设置" />
  <el-card shadow="never" style="margin-top: 12px">
    <el-form ref="formRef" :model="form" label-width="140px" style="max-width: 680px">
      <el-form-item label="图片格式" prop="imageTypes">
        <el-select v-model="form.imageTypes" multiple>
          <el-option label="jpg" value="jpg" />
          <el-option label="png" value="png" />
          <el-option label="webp" value="webp" />
        </el-select>
      </el-form-item>
      <el-form-item label="文件格式" prop="fileTypes">
        <el-select v-model="form.fileTypes" multiple>
          <el-option label="pdf" value="pdf" />
          <el-option label="docx" value="docx" />
        </el-select>
      </el-form-item>
      <el-form-item label="大小限制 (MB)">
        <el-input-number v-model="form.maxSizeMB" :min="1" />
      </el-form-item>
      <el-form-item label="存储方式">
        <el-radio-group v-model="form.storage">
          <el-radio-button label="local">本地</el-radio-button>
          <el-radio-button label="oss">OSS</el-radio-button>
        </el-radio-group>
      </el-form-item>
      <el-form-item label="存储路径">
        <el-input v-model="form.path" />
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
const form = reactive({ imageTypes: [], fileTypes: [], maxSizeMB: 10, storage: 'local', path: 'uploads/' });

const load = async () => {
  const res = await api.uploadSettings();
  Object.assign(form, res.data);
};

const submit = async () => {
  await api.updateUpload(form);
  ElMessage.success('保存成功');
};

onMounted(load);
</script>
