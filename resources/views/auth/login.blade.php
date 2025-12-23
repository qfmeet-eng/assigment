@extends('layouts.app')

@section('content')

 
<!-- Login Form Section -->
<section class="container">
    <div class="row justify-content-center">
        <div class="col-lg-5">

            <div class="card shadow-lg border-0 rounded-4 overflow-hidden">
                
                <div class="card-header bg-primary text-white text-center py-4">
                    <h3 class="mb-0 fw-bold">Login</h3>
                </div>

                <div class="card-body p-5">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" name="email" class="form-control form-control-lg" placeholder="you@example.com" required autofocus>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold">Password</label>
                            <input type="password" name="password" class="form-control form-control-lg" placeholder="********" required>
                        </div>

                        <div class="d-grid mb-3">
                            <button class="btn btn-primary btn-lg">
                                Login
                            </button>
                        </div>

                        <div class="text-center">
                            <p class="mb-0 text-muted">
                                Don't have an account? 
                                <a href="{{ route('register') }}" class="text-decoration-none fw-semibold">Register here</a>
                            </p>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>
</section>

@endsection
