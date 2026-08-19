// FITZONE USER DASHBOARD JS
document.addEventListener('DOMContentLoaded', function () {
    // Sidebar toggle (Supports Mobile Slide-out & Desktop Collapse)
    const toggleBtn = document.getElementById('sidebarToggle');
    const sidebar = document.getElementById('userSidebar');
    const mainContent = document.querySelector('.user-main');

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
                let backdrop = document.querySelector('.user-backdrop');
                if (sidebar.classList.contains('open')) {
                    if (!backdrop) {
                        backdrop = document.createElement('div');
                        backdrop.className = 'user-backdrop';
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
            const backdrop = document.querySelector('.user-backdrop');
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
});
