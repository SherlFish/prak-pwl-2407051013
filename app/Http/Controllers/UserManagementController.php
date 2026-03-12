<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\UserModel;
use Illuminate\Http\Request;

class UserManagementController extends Controller
{

    public $userModel;
    public $kelasModel;
    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->kelasModel = new Kelas();
    }

    public function index(){
        // $users = [
        //     [
        //      'nama' => 'Astianingrum Widanti',
        //      'npm' => '2407051013',
        //      'jurusan' => 'Ilmu Komputer',
        //      'prodi' => 'S1 Ilmu Komputer'
        //     ],
        //     [
        //      'nama' => 'Farida Agil Rahmadani',
        //      'npm' => '2407051018',
        //      'jurusan' => 'Ilmu Komputer',
        //      'prodi' => 'S1 Ilmu Komputer'   
        //     ],
        //     [
        //      'nama' => 'Ahmad Doni Jalaludin',
        //      'npm' => '2407051022',
        //      'jurusan' => 'Ilmu Komputer',
        //      'prodi' => 'S1 Ilmu Komputer'
        //     ],
        //     [
        //      'nama' => 'Hasna Lailatul Karimah',
        //      'npm' => '2407051021',
        //      'jurusan' => 'Ilmu Komputer',
        //      'prodi' => 'S1 Ilmu Komputer'
        //     ],
        //     [
        //      'nama' => 'Adelia agus Safitri',
        //      'npm' => '2407051024',
        //      'jurusan' => 'Ilmu Komputer',
        //      'prodi' => 'S1 Ilmu Komputer'
        //     ]
        // ];
        $users = $this->userModel->getUser();
        return view('user-management', compact('users'));
    }

    public function create()
    {
        $kelasModel = new Kelas();
        $kelas = $kelasModel->getKelas();
        $data = [
            'judul' => 'Tambah User',
            'kelas' => $kelas
        ];
        return view('user-management-create', $data);
    }

    public function store(Request $request)
    {
        $this->userModel->create([
            'nama' => $request->input('nama'),
            'npm' => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id')
        ]);

        return redirect()->route('user-management.index');
    }
}
