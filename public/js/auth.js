// Authentication — интеграция с Laravel API (Sanctum)
const API_BASE = (typeof window !== 'undefined' && window.API_BASE) ? window.API_BASE : '/api/v1';

class AuthManager {
    constructor() {
        this.currentUser = null;
        this.currentRole = null;
        this.token = localStorage.getItem('mes_token');
        this.init();
    }

    init() {
        const savedUser = localStorage.getItem('currentUser');
        const savedRole = localStorage.getItem('currentRole');

        if (this.token && savedUser && savedRole) {
            this.currentUser = savedUser;
            this.currentRole = savedRole;
            this.updateUI();
        } else if (!this.isLoginPage()) {
            window.location.href = (typeof window !== 'undefined' && window.APP_URL) ? window.APP_URL + '/login' : '/login';
        }
    }

    isLoginPage() {
        return typeof window !== 'undefined' && (window.location.pathname === '/login' || window.location.pathname.endsWith('/login'));
    }

    getAuthHeaders() {
        const headers = { 'Content-Type': 'application/json', 'Accept': 'application/json' };
        if (this.token) headers['Authorization'] = 'Bearer ' + this.token;
        return headers;
    }

    async login(email, password, role) {
        const loginUrl = API_BASE + '/login';
        const btn = document.getElementById('loginBtn');
        const errEl = document.getElementById('loginError');
        if (btn) btn.disabled = true;
        if (errEl) { errEl.style.display = 'none'; errEl.textContent = ''; }

        try {
            const res = await fetch(loginUrl, {
                method: 'POST',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
                body: JSON.stringify({ email: email, password: password })
            });
            const data = await res.json();

            if (!res.ok) {
                const msg = (data.errors && data.errors.email) ? data.errors.email[0] : (data.message || 'Ошибка входа');
                if (errEl) { errEl.textContent = msg; errEl.style.display = 'block'; }
                if (btn) btn.disabled = false;
                return false;
            }

            const token = data.data && data.data.token;
            const user = data.data && data.data.user;
            if (token) {
                this.token = token;
                localStorage.setItem('mes_token', token);
            }
            this.currentUser = (user && user.name) ? user.name : email;
            this.currentRole = role ? this.getRoleDisplayName(role) : (user && user.role && user.role.display_name) ? user.role.display_name : 'Пользователь';
            localStorage.setItem('currentUser', this.currentUser);
            localStorage.setItem('currentRole', this.currentRole);
            this.updateUI();
            window.location.href = (typeof window !== 'undefined' && window.APP_URL) ? window.APP_URL + '/' : '/';
            return true;
        } catch (e) {
            if (errEl) { errEl.textContent = 'Ошибка сети. Проверьте, что сервер запущен.'; errEl.style.display = 'block'; }
            if (btn) btn.disabled = false;
            return false;
        }
    }

    getRoleDisplayName(role) {
        const map = { 'technologist': 'Технолог/Инженер', 'manager': 'Менеджер производства', 'quality': 'Специалист ОТК' };
        return map[role] || role;
    }

    logout() {
        const url = API_BASE + '/logout';
        fetch(url, { method: 'POST', headers: this.getAuthHeaders() }).catch(() => {});
        this.token = null;
        this.currentUser = null;
        this.currentRole = null;
        localStorage.removeItem('mes_token');
        localStorage.removeItem('currentUser');
        localStorage.removeItem('currentRole');
        window.location.href = (typeof window !== 'undefined' && window.APP_URL) ? window.APP_URL + '/login' : '/login';
    }

    switchRole(role) {
        const roleMap = {
            'technologist': { name: 'Технолог', role: 'Технолог/Инженер' },
            'manager': { name: 'Менеджер', role: 'Менеджер производства' },
            'quality': { name: 'Специалист ОТК', role: 'Специалист ОТК' }
        };
        if (roleMap[role]) {
            this.currentUser = roleMap[role].name;
            this.currentRole = roleMap[role].role;
            localStorage.setItem('currentUser', this.currentUser);
            localStorage.setItem('currentRole', this.currentRole);
            this.updateUI();
        }
    }

    updateUI() {
        document.querySelectorAll('#currentUser').forEach(el => { if (el) el.textContent = this.currentUser || '—'; });
        document.querySelectorAll('#currentRole').forEach(el => { if (el) el.textContent = this.currentRole || '—'; });
        this.updateNavigation();
    }

    updateNavigation() {
        const navLinks = document.querySelectorAll('.nav-link');
        if (this.currentRole === 'Менеджер производства') {
            navLinks.forEach(link => {
                if (link.getAttribute('href') && (link.getAttribute('href').endsWith('/operations') || link.getAttribute('href').endsWith('/quality')))
                    link.style.display = 'none';
            });
        } else if (this.currentRole === 'Специалист ОТК') {
            navLinks.forEach(link => {
                if (link.getAttribute('href') && link.getAttribute('href').endsWith('/operations'))
                    link.style.display = 'none';
            });
        }
    }

    getCurrentRole() { return this.currentRole; }
    getCurrentUser() { return this.currentUser; }
}

const authManager = new AuthManager();

document.addEventListener('DOMContentLoaded', function () {
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (e) {
            e.preventDefault();
            const email = document.getElementById('email');
            const username = document.getElementById('username');
            const passwordEl = document.getElementById('password');
            const roleEl = document.getElementById('role');
            const emailVal = (email ? email.value : (username ? username.value : '')).trim();
            const password = passwordEl ? passwordEl.value : '';
            const role = roleEl ? roleEl.value : 'technologist';
            authManager.login(emailVal, password, role);
        });
    }
});

function switchRole(role) { authManager.switchRole(role); }
function logout() { authManager.logout(); }
