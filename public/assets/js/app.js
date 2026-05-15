document.addEventListener('DOMContentLoaded', () => {
    if (typeof lucide !== 'undefined') {
        lucide.createIcons();
    }

    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    const menuToggle = document.getElementById('menuToggle');
    const sidebarClose = document.getElementById('sidebarClose');
    const notifToggle = document.getElementById('notifToggle');
    const notifDropdown = document.getElementById('notifDropdown');
    const userMenuToggle = document.getElementById('userMenuToggle');
    const userDropdown = document.getElementById('userDropdown');
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    const demoCreds = document.querySelectorAll('.demo-cred');

    function closeMenus() {
        notifDropdown?.classList.remove('show');
        userDropdown?.classList.remove('show');
    }

    menuToggle?.addEventListener('click', () => {
        sidebar?.classList.toggle('show');
        sidebarOverlay?.classList.toggle('show');
    });

    sidebarClose?.addEventListener('click', () => {
        sidebar?.classList.remove('show');
        sidebarOverlay?.classList.remove('show');
    });

    sidebarOverlay?.addEventListener('click', () => {
        sidebar?.classList.remove('show');
        sidebarOverlay?.classList.remove('show');
    });

    notifToggle?.addEventListener('click', (event) => {
        event.stopPropagation();
        const open = notifDropdown?.classList.toggle('show');
        if (open) {
            userDropdown?.classList.remove('show');
        }
    });

    userMenuToggle?.addEventListener('click', (event) => {
        event.stopPropagation();
        const open = userDropdown?.classList.toggle('show');
        if (open) {
            notifDropdown?.classList.remove('show');
        }
    });

    document.addEventListener('click', (event) => {
        if (!event.target.closest('.navbar-action') && !event.target.closest('#notifDropdown')) {
            notifDropdown?.classList.remove('show');
        }
        if (!event.target.closest('#userMenuToggle') && !event.target.closest('#userDropdown')) {
            userDropdown?.classList.remove('show');
        }
    });

    togglePassword?.addEventListener('click', () => {
        if (!passwordInput) return;
        const isPassword = passwordInput.type === 'password';
        passwordInput.type = isPassword ? 'text' : 'password';
        const eyeIcon = document.getElementById('eyeIcon');
        if (eyeIcon) {
            eyeIcon.dataset.lucide = isPassword ? 'eye-off' : 'eye';
            lucide.createIcons();
        }
    });

    demoCreds.forEach((card) => {
        card.addEventListener('click', () => {
            const email = card.dataset.email;
            const pass = card.dataset.pass;
            const emailInput = document.getElementById('email');
            const passwordInputEl = document.getElementById('password');
            if (emailInput) emailInput.value = email;
            if (passwordInputEl) passwordInputEl.value = pass;
        });
    });
});