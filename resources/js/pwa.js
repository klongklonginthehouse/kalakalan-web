// Service Worker Registration for Kalakalan PWA

(function () {
  'use strict';

  // Check if service workers are supported
  if (!('serviceWorker' in navigator)) {
    console.log('[PWA] Service workers not supported');
    return;
  }

  // Register the service worker
  async function registerSW() {
    try {
      const registration = await navigator.serviceWorker.register('/sw.js', {
        scope: '/',
      });

      console.log('[PWA] Service Worker registered:', registration.scope);

      // Handle updates
      registration.addEventListener('updatefound', () => {
        const newWorker = registration.installing;
        if (!newWorker) return;

        newWorker.addEventListener('statechange', () => {
          if (newWorker.state === 'installed' && navigator.serviceWorker.controller) {
            // New version available, notify user
            showUpdateNotification(registration);
          }
        });
      });

      // Check for updates periodically
      setInterval(() => {
        registration.update().catch((err) => {
          console.warn('[PWA] Update check failed:', err);
        });
      }, 60 * 60 * 1000); // Every hour

    } catch (error) {
      console.error('[PWA] Service Worker registration failed:', error);
    }
  }

  // Show update notification to user
  function showUpdateNotification(registration) {
    // Create a simple toast/notification
    const toast = document.createElement('div');
    toast.className = 'fixed bottom-4 right-4 bg-ink text-kraft px-4 py-3 rounded-lg shadow-lg z-50 flex items-center gap-3';
    toast.innerHTML = `
      <span>A new version is available!</span>
      <button id="sw-update-btn" class="bg-leaf text-white px-3 py-1 rounded text-sm font-medium hover:opacity-90">Refresh</button>
      <button id="sw-dismiss-btn" class="text-kraft/70 hover:text-kraft">✕</button>
    `;
    document.body.appendChild(toast);

    document.getElementById('sw-update-btn').addEventListener('click', () => {
      registration.waiting?.postMessage('skipWaiting');
      window.location.reload();
    });

    document.getElementById('sw-dismiss-btn').addEventListener('click', () => {
      toast.remove();
    });

    // Auto-dismiss after 30 seconds
    setTimeout(() => toast.remove(), 30000);
  }

  // Register when page loads
  if (document.readyState === 'complete') {
    registerSW();
  } else {
    window.addEventListener('load', registerSW);
  }

  // Listen for controller change (new SW activated)
  let refreshing = false;
  navigator.serviceWorker.addEventListener('controllerchange', () => {
    if (refreshing) return;
    refreshing = true;
    window.location.reload();
  });
})();