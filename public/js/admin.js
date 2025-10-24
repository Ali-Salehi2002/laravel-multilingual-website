// Admin JavaScript - Modern and Clean
document.addEventListener('DOMContentLoaded', function() {
    
    // Hide Preloader
    const preloader = document.getElementById('preloader');
    if (preloader) {
        // Add a small delay to ensure smooth transition
        setTimeout(() => {
            preloader.classList.add('fade-out');
            // Remove from DOM after animation
            setTimeout(() => {
                preloader.remove();
            }, 300);
        }, 200);
    }
    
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
    
    // Persian Date Display
    function updatePersianDate() {
        const persianDateElement = document.getElementById('persian-date');
        if (persianDateElement) {
            const now = new Date();
            const persianDate = gregorianToPersian(now);
            const dayNames = ['یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنج‌شنبه', 'جمعه', 'شنبه'];
            const monthNames = ['فروردین', 'اردیبهشت', 'خرداد', 'تیر', 'مرداد', 'شهریور', 'مهر', 'آبان', 'آذر', 'دی', 'بهمن', 'اسفند'];
            
            const dayName = dayNames[now.getDay()];
            const day = persianDate.day;
            const monthName = monthNames[persianDate.month - 1];
            const year = persianDate.year;
            
            persianDateElement.textContent = `${dayName} ${day} ${monthName} ${year}`;
        }
    }
    
    // Convert Gregorian to Persian (Jalali) date
    function gregorianToPersian(date) {
        let gy = date.getFullYear();
        let gm = date.getMonth() + 1;
        let gd = date.getDate();
        
        let jy, jm, jd;
        const g_d_m = [0, 31, 59, 90, 120, 151, 181, 212, 243, 273, 304, 334];
        
        if (gy > 1600) {
            jy = 979;
            gy -= 1600;
        } else {
            jy = 0;
            gy -= 621;
        }
        
        let gy2 = (gm > 2) ? (gy + 1) : gy;
        let days = (365 * gy) + (Math.floor((gy2 + 3) / 4)) - (Math.floor((gy2 + 99) / 100)) + 
                   (Math.floor((gy2 + 399) / 400)) - 80 + gd + g_d_m[gm - 1];
        
        jy += 33 * Math.floor(days / 12053);
        days %= 12053;
        jy += 4 * Math.floor(days / 1461);
        days %= 1461;
        
        if (days > 365) {
            jy += Math.floor((days - 1) / 365);
            days = (days - 1) % 365;
        }
        
        if (days < 186) {
            jm = 1 + Math.floor(days / 31);
            jd = 1 + (days % 31);
        } else {
            jm = 7 + Math.floor((days - 186) / 30);
            jd = 1 + ((days - 186) % 30);
        }
        
        return { year: jy, month: jm, day: jd };
    }
    
    // Update Persian date immediately
    updatePersianDate();
    
    // Dark Mode Toggle
    const themeToggle = document.getElementById('theme-toggle');
    
    if (themeToggle) {
        // Check current theme (already applied by inline script in head)
        const currentTheme = localStorage.getItem('theme') || 'light';
        
        // Just update the icon based on current theme
        updateThemeIcon(currentTheme);
        
        // Toggle theme on button click
        themeToggle.addEventListener('click', function() {
            const isDark = document.documentElement.classList.toggle('dark');
            
            if (isDark) {
                localStorage.setItem('theme', 'dark');
                updateThemeIcon('dark');
            } else {
                localStorage.setItem('theme', 'light');
                updateThemeIcon('light');
            }
        });
        
        // Update theme icon
        function updateThemeIcon(theme) {
            const icon = themeToggle.querySelector('i');
            if (icon) {
                if (theme === 'dark') {
                    icon.setAttribute('data-feather', 'sun');
                } else {
                    icon.setAttribute('data-feather', 'moon');
                }
                // Re-initialize feather icons
                if (typeof feather !== 'undefined') {
                    feather.replace();
                }
            }
        }
    }
    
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
