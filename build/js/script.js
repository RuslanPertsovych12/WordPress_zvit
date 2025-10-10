document.addEventListener('DOMContentLoaded', () => {
    console.log('theme/script.js loaded');
    const themeToggle = document.querySelector('.theme-toggle');
    const body = document.body;

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-theme');
            const isDark = body.classList.contains('dark-theme');
            themeToggle.textContent = isDark ? '☀️ Світла тема' : '🌙 Темна тема';
        });
    }

    const scrollToTopBtn = document.querySelector('.scroll-to-top');
    if (scrollToTopBtn) {
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 300) {
                scrollToTopBtn.style.display = 'block';
            } else {
                scrollToTopBtn.style.display = 'none';
            }
        });

        scrollToTopBtn.addEventListener('click', () => {
            window.scrollTo({
                top: 0,
                behavior: 'smooth'
            });
        });
    }

        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                }
            });
        });

        function updateActiveNavLink() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (window.pageYOffset >= (sectionTop - 200)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        }

    window.addEventListener('scroll', updateActiveNavLink);

    updateActiveNavLink();

    // Contact modal logic
    const openContactBtn = document.getElementById('open-contact-form');
    const contactModal = document.getElementById('contact-modal');
    const contactModalClose = document.getElementById('contact-modal-close');
    const contactModalOverlay = document.getElementById('contact-modal-overlay');
    const contactForm = document.getElementById('contact-form');

        function openContactModal() {
            if (!contactModal) return;
                console.log('openContactModal called');
            contactModal.classList.add('is-open');
            contactModal.setAttribute('aria-hidden', 'false');
            document.body.style.overflow = 'hidden';
            // focus the first input
            const first = contactModal.querySelector('input, textarea, button');
            if (first) first.focus();
        }

        function closeContactModal() {
            if (!contactModal) return;
            contactModal.classList.remove('is-open');
            contactModal.setAttribute('aria-hidden', 'true');
            document.body.style.overflow = '';
        }

        if (openContactBtn) {
            openContactBtn.addEventListener('click', openContactModal);
        }
        if (contactModalClose) {
            contactModalClose.addEventListener('click', closeContactModal);
        }
        if (contactModalOverlay) {
            contactModalOverlay.addEventListener('click', closeContactModal);
        }

    // close on ESC
    document.addEventListener('keydown', (e) => {
        if (e.key === 'Escape') closeContactModal();
    });

    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            // simple demo behaviour: close modal and reset
            closeContactModal();
            contactForm.reset();
            alert('Message sent (demo)');
        });
    }
});
