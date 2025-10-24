// Admin JavaScript - Modern and Clean
document.addEventListener('DOMContentLoaded', function() {
    
    // Mobile Sidebar Toggle (RTL - slides right)
    const sidebarToggles = document.querySelectorAll('.sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    
    if (sidebar && sidebarToggles.length > 0) {
        // Create backdrop
        const backdrop = document.createElement('div');
        backdrop.id = 'sidebar-backdrop';
        backdrop.className = 'fixed inset-0 bg-black/50 z-40 hidden';
        document.body.appendChild(backdrop);
        
        // Toggle sidebar (translate-x-full for RTL - moves to right when hidden)
        sidebarToggles.forEach(toggle => {
            toggle.addEventListener('click', () => {
                sidebar.classList.toggle('translate-x-full');
                backdrop.classList.toggle('hidden');
            });
        });
        
        // Close on backdrop click
        backdrop.addEventListener('click', () => {
            sidebar.classList.add('translate-x-full');
            backdrop.classList.add('hidden');
        });
    }
    
    // Real-time Clock
    function updateClock() {
        const clockElement = document.getElementById('current-time');
        if (clockElement) {
            const now = new Date();
            const hours = String(now.getHours()).padStart(2, '0');
            const minutes = String(now.getMinutes()).padStart(2, '0');
            clockElement.textContent = `${hours}:${minutes}`;
        }
    }
    
    // Update clock immediately and then every minute
    updateClock();
    setInterval(updateClock, 60000);
    
    // Add smooth scroll behavior
    document.documentElement.style.scrollBehavior = 'smooth';
    
    // Initialize Feather Icons
    if (typeof feather !== 'undefined') {
        feather.replace();
        
        // Re-initialize icons after a short delay for dynamic content
        setTimeout(() => {
            feather.replace();
        }, 100);
    }
    
    // Add subtle animations to navbar on scroll
    let lastScroll = 0;
    const navbar = document.querySelector('nav');
    
    if (navbar) {
        window.addEventListener('scroll', () => {
            const currentScroll = window.pageYOffset;
            
            if (currentScroll > 20) {
                navbar.classList.add('shadow-lg');
            } else {
                navbar.classList.remove('shadow-lg');
                navbar.classList.add('shadow-md');
            }
            
            lastScroll = currentScroll;
        });
    }
    
    // Ensure Bootstrap dropdowns work properly
    // This ensures dropdown closes when clicking outside
    document.addEventListener('click', function(event) {
        const dropdowns = document.querySelectorAll('.dropdown-menu.show');
        dropdowns.forEach(dropdown => {
            const button = dropdown.previousElementSibling;
            if (!dropdown.contains(event.target) && !button.contains(event.target)) {
                const bsDropdown = bootstrap.Dropdown.getInstance(button);
                if (bsDropdown) {
                    bsDropdown.hide();
                }
            }
        });
    });
});
