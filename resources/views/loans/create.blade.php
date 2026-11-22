@extends('layouts.app')

@section('title', 'Tambah Peminjaman')

@section('content')
    <h2>Tambah Transaksi Peminjaman</h2>

    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('loans.store') }}" method="POST">
        @csrf

        <label>Nama Anggota</label><br>
        <select name="member_id" required>
            <option value="">-- Pilih Anggota --</option>
            @foreach ($members as $member)
                <option value="{{ $member->id }}">
                    {{ $member->name }} ({{ $member->member_code }})
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Judul Buku</label><br>
        <select name="book_id" required>
            <option value="">-- Pilih Buku --</option>
            @foreach ($books as $book)
                <option value="{{ $book->id }}">
                    {{ $book->title }} (Stok: {{ $book->stock }})
                </option>
            @endforeach
        </select>
        <br><br>

        <label>Jumlah Buku</label><br>
        <input type="number" name="quantity" min="1" value="1" required>
        <br><br>

        <label>Tanggal Peminjaman</label><br>
        <input type="date" name="loan_date" value="{{ date('Y-m-d') }}" required>
        <br><br>

        <label>Batas Pengembalian</label><br>
        <input type="date" name="due_date" required>
        <br><br>

        <button type="submit">Simpan Peminjaman</button>
        <a href="{{ route('loans.index') }}">Kembali</a>
    </form>
@endsection
