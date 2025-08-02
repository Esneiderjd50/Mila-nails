<section id="galeria" class="py-20 bg-white scroll-mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Encabezado con animación -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-4">
                <span class="inline-block bg-clip-text text-transparent bg-gradient-to-r from-pink-500 to-pink-600">
                    Galería de Transformaciones
                </span>
            </h2>
            <div class="w-20 h-1 bg-gradient-to-r from-pink-400 to-pink-600 mx-auto mb-6 rounded-full"></div>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg leading-relaxed">
                Cada diseño que realizamos es una expresión de creatividad, estilo y profesionalismo. Explora algunos de los resultados que hemos logrado con amor y precisión.
            </p>
        </div>

        <!-- Grid de galería con efectos -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6">
            <!-- Item 1 -->
            <a href="{{asset('image/galeria/galeria1.jpg')}}" class="group relative block overflow-hidden rounded-xl shadow-lg transition-all duration-500 hover:shadow-xl animate-fade-in-up" style="animation-delay: 100ms" data-fancybox="gallery">
                <img src="{{asset('image/galeria/galeria1.jpg')}}" alt="Galería Mila Nails 1" class="w-full h-64 md:h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                    <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="font-semibold text-lg">Manicura Clásica</h3>
                        <p class="text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">Diseño francés con toques dorados</p>
                    </div>
                </div>
            </a>

            <!-- Item 2 -->
            <a href="{{asset('image/galeria/galeria2.jpg')}}" class="group relative block overflow-hidden rounded-xl shadow-lg transition-all duration-500 hover:shadow-xl animate-fade-in-up" style="animation-delay: 150ms" data-fancybox="gallery">
                <img src="{{asset('image/galeria/galeria2.jpg')}}" alt="Galería Mila Nails 2" class="w-full h-64 md:h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                    <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="font-semibold text-lg">Uñas Esmaltadas</h3>
                        <p class="text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">Tonos verano con decoración floral</p>
                    </div>
                </div>
            </a>

            <!-- Item 3 -->
            <a href="{{asset('image/galeria/galeria3.jpg')}}" class="group relative block overflow-hidden rounded-xl shadow-lg transition-all duration-500 hover:shadow-xl animate-fade-in-up" style="animation-delay: 200ms" data-fancybox="gallery">
                <img src="{{asset('image/galeria/galeria3.jpg')}}" alt="Galería Mila Nails 3" class="w-full h-64 md:h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                    <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="font-semibold text-lg">Diseño Artístico</h3>
                        <p class="text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">Patrones geométricos modernos</p>
                    </div>
                </div>
            </a>

            <!-- Item 4 -->
            <a href="{{asset('image/galeria/galeria4.jpg')}}" class="group relative block overflow-hidden rounded-xl shadow-lg transition-all duration-500 hover:shadow-xl animate-fade-in-up" style="animation-delay: 250ms" data-fancybox="gallery">
                <img src="{{asset('image/galeria/galeria4.jpg')}}" alt="Galería Mila Nails 4" class="w-full h-64 md:h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                    <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="font-semibold text-lg">Semipermanente</h3>
                        <p class="text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">Esmaltado duradero con brillo</p>
                    </div>
                </div>
            </a>

            <!-- Item 5 -->
            <a href="{{asset('image/galeria/galeria5.jpg')}}" class="group relative block overflow-hidden rounded-xl shadow-lg transition-all duration-500 hover:shadow-xl animate-fade-in-up" style="animation-delay: 100ms" data-fancybox="gallery">
                <img src="{{asset('image/galeria/galeria5.jpg')}}" alt="Galería Mila Nails 5" class="w-full h-64 md:h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                    <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="font-semibold text-lg">Estilo Francés</h3>
                        <p class="text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">Clásico con twist moderno</p>
                    </div>
                </div>
            </a>

            <!-- Item 6 -->
            <a href="{{asset('image/galeria/galeria6.jpg')}}" class="group relative block overflow-hidden rounded-xl shadow-lg transition-all duration-500 hover:shadow-xl animate-fade-in-up" style="animation-delay: 150ms" data-fancybox="gallery">
                <img src="{{asset('image/galeria/galeria6.jpg')}}" alt="Galería Mila Nails 6" class="w-full h-64 md:h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                    <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="font-semibold text-lg">Decoración 3D</h3>
                        <p class="text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">Elementos táctiles y texturas</p>
                    </div>
                </div>
            </a>

            <!-- Item 7 -->
            <a href="{{asset('image/galeria/galeria7.jpg')}}" class="group relative block overflow-hidden rounded-xl shadow-lg transition-all duration-500 hover:shadow-xl animate-fade-in-up" style="animation-delay: 200ms" data-fancybox="gallery">
                <img src="{{asset('image/galeria/galeria7.jpg')}}" alt="Galería Mila Nails 7" class="w-full h-64 md:h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                    <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="font-semibold text-lg">Estilo Boho</h3>
                        <p class="text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">Influencias étnicas y naturales</p>
                    </div>
                </div>
            </a>

            <!-- Item 8 -->
            <a href="{{asset('image/galeria/galeria8.jpg')}}" class="group relative block overflow-hidden rounded-xl shadow-lg transition-all duration-500 hover:shadow-xl animate-fade-in-up" style="animation-delay: 250ms" data-fancybox="gallery">
                <img src="{{asset('image/galeria/galeria8.jpg')}}" alt="Galería Mila Nails 8" class="w-full h-64 md:h-80 object-cover transition-transform duration-700 group-hover:scale-110">
                <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-black/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 flex items-end p-6">
                    <div class="text-white translate-y-4 group-hover:translate-y-0 transition-transform duration-500">
                        <h3 class="font-semibold text-lg">Glamour Nocturno</h3>
                        <p class="text-sm opacity-0 group-hover:opacity-100 transition-opacity duration-300">Brillos y oscuros elegantes</p>
                    </div>
                </div>
            </a>
        </div>

        <!-- Botón CTA -->
        <div class="text-center mt-16 animate-fade-in-up" style="animation-delay: 300ms">
            <a href="#contacto" class="inline-flex items-center justify-center bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-medium px-8 py-4 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
                Agenda tu cita hoy
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd" />
                </svg>
            </a>
        </div>
    </div>
</section>
