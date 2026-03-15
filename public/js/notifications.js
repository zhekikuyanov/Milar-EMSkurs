// Notification system
function showNotification(type, title, message, duration) {
    duration = duration || 5000;
    const container = document.getElementById('notificationsContainer');
    if (!container) return;
    const icons = { info: 'info', warning: 'warning', error: 'error' };
    const notification = document.createElement('div');
    notification.className = 'notification ' + type;
    notification.innerHTML = '<div class="notification-icon"><span class="material-icons">' + (icons[type] || 'info') + '</span></div><div class="notification-content"><div class="notification-title">' + title + '</div><div class="notification-message">' + message + '</div></div><button class="notification-close" onclick="this.parentElement.remove()"><span class="material-icons">close</span></button>';
    container.appendChild(notification);
    setTimeout(() => { if (notification.parentElement) notification.remove(); }, duration);
}
document.addEventListener('DOMContentLoaded', function () {
    setTimeout(() => { showNotification('info', 'Система запущена', 'Milar MES успешно инициализирована'); }, 1500);
});
