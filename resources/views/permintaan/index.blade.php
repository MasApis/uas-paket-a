@extends('layouts.app')

@section('judul', auth()->user()->isAdmin() ? 'Semua Permintaan' : 'Permintaan Saya')

@section('konten')
    <h2>{{ auth()->user()->isAdmin() ? 'Semua Permintaan' : 'Permintaan Saya' }}</h2>

    @if ($permintaans->isEmpty())
        <p>Belum ada permintaan.</p>
    @else
        <table border="1" cellpadding="4" cellspacing="0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Ruang</th>
                    <th>Catatan</th>
                    <th>Status</th>
                    <th>Catatan Admin</th>
                    @if (auth()->user()->isAdmin())
                        <th>Pemohon</th>
                    @endif
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($permintaans as $permintaan)
                    <tr>
                        <td>{{ $permintaan->kode }}</td>
                        <td>{{ $permintaan->ruang->kode }} - {{ $permintaan->ruang->nama }}</td>
                        <td>{{ $permintaan->catatan }}</td>
                        <td>{{ $permintaan->status }}</td>
                        <td>{{ $permintaan->catatan_admin ?? '-' }}</td>
                        @if (auth()->user()->isAdmin())
                            <td>{{ $permintaan->user->name }}</td>
                        @endif
                        <td><a href="{{ route('permintaan.show', $permintaan) }}">Detail</a></td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
@endsection
