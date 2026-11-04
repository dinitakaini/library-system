<!DOCTYPE html>
<html>
<head>
    <title>Pengelolaan Pengguna</title>
</head>
<body>
    <h1>Pengelolaan Pengguna</h1>

    <p>Daftar akun pengguna Sistem Informasi Perpustakaan.</p>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $user->name }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->role }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <br>

    <a href="{{ route('books.index') }}">Kembali ke Daftar Buku</a>
</body>
</html>