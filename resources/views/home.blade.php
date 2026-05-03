@extends('layouts.app')

@section('title', 'Home - ' . $nama_website)

@section('content')
<div class="min-h-[80vh] flex items-center justify-center">
    <div class="max-w-3xl mx-auto text-center px-4">
        <h1 class="text-5xl font-extrabold text-gray-900 tracking-tight mb-4">
            Selamat datang di <span class="text-blue-600">{{ $nama_website }}</span>
        </h1>
        <p class="text-xl text-gray-500 mb-8">
            "{{ $tagline }}"
        </p>
        
        <div class="bg-white rounded-2xl p-6 border border-gray-100 shadow-sm inline-block">
            <p class="text-lg font-medium text-gray-800">{{ $nama_kelompok }}</p>
            <p class="text-sm text-gray-500 mt-1">Tugas Pemrograman Web Lanjut - {{ $semester }}</p>
        </div>

        <div class="mt-10">
            <a href="{{ route('about') }}" class="bg-black text-white px-8 py-3 rounded-full font-medium hover:bg-gray-800 transition duration-300 shadow-md hover:shadow-lg">
                Kenalan dengan Tim Kami
            </a>
        </div>
    </div>
</div>
@endsection