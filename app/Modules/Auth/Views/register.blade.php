@extends('auth::layouts.app')

@section('title', 'Register')

@section('content')
<div class="container d-flex align-items-center justify-content-center min-vh-100">
    <div class="auth-card w-100">
        <div class="auth-header">
            <h3 class="mb-0"><i class="fas fa-user-plus me-2"></i>Register</h3>
        </div>
        
        <div class="card-body p-4">
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="registerForm">
                @csrf
                
                <div class="mb-3">
                    <label for="name" class="form-label">Full Name</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" class="form-control @if($errors ?? false) @if($errors->has('name')) is-invalid @endif @endif" 
                               id="name" name="name" value="{{ old('name') }}" 
                               placeholder="Enter your full name" required>
                    </div>
                    @if(($errors ?? false) && $errors->has('name'))
                        <span class="text-danger small">{{ $errors->first('name') }}</span>
                    @endif
                </div>
                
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
                               id="password" name="password" placeholder="Enter password" required>
                    </div>
                    @if(($errors ?? false) && $errors->has('password'))
                        <span class="text-danger small">{{ $errors->first('password') }}</span>
                    @endif
                </div>
                
                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirm Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-check-circle"></i></span>
                        <input type="password" class="form-control" 
                               id="password_confirmation" name="password_confirmation" 
                               placeholder="Confirm password" required>
                    </div>
                </div>
                
                <div class="d-grid gap-2">
                    <button type="submit" class="btn btn-primary" id="registerBtn">
                        <span id="registerText">Register</span>
                        <span id="registerSpinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
                    </button>
                    
                    <button type="button" class="btn btn-warning" onclick="registerWithFirebase()">
                        <i class="fas fa-fire me-2"></i>Register with Firebase JS
                    </button>
                </div>
                
                <hr class="my-4">
                
                <div class="text-center">
                    <p>Already have an account? 
                        <a href="{{ route('login') }}" class="text-decoration-none">Login here</a>
                    </p>
                </div>
            </form>
        </div>
        
        @if(config('app.debug'))
        <div class="card-footer bg-light">
            <small class="text-muted">
                <i class="fas fa-bug me-1"></i>Debug Mode Active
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
    document.getElementById('registerForm').addEventListener('submit', function() {
        document.getElementById('registerText').textContent = 'Creating Account...';
        document.getElementById('registerSpinner').classList.remove('d-none');
        document.getElementById('registerBtn').disabled = true;
        console.log('📝 Registration form submitted');
    });

    // Firebase JS Registration
    async function registerWithFirebase() {
        console.log('🔥 Attempting Firebase JS registration');
        
        const name = document.getElementById('name').value;
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password_confirmation').value;
        
        if (!email || !password || !name) {
            alert('Please fill all fields');
            return;
        }
        
        if (password !== passwordConfirm) {
            alert('Passwords do not match');
            return;
        }
        
        try {
            const userCredential = await window.createUserWithEmailAndPassword(window.firebaseAuth, email, password);
            console.log('✅ Firebase registration successful:', userCredential.user);
            
            // Update profile with display name
            await window.updateProfile(userCredential.user, {
                displayName: name
            });
            
            // Send verification email
            await window.sendEmailVerification(userCredential.user);
            console.log('📧 Verification email sent');
            
            alert('Registration successful! Please check your email for verification.');
            window.location.href = '/login';
        } catch (error) {
            console.error('❌ Firebase registration error:', error);
            alert('Registration failed: ' + error.message);
        }
    }
</script>
@endpush