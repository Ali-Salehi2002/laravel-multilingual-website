// Admin JavaScript - Modern and Clean
document.addEventListener('DOMContentLoaded', function() {
    
    // Sidebar Toggle - Simple and Reliable (Works on all screen sizes)
    const sidebarToggles = document.querySelectorAll('.sidebar-toggle');
    const sidebar = document.getElementById('sidebar');
    const mainContent = document.getElementById('main-content');
    
    if (sidebar && sidebarToggles.length > 0) {
        let isOpen = false;
        
        // Create backdrop (only for mobile)
        const backdrop = document.createElement('div');
        backdrop.id = 'sidebar-backdrop';
        backdrop.className = 'fixed inset-0 bg-black/50 transition-opacity duration-300';
        backdrop.style.zIndex = '40';
        backdrop.style.opacity = '0';
        backdrop.style.pointerEvents = 'none';
        document.body.appendChild(backdrop);
        
        // Initialize based on screen size
        function initSidebar() {
            const isLargeScreen = window.innerWidth >= 1024;
            if (isLargeScreen) {
                // Desktop: sidebar open by default
                isOpen = true;
                sidebar.style.transform = ''; // Use CSS default (translateX(0) on lg)
                mainContent.style.marginRight = ''; // Use CSS default (mr-64 on lg)
                backdrop.style.opacity = '0';
                backdrop.style.pointerEvents = 'none';
            } else {
                // Mobile: sidebar closed by default
                isOpen = false;
                sidebar.style.transform = ''; // Use CSS default (translateX(100%))
                mainContent.style.marginRight = ''; // Use CSS default (no margin)
                backdrop.style.opacity = '0';
                backdrop.style.pointerEvents = 'none';
            }
        }
        
        // Toggle sidebar function
        function toggleSidebar() {
            const isLargeScreen = window.innerWidth >= 1024;
            isOpen = !isOpen;
            
            if (isOpen) {
                // Open sidebar
                sidebar.style.transform = 'translateX(0)';
                if (isLargeScreen) {
                    // Desktop: no backdrop needed
                    mainContent.style.marginRight = '16rem';
                    backdrop.style.opacity = '0';
                    backdrop.style.pointerEvents = 'none';
                } else {
                    // Mobile: show backdrop
                    mainContent.style.marginRight = '0';
                    backdrop.style.opacity = '1';
                    backdrop.style.pointerEvents = 'auto';
                }
            } else {
                // Close sidebar
                sidebar.style.transform = 'translateX(100%)';
                mainContent.style.marginRight = '0';
                backdrop.style.opacity = '0';
                backdrop.style.pointerEvents = 'none';
            }
        }
        
        // Add click listeners to all toggle buttons
        sidebarToggles.forEach(toggle => {
            toggle.addEventListener('click', toggleSidebar);
        });
        
        // Close on backdrop click
        backdrop.addEventListener('click', () => {
            if (isOpen && window.innerWidth < 1024) {
                toggleSidebar();
            }
        });
        
        // Handle window resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                initSidebar();
            }, 250);
        });
        
        // Initialize on load
        initSidebar();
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
    
    // User Dropdown - Manual Implementation (Simple and Reliable)
    const dropdownButton = document.getElementById('userDropdown');
    const dropdownMenu = document.querySelector('.dropdown-menu');
    
    if (dropdownButton && dropdownMenu) {
        // Toggle dropdown on button click
        dropdownButton.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            const isShown = dropdownMenu.classList.contains('show');
            
            if (isShown) {
                // Hide dropdown
                dropdownMenu.classList.remove('show');
                dropdownMenu.classList.add('opacity-0', 'invisible');
                dropdownMenu.classList.remove('opacity-100', 'visible');
                dropdownButton.setAttribute('aria-expanded', 'false');
            } else {
                // Show dropdown
                dropdownMenu.classList.add('show');
                dropdownMenu.classList.remove('opacity-0', 'invisible');
                dropdownMenu.classList.add('opacity-100', 'visible');
                dropdownButton.setAttribute('aria-expanded', 'true');
            }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(event) {
            if (!dropdownButton.contains(event.target) && !dropdownMenu.contains(event.target)) {
                dropdownMenu.classList.remove('show', 'opacity-100', 'visible');
                dropdownMenu.classList.add('opacity-0', 'invisible');
                dropdownButton.setAttribute('aria-expanded', 'false');
            }
        });
        
        // Close dropdown when clicking inside menu (on links)
        dropdownMenu.querySelectorAll('a').forEach(link => {
            link.addEventListener('click', function() {
                dropdownMenu.classList.remove('show', 'opacity-100', 'visible');
                dropdownMenu.classList.add('opacity-0', 'invisible');
                dropdownButton.setAttribute('aria-expanded', 'false');
            });
        });
    }
});
