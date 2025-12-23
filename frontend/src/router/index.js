import { createRouter, createWebHistory } from 'vue-router';
import Dashboard from '../views/Dashboard.vue';
import Articles from '../views/content/Articles.vue';
import Categories from '../views/content/Categories.vue';
import Tags from '../views/content/Tags.vue';
import Comments from '../views/content/Comments.vue';
import Admins from '../views/user/Admins.vue';
import Roles from '../views/user/Roles.vue';
import FrontUsers from '../views/user/FrontUsers.vue';
import SiteSettings from '../views/settings/SiteSettings.vue';
import UploadSettings from '../views/settings/UploadSettings.vue';
import SEOSettings from '../views/settings/SEOSettings.vue';
import MediaLibrary from '../views/media/MediaLibrary.vue';
import Templates from '../views/templates/Templates.vue';
import OperationLogs from '../views/logs/OperationLogs.vue';
import LoginLogs from '../views/logs/LoginLogs.vue';

const routes = [
  { path: '/', redirect: '/admin/dashboard' },
  { path: '/admin/dashboard', component: Dashboard },
  { path: '/admin/articles', component: Articles },
  { path: '/admin/categories', component: Categories },
  { path: '/admin/tags', component: Tags },
  { path: '/admin/comments', component: Comments },
  { path: '/admin/admins', component: Admins },
  { path: '/admin/roles', component: Roles },
  { path: '/admin/front-users', component: FrontUsers },
  { path: '/admin/settings/site', component: SiteSettings },
  { path: '/admin/settings/upload', component: UploadSettings },
  { path: '/admin/settings/seo', component: SEOSettings },
  { path: '/admin/media', component: MediaLibrary },
  { path: '/admin/templates', component: Templates },
  { path: '/admin/logs/operations', component: OperationLogs },
  { path: '/admin/logs/logins', component: LoginLogs }
];

const router = createRouter({
  history: createWebHistory(),
  routes
});

export default router;
