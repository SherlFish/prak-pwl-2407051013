<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserManagementController extends Controller
{
    public function index(){
        $users = [
            [
             'nama' => 'Astianingrum Widanti',
             'npm' => '2407051013',
             'jurusan' => 'Ilmu Komputer',
             'prodi' => 'S1 Ilmu Komputer'
            ],
            [
             'nama' => 'Farida Agil Rahmadani',
             'npm' => '2407051018',
             'jurusan' => 'Ilmu Komputer',
             'prodi' => 'S1 Ilmu Komputer'   
            ],
            [
             'nama' => 'Ahmad Doni Jalaludin',
             'npm' => '2407051022',
             'jurusan' => 'Ilmu Komputer',
             'prodi' => 'S1 Ilmu Komputer'
            ],
            [
             'nama' => 'Hasna Lailatul Karimah',
             'npm' => '2407051021',
             'jurusan' => 'Ilmu Komputer',
             'prodi' => 'S1 Ilmu Komputer'
            ],
            [
             'nama' => 'Adelia agus Safitri',
             'npm' => '2407051024',
             'jurusan' => 'Ilmu Komputer',
             'prodi' => 'S1 Ilmu Komputer'
            ]
        ];
        return view('user-management', compact('users'));
    }
}
