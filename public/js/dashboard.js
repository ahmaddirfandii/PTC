document.addEventListener('DOMContentLoaded', function () {
    // Mobile menu toggle
    const mobileMenuButton = document.getElementById('mobile-menu-button');
    const sidebar = document.getElementById('sidebar');
    const sidebarOverlay = document.getElementById('sidebar-overlay');
    const html = document.documentElement;
    const themeColor = document.body.getAttribute('data-theme-color') || 'blue';
    
    // Function to close sidebar
    function closeSidebar() {
        if (!sidebar) return;
        
        sidebar.classList.add('-translate-x-full');
        if (sidebarOverlay) {
            sidebarOverlay.classList.add('hidden');
        }
        html.classList.remove('overflow-hidden');
        document.body.classList.remove('overflow-hidden');
    }
    
    // Function to open sidebar
    function openSidebar() {
        if (!sidebar) return;
        
        sidebar.classList.remove('-translate-x-full');
        if (sidebarOverlay) {
            sidebarOverlay.classList.remove('hidden');
        }
        html.classList.add('overflow-hidden');
        document.body.classList.add('overflow-hidden');
    }
    
    // Toggle sidebar when mobile menu button is clicked
    if (mobileMenuButton && sidebar) {
        mobileMenuButton.addEventListener('click', function(e) {
            e.stopPropagation();
            if (sidebar.classList.contains('-translate-x-full')) {
                openSidebar();
            } else {
                closeSidebar();
            }
        });
    }
    
    // Close sidebar with X button
    const closeSidebarBtn = document.getElementById('close-sidebar');
    if (closeSidebarBtn) {
        closeSidebarBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            closeSidebar();
        });
    }
    
    // Close sidebar when overlay is clicked
    if (sidebarOverlay) {
        sidebarOverlay.addEventListener('click', function(e) {
            e.stopPropagation();
            closeSidebar();
        });
    }
    
    // Close sidebar when escape key is pressed
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && sidebar && !sidebar.classList.contains('-translate-x-full')) {
            closeSidebar();
        }
    });
    
    // Handle window resize
    let resizeTimer;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimer);
        resizeTimer = setTimeout(function() {
            if (window.innerWidth >= 1024) { // lg breakpoint
                // Reset styles on desktop
                if (sidebar) {
                    sidebar.classList.remove('-translate-x-full');
                }
                if (sidebarOverlay) {
                    sidebarOverlay.classList.add('hidden');
                }
                html.classList.remove('overflow-hidden');
                document.body.classList.remove('overflow-hidden');
            } else if (sidebar && !sidebar.classList.contains('-translate-x-full')) {
                // Ensure overflow is hidden when sidebar is open on mobile
                html.classList.add('overflow-hidden');
                document.body.classList.add('overflow-hidden');
            }
        }, 100);
    });

    // Handle sidebar item clicks
    function handleSidebarItemClick(e) {
        const targetId = this.getAttribute('href');
        if (!targetId || !targetId.startsWith('#')) return;
        
        e.preventDefault();
        const targetSection = document.querySelector(targetId);
        if (targetSection) {
            // Close sidebar on mobile after clicking an item
            if (window.innerWidth < 1024) {
                closeSidebar();
            }
            
            // Smooth scroll to the section
            window.scrollTo({
                top: targetSection.offsetTop - 90, // Adjust for header
                behavior: 'smooth'
            });
        }
    }
    
    // Add click event listeners to all sidebar items
    document.querySelectorAll('.status-nav-item').forEach(item => {
        item.addEventListener('click', handleSidebarItemClick);
    });

    // Handle active state of sidebar menu items based on scroll position
    const navItems = document.querySelectorAll('.status-nav-item');
    const sections = document.querySelectorAll('section[id]');
    let isScrolling = false;
    
    function setActiveNavItem() {
        if (isScrolling) return;
        
        const scrollY = window.scrollY + 100; // Add offset to account for fixed header
        let currentSection = null;
        
        // Find which section is currently in view
        sections.forEach(section => {
            const sectionTop = section.offsetTop;
            const sectionHeight = section.offsetHeight;
            const sectionId = section.getAttribute('id');
            
            if (scrollY >= sectionTop && (currentSection === null || sectionTop > currentSection.offsetTop)) {
                currentSection = section;
            }
        });
        
        if (currentSection) {
            const sectionId = currentSection.getAttribute('id');
            const themeColor = document.body.getAttribute('data-theme-color') || 'blue';
            
            // Remove active class from all nav items
            navItems.forEach(item => {
                item.classList.remove(`bg-${themeColor}-50`, `text-${themeColor}-600`);
                const indicator = item.querySelector('.nav-indicator');
                const icon = item.querySelector('svg');
                if (indicator) {
                    indicator.classList.remove(`bg-${themeColor}-600`);
                }
                if (icon) {
                    icon.classList.remove(`text-${themeColor}-500`);
                    icon.classList.add('text-gray-400');
                }
            });
            
            // Add active class to current nav item
            const activeItem = document.querySelector(`.status-nav-item[data-target="${sectionId}"]`);
            if (activeItem) {
                activeItem.classList.add(`bg-${themeColor}-50`, `text-${themeColor}-600`);
                const indicator = activeItem.querySelector('.nav-indicator');
                const icon = activeItem.querySelector('svg');
                if (indicator) {
                    indicator.classList.add(`bg-${themeColor}-600`);
                }
                if (icon) {
                    icon.classList.remove('text-gray-400');
                    icon.classList.add(`text-${themeColor}-500`);
                }
                
                // Close sidebar on mobile after clicking a menu item
                if (window.innerWidth < 1024) {
                    closeSidebar();
                }
            }
        }
    }
    
    // Set initial active state
    setActiveNavItem();
    
    // Update active state on scroll
    window.addEventListener('scroll', setActiveNavItem);
    
    // Handle clicks on nav items for smooth scrolling
    navItems.forEach(item => {
        item.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('data-target');
            const targetSection = document.getElementById(targetId);
            
            if (!targetSection) return;
            
            if (targetSection) {
                e.preventDefault();
                window.scrollTo({
                    top: targetSection.offsetTop - 50,
                    behavior: 'smooth'
                });
                
                // Close sidebar on mobile after clicking a nav item
                if (window.innerWidth < 1024) {
                    closeSidebar();
                }
            }
        });
    });

    // Kuesioner form toggle functionality
    const toggleFormBtn = document.getElementById('toggleForm');
    const toggleEditFormBtn = document.getElementById('toggleEditForm');
    const cancelFormBtn = document.getElementById('cancelForm');
    const kuesionerForm = document.getElementById('kuesionerForm');
    
    if (toggleFormBtn) {
        toggleFormBtn.addEventListener('click', function() {
            kuesionerForm.style.display = 'block';
            toggleFormBtn.parentElement.parentElement.style.display = 'none';
        });
    }
    
    if (toggleEditFormBtn) {
        toggleEditFormBtn.addEventListener('click', function() {
            kuesionerForm.style.display = 'block';
            toggleEditFormBtn.parentElement.style.display = 'none';
        });
    }
    
    if (cancelFormBtn) {
        cancelFormBtn.addEventListener('click', function() {
            kuesionerForm.style.display = 'none';
            if (toggleFormBtn) {
                toggleFormBtn.parentElement.parentElement.style.display = 'block';
            }
            if (toggleEditFormBtn) {
                toggleEditFormBtn.parentElement.style.display = 'flex';
            }
        });
    }

    // Show success popup for kuesioner submission if needed
    if (document.body.hasAttribute('data-kuesioner-terisi')) {
        // Show success pop-up
        const popup = document.createElement('div');
        popup.className = 'fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50';
        popup.innerHTML = `
            <div class="bg-white p-6 rounded-lg shadow-lg text-center animate-fadeInUp">
                <div class="mb-4 text-green-500">
                    <svg class="w-20 h-20 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
                <h2 class="text-2xl font-bold mb-4 text-gray-800">Kuesioner Terisi</h2>
                <p class="mb-6 text-gray-600">Terima kasih telah mengisi kuesioner. Data Anda telah kami terima.</p>
                <button id="close-popup" class="px-4 py-2 bg-green-600 text-white rounded-md hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2">
                    Tutup
                </button>
            </div>
        `;
        document.body.appendChild(popup);
        
        document.getElementById('close-popup').addEventListener('click', function() {
            popup.classList.add('animate-fadeOutDown');
            setTimeout(() => {
                popup.remove();
            }, 300);
        });
        
        // Auto-close after 5 seconds
        setTimeout(() => {
            if (document.body.contains(popup)) {
                popup.classList.add('animate-fadeOutDown');
                setTimeout(() => {
                    popup.remove();
                }, 300);
            }
        }, 5000);
    }
});

/* Animation styles */
document.addEventListener('DOMContentLoaded', function() {
    // Add styles if they don't exist
    if (!document.querySelector('#dashboard-animation-styles')) {
        const style = document.createElement('style');
        style.id = 'dashboard-animation-styles';
        style.textContent = `
            @keyframes fadeInUp {
                from {
                    opacity: 0;
                    transform: translate3d(0, 30px, 0);
                }
                to {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
            }
            
            @keyframes fadeOutDown {
                from {
                    opacity: 1;
                    transform: translate3d(0, 0, 0);
                }
                to {
                    opacity: 0;
                    transform: translate3d(0, 30px, 0);
                }
            }
            
            .animate-fadeInUp {
                animation: fadeInUp 0.3s ease-out;
            }
            
            .animate-fadeOutDown {
                animation: fadeOutDown 0.3s ease-in forwards;
            }
            
            /* Subtle hover scale effect */
            .hover\\:scale-102:hover {
                transform: scale(1.02);
            }
        `;
        document.head.appendChild(style);
    }
});
