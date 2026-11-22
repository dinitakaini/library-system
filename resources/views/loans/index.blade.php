@extends('layouts.app')

@section('title', 'Transaksi Peminjaman')

@section('content')

    <h2>Daftar Transaksi Peminjaman</h2>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if($errors->any())
        <p style="color: red;">
            {{ $errors->first() }}
        </p>
    @endif

    <p>
        <a href="/loans/create">+ Tambah Peminjaman</a>
    </p>

    <table border="1" cellpadding="10" cellspacing="0">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Anggota</th>
                <th>Judul Buku</th>
                <th>Jumlah</th>
                <th>Tanggal Pinjam</th>
                <th>Batas Pengembalian</th>
                <th>Tanggal Kembali</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse($loans as $loan)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $loan->member->name }}</td>
                    <td>{{ $loan->book->title }}</td>
                    <td>{{ $loan->quantity }}</td>
                    <td>{{ $loan->loan_date }}</td>
                    <td>{{ $loan->due_date }}</td>
                    <td>{{ $loan->return_date ?? '-' }}</td>
                    <td>{{ ucfirst($loan->status) }}</td>
                    <td>
                        @if($loan->status === 'dipinjam')
                            <form action="{{ route('loans.return', $loan->id) }}"
                                  method="POST"
                                  onsubmit="return confirm('Proses pengembalian buku ini?')">
                                @csrf
                                @method('PATCH')

                                <button type="submit">
                                    Kembalikan
                                </button>
                            </form>
                        @else
                            Sudah Dikembalikan
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="9">
                        Belum ada transaksi peminjaman.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

@endsection
