@extends('auth::layouts.app')

@section('title', 'Profile')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="dashboard-card p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2><i class="fas fa-user-circle me-2"></i>Profile</h2>
                
                </div>
                
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="email" class="form-label">Email Address</label>
                        <input type="email" class="form-control" id="email" value="{{ $user['email'] }}" disabled>
                        <small class="text-muted">Email cannot be changed</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label">Display Name</label>
                        <input type="text" class="form-control" id="name" name="name" 
                               value="{{ $user['displayName'] ?? '' }}" placeholder="Enter your name">
                    </div>
                    
                    <div class="mb-3">
                        <label for="photo_url" class="form-label">Photo URL</label>
                        <input type="url" class="form-control" id="photo_url" name="photo_url" 
                               value="{{ $user['photoUrl'] ?? '' }}" placeholder="Enter photo URL">
                    </div>
                    
                    @if($user['photoUrl'] ?? false)
                    <div class="mb-3">
                        <label class="form-label">Current Photo</label>
                        <div>
                            <img src="{{ $user['photoUrl'] }}" alt="Profile" class="rounded-circle" width="100">
                        </div>
                    </div>
                    @endif
                    
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Update Profile
                    </button>
                </form>
                
                @if(config('app.debug'))
                <div class="mt-4">
                    <div class="card">
                        <div class="card-header bg-warning">
                            <i class="fas fa-bug me-2"></i>Debug Information
                        </div>
                        <div class="card-body">
                            <pre><code>{{ json_encode($user, JSON_PRETTY_PRINT) }}</code></pre>
                        </div>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection