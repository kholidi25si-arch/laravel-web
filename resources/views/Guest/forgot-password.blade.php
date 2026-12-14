@extends('Guest.layouts.app')

@section('title', 'Lupa Password - KHP Vet')

@section('content')
    <div class="container-fluid py-5">
        <div class="container py-5">
            <div class="row justify-content-center">
                <div class="col-lg-5 col-md-8">
                    <div class="text-center mb-4">
                        <h1 class="display-5">Lupa Password</h1>
                        <p>Masukkan email akun Anda, kami akan mengirim link untuk membuat password baru.</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success" role="alert">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger" role="alert">{{ session('error') }}</div>
                    @endif

                    <div class="bg-light rounded p-5">
                        <form action="{{ route('password.email') }}" method="POST">
                            @csrf
                            <div class="mb-4">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" id="email" name="email"
                                    class="form-control border-0 @error('email') is-invalid @enderror"
                                    style="height: 55px;" placeholder="Email" value="{{ old('email') }}">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary w-100 py-3">Kirim Link Reset</button>
                            <p class="text-center mt-4 mb-0">
                                <a href="{{ route('login') }}">Kembali ke Login</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
