// FITZONE ADMIN DASHBOARD JS
document.addEventListener('DOMContentLoaded', function () {
    // Sidebar toggle (Supports Mobile Slide-out & Desktop Collapse)
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('adminSidebar');
    const mainContent = document.querySelector('.admin-main');

    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', () => {
            if (window.innerWidth > 992) {
                // Desktop: Collapse/Expand Sidebar
                sidebar.classList.toggle('collapsed');
                if (mainContent) {
                    mainContent.classList.toggle('expanded');
                }
            } else {
                // Mobile: Slide in/out
                sidebar.classList.toggle('open');
                
                // Manage Backdrop Overlay
                let backdrop = document.querySelector('.sidebar-backdrop');
                if (sidebar.classList.contains('open')) {
                    if (!backdrop) {
                        backdrop = document.createElement('div');
                        backdrop.className = 'sidebar-backdrop';
                        document.body.appendChild(backdrop);
                        // Trigger reflow
                        backdrop.offsetWidth;
                    }
                    backdrop.classList.add('show');
                    
                    // Close sidebar when clicking backdrop
                    backdrop.addEventListener('click', () => {
                        sidebar.classList.remove('open');
                        backdrop.classList.remove('show');
                    });
                } else if (backdrop) {
                    backdrop.classList.remove('show');
                }
            }
        });
    }

    // Close mobile sidebar on window resize if open
    window.addEventListener('resize', () => {
        if (window.innerWidth > 992) {
            if (sidebar) {
                sidebar.classList.remove('open');
            }
            const backdrop = document.querySelector('.sidebar-backdrop');
            if (backdrop) {
                backdrop.classList.remove('show');
            }
        }
    });

    // Auto-dismiss alerts after 5 seconds
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            const bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        }, 5000);
    });

    // Confirm delete actions
    document.querySelectorAll('.btn-delete').forEach(btn => {
        btn.addEventListener('click', function (e) {
            if (!confirm('Are you sure you want to delete this item? This action cannot be undone.')) {
                e.preventDefault();
            }
        });
    });

    // File input image preview
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function () {
            const previewId = this.dataset.preview;
            const preview = document.getElementById(previewId);
            if (preview && this.files[0]) {
                const reader = new FileReader();
                reader.onload = e => { 
                    preview.src = e.target.result; 
                    preview.style.display = 'block'; 
                };
                reader.readAsDataURL(this.files[0]);
            }
        });
    });

    // ===== ADMIN THEME SWITCHER LOGIC =====
    const themeButtons = document.querySelectorAll('[data-set-theme]');
    const currentTheme = localStorage.getItem('admin_theme') || 'crimson';

    function applyTheme(themeName) {
        document.documentElement.setAttribute('data-theme', themeName);
        document.body.setAttribute('data-theme', themeName);
        localStorage.setItem('admin_theme', themeName);

        themeButtons.forEach(btn => {
            const isMatch = btn.getAttribute('data-set-theme') === themeName;
            const checkIcon = btn.querySelector('.theme-check-icon');
            if (isMatch) {
                btn.classList.add('active');
                if (checkIcon) checkIcon.classList.remove('d-none');
            } else {
                btn.classList.remove('active');
                if (checkIcon) checkIcon.classList.add('d-none');
            }
        });
    }

    applyTheme(currentTheme);

    themeButtons.forEach(btn => {
        btn.addEventListener('click', function () {
            const selectedTheme = this.getAttribute('data-set-theme');
            applyTheme(selectedTheme);
        });
    });
});
