@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <h2>Tambah Buku</h2>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('books.store') }}" method="POST">
        @csrf

        <div>
            <label for="title">Judul Buku</label>
            <input type="text" name="title" id="title"
                value="{{ old('title') }}" required>
        </div>

        <div>
            <label for="author">Penulis</label>
            <input type="text" name="author" id="author"
                value="{{ old('author') }}" required>
        </div>

        <div>
            <label for="year">Tahun Terbit</label>
            <input type="number" name="year" id="year"
                value="{{ old('year') }}" required>
        </div>

        <div>
            <label for="stock">Stok</label>
            <input type="number" name="stock" id="stock"
                value="{{ old('stock') }}" min="0" required>
        </div>

        <div>
            <label for="category_id">Kategori</label>
            <select name="category_id" id="category_id" required>
                <option value="">Pilih kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Simpan Buku</button>
        <a href="{{ route('books.index') }}">Kembali</a>
    </form>
@endsection
