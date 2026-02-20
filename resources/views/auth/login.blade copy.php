@extends('layout.frontend')

@section('content')

<section class="auth bg-base d-flex flex-wrap">  

    <!-- Left Image Section -->
    <div class="auth-left d-lg-block d-none">
        <div class="d-flex align-items-center flex-column h-100 justify-content-center">
            <img src="{{ asset('adminassets/images/auth/auth-img.png') }}" alt="Image">
        </div>
    </div>

    <!-- Right Login Section -->
    <div class="auth-right py-32 px-24 d-flex flex-column justify-content-center">
        <div class="max-w-464-px mx-auto w-100">

            <div class="text-center mb-32">
                <a href="{{ url('/') }}" class="mb-40 d-inline-block">
                    <img src="{{ asset('adminassets/images/logo.png') }}" alt="Logo">
                </a>
                <h4 class="mb-12">Sign In to your Account</h4>
                <p class="mb-32 text-secondary-light text-lg">
                    Welcome back! please enter your details
                </p>
            </div>

            <form method="POST" action="{{ route('login') }}">
                @csrf

                <!-- Email -->
                <div class="icon-field mb-16">
                    <span class="icon top-50 translate-middle-y">
                        <iconify-icon icon="mage:email"></iconify-icon>
                    </span>

                    <input type="email"
                        name="email"
                        value="{{ old('email') }}"
                        class="form-control h-56-px bg-neutral-50 radius-12 
                        @error('email') is-invalid @enderror"
                        placeholder="Email"
                        required autofocus>

                    @error('email')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Password -->
                <div class="position-relative mb-20">
                    <div class="icon-field">
                        <span class="icon top-50 translate-middle-y">
                            <iconify-icon icon="solar:lock-password-outline"></iconify-icon>
                        </span> 

                        <input type="password"
                            name="password"
                            id="your-password"
                            class="form-control h-56-px bg-neutral-50 radius-12
                            @error('password') is-invalid @enderror"
                            placeholder="Password"
                            required>
                    </div>

                    @error('password')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Remember & Forgot -->
                <div class="d-flex justify-content-between align-items-center mb-24">
                    <div class="form-check style-check d-flex align-items-center">
                        <input class="form-check-input" type="checkbox" 
                            name="remember" id="remember" {{ old('remember') ? 'checked' : '' }}>
                        <label class="form-check-label" for="remember">
                            Remember me
                        </label>
                    </div>

                    
                </div>

                <!-- Submit -->
                <button type="submit" 
                    class="btn btn-primary w-100 radius-12 py-16 mt-16">
                    Sign In
                </button>

                <!-- Register -->
                

            </form>

        </div>
    </div>
</section>

@endsection
