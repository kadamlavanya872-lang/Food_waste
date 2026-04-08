// Utility to show toast notifications
const showToast = (message, type = 'success') => {
  let container = document.querySelector('.toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'toast-container';
    document.body.appendChild(container);
  }
  
  const toast = document.createElement('div');
  toast.className = 'toast';
  toast.style.borderLeftColor = type === 'error' ? 'var(--danger)' : 'var(--primary)';
  toast.innerText = message;
  
  container.appendChild(toast);
  
  setTimeout(() => {
    toast.style.opacity = '0';
    setTimeout(() => toast.remove(), 300);
  }, 3000);
};

// API calls wrapper
const apiFetch = async (url, options = {}) => {
  const headers = {
    'Content-Type': 'application/json',
    ...options.headers
  };
  
  try {
    // credentials: 'same-origin' allows PHP Session Cookies to be passed back and forth
    const response = await fetch(url, { ...options, headers, credentials: 'same-origin' });
    const data = await response.json();
    if (!response.ok) throw new Error(data.message || 'Something went wrong');
    return data;
  } catch (error) {
    showToast(error.message, 'error');
    throw error;
  }
};

const handleLogout = async () => {
  try {
    await apiFetch('../api/auth.php?action=logout', { method: 'POST' });
  } catch (e) {}
  localStorage.removeItem('user');
  window.location.href = 'index.html';
};

const checkAuth = (allowedRole = null) => {
  const userStr = localStorage.getItem('user');
  if (!userStr) {
    window.location.href = 'index.html';
    return null;
  }
  const user = JSON.parse(userStr);
  if (allowedRole && user.role !== allowedRole) {
    window.location.href = `dashboard-${user.role}.html`;
    return null;
  }
  
  // Update header with welcome and logout
  const nav = document.querySelector('nav ul');
  if (nav) {
    nav.innerHTML = `
      <li>Hi, ${user.name} (${user.role})</li>
      <li><button onclick="handleLogout()" class="btn btn-outline">Logout</button></li>
    `;
  }
  return user;
};
