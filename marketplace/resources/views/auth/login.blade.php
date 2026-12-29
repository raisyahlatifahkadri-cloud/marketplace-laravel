@extends('layouts.guest')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-5">

        <div class="card shadow border-0">

            <div class="card-body p-5">

                <div class="text-center mb-4">

                    <h1>

                        🛒 MarketplaceKu

                    </h1>

                    <p class="text-muted">

                        Selamat Datang Kembali

                    </p>

                </div>

                @if ($errors->any())

                <div class="alert alert-danger">

                    <strong>

                        ❌ Login Gagal!

                    </strong>

                    <br>

                    {{ $errors->first() }}

                </div>

                @endif

                <form method="POST"
                      action="{{ route('login') }}">

                    @csrf

                    <div class="mb-3">

                        <label>Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               required>

                    </div>


                    <div class="mb-4">

                        <label>Password</label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               required>

                    </div>
                    
                    <div class="mb-3 text-end">

                        <a href="{{ route('password.request') }}"
                        class="text-decoration-none">

                            Lupa Password?

                        </a>

                    </div>

                    <button
                    class="btn btn-success w-100">

                        Login

                    </button>

                </form>


                <div class="text-center mt-4">

                    Belum punya akun?

                    <a href="{{ route('register') }}">

                        Register

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection