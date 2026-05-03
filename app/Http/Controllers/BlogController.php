<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BlogController extends Controller
{
    public function index()
    {
        $artikel = [
            [
                'judul' => 'Eksperimen: Menjalankan macOS di Virtual Machine',
                'penulis' => 'Budi Santoso',
                'tanggal' => '02 Mei 2026',
                'isi_singkat' => 'Menggunakan VirtualBox untuk membuat macOS virtual machine bisa menjadi alternatif menarik untuk environment testing sebelum aplikasi di-deploy...'
            ],
            [
                'judul' => 'Mengenal Apple Digital Master di Mac',
                'penulis' => 'Kirana Maheswari',
                'tanggal' => '28 April 2026',
                'isi_singkat' => 'Bagi penikmat audio resolusi tinggi, macOS mendukung format 24-bit 96kHz FLAC dan Apple Digital Master untuk pengalaman mendengarkan musik yang maksimal...'
            ],
            [
                'judul' => 'Fitur Tersembunyi di macOS Sequoia',
                'penulis' => 'Julian Erlangga',
                'tanggal' => '25 April 2026',
                'isi_singkat' => 'Apple selalu menyematkan berbagai fitur produktivitas yang jarang diketahui penggunanya. Berikut adalah beberapa tips dan trik rahasia untuk memaksimalkan workflow...'
            ]
        ];
        return view('blog', compact('artikel'));
    }
}