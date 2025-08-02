<section id="nosotras" class="py-20 bg-gradient-to-b from-pink-50 to-white scroll-mt-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-center">
            <!-- Imagen con efectos -->
            <div class="order-last lg:order-first relative animate-fade-in-right">
                <div class="relative rounded-2xl overflow-hidden shadow-2xl aspect-[4/5]">
                    <img src="{{asset('image/nosotros/nosotros.jpg')}}" alt="Equipo Mila Nails con experiencia"
                         class="w-full h-full object-cover transition-transform duration-700 hover:scale-105">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/20 via-black/5 to-transparent"></div>
                </div>
                
                <!-- Elementos decorativos -->
                <div class="absolute -z-10 -bottom-6 -left-6 w-3/4 h-3/4 rounded-2xl bg-pink-100/40"></div>
                <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-pink-200/30 blur-xl"></div>
                
                <!-- Sello de experiencia -->
                <div class="absolute -bottom-6 -right-6 bg-white p-4 rounded-full shadow-lg border-4 border-pink-100 animate-bounce-slow">
                    <div class="bg-pink-500 text-white rounded-full w-20 h-20 flex items-center justify-center flex-col">
                        <span class="text-2xl font-bold leading-none">8+</span>
                        <span class="text-xs font-medium">años</span>
                    </div>
                </div>
            </div>

            <!-- Texto -->
            <div class="animate-fade-in-left">
                <h2 class="text-3xl sm:text-4xl lg:text-5xl font-bold text-gray-800 mb-6 leading-tight">
                    Conoce a <span class="text-transparent bg-clip-text bg-gradient-to-r from-pink-500 to-pink-600">Mila Nails</span>
                </h2>
                
                <div class="space-y-5 text-gray-700">
                    <p class="text-lg leading-relaxed">
                        En <strong class="text-pink-600">Mila Nails</strong>, creemos que la belleza es una forma de expresión, y que cada detalle de tu imagen puede potenciar tu confianza y autoestima. Somos un equipo apasionado con más de <strong class="text-pink-600">8 años de experiencia</strong> transformando estilos.
                    </p>
                    
                    <p class="text-lg leading-relaxed">
                        No solo brindamos servicios personalizados y de alta calidad, también formamos a la nueva generación de profesionales del mundo beauty. Nuestros <strong class="text-pink-600">cursos con certificación profesional</strong> han ayudado a decenas de mujeres a transformar sus vidas y crear sus propios negocios.
                    </p>
                    
                    <p class="text-lg leading-relaxed">
                        Nuestra filosofía se basa en el crecimiento colectivo, la sororidad y la excelencia. Estamos comprometidas en acompañarte no solo a verte mejor, sino a convertir tu pasión en una verdadera oportunidad.
                    </p>
                </div>
                
                <div class="mt-8 flex flex-col sm:flex-row gap-4">
                    <a href="#contacto" class="inline-flex items-center justify-center bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-medium px-6 py-3 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                        Preguntar por cursos
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-2" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 1.414L10.586 9H7a1 1 0 100 2h3.586l-1.293 1.293a1 1 0 101.414 1.414l3-3a1 1 0 000-1.414z" clip-rule="evenodd" />
                        </svg>
                    </a>
                    <a href="#contacto" class="inline-flex items-center justify-center border-2 border-pink-500 text-pink-600 hover:bg-pink-50 font-medium px-6 py-3 rounded-full shadow-sm transition-all duration-300">
                        Contáctanos
                    </a>
                </div>
                
                <!-- Logros destacados -->
                <div class="mt-12 grid grid-cols-2 gap-4">
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-pink-100">
                        <div class="text-2xl font-bold text-pink-600">50+</div>
                        <div class="text-sm text-gray-600">Estudiantes formadas</div>
                    </div>
                    <div class="bg-white p-4 rounded-xl shadow-sm border border-pink-100">
                        <div class="text-2xl font-bold text-pink-600">100%</div>
                        <div class="text-sm text-gray-600">Clientes satisfechas</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>