@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Edit Profile</h2>

    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="username" class="form-label">Username:</label>
            <input type="text" class="form-control" name="username" value="{{ Auth::user()->username }}" required>
        </div>

        <div class="mb-3">
            <label for="avatar" class="form-label">Change Avatar:</label>
            <input type="file" class="form-control" name="avatar">
        </div>

        <button type="submit" class="btn btn-success">Save Changes</button>
    </form>
</div>
@endsection
