@extends('layouts.app')

@section('content')

<!-- Intro Section -->
<section class="py-5 border-bottom">
    <div class="container">
        <div class="row align-items-center">

            <div class="col-lg-7">
                <h1 class="fw-bold display-4 mb-3">
                    Digital Solutions That Drive Growth
                </h1>

                <p class="fs-5 text-muted mb-4">
                    TechNova Solutions partners with businesses to build
                    reliable, scalable, and secure web platforms using
                    proven modern technologies.
                </p>

                <ul class="list-unstyled mb-4">
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        High-performance Laravel applications
                    </li>
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        Secure & optimized databases
                    </li>
                    <li class="d-flex mb-2">
                        <i class="bi bi-check-circle-fill text-primary me-2"></i>
                        Enterprise-grade authentication
                    </li>
                </ul>

                @guest
                    <a href="/register" class="btn btn-primary btn-lg me-3">
                        Start Free
                    </a>
                    <a href="/login" class="btn btn-outline-secondary btn-lg">
                        Sign In
                    </a>
                @endguest

                @auth
                    <a href="/dashboard" class="btn btn-success btn-lg">
                        Go to Dashboard
                    </a>
                @endauth
            </div>

            <div class="col-lg-5 text-center d-none d-lg-block">
                <img src="https://cdn-icons-png.flaticon.com/512/906/906334.png"
                     class="img-fluid"
                     alt="Business Growth">
            </div>

        </div>
    </div>
</section>

 
<!-- Why Choose Us -->
<section class="py-5">
    <div class="container">

        <div class="row align-items-center">
            <div class="col-md-6">
                <h2 class="fw-bold mb-3">Why Choose flago?</h2>
                <p class="text-muted mb-4">
                    We focus on long-term partnerships and clean,
                    maintainable solutions.
                </p>

                <div class="mb-3 d-flex">
                    <i class="bi bi-award-fill text-primary fs-4 me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Proven Expertise</h6>
                        <p class="text-muted mb-0">
                            Years of experience delivering enterprise solutions.
                        </p>
                    </div>
                </div>

                <div class="mb-3 d-flex">
                    <i class="bi bi-shield-check text-success fs-4 me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Secure by Design</h6>
                        <p class="text-muted mb-0">
                            Security best practices built into every project.
                        </p>
                    </div>
                </div>

                <div class="d-flex">
                    <i class="bi bi-speedometer2 text-warning fs-4 me-3"></i>
                    <div>
                        <h6 class="fw-bold mb-1">Optimized Performance</h6>
                        <p class="text-muted mb-0">
                            Fast-loading applications that scale smoothly.
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-6 text-center d-none d-md-block">
                <img src="https://cdn-icons-png.flaticon.com/512/942/942781.png"
                     class="img-fluid"
                     alt="Why Choose Us">
            </div>
        </div>

    </div>
</section>

<!-- Call To Action -->
<section class="py-5 bg-dark text-white">
    <div class="container text-center">
        <h2 class="fw-bold mb-3">Let’s Work Together</h2>
        <p class="mb-4 fs-5 text-secondary">
            Start building your next digital product today.
        </p>

        @guest
            <a href="/register" class="btn btn-primary btn-lg px-5">
                Get Started
            </a>
        @endguest
    </div>
</section>

@endsection
