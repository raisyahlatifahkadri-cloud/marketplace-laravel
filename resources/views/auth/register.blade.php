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

                        Buat Akun Baru

                    </p>

                </div>


                <form method="POST"
                      action="{{ route('register') }}">

                    @csrf


                    <div class="mb-3">

                        <label>Nama</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               required>

                    </div>


                    <div class="mb-3">

                        <label>Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               required>

                    </div>


                    <div class="mb-3">

                        <label>Password</label>

                        <input type="password"
                               name="password"
                               class="form-control"
                               required>

                    </div>


                    <div class="mb-4">

                        <label>Konfirmasi Password</label>

                        <input type="password"
                               name="password_confirmation"
                               class="form-control"
                               required>

                    </div>


                    <button
                    class="btn btn-success w-100">

                        Register

                    </button>

                </form>


                <div class="text-center mt-4">

                    Sudah punya akun?

                    <a href="{{ route('login') }}">

                        Login

                    </a>

                </div>

            </div>

        </div>

    </div>

</div>

@endsection

