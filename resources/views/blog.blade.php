@extends('layouts.app')

@section('title', 'Blog - Artikel macOS')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-8">Artikel Terbaru</h2>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($artikel as $item)
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden flex flex-col">
            <div class="p-6 flex-grow">
                <div class="text-sm text-gray-500 mb-2">{{ $item['tanggal'] }} &bull; By {{ $item['penulis'] }}</div>
                <h3 class="text-xl font-bold text-gray-900 mb-3">{{ $item['judul'] }}</h3>
                <p class="text-gray-600 line-clamp-3">
                    {{ $item['isi_singkat'] }}
                </p>
            </div>
            <div class="px-6 pb-6 mt-auto">
                <a href="#" class="text-blue-600 font-medium hover:underline">Baca selengkapnya &rarr;</a>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection