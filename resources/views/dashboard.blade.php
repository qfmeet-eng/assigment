@extends('layouts.app')

@section('content')

<div class="row mb-4">
    <div class="col-12">
        <div class="bg-primary text-white p-4 rounded shadow">
            <h2 class="mb-1">Welcome, {{ auth()->user()->name }} 👋</h2>
            <p class="mb-0">You are logged in to your dashboard</p>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Users Card -->
    <div class="col-md-4">
        <div class="card shadow h-100 border-0">
            <div class="card-body text-center">
                <h5 class="card-title">Total Users</h5>
                <h2 class="text-primary mt-3">
                    {{ \App\Models\User::count() }}
                </h2>
                <p class="text-muted">Registered users</p>
            </div>
        </div>
    </div>

    <!-- Contacts Card -->
    <div class="col-md-4">
        <div class="card shadow h-100 border-0">
            <div class="card-body text-center">
                <h5 class="card-title">Contact Messages</h5>
                <h2 class="text-success mt-3">
                    {{ \App\Models\Contact::count() }}
                </h2>
                <p class="text-muted">Messages received</p>
            </div>
        </div>
    </div>

    <!-- Profile Card -->
    <div class="col-md-4">
        <div class="card shadow h-100 border-0">
            <div class="card-body text-center">
                <h5 class="card-title">Account Info</h5>
                <p class="mt-3 mb-1"><strong>Name:</strong> {{ auth()->user()->name }}</p>
                <p class="mb-3"><strong>Email:</strong> {{ auth()->user()->email }}</p>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="btn btn-danger w-100">Logout</button>
                </form>
            </div>
        </div>
    </div>
</div>

@endsection
