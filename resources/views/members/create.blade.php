@extends('layouts.app')

@section('title', 'Tambah Anggota')

@section('content')
    <h2>Tambah Anggota</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ url('/members') }}" method="POST">
        @csrf

        <label>Nama Anggota</label><br>
        <input type="text" name="name" value="{{ old('name') }}" required>
        <br><br>

        <label>Kode Anggota</label><br>
        <input type="text" name="member_code" value="{{ old('member_code') }}" required>
        <br><br>

        <label>Email</label><br>
        <input type="email" name="email" value="{{ old('email') }}">
        <br><br>

        <label>No. Telepon</label><br>
        <input type="text" name="phone" value="{{ old('phone') }}">
        <br><br>

        <label>Alamat</label><br>
        <textarea name="address">{{ old('address') }}</textarea>
        <br><br>

        <button type="submit">Simpan Anggota</button>
        <a href="{{ url('/members') }}">Kembali</a>
    </form>
@endsection
