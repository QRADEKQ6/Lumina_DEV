document.addEventListener('DOMContentLoaded', () => {

    /* --- Glow Follower (Cursor Effect) --- */
    const glowPointer = document.getElementById('glow-pointer');

    document.addEventListener('mousemove', (e) => {
        // Move the large glow in the background
        if (glowPointer) {
            // Add a small delay/lerp for smoother effect if desired, but direct translation is good for performance
            glowPointer.style.transform = `translate(calc(${e.clientX}px - 50%), calc(${e.clientY}px - 50%))`;
        }
    });

    /* --- Bento Grid Hover Glow Effect --- */
    // Adds a localized glow effect trailing the mouse inside cards
    const bentoItems = document.querySelectorAll('.bento-item');

    bentoItems.forEach(item => {
        item.addEventListener('mousemove', (e) => {
            const rect = item.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;

            item.style.setProperty('--mouse-x', `${x}px`);
            item.style.setProperty('--mouse-y', `${y}px`);
        });
    });

    /* --- Scroll Animations --- */
    // Add fade-in blocks to animate on scroll
    const animElements = document.querySelectorAll('section, .bento-item, .step');
    animElements.forEach(el => {
        if (!el.classList.contains('hero')) {
            el.classList.add('fade-in');
        }
    });

    const observerOptions = {
        root: null,
        rootMargin: '0px',
        threshold: 0.15
    };

    const scrollObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('visible');
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    animElements.forEach(el => scrollObserver.observe(el));

    /* --- Navbar Scroll Effect --- */
    const navbar = document.querySelector('.navbar');
    window.addEventListener('scroll', () => {
        if (window.scrollY > 50) {
            navbar.style.background = 'rgba(5, 5, 5, 0.9)';
            navbar.style.boxShadow = '0 10px 30px rgba(0, 0, 0, 0.5)';
            navbar.style.borderBottom = '1px solid rgba(0, 240, 255, 0.1)';
        } else {
            navbar.style.background = 'rgba(5, 5, 5, 0.7)';
            navbar.style.boxShadow = 'none';
            navbar.style.borderBottom = '1px solid var(--glass-border)';
        }
    });

    /* --- AJAX Contact Form --- */
    const contactForm = document.getElementById('contact-form');
    const formMessage = document.getElementById('form-message');
    const submitBtn = document.getElementById('submit-btn');

    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            // Disable button and change text
            const btnOriginalText = submitBtn.innerText;
            submitBtn.innerText = 'Wysyłanie...';
            submitBtn.disabled = true;

            // Prepare Data
            const formData = new FormData(contactForm);

            try {
                // Skrypt PHP obsługujący wysyłkę na profesjonalnym serwerze
                const response = await fetch(contactForm.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'Accept': 'application/json'
                    }
                });

                const data = await response.json();

                // Show form message
                formMessage.style.display = 'block';
                formMessage.innerText = data.message;

                if (response.ok) {
                    formMessage.style.backgroundColor = 'rgba(0, 240, 255, 0.1)';
                    formMessage.style.color = 'var(--neon-blue)';
                    formMessage.style.border = '1px solid var(--neon-blue)';
                    contactForm.reset();
                } else {
                    formMessage.style.backgroundColor = 'rgba(255, 50, 50, 0.1)';
                    formMessage.style.color = '#ff6b6b';
                    formMessage.style.border = '1px solid #ff6b6b';
                }
            } catch (error) {
                formMessage.style.display = 'block';
                formMessage.style.backgroundColor = 'rgba(255, 50, 50, 0.1)';
                formMessage.style.color = '#ff6b6b';
                formMessage.style.border = '1px solid #ff6b6b';
                formMessage.innerText = 'Wystąpił nieoczekiwany błąd serwera. Sprawdź połączenie z internetem lub spróbuj później.';
            } finally {
                // Restore Button State
                submitBtn.innerText = btnOriginalText;
                submitBtn.disabled = false;

                // Hide message after 8 seconds
                setTimeout(() => {
                    formMessage.style.display = 'none';
                }, 8000);
            }
        });
    }

});
