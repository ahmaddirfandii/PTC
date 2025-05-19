document.addEventListener('DOMContentLoaded', function() {
    // Fungsi untuk scroll ke section dengan offset
    function scrollToSection(hash) {
        const section = document.querySelector(hash);
        if (!section) return;
        
        const headerOffset = 80; // Sesuaikan dengan tinggi navbar
        const elementPosition = section.getBoundingClientRect().top;
        const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

        window.scrollTo({
            top: offsetPosition,
            behavior: 'smooth'
        });
    }

    // Fungsi untuk menangani klik pada menu navigasi
    function handleNavClick(event) {
        const target = event.target.closest('a[href^="#"]');
        if (!target) return;
        
        const href = target.getAttribute('href');
        if (href === '#' || href === '') return;
        
        event.preventDefault();
        
        // Jika sudah di halaman beranda, scroll ke section
        if (window.location.pathname === '/') {
            scrollToSection(href);
            // Update URL tanpa reload halaman
            history.pushState(null, null, href);
        } else {
            // Jika tidak di halaman beranda, arahkan ke beranda dengan hash
            window.location.href = '/' + href;
        }
    }
    
    // Inisialisasi navbar
    function initNavbar() {
        const navbar = document.querySelector('nav');
        if (!navbar) return;
        
        // Set style navbar
        navbar.style.position = 'fixed';
        navbar.style.top = '0';
        navbar.style.left = '0';
        navbar.style.right = '0';
        navbar.style.zIndex = '1000';
        navbar.style.background = 'rgba(255, 255, 255, 0.98)';
        navbar.style.backdropFilter = 'blur(8px)';
        navbar.style.webkitBackdropFilter = 'blur(8px)';
        navbar.style.boxShadow = '0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06)';
        
        // Tambahkan padding body untuk mengkompensasi navbar fixed
        document.body.style.paddingTop = navbar.offsetHeight + 'px';
        
        // Tambahkan event listener untuk menu desktop dan mobile
        const desktopMenu = document.querySelector('.desktop-menu');
        const mobileMenu = document.querySelector('#mobile-menu .px-2');
        
        if (desktopMenu) desktopMenu.addEventListener('click', handleNavClick);
        if (mobileMenu) mobileMenu.addEventListener('click', handleNavClick);
    }
    
    // Inisialisasi navbar saat dokumen siap
    initNavbar();
    
    // Scroll to section jika ada hash di URL saat halaman dimuat
    if (window.location.hash) {
        setTimeout(() => scrollToSection(window.location.hash), 100);
    }
    
    // Handle saat menggunakan tombol back/forward browser
    window.addEventListener('popstate', function() {
        if (window.location.hash) {
            scrollToSection(window.location.hash);
        }
    });
    
    // Handle resize window
    window.addEventListener('resize', function() {
        const navbar = document.querySelector('nav');
        if (navbar) {
            document.body.style.paddingTop = navbar.offsetHeight + 'px';
        }
    });
});
