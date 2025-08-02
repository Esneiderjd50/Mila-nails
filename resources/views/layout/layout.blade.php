<!DOCTYPE html>
<html lang="es">

<head>
    @vite('resources/css/app.css')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <!-- SEO Meta Tags -->
    <meta name="description"
        content="Mila Nails - Tu salón de belleza de confianza en la ciudad. Especialistas en manicure, pedicure, extensiones de pestañas y peluquería. Agenda tu cita hoy mismo.">
    <meta name="keywords"
        content="uñas, manicure, pedicure, pestañas, peluquería, salón de belleza, nail art, extensiones de pestañas, tratamientos de belleza">
    <meta name="author" content="Mila Nails">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="Mila Nails - Salón de Belleza Premium">
    <meta property="og:description"
        content="Transforma tu belleza con nuestros servicios profesionales de uñas, pestañas y peluquería.">
    <meta property="og:url" content="https://milanails.com">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="Mila Nails - Salón de Belleza Premium">
    <meta property="twitter:description"
        content="Especialistas en manicure, pedicure, extensiones de pestañas y peluquería.">

    <!-- Google Fonts -->
    <link
        href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;500;600;700&family=Inter:wght@300;400;500;600&display=swap"
        rel="stylesheet">

    <!-- RemixIcon -->
    <link href="https://cdn.jsdelivr.net/npm/remixicon@3.5.0/fonts/remixicon.css" rel="stylesheet">

    <title>@yield('title')</title>
</head>

<body>
    <!-- resources/views/components/header.blade.php -->
    <header id="main-header" class="bg-white shadow-sm border-b border-gray-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center h-20">
                <div class="flex items-center">
                    <div class="relative group p-1">
                        <a href="#home">
                            <img src="{{ asset('image/Manicurista.png') }}" alt="Mila Nails Beauty Studio"
                                class="h-19 w-auto object-contain rounded-full transition-all duration-300 group-hover:scale-105 filter brightness-108 contrast-105 drop-shadow-lg hover:drop-shadow-xl">
                        </a>
                        <div
                            class="absolute inset-0 bg-gradient-to-br from-pink-50/50 to-rose-50/50 rounded-lg opacity-0 group-hover:opacity-100 transition-opacity duration-300 -z-10">
                        </div>
                    </div>
                </div>

                <!-- Navegación Desktop -->
                <nav class="hidden lg:flex items-center space-x-8">
                    <a href="#home"
                        class="relative text-gray-700 hover:text-pink-500 font-medium text-sm tracking-wide transition-all duration-300 group">INICIO<span
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-pink-400 to-pink-600 transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="#nosotras"
                        class="relative text-gray-700 hover:text-pink-500 font-medium text-sm tracking-wide transition-all duration-300 group">NOSOTRAS<span
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-pink-400 to-pink-600 transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="#servicios"
                        class="relative text-gray-700 hover:text-pink-500 font-medium text-sm tracking-wide transition-all duration-300 group">SERVICIOS<span
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-pink-400 to-pink-600 transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="#galeria"
                        class="relative text-gray-700 hover:text-pink-500 font-medium text-sm tracking-wide transition-all duration-300 group">GALERÍA<span
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-pink-400 to-pink-600 transition-all duration-300 group-hover:w-full"></span></a>
                    <a href="#contacto"
                        class="relative text-gray-700 hover:text-pink-500 font-medium text-sm tracking-wide transition-all duration-300 group">CONTACTO<span
                            class="absolute -bottom-1 left-0 w-0 h-0.5 bg-gradient-to-r from-pink-400 to-pink-600 transition-all duration-300 group-hover:w-full"></span></a>
                </nav>

                <!-- Botón CTA -->
                <div class="hidden lg:flex items-center">
                    <a href="#contacto"
                        class="bg-gradient-to-r from-pink-400 to-pink-600 hover:from-pink-500 hover:to-pink-700 text-white px-6 py-2.5 rounded-full font-medium text-sm transition-all duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-0.5">
                        Reservar Cita</a>
                </div>

                <!-- Menú móvil -->
                <div class="lg:hidden">
                    <button id="menu-toggle" class="text-gray-700 hover:text-pink-500 transition-colors duration-200">
                        <svg id="icon-open" class="h-6 w-6 block" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg id="icon-close" class="h-6 w-6 hidden" fill="none" viewBox="0 0 24 24"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Menú móvil desplegable -->
            <div id="mobile-menu"
                class="hidden lg:hidden border-t border-gray-100 bg-white transition-all transform duration-300">
                <div class="px-2 pt-2 pb-3 space-y-1">
                    <a href="#home"
                        class="block px-3 py-3 text-gray-700 hover:text-pink-500 hover:bg-gray-50 font-medium text-sm tracking-wide">INICIO</a>
                    <a href="#nosotras"
                        class="block px-3 py-3 text-gray-700 hover:text-pink-500 hover:bg-gray-50 font-medium text-sm tracking-wide">NOSOTRAS</a>
                    <a href="#servicios"
                        class="block px-3 py-3 text-gray-700 hover:text-pink-500 hover:bg-gray-50 font-medium text-sm tracking-wide">SERVICIOS</a>
                    <a href="#galeria"
                        class="block px-3 py-3 text-gray-700 hover:text-pink-500 hover:bg-gray-50 font-medium text-sm tracking-wide">GALERÍA</a>
                    <a href="#contacto"
                        class="block px-3 py-3 text-gray-700 hover:text-pink-500 hover:bg-gray-50 font-medium text-sm tracking-wide">CONTACTO</a>
                    <div class="pt-4 pb-2">
                        <a href="#contacto"
                            class="w-full inline-block text-center bg-gradient-to-r from-pink-400 to-pink-600 hover:from-pink-500 hover:to-pink-700 text-white px-6 py-3 rounded-full font-medium text-sm transition-all duration-300 shadow-lg">
                            Reservar Cita</a>
                    </div>
                </div>
            </div>
        </div>
    </header>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const toggleBtn = document.getElementById('menu-toggle');
        const menu = document.getElementById('mobile-menu');
        const iconOpen = document.getElementById('icon-open');
        const iconClose = document.getElementById('icon-close');

        toggleBtn.addEventListener('click', () => {
            menu.classList.toggle('hidden');
            iconOpen.classList.toggle('hidden');
            iconClose.classList.toggle('hidden');
        });

        // Cerrar menú al hacer clic en cualquier enlace
        const menuLinks = menu.querySelectorAll('a');
        menuLinks.forEach(link => {
            link.addEventListener('click', () => {
                if (!menu.classList.contains('hidden')) {
                    menu.classList.add('hidden');
                    iconOpen.classList.remove('hidden');
                    iconClose.classList.add('hidden');
                }
            });
        });
    });
</script>

    <main>
        @yield('content')
    </main>
    <footer class="bg-white border-t border-gray-100 mt-20 text-gray-700">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                <!-- Logo y descripción -->
                <div>
                    <a href="{{ route('home') }}" class="inline-block mb-4">
                        <img src="{{ asset('image/Manicurista.png') }}" alt="Mila Nails Logo" class="h-14 w-auto">
                    </a>
                    <p class="text-sm leading-relaxed text-gray-600 max-w-sm">
                        Mila Nails es tu espacio de belleza especializado en cuidado de uñas, pestañas y estilismo
                        capilar. Nos enfocamos en resaltar tu esencia con amor y profesionalismo.
                    </p>
                </div>

                <!-- Navegación -->


                <!-- Contacto / Redes sociales -->
                <div>
                    <h4 class="text-pink-600 font-semibold mb-4 tracking-wide">Contáctanos</h4>
                    <ul class="space-y-2 text-sm">
                        <li>Email: <a href="mailto:info@milanails.com"
                                class="hover:text-pink-500 transition">info@milanails.com</a></li>
                        <li>Teléfono: <a href="tel:+573001234567" class="hover:text-pink-500 transition">+57 300 123
                                4567</a></li>
                        <li>Dirección: Calle Belleza 123, Bogotá, Colombia</li>
                    </ul>
                    <div class="mt-4 flex space-x-4">
                        <a href="#" class="text-pink-500 hover:text-pink-700 transition">
                            <i class="ri-facebook-fill text-xl"></i>
                        </a>
                        <a href="#" class="text-pink-500 hover:text-pink-700 transition">
                            <i class="ri-instagram-line text-xl"></i>
                        </a>
                        <a href="#" class="text-pink-500 hover:text-pink-700 transition">
                            <i class="ri-whatsapp-line text-xl"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="mt-10 pt-6 border-t border-gray-100 text-center text-xs text-gray-500">
                &copy; {{ date('Y') }} Mila Nails. Todos los derechos reservados.
            </div>
        </div>
    </footer>

    <script>
    function smoothScrollTo(target, duration = 800) {
        const targetEl = document.querySelector(target);
        if (!targetEl) return;

        const targetPosition = targetEl.getBoundingClientRect().top + window.pageYOffset;
        const startPosition = window.pageYOffset;
        const distance = targetPosition - startPosition;
        let start = null;

        function step(timestamp) {
            if (!start) start = timestamp;
            const progress = timestamp - start;
            const ease = easeInOutQuad(progress / duration);
            window.scrollTo(0, startPosition + distance * ease);

            if (progress < duration) window.requestAnimationFrame(step);
        }

        function easeInOutQuad(t) {
            return t < 0.5 ? 2 * t * t : -1 + (4 - 2 * t) * t;
        }

        window.requestAnimationFrame(step);
    }

    document.querySelectorAll('a[href^=\"#\"]').forEach(link => {
        link.addEventListener('click', e => {
            e.preventDefault();
            const href = link.getAttribute('href');
            smoothScrollTo(href);
        });
    });
</script>
</body>

</html>
