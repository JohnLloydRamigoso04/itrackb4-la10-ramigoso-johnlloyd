@extends('layouts.app')

@section('title', 'Log In')

@section('content')
<div class="card shadow-sm mx-auto" style="max-width: 500px;">
    <div class="card-header bg-dark text-white">
        <h3 class="mb-0">Log In</h3>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('login.store') }}">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label fw-bold">Email Address</label>
                <input type="email" name="email" id="email"
                       class="form-control @error('email') is-invalid @enderror"
                       value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label fw-bold">Password</label>
                <input type="password" name="password" id="password"
                       class="form-control" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Log In</button>
        </form>
    </div>
</div>
@endsection