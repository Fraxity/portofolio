        const nav = document.getElementById('navbar');
        const toTop = document.getElementById('toTop');
        const menuBtn = document.getElementById('menuBtn');
        const mobileMenu = document.getElementById('mobileMenu');

        window.onscroll = function() {
            // Animasi Navbar saat scroll
            if (window.scrollY > 100) {
                nav.classList.add('py-4', 'shadow-2xl');
                nav.classList.remove('py-6');
                
                // Show Back to Top
                toTop.classList.remove('opacity-0', 'translate-y-10', 'invisible');
                toTop.classList.add('opacity-100', 'translate-y-0', 'visible');
            } else {
                nav.classList.add('py-6');
                nav.classList.remove('py-4', 'shadow-2xl');
                
                // Hide Back to Top
                toTop.classList.add('opacity-0', 'translate-y-10', 'invisible');
                toTop.classList.remove('opacity-100', 'translate-y-0', 'visible');
            }
        };

        toTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: 'smooth' });
        });

        // Fungsi untuk Toggle (Buka/Tutup) menu saat tombol diklik
        menuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });

        // Menutup menu otomatis setelah user mengklik salah satu link tautan
        const mobileLinks = mobileMenu.querySelectorAll('a');
        mobileLinks.forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.add('hidden');
            });
        });