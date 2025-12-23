<template>
  <el-page-header content="文章管理" />
  <el-card shadow="never" style="margin-top: 12px">
    <div class="table-toolbar">
      <el-button type="primary" @click="openEditor()">新建文章</el-button>
      <el-button @click="batchAction('top')">批量置顶</el-button>
      <el-button @click="batchAction('recommend')">批量推荐</el-button>
      <el-button type="danger" @click="batchAction('delete')">批量删除</el-button>
    </div>
    <el-form :inline="true" :model="filters" label-width="90px" @submit.prevent>
      <el-form-item label="标题">
        <el-input v-model="filters.keyword" placeholder="搜索标题" />
      </el-form-item>
      <el-form-item label="状态">
        <el-select v-model="filters.status" placeholder="全部">
          <el-option label="全部" value="" />
          <el-option label="草稿" value="draft" />
          <el-option label="已发布" value="published" />
          <el-option label="回收站" value="recycled" />
        </el-select>
      </el-form-item>
      <el-button type="primary" @click="fetchData">筛选</el-button>
    </el-form>
    <el-table :data="list" style="width: 100%" @selection-change="handleSelection">
      <el-table-column type="selection" width="55" />
      <el-table-column prop="title" label="标题" min-width="160" />
      <el-table-column prop="category" label="分类" width="100" />
      <el-table-column prop="status" label="状态" width="90" />
      <el-table-column prop="isTop" label="置顶" width="70">
        <template #default="scope">
          <el-tag v-if="scope.row.isTop" type="success">是</el-tag>
          <el-tag v-else type="info">否</el-tag>
        </template>
      </el-table-column>
      <el-table-column prop="isRecommend" label="推荐" width="70">
        <template #default="scope">
          <el-tag v-if="scope.row.isRecommend" type="warning">是</el-tag>
          <el-tag v-else type="info">否</el-tag>
        </template>
      </el-table-column>
      <el-table-column label="操作" width="200">
        <template #default="scope">
          <el-button type="primary" link @click="openEditor(scope.row)">编辑</el-button>
          <el-button type="danger" link @click="handleDelete(scope.row)">删除</el-button>
        </template>
      </el-table-column>
    </el-table>
    <el-pagination
      v-model:current-page="pagination.page"
      v-model:page-size="pagination.pageSize"
      :total="pagination.total"
      layout="prev, pager, next, jumper"
      style="margin-top: 12px"
      @current-change="fetchData"
    />
  </el-card>

  <el-dialog v-model="editorVisible" :title="editorTitle" width="900px">
    <el-form ref="articleFormRef" :model="form" :rules="rules" label-width="100px">
      <el-form-item label="标题" prop="title">
        <el-input v-model="form.title" placeholder="请输入标题" />
      </el-form-item>
      <el-form-item label="分类" prop="category">
        <el-select v-model="form.category" placeholder="请选择分类">
          <el-option label="产品动态" value="产品动态" />
          <el-option label="技术分享" value="技术分享" />
        </el-select>
      </el-form-item>
      <el-form-item label="标签">
        <el-select v-model="form.tags" multiple placeholder="请选择标签">
          <el-option label="CMS" value="CMS" />
          <el-option label="Vue3" value="Vue3" />
        </el-select>
      </el-form-item>
      <el-form-item label="状态" prop="status">
        <el-radio-group v-model="form.status">
          <el-radio-button label="draft">草稿</el-radio-button>
          <el-radio-button label="published">已发布</el-radio-button>
        </el-radio-group>
      </el-form-item>
      <el-form-item label="封面图">
        <el-upload
          drag
          action="/api/admin/media/upload"
          :auto-upload="false"
          :on-change="handleCoverChange"
        >
          <el-icon class="el-icon--upload"><upload-filled /></el-icon>
          <div class="el-upload__text">拖拽或点击上传</div>
        </el-upload>
      </el-form-item>
      <el-form-item label="内容" prop="content">
        <RichTextEditor v-model="form.content" />
      </el-form-item>
    </el-form>
    <template #footer>
      <el-button @click="editorVisible = false">取消</el-button>
      <el-button type="primary" @click="submitForm">保存</el-button>
    </template>
  </el-dialog>
</template>

<script setup>
import { onMounted, reactive, ref } from 'vue';
import { ElMessage, ElMessageBox } from 'element-plus';
import { UploadFilled } from '@element-plus/icons-vue';
import { api } from '../../api';
import RichTextEditor from '../../components/RichTextEditor.vue';

const list = ref([]);
const selection = ref([]);
const pagination = reactive({ page: 1, pageSize: 10, total: 0 });
const filters = reactive({ keyword: '', status: '' });
const editorVisible = ref(false);
const editorTitle = ref('新建文章');
const articleFormRef = ref();
const form = reactive({
  id: null,
  title: '',
  category: '',
  tags: [],
  status: 'draft',
  cover: '',
  content: ''
});

const rules = {
  title: [{ required: true, message: '请输入标题', trigger: 'blur' }],
  category: [{ required: true, message: '请选择分类', trigger: 'change' }],
  status: [{ required: true, message: '请选择状态', trigger: 'change' }],
  content: [{ required: true, message: '请输入内容', trigger: 'blur' }]
};

const fetchData = async () => {
  const res = await api.articles({ ...filters, page: pagination.page });
  list.value = res.data.list;
  pagination.total = res.data.pagination.total;
};

const openEditor = (row) => {
  editorTitle.value = row ? '编辑文章' : '新建文章';
  Object.assign(form, row || { id: null, title: '', category: '', tags: [], status: 'draft', cover: '', content: '' });
  editorVisible.value = true;
};

const submitForm = () => {
  articleFormRef.value.validate(async (valid) => {
    if (!valid) return;
    if (form.id) {
      await api.updateArticle(form.id, form);
    } else {
      await api.createArticle(form);
    }
    ElMessage.success('保存成功');
    editorVisible.value = false;
    fetchData();
  });
};

const handleDelete = (row) => {
  ElMessageBox.confirm('确定删除该文章吗？', '提示').then(async () => {
    await api.deleteArticle(row.id);
    ElMessage.success('已删除');
    fetchData();
  });
};

const handleSelection = (val) => {
  selection.value = val;
};

const batchAction = (type) => {
  if (!selection.value.length) return ElMessage.warning('请选择文章');
  ElMessageBox.confirm(`确定对选中 ${selection.value.length} 篇文章执行 ${type} 操作？`, '二次确认').then(async () => {
    await api.batchArticle({ type, ids: selection.value.map((i) => i.id) });
    ElMessage.success('批量操作完成');
    fetchData();
  });
};

const handleCoverChange = (file) => {
  form.cover = file.name;
};

onMounted(fetchData);
</script>
