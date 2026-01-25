<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Free Courses - Login</title>
  <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
  <link rel="preload" href="{{ asset('fonts/BeVietnamPro-Black.ttf') }}" as="font" type="font/ttf" crossorigin>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('css/login.css') }}">
  <link rel="stylesheet" href="{{ asset('css/darkmode.css') }}">
</head>
<body>

<!--header-->
<header>
  <div class="top-banner">
    <button class="mode-btn" title="Toggle dark mode"><i class="fa fa-moon-o" aria-hidden="true"></i></button>
    <p>Free Courses <i class="fa fa-star" aria-hidden="true" style="color: gold;"></i> Sale Ends Soon, Get It Now <i class="fa fa-arrow-right" aria-hidden="true"></i></p>
  </div>

  <!--Navbar-->
  <nav class="navbar navbar-expand-lg bg-body-tertiary nav-sec">
    <div class="container-fluid">
      <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('images/Logo (5).png') }}" alt="Logo"></a>

      <!--form-media-->
      <form class="d-flex form-media" role="search">
        <a href="{{ route('register') }}" class="btn btn-outline-success btn1 me-2">Sign Up</a>
        <a href="{{ route('login') }}" class="btn btn-outline-success active">Login</a>
      </form>

      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarSupportedContent">
        <ul class="navbar-nav me-auto mb-2 mb-lg-0">
          <li class="nav-item">
            <a class="nav-link link" aria-current="page" href="{{ url('/') }}">Home</a>
          </li>
          <li class="nav-item">
            <a class="nav-link link" href="#">Courses</a>
          </li>
          <li class="nav-item">
            <a class="nav-link link" href="#">About Us</a>
          </li>
          <li class="nav-item">
            <a class="nav-link link" href="#">Pricing</a>
          </li>
          <li class="nav-item">
            <a class="nav-link link" href="#">Contact</a>
          </li>
        </ul>
      </div>

      <div class="d-flex form-lg buttons">
        <a href="{{ route('register') }}" class="btn btn-outline-success btn1 me-2">Sign Up</a>
        <a href="{{ route('login') }}" class="btn btn-outline-success active">Login</a>
      </div>
    </div>
  </nav>
</header>

<!--body-login-->
<section class="login-sec">
  <div class="perant">
    <div class="child-1">
      <div class="up">
        <h1>Students Testimonials</h1>
        <p>Lorem ipsum dolor sit amet consectetur. Tempus tincidunt etiam eget elit id imperdiet et. Cras eu sit dignissim lorem nibh et. Ac cum eget habitasse in velit fringilla feugiat senectus in.</p>
      </div>
      <div class="down">
        <div class="owl-carousel owl-theme">
          <!-- Carousel items remain the same -->
        </div>
      </div>
    </div>

    <div class="child-2">
      <div class="up">
        <h1>Login</h1>
        <p>Welcome back! Please log in to access your account.</p>
      </div>

      <!-- Login Form -->
      <form method="POST" action="{{ route('login') }}" class="login-form">
        @csrf

        <!-- Session Status -->
        @if (session('status'))
          <div class="alert alert-success mb-3">
            {{ session('status') }}
          </div>
        @endif

        <!-- Email Address -->
        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input id="email"
                 type="email"
                 class="form-control @error('email') is-invalid @enderror"
                 name="email"
                 value="{{ old('email') }}"
                 required
                 autofocus>
          @error('email')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Password -->
        <div class="mb-3">
          <label for="password" class="form-label">Password</label>
          <input id="password"
                 type="password"
                 class="form-control @error('password') is-invalid @enderror"
                 name="password"
                 required
                 autocomplete="current-password">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>

        <!-- Remember Me -->
        <div class="mb-3 form-check">
          <input id="remember_me"
                 type="checkbox"
                 class="form-check-input"
                 name="remember">
          <label class="form-check-label" for="remember_me">Remember me</label>
        </div>

        <div class="d-flex justify-content-between align-items-center mb-4">
          @if (Route::has('password.request'))
            <a class="text-decoration-none" href="{{ route('password.request') }}">
              Forgot your password?
            </a>
          @endif

          <button type="submit" class="btn btn-primary px-4">Log in</button>
        </div>
      </form>

      {{-- <div class="or">
        <span></span>
        <p>OR</p>
        <span></span>
      </div>

      <div class="login-by-google mb-3">
        <img src="{{ asset('images/google-icon.png') }}" alt="Google">
        <a href="#">Login with Google</a>
      </div> --}}

      <div class="down">
        <p>Don't have an account? </p>
        <a href="{{ route('register') }}">Sign Up</a>
        <img src="{{ asset('images/arrow.png') }}" alt="Arrow">
      </div>
    </div>
  </div>
</section>

<!--footer-->
<footer>
  <!-- Footer content remains the same but update asset paths -->
</footer>

<script src="{{ asset('js/jQuery.js') }}"></script>
<script src="{{ asset('js/owl.carousel.min.js') }}"></script>
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script>
{{-- <script src="{{ asset('js/login.js') }}"></script> --}}
<script src="{{ asset('js/darkmode.js') }}"></script>
</body>
</html>
