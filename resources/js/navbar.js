// Navbar functionality
document.addEventListener('DOMContentLoaded', function() {
    // Mobile menu elements
    const mobileMenuButton = document.querySelector('.mobile-menu-button');
    const mobileMenu = document.querySelector('.mobile-menu');
    
    // Toggle mobile menu
    if (mobileMenuButton && mobileMenu) {
        mobileMenuButton.addEventListener('click', function(e) {
            e.stopPropagation();
            const isExpanded = this.getAttribute('aria-expanded') === 'true' || false;
            this.setAttribute('aria-expanded', !isExpanded);
            mobileMenu.classList.toggle('hidden');
            
            // Toggle icon between menu and close
            const menuIcon = this.querySelector('svg');
            if (menuIcon) {
                const menuBars = menuIcon.querySelectorAll('path');
                menuBars.forEach(bar => {
                    const d = bar.getAttribute('d');
                    if (d === 'M4 6h16M4 12h16m-7 6h7') {
                        bar.style.display = isExpanded ? 'block' : 'none';
                    } else if (d === 'M6 18L18 6M6 6l12 12') {
                        bar.style.display = isExpanded ? 'none' : 'block';
                    }
                });
            }
        });
    }

    // Handle clicks outside mobile menu and dropdowns
    document.addEventListener('click', function(e) {
        // Close mobile menu when clicking outside
        if (mobileMenu && !mobileMenu.classList.contains('hidden') && 
            !mobileMenu.contains(e.target) && 
            !mobileMenuButton.contains(e.target)) {
            mobileMenu.classList.add('hidden');
            mobileMenuButton.setAttribute('aria-expanded', 'false');
            
            // Reset menu icon
            const menuIcon = mobileMenuButton.querySelector('svg');
            if (menuIcon) {
                const menuBars = menuIcon.querySelectorAll('path');
                menuBars.forEach(bar => {
                    const d = bar.getAttribute('d');
                    if (d === 'M4 6h16M4 12h16m-7 6h7') {
                        bar.style.display = 'block';
                    } else if (d === 'M6 18L18 6M6 6l12 12') {
                        bar.style.display = 'none';
                    }
                });
            }
        }
        
        // Handle dropdowns
        const dropdownButtons = document.querySelectorAll('[x-data] button');
        dropdownButtons.forEach(button => {
            if (!button.contains(e.target)) {
                const dropdown = button.nextElementSibling;
                if (dropdown && dropdown.classList.contains('dropdown-menu')) {
                    button.setAttribute('aria-expanded', 'false');
                    dropdown.classList.add('hidden');
                }
            }
        });
    });
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#' || href === '') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                window.scrollTo({
                    top: target.offsetTop - 80, // Adjust for fixed header
                    behavior: 's'
                });
                
                // Close mobile menu if open
                if (mobileMenu && !mobileMenu.classList.contains('hidden')) {
                    mobileMenu.classList.add('hidden');
                    mobileMenuButton.setAttribute('aria-expanded', 'false');
                    
                    // Reset menu icon
                    const menuIcon = mobileMenuButton.querySelector('svg');
                    if (menuIcon) {
                        const menuBars = menuIcon.querySelectorAll('path');
                        menuBars.forEach(bar => {
                            const d = bar.getAttribute('d');
                            if (d === 'M4 6h16M4 12h16m-7 6h7') {
                                bar.style.display = 'block';
                            } else if (d === 'M6 18L18 6M6 6l12 12') {
                                bar.style.display = 'none';
                            }
                        });
                    }
                }
                
                // Update URL without page jump
                if (history.pushState) {
                    history.pushState(null, null, href);
                } else {
                    location.hash = href;
                }
            }
        });
    });
});

// Handle window resize
let resizeTimer;
window.addEventListener('resize', function() {
    const mobileMenu = document.querySelector('.mobile-menu');
    if (window.innerWidth >= 768) { // md breakpoint
        if (mobileMenu) mobileMenu.classList.remove('active');
        document.querySelectorAll('.dropdown-menu').forEach(menu => {
            menu.classList.remove('active');
        });
        document.querySelectorAll('.dropdown-toggle').forEach(btn => {
            btn.classList.remove('active');
        });
    }
    
    // Debounce resize events
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(function() {
        // Any additional resize handling can go here
    }, 250);
});
