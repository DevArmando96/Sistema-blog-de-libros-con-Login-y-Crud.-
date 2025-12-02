@extends('dashboard.layout')

@section('content')

{{--incluye script de validaciones--}}
@include('dashboard/fragment/errors-form')

 <div class="max-w-2xl mx-auto p-8 bg-gray-50 rounded-2xl shadow-lg space-y-6">
  
  {{-- Título --}}
  <h1 class="font-mono text-3xl md:text-4xl font-bold text-gray-900 text-center tracking-wide">
    {{ $post->title }}
  </h1>

  {{-- Categoría --}}
  <span class="font-mono text-sm md:text-base text-gray-500 uppercase tracking-wide block text-center">
    {{ $post->category->title }}
  </span>

  {{-- Descripción --}}
  <div class="font-mono text-gray-700 text-center text-base md:text-lg leading-relaxed px-4 md:px-0">
    {{ $post->description }}
  </div>

  {{-- Contenido --}}
  <div class="font-mono text-gray-700 text-center text-base md:text-lg leading-relaxed px-4 md:px-0">
    {{ $post->content }}
  </div>

  {{-- Imagen --}}
  <div class="flex justify-center">
    <img class="rounded-xl shadow-lg w-64 md:w-80 lg:w-96 object-cover transition-transform duration-300 hover:scale-105" 
         src="/uploads/posts/{{ $post->image }}" 
         alt="{{ $post->title }}">
  </div>

  {{-- Nombre de la imagen --}}
  <p class="text-center text-gray-400 text-xs md:text-sm font-mono italic">
    {{ $post->image }}
  </p>

 

</div>

@endsection