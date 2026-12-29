@extends('layouts.guest')

@section('content')

<div class="row justify-content-center">

    <div class="col-md-6">

        <div class="card shadow border-0">

            <div class="card-body p-5">

                <div class="text-center mb-4">

                    <h1>

                        ðŸ›’ MarketplaceKu

                    </h1>

                    <p class="text-muted">

                        Lupa Password

                    </p>

                </div>

                <p class="text-muted">

                    Masukkan alamat email Anda. Kami akan mengirimkan link untuk mengatur ulang password.

                </p>

                <form method="POST"
                      action="{{ route('password.email') }}">

                    @csrf

                    <div class="mb-4">

                        <label>Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               required>

                    </div>

                    <button
                    class="btn btn-success w-100">

                        Kirim Link Reset Password

                    </button>

                </form>

                <div class="text-center mt-4">

                    <a href="{{ route('login') }}">

                        Kembali ke Login

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

