@extends('layouts.app')

@section('content')

<!-- Contact Hero -->
<section class="bg-primary text-white py-5 mb-5 rounded shadow-sm">
    <div class="container text-center">
        <h1 class="fw-bold display-5 mb-3">Get in Touch</h1>
        <p class="fs-5 opacity-75">
            We'd love to hear from you! Send us your questions, feedback, or project ideas.
        </p>
    </div>
</section>

<!-- Contact Form Section -->
<section class="container mb-5">
    <div class="row justify-content-center">
        <div class="col-lg-7">

            <div class="bg-white p-5 rounded shadow-sm">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <form method="POST" action="/contact">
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
                        <label class="form-label fw-semibold">Message</label>
                        <textarea name="message" class="form-control form-control-lg" rows="5" placeholder="Write your message..." required></textarea>
                    </div>

                    <div class="d-grid">
                        <button class="btn btn-primary btn-lg">
                            Send Message
                        </button>
                    </div>
                </form>
            </div>
 

        </div>
    </div>
</section>

@endsection
