@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Pulihkan Akun Anda</h2>
    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <form action="{{ route('otp.send') }}" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Masukkan Email Anda" required>
        @error('email') <div>{{ $message }}</div> @enderror

        <button type="submit">Kirim Kode OTP</button>
    </form>

    <p>Pastikan email yang dimasukkan terdaftar.</p>
</div>
@endsection
