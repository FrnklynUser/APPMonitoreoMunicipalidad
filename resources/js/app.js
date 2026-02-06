import './bootstrap';
import Alpine from 'alpinejs';

window.Alpine = Alpine;
Alpine.start();

// Importar sistema de toast
import './toast.js';

document.addEventListener('DOMContentLoaded', function() {
    // Lazy loading de imágenes
    if ('loading' in HTMLImageElement.prototype) {
        // El navegador soporta loading="lazy" nativamente
        const lazyImages = document.querySelectorAll('img.lazy');
        lazyImages.forEach(img => {
            img.src = img.dataset.src;
            img.classList.remove('lazy');
            img.classList.add('loaded');
        });
    } else {
        // Fallback para navegadores que no soportan loading="lazy"
        const lazyImages = document.querySelectorAll('img.lazy');
        const imageObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const img = entry.target;
                    img.src = img.dataset.src;
                    img.classList.remove('lazy');
                    img.classList.add('loaded');
                    imageObserver.unobserve(img);
                }
            });
        });

        lazyImages.forEach(img => {
            imageObserver.observe(img);
        });
    }

    // Manejar envío de formularios
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const submitButton = this.querySelector('button[type="submit"]');
            if (submitButton) {
                showLoading(submitButton);
            }
        });
    });
    
    // Mostrar notificaciones de sesión
    @if(session('success'))
        Toast.success("{{ session('success') }}");
    @endif
    
    @if(session('error'))
        Toast.error("{{ session('error') }}");
    @endif
    
    @if(session('warning'))
        Toast.warning("{{ session('warning') }}");
    @endif
    
    @if(session('info'))
        Toast.info("{{ session('info') }}");
    @endif
    
    // Mostrar errores de validación
    @if($errors->any())
        @foreach($errors->all() as $error)
            Toast.error("{{ $error }}");
        @endforeach
    @endif
});
