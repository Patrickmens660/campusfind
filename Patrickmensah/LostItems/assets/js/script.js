/**
 * CampusFind - Lost Items module
 * Client-side interactions: validation, confirmations, image preview, alerts.
 */
(() => {
    'use strict';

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

    // Confirm before deleting
    document.querySelectorAll('[data-confirm]').forEach((el) => {
        el.addEventListener('click', (event) => {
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
