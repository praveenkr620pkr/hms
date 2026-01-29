@extends('layout.layout')

@section('content')

{{-- <section class="py-5">
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow">
                <div class="card-header">Login</div>
                <div class="card-body">
                    <form method="POST" action="{{ route('login.post') }}">
                        @csrf
                        <div class="mb-3">
                            <label>Email:</label>
                            <input type="email" name="email" class="form-control" required>
                            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <div class="mb-3">
                            <label>Password:</label>
                            <input type="password" name="password" class="form-control" required>
                            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                        </div>
                        <button type="submit" class="btn btn-primary">Login</button>
                        <p class="mt-3">Don't have an account? <a href="{{ route('register') }}"> Register</a></p>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</section> --}}

<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="breadcrumb-content">
                <h2 class="breadcrumb-title">Sign In</h2>
                <div class="breadcrumb-list">
                    <a href="/">Home</a>
                    <span>Sign In</span>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- sign in area start -->
<div class="account-area pt-120 pb-120">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-7 col-lg-8 col-md-10">
                <div class="account-wrap">
                    <div class="account-top">
                        <div class="account-top-link">
                            <a href="/register">Sign Up</a>
                        </div>
                        <div class="account-top-current">
                            <span>Sign In</span>
                        </div>
                    </div>
                    <div class="account-main">
                        <h3 class="account-title">Sign in to Your Account 👋</h3>
                        <form method="POST" action="{{ route('login.post') }}" class="account-form">
                            @csrf
                            <div class="account-form-item mb-20">
                                <div class="account-form-label">
                                    <label>Your Email</label>
                                </div>
                                <div class="account-form-input">
                                    <input type="email" name="email" placeholder="Enter Your Email">
                                </div>
                                @error('email') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="account-form-item mb-15">
                                <div class="account-form-label">
                                    <label>Your Password</label>
                                    <a href="#">Forgot Password ?</a>
                                </div>
                                <div class="account-form-input account-form-input-pass">
                                    <input type="password" name="password" placeholder="*********">
                                    <span><i class="fa-thin fa-eye"></i></span>
                                </div>
                                @error('password') <span class="text-danger">{{ $message }}</span> @enderror
                            </div>
                            <div class="account-form-condition">
                                <label class="condition_label">Remember Me
                                    <input type="checkbox">
                                    <span class="check_mark"></span>
                                </label>
                            </div>
                            <div class="account-form-button">
                                <button type="submit" class="account-btn">Sign In</button>
                            </div>
                        </form>
                        <div class="account-bottom">
                            <div class="account-bottom-text">
                                <p>Don’t have an account ?  <a href="/register">Sign Up</a></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- sign in area end -->

@endsection