@extends('layouts.app')

@section('judul', 'Detail Permintaan '.$permintaan->kode)

@section('konten')
    <h2>Detail Permintaan {{ $permintaan->kode }}</h2>

    <dl>
        <dt>Kode</dt>
        <dd>{{ $permintaan->kode }}</dd>
        <dt>Pemohon</dt>
        <dd>{{ $permintaan->user->name }}</dd>
        <dt>Ruang</dt>
        <dd>{{ $permintaan->ruang->kode }} - {{ $permintaan->ruang->nama }}</dd>
        <dt>Catatan</dt>
        <dd>{{ $permintaan->catatan }}</dd>
        <dt>Status</dt>
        <dd>{{ $permintaan->status }}</dd>
        <dt>Catatan Admin</dt>
        <dd>{{ $permintaan->catatan_admin ?? '-' }}</dd>
    </dl>

    @if (auth()->user()->isAdmin() && $permintaan->status === App\Models\Permintaan::STATUS_MENUNGGU)
        <h3>Putuskan Permintaan</h3>
        <form method="POST" action="{{ route('permintaan.putuskan', $permintaan) }}">
            @csrf
            <p>
                <label for="status">Keputusan</label><br>
                <select id="status" name="status" required>
                    <option value="">Pilih keputusan</option>
                    <option value="disetujui" @selected(old('status') === 'disetujui')>Disetujui</option>
                    <option value="ditolak" @selected(old('status') === 'ditolak')>Ditolak</option>
                </select>
                @error('status')
                    <br><span role="alert">{{ $message }}</span>
                @enderror
            </p>
            <p>
                <label for="catatan_admin">Catatan Keputusan</label><br>
                <textarea id="catatan_admin" name="catatan_admin" rows="3" cols="50" maxlength="200" required>{{ old('catatan_admin') }}</textarea>
                @error('catatan_admin')
                    <br><span role="alert">{{ $message }}</span>
                @enderror
            </p>
            <button type="submit">Simpan Keputusan</button>
        </form>
    @endif

    @if (auth()->user()->isPemohon() && $permintaan->user_id === auth()->id() && $permintaan->status === App\Models\Permintaan::STATUS_MENUNGGU)
        <form method="POST" action="{{ route('permintaan.destroy', $permintaan) }}">
            @csrf
            @method('DELETE')
            <button type="submit">Batalkan Permintaan</button>
        </form>
    @endif

    <p><a href="{{ route('permintaan.index') }}">Kembali ke daftar</a></p>
@endsection
