@extends('layouts.app')

@section('judul', 'Buat Permintaan')

@section('konten')
    <h2>Buat Permintaan</h2>

    <form method="POST" action="{{ route('permintaan.store') }}">
        @csrf
        <p>
            <label for="ruang_id">Ruang</label><br>
            <select id="ruang_id" name="ruang_id" required>
                <option value="">Pilih ruang</option>
                @foreach ($ruangs as $ruang)
                    <option value="{{ $ruang->id }}" @selected(old('ruang_id') == $ruang->id)>
                        {{ $ruang->kode }} - {{ $ruang->nama }}
                    </option>
                @endforeach
            </select>
            @error('ruang_id')
                <br><span role="alert">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="catatan">Catatan</label><br>
            <textarea id="catatan" name="catatan" rows="4" cols="50" maxlength="200" required>{{ old('catatan') }}</textarea>
            @error('catatan')
                <br><span role="alert">{{ $message }}</span>
            @enderror
        </p>
        <button type="submit">Kirim Permintaan</button>
        <a href="{{ route('permintaan.index') }}">Kembali</a>
    </form>
@endsection
