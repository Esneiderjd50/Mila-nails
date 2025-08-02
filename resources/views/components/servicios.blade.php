<section id="servicios" class="py-20 bg-white scroll-mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Encabezado con animación -->
        <div class="text-center mb-16 animate-fade-in-up">
            <h2 class="text-3xl sm:text-4xl font-bold text-gray-800 mb-4">
                <span class="inline-block bg-clip-text text-transparent bg-gradient-to-r from-pink-500 to-pink-600">
                    Nuestros Servicios
                </span>
            </h2>
            <div class="w-20 h-1 bg-gradient-to-r from-pink-400 to-pink-600 mx-auto mb-6 rounded-full"></div>
            <p class="text-gray-600 max-w-2xl mx-auto text-lg leading-relaxed">
                En <strong class="text-pink-600">Mila Nails</strong> te ofrecemos una experiencia de belleza integral. Descubre nuestras especialidades pensadas para realzar tu belleza natural.
            </p>
        </div>

        <!-- Grid de servicios con animaciones escalonadas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
            <!-- Manicura -->
            <div class="group relative bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-500 hover:shadow-xl hover:-translate-y-2 animate-fade-in-up" style="animation-delay: 100ms">
                <div class="relative overflow-hidden h-48">
                    <img src="{{asset('image/servicios/manicure.jpg')}}" alt="Servicio de manicura Mila Nails"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-center w-14 h-14 bg-pink-100 rounded-full mb-4 mx-auto -mt-12 relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3 text-center">Manicura</h3>
                    <p class="text-gray-600 text-center mb-4">
                        Cuidado completo de tus manos: limpieza, forma, esmaltado tradicional o semipermanente y decoraciones personalizadas.
                    </p>
                    <div class="text-center">
                        <a href="#contacto" class="inline-flex items-center text-sm font-medium text-pink-600 hover:text-pink-700 transition-colors">
                            Reservar ahora
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Peluquería -->
            <div class="group relative bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-500 hover:shadow-xl hover:-translate-y-2 animate-fade-in-up" style="animation-delay: 200ms">
                <div class="relative overflow-hidden h-48">
                    <img src="{{asset('image/servicios/peluqueria.jpg')}}" alt="Servicio de peluquería Mila Nails"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-center w-14 h-14 bg-pink-100 rounded-full mb-4 mx-auto -mt-12 relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3 text-center">Peluquería</h3>
                    <p class="text-gray-600 text-center mb-4">
                        Servicios capilares como cortes, cepillados, color y tratamientos con productos profesionales y atención personalizada.
                    </p>
                    <div class="text-center">
                        <a href="#contacto" class="inline-flex items-center text-sm font-medium text-pink-600 hover:text-pink-700 transition-colors">
                            Reservar ahora
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Micropigmentación -->
            <div class="group relative bg-white rounded-xl shadow-lg overflow-hidden transition-all duration-500 hover:shadow-xl hover:-translate-y-2 animate-fade-in-up" style="animation-delay: 300ms">
                <div class="relative overflow-hidden h-48">
                    <img src="{{asset('image/servicios/Micropigmentación.jpg')}}" alt="Servicio de micropigmentación Mila Nails"
                         class="w-full h-full object-cover transition-transform duration-700 group-hover:scale-110">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/30 to-transparent"></div>
                </div>
                <div class="p-6">
                    <div class="flex items-center justify-center w-14 h-14 bg-pink-100 rounded-full mb-4 mx-auto -mt-12 relative z-10">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-pink-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-800 mb-3 text-center">Micropigmentación</h3>
                    <p class="text-gray-600 text-center mb-4">
                        Realce tus cejas y labios con técnicas precisas de pigmentación estética que resaltan tu belleza natural.
                    </p>
                    <div class="text-center">
                        <a href="#contacto" class="inline-flex items-center text-sm font-medium text-pink-600 hover:text-pink-700 transition-colors">
                            Reservar ahora
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 ml-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>