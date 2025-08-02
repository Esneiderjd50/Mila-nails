@extends('layout.layout')
@section('title', 'Mila Nails - Salón de Belleza Premium | Uñas, Pestañas y Peluquería')
@section('content')

<section id="home" class="relative bg-white py-16 md:py-24 scroll-mt-16 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col md:flex-row items-center gap-8 md:gap-12">
        <!-- Texto -->
        <div class="w-full md:w-1/2 z-10 space-y-6 animate-fade-in-up">
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold text-gray-800 leading-tight">
                <span class="block">Uñas Perfectas Para</span>
                <span class="text-pink-500 bg-clip-text bg-gradient-to-r from-pink-500 to-pink-600">
                    Tus Mejores Momentos
                </span>
            </h1>
            
            <p class="text-gray-600 text-lg leading-relaxed max-w-lg">
                En <strong class="font-semibold text-pink-600">Mila Nails</strong> transformamos cada detalle de tus manos en una obra de arte. Elige brillar con nuestros servicios de manicura profesional, decoración creativa y estilos personalizados.
            </p>
            
            <div class="flex flex-col sm:flex-row gap-4 pt-2">
                <a href="#services" class="inline-flex items-center justify-center bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white font-semibold text-sm tracking-wide px-8 py-3.5 rounded-full shadow-lg hover:shadow-xl transition-all duration-300 transform hover:-translate-y-0.5">
                    Descubrir Servicios
                </a>
                <a href="#contacto" class="inline-flex items-center justify-center border-2 border-pink-500 text-pink-600 hover:bg-pink-50 font-semibold text-sm tracking-wide px-8 py-3 rounded-full shadow-sm transition-all duration-300">
                    Contacto
                </a>
            </div>
        </div>
        
        <!-- Contenedor de Imagen -->
        <div class="w-full md:w-1/2 h-[400px] md:h-[500px] relative mt-8 md:mt-0 rounded-2xl overflow-hidden shadow-2xl">
            <!-- Imagen real (reemplaza con tu imagen) -->
            <img src="{{asset('image/home.jpg')}}" alt="Manicura profesional en Mila Nails" 
                 class="w-full h-full object-cover object-center absolute inset-0 transition-transform duration-500 hover:scale-105">
            
            <!-- Efecto de superposición sutil -->
            <div class="absolute inset-0 bg-gradient-to-r from-white/10 to-white/30 md:from-white/0 md:via-white/10 md:to-white/30"></div>
        </div>
    </div>
    
    <!-- Elemento decorativo -->
    <div class="absolute -bottom-20 -right-20 w-64 h-64 rounded-full bg-pink-100/30 blur-xl z-0"></div>
</section>
@include('components.servicios')
@include('components.nosotros')
@include('components.galeria')
@include('components.contacto')

@endsection
