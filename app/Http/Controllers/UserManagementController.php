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
        $kelas = $this->kelasModel->getKelas();
        return view('user-management', compact('users', 'kelas'));
    }

    public function create()
    {
        $kelas = $this->kelasModel->getKelas();
        return view('create-user', compact('kelas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'npm' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id'
        ]);


        $this->userModel->create([
            'name' => $request->input('name'),
            'npm' => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id')
        ]);

        return redirect()->route('user-management.index');
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'npm' => 'required|string|max:255',
            'kelas_id' => 'required|exists:kelas,id'
        ]);

        $user = UserModel::findOrFail($id);
        $user->update([
            'name' => $request->input('name'),
            'npm' => $request->input('npm'),
            'kelas_id' => $request->input('kelas_id')
        ]);

        return redirect()->route('user-management.index');
    }

    public function destroy($id)
    {
        $user = UserModel::findOrFail($id);
        $user->delete();
        return redirect()->route('user-management.index');
    }
}
