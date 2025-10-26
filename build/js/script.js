const themeToggle = document.querySelector('.theme-toggle');
        const body = document.body;

        themeToggle.addEventListener('click', () => {
            body.classList.toggle('dark-theme');
            const isDark = body.classList.contains('dark-theme');
            themeToggle.textContent = isDark ? '☀️ Світла тема' : '🌙 Темна тема';
        });

        const scrollToTopBtn = document.querySelector('.scroll-to-top');
        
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

        // Прокрутка до контактів при натисканні на кнопку "Долучитися"
        const ctaButton = document.querySelector('.cta-button');
        const contactsSection = document.querySelector('#contacts');

        ctaButton.addEventListener('click', () => {
            contactsSection.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        });

        // Відкриття модального вікна з формою контактів
        const contactButton = document.querySelector('.contact-button');
        const modal = document.getElementById('contactModal');
        const closeModal = document.querySelector('.close-modal');
        
        contactButton.addEventListener('click', () => {
            modal.style.display = 'block';
        });
        
        closeModal.addEventListener('click', () => {
            modal.style.display = 'none';
        });
        
        // Закриття модального вікна при кліку поза ним
        window.addEventListener('click', (e) => {
            if (e.target === modal) {
                modal.style.display = 'none';
            }
        });

        // Обробка відправки форми
        const contactForm = document.querySelector('.contact-form');
        contactForm.addEventListener('submit', (e) => {
            e.preventDefault();
            alert('Дякуємо за ваше повідомлення! Ми зв\'яжемося з вами найближчим часом.');
            modal.style.display = 'none';
            contactForm.reset();
        });



{/* <img src="<?php echo get_template_directory_uri(); ?>./build/photos/hero-image.png" alt="", style="width: 860px;"></img>

 <img src="<?php echo get_template_directory_uri(); ?>./build/photos/photo_8.png" alt="Олена Коваль"> */}