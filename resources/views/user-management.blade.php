<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="{{asset('asset/style.css')}}   ">
    <link rel="stylesheet" href="bootstrap.css">
</head>
<body>
    @extends('layouts.app')
    @section('content')
    <br>
    <div class="judul" align="center">
        <h1>User Management</h1>
        <p>Halo, ini adalah halaman user management punya Tia</p>
    </div>
    <br>
    <table align="center">
        <tr>
            <th>Nama</th>
            <th>NPM</th>
            <th>Jurusan</th>
            <th>Prodi</th>
        </tr>
    @foreach ($users as $user)
        <tr>
            <td>{{ $user['nama'] }}</td>
            <td>{{ $user['npm'] }}</td>
            <td>{{ $user['jurusan'] }}</td>
            <td>{{ $user['prodi'] }}</td>
        </tr>
    @endforeach
    </table>
@endsection
</body>
</html>