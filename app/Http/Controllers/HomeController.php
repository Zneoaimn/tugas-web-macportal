<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $data = [
            'nama_website' => 'MacPortal',
            'tagline' => 'Eksplorasi Ekosistem Apple macOS yang Elegan dan Powerful',
            'nama_kelompok' => 'Kelompok 4 - Tim Yang Mengenalkan Kamu apa itu MacOS',
            'semester' => 'Semester 4'
        ];
        return view('home', $data);
    }

    public function about()
    {
        $anggota = [
            [
                'nama' => 'Zeneo Aiman',
                'nim' => '24104410025',
                'peran' => 'Project Manager',
                'foto' => 'zeneo.jpeg'
            ],
            [
                'nama' => 'Arienta Amanda Putri',
                'nim' => '24104410022',
                'peran' => 'Frontend Developer',
                'foto' => 'renta.jpeg'
            ],
            [
                'nama' => 'Lulu Angelita Sugiarto',
                'nim' => '24104410021',
                'peran' => 'Backend Developer',
                'foto' => 'lulu.jpeg'
            ],
            [
                'nama' => 'Bintang Putra Ramadhan',
                'nim' => '24104410042',
                'peran' => 'UI/UX Designer',
                'foto' => 'bintang.jpeg'
            ],
            [
                'nama' => 'Yuka Rizky Pratama',
                'nim' => '24104410040',
                'peran' => 'Quality Assurance',
                'foto' => 'yuka.jpeg'
            ]
        ];
        
        return view('about', compact('anggota'));
    }

    public function contact()
    {
        $kontak = [
            'email' => 'hello@macportal.id',
            'alamat' => 'Universitas Islam Balitar',
            'sosmed' => [
                'instagram' => '@macportal_id',
                'github' => 'github.com/macportal-team',
                'linkedin' => 'linkedin.com/company/macportal'
            ]
        ];
        return view('contact', compact('kontak'));
    }
}