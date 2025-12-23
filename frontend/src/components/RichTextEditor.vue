<template>
  <div class="editor-wrap">
    <Toolbar :editor="editorRef" mode="simple" />
    <Editor
      v-model="value"
      :defaultConfig="editorConfig"
      mode="simple"
      style="border: 1px solid #e4e7ed; min-height: 240px"
      @onCreated="handleCreated"
    />
  </div>
</template>

<script setup>
import { shallowRef } from 'vue';
import { Editor, Toolbar } from '@wangeditor/editor-for-vue';
import '@wangeditor/editor/dist/css/style.css';

const props = defineProps({
  modelValue: {
    type: String,
    default: ''
  }
});

const emit = defineEmits(['update:modelValue']);
const editorRef = shallowRef();
const value = defineModel({
  type: String,
  default: ''
});

const editorConfig = {
  placeholder: '请输入文章内容...'
};

const handleCreated = (editor) => {
  editorRef.value = editor;
};
</script>

<style scoped>
.editor-wrap {
  background: #fff;
}
</style>
