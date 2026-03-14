@extends('layouts.app')

@section('content')
<div class="container mt-4">

    <!-- Profile Heading -->
    <h2>Profile</h2>
    
    <!-- Display Avatar -->
    @if (Auth::user()->avatar)
        <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="Your Avatar" width="100" class="rounded-circle mb-3">
    @else
        <img src="{{ asset('default-avatar.png') }}" alt="Default Avatar" width="100" class="rounded-circle mb-3">
    @endif
    
    <!-- Display Username -->
    <h3>{{ Auth::user()->username }}</h3>
    <p>Email: {{ Auth::user()->email }}</p>

    <!-- Edit Profile Button -->
    <a href="{{ route('profile.edit') }}" class="btn btn-primary me-2">Edit Profile</a>

    <!-- Logout Button -->
    <form action="{{ route('logout') }}" method="POST" class="d-inline">
        @csrf
        <button type="submit" class="btn btn-danger">Logout</button>
    </form>

    <hr>

    <!-- User's Tweets -->
    <h3>Your Tweets</h3>
    
    @forelse ($tweets as $tweet)
        <div class="card mb-3">
            <div class="card-body">
                <p>{{ $tweet->content }}</p>
                <small class="text-muted">Posted on: {{ $tweet->created_at->format('d M Y') }}</small>
            </div>
        </div>
    @empty
        <p>You haven't posted any tweets yet.</p>
    @endforelse

</div>
@endsection
