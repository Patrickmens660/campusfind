/**
 * CampusFind - Lost Items module
 * Client-side interactions: validation, confirmations, image preview, alerts.
 */
(() => {
    'use strict';

    // Theme toggle (light/dark) with persistence
    const themeToggle = document.getElementById('themeToggle');
    const root = document.documentElement;

    const getPreferredTheme = () => {
        try {
            const saved = localStorage.getItem('cf-theme');
            if (saved === 'dark' || saved === 'light') return saved;
        } catch (e) {
            // ignore storage errors
        }
        return window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light';
    };

    const applyTheme = (theme) => {
        const next = theme === 'dark' ? 'dark' : 'light';
        root.setAttribute('data-bs-theme', next);
        if (themeToggle) {
            const isDark = next === 'dark';
            themeToggle.setAttribute('aria-pressed', String(isDark));
            themeToggle.setAttribute('aria-label', isDark ? 'Switch to light mode' : 'Switch to dark mode');
            const icon = themeToggle.querySelector('.theme-toggle-icon');
            const label = themeToggle.querySelector('.theme-toggle-label');
            if (icon) {
                icon.className = 'bi theme-toggle-icon me-1 ' + (isDark ? 'bi-sun-fill' : 'bi-moon-stars-fill');
            }
            if (label) {
                label.textContent = isDark ? 'Light mode' : 'Dark mode';
            }
        }
    };

    applyTheme(getPreferredTheme());

    if (themeToggle) {
        themeToggle.addEventListener('click', () => {
            const current = root.getAttribute('data-bs-theme') === 'dark' ? 'dark' : 'light';
            const next = current === 'dark' ? 'light' : 'dark';
            try {
                localStorage.setItem('cf-theme', next);
            } catch (e) {
                // ignore storage errors
            }
            applyTheme(next);
        });
    }

    // Bootstrap form validation
    const forms = document.querySelectorAll('.needs-validation');
    forms.forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!form.checkValidity()) {
                event.preventDefault();
                event.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });

    // Confirm before destructive actions (links/buttons and forms)
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        const eventName = el.tagName === 'FORM' ? 'submit' : 'click';
        el.addEventListener(eventName, (event) => {
            const message = el.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Image preview for report/edit forms
    const imageInput = document.getElementById('itemImage');
    const imagePreview = document.getElementById('imagePreview');
    const previewWrapper = document.getElementById('imagePreviewWrapper');

    if (imageInput && imagePreview && previewWrapper) {
        imageInput.addEventListener('change', () => {
            const file = imageInput.files && imageInput.files[0];
            if (!file) {
                imagePreview.src = '';
                previewWrapper.classList.add('d-none');
                return;
            }

            if (!file.type.startsWith('image/')) {
                imagePreview.src = '';
                previewWrapper.classList.add('d-none');
                return;
            }

            const reader = new FileReader();
            reader.onload = (e) => {
                imagePreview.src = e.target.result;
                previewWrapper.classList.remove('d-none');
            };
            reader.readAsDataURL(file);
        });
    }

    // Auto-dismiss alerts after 5 seconds
    const alerts = document.querySelectorAll('.alert-auto-dismiss');
    alerts.forEach((alert) => {
        window.setTimeout(() => {
            if (window.bootstrap && bootstrap.Alert) {
                bootstrap.Alert.getOrCreateInstance(alert).close();
            } else {
                alert.classList.remove('show');
                alert.remove();
            }
        }, 5000);
    });

    // Set max date for date_lost to today (cannot report a future loss)
    const dateLostInput = document.getElementById('dateLost');
    if (dateLostInput && !dateLostInput.max) {
        const today = new Date();
        const yyyy = today.getFullYear();
        const mm = String(today.getMonth() + 1).padStart(2, '0');
        const dd = String(today.getDate()).padStart(2, '0');
        dateLostInput.max = `${yyyy}-${mm}-${dd}`;
    }
})();
