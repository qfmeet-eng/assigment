@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

@extends('layouts.app')

@section('content')

<!-- Registration Form -->
<section class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5">

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">

                <div class="card-header bg-secondary text-white text-center py-4">
                    <h3 class="mb-0 fw-bold">Register</h3>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Name</label>
                            <input type="text" name="name" class="form-control form-control-lg" placeholder="Your Name" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="you@example.com" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="********" required>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Confirm Password</label>
                            <input type="password" name="password_confirmation" class="form-control form-control-lg" placeholder="********" required>
                        </div>

                        <div class="d-grid mb-3">
                            <button class="btn btn-primary btn-lg">
                                Register
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="mb-0 text-muted">
                                Already have an account? 
                                <a href="{{ route('login') }}" class="text-decoration-none fw-semibold">Login here</a>
                            </p>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection
