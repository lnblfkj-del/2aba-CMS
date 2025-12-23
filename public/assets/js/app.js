const sessionKey = 'cmsSession';
const cacheKey = 'cmsCache';

const loginPanel = document.querySelector('#loginPanel');
const dashboard = document.querySelector('#dashboard');
const loginForm = document.querySelector('#loginForm');
const usernameInput = document.querySelector('#username');
const passwordInput = document.querySelector('#password');
const welcomeName = document.querySelector('#welcomeName');
const sessionInfo = document.querySelector('#sessionInfo');
const cacheStatus = document.querySelector('#cacheStatus');
const lastLogin = document.querySelector('#lastLogin');
const sessionState = document.querySelector('#sessionState');
const userStatus = document.querySelector('#userStatus');
const toast = document.querySelector('#toast');

const logoutBtn = document.querySelector('#logoutBtn');
const clearCacheBtn = document.querySelector('#clearCacheBtn');
const refreshBtn = document.querySelector('#refreshBtn');

function saveSession(username) {
  const payload = { username, loginAt: new Date().toISOString() };
  localStorage.setItem(sessionKey, JSON.stringify(payload));
  return payload;
}

function readSession() {
  const raw = localStorage.getItem(sessionKey);
  if (!raw) return null;
  try { return JSON.parse(raw); } catch (error) { return null; }
}

function clearSession() {
  localStorage.removeItem(sessionKey);
}

function fmtDate(iso) {
  if (!iso) return '--';
  return new Intl.DateTimeFormat('zh-CN', {
    dateStyle: 'medium',
    timeStyle: 'short'
  }).format(new Date(iso));
}

function togglePanels(isLoggedIn) {
  loginPanel.classList.toggle('hidden', isLoggedIn);
  dashboard.classList.toggle('hidden', !isLoggedIn);
}

function updateStatusDot(isLoggedIn) {
  const dot = userStatus.querySelector('.status-dot');
  dot.classList.toggle('online', isLoggedIn);
  dot.classList.toggle('offline', !isLoggedIn);
  userStatus.innerHTML = '';
  dot && userStatus.appendChild(dot);
  userStatus.insertAdjacentText('beforeend', isLoggedIn ? ' 已登录' : ' 未登录');
}

function showToast(message, type = 'success') {
  toast.textContent = message;
  toast.classList.remove('danger', 'success');
  toast.classList.add(type === 'danger' ? 'danger' : 'success');
  toast.style.opacity = 1;
  setTimeout(() => { toast.style.opacity = 0.4; }, 1200);
}

function generateCache() {
  const cachePayload = {
    refreshedAt: new Date().toISOString(),
    items: Math.floor(Math.random() * 8) + 3,
  };
  localStorage.setItem(cacheKey, JSON.stringify(cachePayload));
  updateCacheStatus();
}

function clearCache() {
  localStorage.removeItem(cacheKey);
  updateCacheStatus();
  showToast('缓存已清空', 'success');
}

function updateCacheStatus() {
  const cache = localStorage.getItem(cacheKey);
  if (!cache) {
    cacheStatus.textContent = '未生成';
    return;
  }
  try {
    const parsed = JSON.parse(cache);
    cacheStatus.textContent = `${fmtDate(parsed.refreshedAt)} · ${parsed.items} 条数据`;
  } catch (error) {
    cacheStatus.textContent = '状态未知';
  }
}

function updateDashboard() {
  const session = readSession();
  const isLoggedIn = Boolean(session?.username);
  togglePanels(isLoggedIn);
  updateStatusDot(isLoggedIn);

  if (!isLoggedIn) return;

  welcomeName.textContent = session.username;
  sessionInfo.textContent = `本次登录：${fmtDate(session.loginAt)}`;
  lastLogin.textContent = fmtDate(session.loginAt);
  sessionState.textContent = '活跃';
  updateCacheStatus();
  generateCache();
  showToast('欢迎回来，仪表盘已刷新');
}

loginForm.addEventListener('submit', (event) => {
  event.preventDefault();
  const username = usernameInput.value.trim();
  const password = passwordInput.value.trim();

  if (!username || !password) {
    showToast('请输入完整的账号和密码', 'danger');
    return;
  }

  saveSession(username);
  usernameInput.value = '';
  passwordInput.value = '';
  updateDashboard();
});

logoutBtn.addEventListener('click', () => {
  clearSession();
  togglePanels(false);
  updateStatusDot(false);
  showToast('已退出登录', 'success');
});

clearCacheBtn.addEventListener('click', clearCache);
refreshBtn.addEventListener('click', () => {
  generateCache();
  showToast('仪表盘数据已刷新');
});

updateDashboard();
