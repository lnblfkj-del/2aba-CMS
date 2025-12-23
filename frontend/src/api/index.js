import axios from 'axios';

const http = axios.create({
  baseURL: '/api/admin',
  timeout: 8000
});

http.interceptors.response.use(
  (response) => response.data,
  (error) => {
    const message = error.response?.data?.message || error.message;
    return Promise.reject(new Error(message));
  }
);

export const api = {
  dashboard: () => http.get('/dashboard/stats'),
  articles: (params) => http.get('/articles', { params }),
  createArticle: (data) => http.post('/articles', data),
  updateArticle: (id, data) => http.put(`/articles?id=${id}`, data),
  deleteArticle: (id) => http.delete(`/articles?id=${id}`),
  batchArticle: (data) => http.post('/articles/batch', data),

  categories: () => http.get('/categories'),
  createCategory: (data) => http.post('/categories', data),
  updateCategory: (id, data) => http.put(`/categories?id=${id}`, data),
  deleteCategory: (id) => http.delete(`/categories?id=${id}`),

  tags: () => http.get('/tags'),
  popularTags: () => http.get('/tags/popular'),
  createTag: (data) => http.post('/tags', data),
  updateTag: (id, data) => http.put(`/tags?id=${id}`, data),
  deleteTag: (id) => http.delete(`/tags?id=${id}`),

  comments: (params) => http.get('/comments', { params }),
  auditComment: (id, data) => http.post(`/comments/audit?id=${id}`, data),
  replyComment: (id, data) => http.post(`/comments/reply?id=${id}`, data),
  deleteComment: (id) => http.delete(`/comments?id=${id}`),

  admins: () => http.get('/admins'),
  createAdmin: (data) => http.post('/admins', data),
  updateAdmin: (id, data) => http.put(`/admins?id=${id}`, data),
  resetAdminPwd: (id) => http.post(`/admins/reset?id=${id}`),
  toggleAdmin: (id) => http.post(`/admins/toggle?id=${id}`),

  roles: () => http.get('/roles'),
  createRole: (data) => http.post('/roles', data),
  updateRole: (id, data) => http.put(`/roles?id=${id}`, data),
  deleteRole: (id) => http.delete(`/roles?id=${id}`),

  frontUsers: () => http.get('/front-users'),
  toggleFrontUser: (id) => http.post(`/front-users/toggle?id=${id}`),
  userArticles: (id) => http.get(`/front-users/articles?id=${id}`),
  userComments: (id) => http.get(`/front-users/comments?id=${id}`),

  siteSettings: () => http.get('/settings/site'),
  updateSite: (data) => http.put('/settings/site', data),
  uploadSettings: () => http.get('/settings/upload'),
  updateUpload: (data) => http.put('/settings/upload', data),
  seoSettings: () => http.get('/settings/seo'),
  updateSeo: (data) => http.put('/settings/seo', data),

  media: () => http.get('/media'),
  uploadMedia: (data) => http.post('/media/upload', data),
  deleteMedia: (id) => http.delete(`/media?id=${id}`),

  templates: () => http.get('/templates'),
  updateTemplateSettings: (data) => http.post('/templates/settings', data),
  toggleTemplate: (id) => http.post(`/templates/toggle?id=${id}`),

  operationLogs: (params) => http.get('/logs/operations', { params }),
  loginLogs: (params) => http.get('/logs/logins', { params })
};
