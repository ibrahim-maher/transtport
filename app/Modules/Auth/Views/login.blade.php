@extends('auth::layouts.app')

@section('title', 'Login')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="auth-card w-100">
        <div class="auth-header">
            <h3 class="mb-0"><i class="fas fa-lock me-2"></i>Login</h3>
        </div>
        
        <div class="card-body p-4">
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

            <form method="POST" action="{{ route('login') }}" id="loginForm">
                @csrf
                
                <div class="mb-3">
                    <label for="email" class="form-label">Email Address</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                        <input type="email" class="form-control @if($errors ?? false) @if($errors->has('email')) is-invalid @endif @endif" 
                               id="email" name="email" value="{{ old('email') }}" 
                               placeholder="Enter your email" required>
                    </div>
                    @if(($errors ?? false) && $errors->has('email'))
                        <span class="text-danger small">{{ $errors->first('email') }}</span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-key"></i></span>
                        <input type="password" class="form-control @if($errors ?? false) @if($errors->has('password')) is-invalid @endif @endif" 
                               id="password" name="password" placeholder="Enter your password" required>
                    </div>
                    @if(($errors ?? false) && $errors->has('password'))
                        <span class="text-danger small">{{ $errors->first('password') }}</span>
                    @endif
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary" id="loginBtn">
                        <span id="loginText">Login</span>
                        <span id="loginSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
                    </button>
                    
                    <button type="button" class="btn btn-warning" onclick="loginWithFirebase()">
                        <i class="fas fa-fire me-2"></i>Login with Firebase JS
                    </button>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <p class="mb-2">Don't have an account? 
                        <a href="{{ route('register') }}" class="text-decoration-none">Register here</a>
                    </p>
                    <a href="{{ route('test-firebase') }}" class="btn btn-sm btn-test">
                        <i class="fas fa-vial me-1"></i>Test Firebase Connection
                    </a>
                </div>
            </form>
        </div>
        
        @if(config('app.debug'))
        <div class="card-footer bg-light">
            <small class="text-muted">
                <i class="fas fa-bug me-1"></i>Debug Info: 
                Environment: {{ app()->environment() }} | 
                Time: {{ now()->format('Y-m-d H:i:s') }}
                @if($errors ?? false)
                    | Errors: {{ $errors->count() }}
                @endif
            </small>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Show loading state on form submit
    document.getElementById('loginForm').addEventListener('submit', function() {
        document.getElementById('loginText').textContent = 'Logging in...';
        document.getElementById('loginSpinner').classList.remove('d-none');
        document.getElementById('loginBtn').disabled = true;
        console.log('📝 Login form submitted');
    });

    // Firebase JS Login
    async function loginWithFirebase() {
        console.log('🔥 Attempting Firebase JS login');
        
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        
        if (!email || !password) {
            alert('Please enter email and password');
            return;
        }
        
        try {
            const userCredential = await window.signInWithEmailAndPassword(window.firebaseAuth, email, password);
            console.log('✅ Firebase login successful:', userCredential.user);
            
            // Get ID token
            const idToken = await userCredential.user.getIdToken();
            console.log('🎫 ID Token obtained');
            
            // Send token to backend
            const response = await fetch('/api/firebase-login', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: JSON.stringify({ idToken })
            });
            
            if (response.ok) {
                window.location.href = '/dashboard';
            }
        } catch (error) {
            console.error('❌ Firebase login error:', error);
            alert('Login failed: ' + error.message);
        }
    }
</script>
@endpush