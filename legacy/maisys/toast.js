window.showMaiToast = function (message, type) {
  let container = document.querySelector('.mai-toast-container');
  if (!container) {
    container = document.createElement('div');
    container.className = 'mai-toast-container';
    container.setAttribute('aria-live', 'polite');
    document.body.appendChild(container);
  }

  const toast = document.createElement('div');
  toast.className = `mai-toast ${type === 'error' ? 'error' : 'success'}`;
  toast.setAttribute('role', type === 'error' ? 'alert' : 'status');
  toast.textContent = String(message);
  container.appendChild(toast);

  window.setTimeout(() => {
    toast.style.opacity = '0';
    window.setTimeout(() => toast.remove(), 300);
  }, 3500);
};
