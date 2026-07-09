@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Verifikasi Kode OTP</h2>

    @if(session('success'))
        <div>{{ session('success') }}</div>
    @endif

    <form action="{{ route('otp.verify') }}" method="POST">
        @csrf
        <input type="text" name="otp" placeholder="Masukkan Kode OTP" required>
        @error('otp') <div>{{ $message }}</div> @enderror

        <button type="submit">Verifikasi Kode</button>
    </form>

    <p>Kode OTP telah dikirim ke email <br>
    <a href="{{ route('password.forgot') }}">Kirim Ulang Kode</a></p>
</div>
@endsection
