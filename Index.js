 // Hero Slider Functionality
        let slideIndex = 0;
        const slides = document.querySelectorAll('.slide');
        const dots = document.querySelectorAll('.slider-dot');
        let autoSlideInterval;

        function showSlide(index) {
            if (index >= slides.length) slideIndex = 0;
            if (index < 0) slideIndex = slides.length - 1;
            
            slides.forEach(slide => slide.classList.remove('active'));
            dots.forEach(dot => dot.classList.remove('active'));
            
            slides[slideIndex].classList.add('active');
            dots[slideIndex].classList.add('active');
        }

        function changeSlide(direction) {
            slideIndex += direction;
            showSlide(slideIndex);
            resetAutoSlide();
        }

        function currentSlide(index) {
            slideIndex = index;
            showSlide(slideIndex);
            resetAutoSlide();
        }

        function startAutoSlide() {
            autoSlideInterval = setInterval(() => {
                slideIndex++;
                showSlide(slideIndex);
            }, 6000);
        }

        function resetAutoSlide() {
            clearInterval(autoSlideInterval);
            startAutoSlide();
        }

        // Initialize slider
        showSlide(slideIndex);
        startAutoSlide();

        // Header scroll effect
        const header = document.getElementById('header');
        window.addEventListener('scroll', () => {
            if (window.pageYOffset > 100) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        });

        // Form Validation and AJAX Submission
        document.getElementById('bookingForm').addEventListener('submit', function(e) {
            e.preventDefault(); // we'll submit via fetch to avoid full-page POST

            const form = this;
            const requiredFields = form.querySelectorAll('[required]');
            let isValid = true;

            requiredFields.forEach(field => {
                if (!field.value.trim()) {
                    field.style.borderColor = '#dc3545';
                    isValid = false;
                } else {
                    field.style.borderColor = '#28a745';
                }
            });

            // Phone validation
            const phone = document.getElementById('phone');
            const phoneRegex = /^[\+]?[(]?[0-9]{3}[)]?[-\s\.]?[0-9]{3}[-\s\.]?[0-9]{4,6}$/;
            if (phone.value && !phoneRegex.test(phone.value)) {
                phone.style.borderColor = '#dc3545';
                isValid = false;
            }

            // Email validation
            const email = document.getElementById('email');
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email.value && !emailRegex.test(email.value)) {
                email.style.borderColor = '#dc3545';
                isValid = false;
            }

            if (!isValid) {
                alert('Please fill in all required fields correctly.');
                return;
            }

            // prepare and send via fetch
            const formData = new FormData(form);

            fetch(form.action || 'Index.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            }).then(async (res) => {
                // try to parse JSON response
                let data = null;
                try { data = await res.json(); } catch (err) { /* non-json response */ }

                if (res.ok && data && data.success) {
                    // show modal with message
                    const modal = document.getElementById('serverModal');
                    if (modal) {
                        const msgEl = modal.querySelector('.modal-message');
                        if (msgEl) msgEl.innerHTML = data.message || 'Success';
                        modal.classList.add('open');
                        modal.setAttribute('aria-hidden', 'false');
                        // auto-close after 5s for AJAX-opened modal
                        setTimeout(() => {
                            modal.classList.remove('open');
                            modal.setAttribute('aria-hidden', 'true');
                        }, 5000);
                    }

                    // reset form
                    form.reset();

                    // replace history state so refresh won't resubmit (page remains GET)
                    try { history.replaceState(null, '', 'Index.php'); } catch (err) {}

                    // auto-close handled by modal init; ensure handlers run
                } else {
                    // show inline error or alert
                    const errMsg = data && data.message ? data.message : 'Submission failed. Please try again.';
                    alert(errMsg);
                }
            }).catch(err => {
                console.error('Submit error', err);
                alert('Network error. Please try again later.');
            });
        });

        // Real-time validation
        document.querySelectorAll('input, select, textarea').forEach(field => {
            field.addEventListener('blur', function() {
                if (this.hasAttribute('required') && this.value.trim()) {
                    this.style.borderColor = '#28a745';
                } else if (this.hasAttribute('required') && !this.value.trim()) {
                    this.style.borderColor = '#dc3545';
                }
            });
            
            field.addEventListener('focus', function() {
                this.style.borderColor = '#007bff';
            });
        });

        // Smooth scrolling
        document.querySelectorAll('nav a, .hero-content button, .btn-primary, .btn-secondary').forEach(link => {
            link.addEventListener('click', function(e) {
                const href = this.getAttribute('href') || this.getAttribute('onclick');
                if (href && href.startsWith('#')) {
                    e.preventDefault();
                    const targetId = this.getAttribute('href').substring(1);
                    const target = document.getElementById(targetId);
                    if (target) {
                        target.scrollIntoView({
                            behavior: 'smooth'
                        });
                    }
                }
            });
        });

        // Parallax effect for hero
        window.addEventListener('scroll', () => {
            const scrolled = window.pageYOffset;
            const hero = document.querySelector('#hero');
            if (hero) {
                hero.style.backgroundPositionY = `${scrolled * 0.5}px`;
            }
        });

        // Modal handling for server messages
        (function initServerModal() {
            const modal = document.getElementById('serverModal');
            if (!modal) return;

            const openOnLoad = modal.classList.contains('open');
            const overlay = modal.querySelector('.modal-overlay');
            const closeBtn = modal.querySelector('.modal-close');

            function closeModal() {
                modal.classList.remove('open');
                modal.setAttribute('aria-hidden', 'true');
            }

            if (openOnLoad) {
                // Auto-close after 5 seconds
                setTimeout(closeModal, 5000);
            }

            // Close handlers
            if (overlay) overlay.addEventListener('click', closeModal);
            if (closeBtn) closeBtn.addEventListener('click', closeModal);

            // Escape key
            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && modal.classList.contains('open')) closeModal();
            });
        })();