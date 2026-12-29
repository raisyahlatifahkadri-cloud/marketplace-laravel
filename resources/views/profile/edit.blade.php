@extends('layouts.app')

@section('content')

<div class="row">

    <div class="col-md-4">

        <div class="card shadow border-0">

            <div class="card-body text-center">

                @if(auth()->user()->foto)

                    <img src="{{ asset('storage/'.auth()->user()->foto) }}"
                         width="150"
                         height="150"
                         class="rounded-circle shadow">

                @else

                    <img src="https://ui-avatars.com/api/?name={{ auth()->user()->name }}"
                         width="150"
                         height="150"
                         class="rounded-circle shadow">

                @endif

                <h3 class="mt-3">

                    {{ auth()->user()->name }}

                </h3>

                <p class="text-muted">

                    {{ ucfirst(auth()->user()->role) }}

                </p>

            </div>

        </div>

    </div>



    <div class="col-md-8">

        <div class="card shadow border-0">

            <div class="card-body">

                <h4>

                    Profile Saya

                </h4>

                <hr>


                <form method="POST"
                      action="{{ route('profile.update') }}"
                      enctype="multipart/form-data">

                    @csrf

                    @method('PATCH')


                    <div class="mb-3">

                        <label>Nama</label>

                        <input type="text"
                               name="name"
                               class="form-control"
                               value="{{ auth()->user()->name }}">

                    </div>


                    <div class="mb-3">

                        <label>Email</label>

                        <input type="email"
                               name="email"
                               class="form-control"
                               value="{{ auth()->user()->email }}">

                    </div>


                    <div class="mb-3">

                        <label>Foto Profil</label>

                        <input type="file"
                               name="foto"
                               class="form-control">

                    </div>


                    <div class="mb-3">

                        <label>Role</label>

                        <input type="text"
                               class="form-control"
                               value="{{ ucfirst(auth()->user()->role) }}"
                               readonly>

                    </div>


                    <button
                    class="btn text-white"
                    style="background-color: #335534">

                        Update Profile

                    </button>

                </form>

            </div>

        </div>

    </div>

</div>

@endsection

