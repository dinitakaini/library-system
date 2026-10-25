@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <h2>Edit Buku</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('books.update', $book) }}" method="POST">
        @csrf
        @method('PUT')

        <div>
            <label for="title">Judul Buku</label>
            <input type="text" name="title" id="title"
                value="{{ old('title', $book->title) }}" required>
        </div>

        <div>
            <label for="author">Penulis</label>
            <input type="text" name="author" id="author"
                value="{{ old('author', $book->author) }}" required>
        </div>

        <div>
            <label for="year">Tahun Terbit</label>
            <input type="number" name="year" id="year"
                value="{{ old('year', $book->year) }}" required>
        </div>

        <div>
            <label for="stock">Stok</label>
            <input type="number" name="stock" id="stock"
                value="{{ old('stock', $book->stock) }}" required>
        </div>

        <div>
            <label for="category_id">Kategori</label>
            <select name="category_id" id="category_id" required>
                <option value="">Pilih kategori</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        @selected(old('category_id', $book->category_id) == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit">Simpan Perubahan</button>
        <a href="{{ route('books.index') }}">Batal</a>
    </form>
@endsection
