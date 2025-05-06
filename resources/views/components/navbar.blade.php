<nav class="bg-white shadow-sm py-4">
    <div class="container mx-auto flex items-center justify-between px-4">
        <a href="/" class="flex items-center gap-2">
            <div class="h-8 w-8 rounded-full simnaker-gradient"></div>
            <span class="text-xl font-bold text-simnaker-darkBlue">SIMNAKERPARE</span>
        </a>
        
        <div class="hidden md:flex items-center space-x-28">
            <a href="/#berita" class="nav-link text-gray-700 hover:text-simnaker-blue transition-all duration-300 relative font-medium">
                Berita
                <span class="nav-line"></span>
            </a>
            <a href="/#layanan" class="nav-link text-gray-700 hover:text-simnaker-blue transition-all duration-300 relative font-medium">
                Layanan
                <span class="nav-line"></span>
            </a>
            <a href="/#tentang" class="nav-link text-gray-700 hover:text-simnaker-blue transition-all duration-300 relative font-medium">
                Tentang Kami
                <span class="nav-line"></span>
            </a>
            <a href="/#hubungi" class="nav-link text-gray-700 hover:text-simnaker-blue transition-all duration-300 relative font-medium">
                Hubungi Kami
                <span class="nav-line"></span>
            </a>
        </div>
        
        <div class="flex items-center space-x-4">
            <a href="{{ route('login') }}" class="px-6 py-2 border-2 border-simnaker-blue text-simnaker-blue rounded-md hover:bg-simnaker-blue hover:text-white transition-all duration-300 font-medium">
                Login
            </a>
            <a href="{{ route('register') }}" class="px-6 py-2 bg-simnaker-blue text-white rounded-md hover:bg-simnaker-darkBlue transition-all duration-300 font-medium shadow-md hover:shadow-lg">
                Register
            </a>
        </div>
    </div>
</nav>

@push('styles')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap');

    .nav-link {
        font-family: 'Poppins', sans-serif;
        padding-bottom: 2px;
    }

    .nav-line {
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background-color: #2563eb;
        transition: width 0.3s ease;
    }

    .nav-link:hover .nav-line {
        width: 100%;
    }

    /* Smooth Scroll with Offset */
    html {
        scroll-behavior: smooth;
        scroll-padding-top: 5rem; /* Offset for fixed navbar */
    }

    /* Scroll Animation */
    .scroll-smooth {
        scroll-behavior: smooth;
    }

    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-fadeInUp {
        animation: fadeInUp 0.6s ease-out;
    }
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Smooth scroll with animation
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const targetId = this.getAttribute('href').substring(1);
            const targetElement = document.getElementById(targetId);
            
            if (targetElement) {
                // Add animation class to target section
                targetElement.classList.add('animate-fadeInUp');
                
                // Scroll to target
                targetElement.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
                
                // Remove animation class after animation completes
                setTimeout(() => {
                    targetElement.classList.remove('animate-fadeInUp');
                }, 1000);
            }
        });
    });
});
</script>
@endpush 