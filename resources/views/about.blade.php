@extends('layouts.app')

@section('title', 'About Us')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="text-center mb-12">
        <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight">Tim Redaksi MacPortal</h2>
        <p class="mt-4 text-lg text-gray-500">Mengenal lebih dekat orang-orang di balik layar.</p>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($anggota as $person)
        <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition duration-300">
            <img src="{{ asset('images/' . $person['foto']) }}" alt="Foto {{ $person['nama'] }}" class="w-24 h-24 rounded-full object-cover mx-auto mb-4 border-4 border-gray-50 shadow-sm">
            <h3 class="text-xl font-bold text-gray-900 text-center">{{ $person['nama'] }}</h3>
            <p class="text-sm text-gray-500 text-center mb-4">NIM: {{ $person['nim'] }}</p>
            <div class="text-center">
                <span class="inline-block bg-blue-50 text-blue-600 px-3 py-1 rounded-full text-sm font-medium">
                    {{ $person['peran'] }}
                </span>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection