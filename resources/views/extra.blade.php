{{-- login page --}}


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


{{-- register page --}}


<div class="container">
    <div class="row">
        <div class="col-12">
            <div class="breadcrumb-content">
                <h2 class="breadcrumb-title">Sign Up</h2>
                <div class="breadcrumb-list">
                    <a href="/">Home</a>
                    <span>Sign Up</span>
                </div>
            </div>
        </div>
    </div>
</div>

     <!-- sign up area start -->
     <div class="account-area pt-120 pb-120">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xl-7 col-lg-8 col-md-10">
                    <div class="account-wrap">
                        <div class="account-top sign-up">
                            <div class="account-top-current">
                                <span>Sign Up</span>
                            </div>
                            <div class="account-top-link">
                                <a href="/login">Sign In</a>
                            </div>
                        </div>
                        <div class="account-main">
                            <h3 class="account-title">Sign in to Your Account 👋</h3>
                            <form method="POST" action="{{ route('register.post') }}" class="account-form">
                                @csrf
                                <div class="account-form-item mb-20">
                                    <div class="account-form-label">
                                        <label>Name</label>
                                    </div>
                                    <div class="account-form-input">
                                        <input type="text" name="name" placeholder="Name">
                                    </div>
                                    @error('name') <span class="text-danger">{{ $message }}</span> @enderror
                                </div>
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
                                 <div class="account-form-item mb-15">
                                    <div class="account-form-label">
                                        <label>Confirm Password</label>
                                    </div>
                                    <div class="account-form-input account-form-input-pass">
                                        <input type="password" name="password_confirmation" placeholder="*********">
                                        <span><i class="fa-thin fa-eye"></i></span>
                                    </div>
                                </div>
                                <div class="account-form-condition">
                                    <label class="condition_label">Remember Me
                                        <input type="checkbox">
                                        <span class="check_mark"></span>
                                    </label>
                                </div>
                                <div class="account-form-button">
                                    <button type="submit" class="account-btn">Sign Up</button>
                                </div>
                            </form>
                                <div class="account-bottom-text">
                                    <p>Already have an account ?  <a href="/login">Sign In for here</a></p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- sign up area end -->