@extends('layouts.app')

@section('title', 'Contact Us')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
        <div>
            <h2 class="text-3xl font-extrabold text-gray-900 tracking-tight mb-6">Hubungi Kami</h2>
            <p class="text-gray-600 mb-8">Punya pertanyaan seputar ekosistem macOS atau ingin berkolaborasi? Jangan ragu untuk mengirim pesan kepada kami.</p>
            
            <div class="space-y-4">
                <p class="text-gray-800"><span class="font-bold">Email:</span> {{ $kontak['email'] }}</p>
                <p class="text-gray-800"><span class="font-bold">Alamat:</span> {{ $kontak['alamat'] }}</p>
                
                <div class="pt-4 mt-4 border-t border-gray-200">
                    <p class="font-bold text-gray-900 mb-2">Media Sosial:</p>
                    <ul class="text-gray-600 space-y-2">
                        <li>Instagram: <a href="#" class="text-blue-600 hover:underline">{{ $kontak['sosmed']['instagram'] }}</a></li>
                        <li>GitHub: <a href="#" class="text-blue-600 hover:underline">{{ $kontak['sosmed']['github'] }}</a></li>
                        <li>LinkedIn: <a href="#" class="text-blue-600 hover:underline">{{ $kontak['sosmed']['linkedin'] }}</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="bg-white p-8 rounded-2xl shadow-sm border border-gray-100">
            <form action="#" method="POST">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" class="w-full rounded-lg border-gray-300 border p-3 focus:ring-blue-500 focus:border-blue-500" placeholder="Apple Fanboy">
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" class="w-full rounded-lg border-gray-300 border p-3 focus:ring-blue-500 focus:border-blue-500" placeholder="fanboy@icloud.com">
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label>
                    <textarea rows="4" class="w-full rounded-lg border-gray-300 border p-3 focus:ring-blue-500 focus:border-blue-500" placeholder="Tulis pesanmu di sini..."></textarea>
                </div>
                <button type="button" class="w-full bg-black text-white font-bold py-3 px-4 rounded-lg hover:bg-gray-800 transition duration-300">
                    Kirim Pesan
                </button>
            </form>
        </div>
    </div>
</div>
@endsection