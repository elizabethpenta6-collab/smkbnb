document.addEventListener('DOMContentLoaded', () => {
    const navbar = document.getElementById('navbar');
    const navToggle = document.getElementById('navToggle');
    const navMenu = document.getElementById('navMenu');

    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });
    }

    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const isOpen = navMenu.classList.toggle('open');
            navToggle.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });
    }

    // Animated counters on homepage
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length > 0 && 'IntersectionObserver' in window) {
        const observer = new IntersectionObserver((entries, obs) => {
            entries.forEach(entry => {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.dataset.count || '0', 10);
                const suffix = el.dataset.suffix || '';
                let current = 0;
                const step = Math.max(1, Math.ceil(target / 35));
                const timer = setInterval(() => {
                    current += step;
                    if (current >= target) {
                        el.textContent = target.toLocaleString('id-ID') + suffix;
                        clearInterval(timer);
                    } else {
                        el.textContent = current.toLocaleString('id-ID') + suffix;
                    }
                }, 24);
                obs.unobserve(el);
            });
        }, { threshold: 0.4 });

        counters.forEach(counter => observer.observe(counter));
    }

    // Auto-slug from title in admin article form
    const titleInput = document.getElementById('articleTitle');
    const slugInput = document.getElementById('articleSlug');
    if (titleInput && slugInput && !slugInput.dataset.locked) {
        titleInput.addEventListener('input', () => {
            const slug = titleInput.value
                .toLowerCase()
                .trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/[\s-]+/g, '-')
                .replace(/^-+|-+$/g, '');
            slugInput.value = slug;
        });
        slugInput.addEventListener('input', () => {
            slugInput.dataset.locked = 'true';
        });
    }

    // Image upload preview in admin
    const imageInput = document.getElementById('articleImageInput');
    const imagePreview = document.getElementById('articleImagePreview');
    if (imageInput && imagePreview) {
        imageInput.addEventListener('change', (e) => {
            const file = e.target.files?.[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = (ev) => {
                imagePreview.src = ev.target?.result;
                imagePreview.style.display = 'block';
            };
            reader.readAsDataURL(file);
        });
    }

    // Simple HTML formatting helper buttons for article editor
    const editorButtons = document.querySelectorAll('[data-tag]');
    const contentArea = document.getElementById('articleContent');
    if (editorButtons.length > 0 && contentArea) {
        editorButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const tag = btn.dataset.tag;
                const start = contentArea.selectionStart;
                const end = contentArea.selectionEnd;
                const selected = contentArea.value.substring(start, end) || 'Teks di sini';
                let snippet = '';
                if (tag === 'ul') {
                    snippet = `<ul>\n  <li>${selected}</li>\n  <li>Poin berikutnya</li>\n</ul>`;
                } else if (tag === 'ol') {
                    snippet = `<ol>\n  <li>${selected}</li>\n  <li>Langkah berikutnya</li>\n</ol>`;
                } else {
                    snippet = `<${tag}>${selected}</${tag}>`;
                }
                contentArea.value = contentArea.value.substring(0, start) + snippet + contentArea.value.substring(end);
                contentArea.focus();
            });
        });
    }
});
