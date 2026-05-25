document.addEventListener('DOMContentLoaded', function() {
    const menuBtn = document.getElementById('mobile-menu-btn');
    const mobileMenu = document.getElementById('mobile-menu');

    if (menuBtn && mobileMenu) {
        menuBtn.addEventListener('click', function() {
            mobileMenu.classList.toggle('hidden');
        });
    }

    const alerts = document.querySelectorAll('.alert-dismissible');
    alerts.forEach(function(alert) {
        setTimeout(function() {
            alert.style.transition = 'opacity 0.5s ease';
            alert.style.opacity = '0';
            setTimeout(function() {
                alert.remove();
            }, 500);
        }, 5000);
    });
});

function initTinyMCE() {
    if (typeof tinymce !== 'undefined' && document.getElementById('content')) {
        tinymce.init({
            selector: '#content',
            height: 500,
            menubar: true,
            plugins: 'advlist autolink lists link image charmap preview anchor searchreplace visualblocks code fullscreen media table code help wordcount',
            toolbar: 'undo redo | blocks | bold italic underline strikethrough | forecolor backcolor | alignleft aligncenter alignright alignjustify | bullist numlist outdent indent | removeformat | code | help',
            toolbar_mode: 'floating',
            branding: false,
            promotion: false,
            content_style: 'body { font-family: Inter, system-ui, -apple-system, sans-serif; font-size: 16px; line-height: 1.8; color: #374151; padding: 1rem; }'
        });
    } else {
        setTimeout(initTinyMCE, 500);
    }
}

initTinyMCE();
