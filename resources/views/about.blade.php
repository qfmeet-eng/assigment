@extends('layouts.app')

@section('content')

<!-- Hero Intro -->
<section class="py-5 bg-primary text-white mb-5">
    <div class="container text-center">
        <h1 class="fw-bold display-5 mb-3">Who We Are</h1>
        <p class="fs-5 opacity-75">
            TechNova Solutions builds reliable digital platforms
            that help businesses operate smarter and grow faster.
        </p>
    </div>
</section>

<!-- About Story -->
<section class="container mb-5">
    <div class="row align-items-center">
        <div class="col-md-6">
            <h2 class="fw-bold mb-3">Our Story</h2>
            <p class="text-muted fs-5">
                We are a technology-focused team dedicated to delivering
                scalable, secure, and maintainable web solutions.
                Our approach combines technical expertise with
                real-world business understanding.
            </p>
            <p class="text-muted">
                From startups to growing enterprises, we help teams
                turn ideas into stable digital products.
            </p>
        </div>

        <div class="col-md-6 text-center d-none d-md-block">
            <img src="https://cdn-icons-png.flaticon.com/512/2641/2641528.png"
                 class="img-fluid"
                 style="max-height: 280px;"
                 alt="Our Story">
        </div>
    </div>
</section>

 

@endsection
