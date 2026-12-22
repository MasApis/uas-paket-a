@extends('layouts.app')

@section('judul', 'Masuk')

@section('konten')
    <h2>Masuk</h2>

    <form method="POST" action="{{ route('login.proses') }}">
        @csrf
        <p>
            <label for="email">Email</label><br>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>
            @error('email')
                <br><span role="alert">{{ $message }}</span>
            @enderror
        </p>
        <p>
            <label for="password">Password</label><br>
            <input id="password" type="password" name="password" required>
            @error('password')
                <br><span role="alert">{{ $message }}</span>
            @enderror
        </p>
        <button type="submit">Masuk</button>
    </form>
@endsection
