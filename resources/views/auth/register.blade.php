<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free Courses-Sign-up</title>
    <link rel="stylesheet" href="css/owl.carousel.min.css">
        <link rel="stylesheet" href="css/bootstrap.min.css">

    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="fonts/BeVietnamPro-Black.ttf">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/login.css">
    <link rel="stylesheet" href="css/signUp.css">
    <link rel="stylesheet" href="css/darkmode.css">
</head>
<body>

<!--load-page-->
     <div class="fixed-secreen-home">
            <img src="images/61fa30e18114819a29576391_online-ads.gif" alt="Student Coding" class="student-gif">
            <p>Loading, please wait...</p>
    </div>
<!--header-->
    <header>
        <div class="top-banner" >
            <button class="mode-btn" title="Change Mode"><i class="fa fa-moon-o" aria-hidden="true"></i></button>
             <p>Free Courses  <i class="fa fa-star" aria-hidden="true" style="color: gold;"></i> Sale Ends Soon, Get It Now <i class="fa fa-arrow-right" aria-hidden="true"></i></p>


        </div>

        <!--Navbar-->

        <nav class="navbar navbar-expand-lg bg-body-tertiary nav-sec">
        <div class="container-fluid">
            <a class="navbar-brand" href="index.html"><img src="images/Logo (5).png"></a>
            <!--form-media-->
            <form class="d-flex form-media" role="search">
                <a class="btn btn-outline-success active" href="{{ route('register') }}">Sign Up</a>
                <a class="btn btn-outline-success btn1" href="{{ route('login') }}">Login</a>
            </form>
            <!--form-media-->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                <a class="nav-link link" aria-current="page" href="index.html">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link link" href="courses.html">Courses</a>
                </li>
                <li class="nav-item">
                <a class="nav-link link" href="about.html">About Us</a>
                </li>
                <li class="nav-item">
                <a class="nav-link link" href="pricing.html">Pricing</a>
                </li>
                <li class="nav-item">
                <a class="nav-link link" href="contact.html">Contact</a>
                </li>

            </ul>

            </div>
            <form class="d-flex form-lg buttons" role="search">
                <button class="btn btn-outline-success active"><a href="{{ route('register') }}">Sign Up</a></button>
                <button class="btn btn-outline-success btn1" ><a href="{{ route('login') }}">Login</a></button>
            </form>
        </div>
        </nav>

    </header>

<!--body-login-->
<section class="signUp-sec ">
    <div class="perant">
        <div class="child-1">
            <div class="up">
                <h1>Students Testimonials</h1>
<p>Our users love the platform! They find our courses engaging, easy to follow, and highly beneficial for advancing their skills.</p>
            </div>
                   <div class="flex gap-4 items-center">
    <img src="{{ asset('images/girl1.png') }}" alt="Sarah L" class="w-12 h-12 rounded-full object-cover">
    <img src="{{ asset('images/boy1.png') }}" alt="Jason M" class="w-12 h-12 rounded-full object-cover">
    <img src="{{ asset('images/girl2.png') }}" alt="Emily R" class="w-12 h-12 rounded-full object-cover">
    <img src="{{ asset('images/boy2.png') }}" alt="Michael K" class="w-12 h-12 rounded-full object-cover">
</div>


            <div class="down">
               <div class="owl-carousel owl-theme">
                        <div>
                             <div class="card content">
                                                <div class="content-up">
                                                    <p>The web design course provided a solid foundation for me. The instructors were knowledgeable and supportive, and the interactive learning environment was engaging. I highly recommend it!</p>
                                                </div>

                                                <div class="content-down">
                                                    <div class="content-name">
                        <img src="{{ asset('images/girl1.png') }}" alt="Sarah L" class="w-12 h-12 rounded-full object-cover">
                                                        <h1>Sarah L</h1>
                                                    </div>

                                                    <button>Read Full Story</button>
                                                </div>
                                            </div>
                        </div>
                        <div>
                             <div class="card content" >
                                            <div class="content-up">
                                                <p>The UI/UX design course exceeded my expectations. The instructor's expertise and practical assignments helped me improve my design skills. I feel more confident in my career now. Thank you!</p>
                                            </div>

                                            <div class="content-down">
                                                <div class="content-name">
                        <img src="{{ asset('images/boy1.png') }}" alt="Jason M" class="w-12 h-12 rounded-full object-cover">
                                                    <h1>Jason M</h1>
                                                </div>

                                                <button>Read Full Story</button>
                                            </div>
                                        </div>
                        </div>
                        <div>
                             <div class="card content" >
                                                <div class="content-up">
                                                    <p>The mobile app development course was fantastic! The step-by-step tutorials and hands-on projects helped me grasp the concepts easily. I'm now building my own app. Great course!</p>
                                                </div>

                                                <div class="content-down">
                                                    <div class="content-name">
                        <img src="{{ asset('images/girl2.png') }}" alt="Emily R" class="w-12 h-12 rounded-full object-cover">
                                                        <h1>Emily R</h1>
                                                    </div>

                                                    <button>Read Full Story</button>
                                                </div>
                                            </div>
                        </div>
                        <div>
                             <div class="card content">
                                            <div class="content-up">
                                                <p>I enrolled in the graphic design course as a beginner, and it was the perfect starting point. The instructor's guidance and feedback improved my design abilities significantly. I'm grateful for this course!</p>
                                            </div>

                                            <div class="content-down">
                                                <div class="content-name">
                        <img src="{{ asset('images/boy2.png') }}" alt="Michael K" class="w-12 h-12 rounded-full object-cover">
                                                    <h1>Michael K</h1>
                                                </div>

                                                <button>Read Full Story</button>
                                            </div>
                                        </div>
                        </div>

                </div>
            </div>
        </div>



        <div class="child-2">
            <div class="up">
                <h1>Sign Up</h1>
                <p>Create an account to unlock exclusive features.</p>
</div>


            <form method="POST" action="{{ route('register') }}">
    @csrf

    <!-- Name -->
    <div class="mb-3">
        <x-input-label for="name" :value="__('Name')" />
        <x-text-input id="name"
                      class="form-control"
                      type="text"
                      name="name"
                      :value="old('name')"
                      required
                      autofocus />
        <x-input-error :messages="$errors->get('name')" class="mt-2" />
    </div>

    <!-- Email Address -->
    <div class="mb-3">
        <x-input-label for="email" :value="__('Email')" />
        <x-text-input id="email"
                      class="form-control"
                      type="email"
                      name="email"
                      :value="old('email')"
                      required />
        <x-input-error :messages="$errors->get('email')" class="mt-2" />
    </div>

    <!-- Password -->
    <div class="mb-3">
        <x-input-label for="password" :value="__('Password')" />
        <x-text-input id="password"
                      class="form-control"
                      type="password"
                      name="password"
                      required
                      autocomplete="new-password" />
        <x-input-error :messages="$errors->get('password')" class="mt-2" />
    </div>

    <!-- Confirm Password -->
    <div class="mb-4">
        <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
        <x-text-input id="password_confirmation"
                      class="form-control"
                      type="password"
                      name="password_confirmation"
                      required />
        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
    </div>

    <!-- Terms Agreement -->
    <div class="mb-4 form-check">
        <input id="terms"
               type="checkbox"
               class="form-check-input @error('terms') is-invalid @enderror"
               name="terms"
               required>
        <label class="form-check-label" for="terms">
            {{ __('I agree to the :terms_of_service and :privacy_policy') }}
        </label>
        @error('terms')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="d-flex justify-content-between align-items-center">
        <a class="text-decoration-none" href="{{ route('login') }}">
            {{ __('Already registered?') }}
        </a>

        <x-primary-button class="ms-3" style="background-color: #f48524; color: white;">
            {{ __('Register') }}
        </x-primary-button>
    </div>
</form>

    {{-- <x-guest-layout>
    <form method="POST" action="{{ route('register') }}">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />

            <x-text-input id="password" class="block mt-1 w-full"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />

            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />

            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500" href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout> --}}


            {{-- <div class="or">
                <span></span>
                <p>OR</p>
                <span></span>
            </div>


            <div class="login-by-google">
                <img src="images/google-icon.png">
                <a href="">Login with Google</a>
            </div> --}}


            <div class="down">
                <p>Already have an account? </p>
                <a href="{{ route('login') }}">Login</a>
                <img src="images/arrow.png">
                <i></i>
            </div>
        </div>
    </div>
</section>


<div id="Terms-modal" class="modal">
    <div class="modal-content">
        <span class="close">✖</span>
        <h2 id="modalTitle">Terms of Use</h2>
        <p id="modalText">
            <p>Welcome to our platform!</p>
            <p>By accessing or using this website, you agree to comply with and be bound by the following Terms of Use.
            Please read them carefully before proceeding.</p>

            <h2>1. Account Responsibility:</h2>
             <p>You are responsible for maintaining the confidentiality of your account information and all activities that occur under your account.</p>
            <h2>2. Use of Content:</h2>
             <p>All courses, materials, and resources on this site are provided for personal, educational use only. Reproduction or redistribution without permission is prohibited.</p>

             <h2>3. Payments and Refunds:</h2>
             <p>If applicable, course payments are non-refundable once access to the content is granted, unless otherwise stated.</p>

             <h2>4. Prohibited Activities:</h2>
             <p>You agree not to use this platform for any illegal, abusive, or unauthorized purposes.</p>

             <h2>5. Changes to Terms:</h2>
             <p>We reserve the right to modify or update these Terms at any time. Continued use of the site means you accept any changes.</p>

             <h2>6. Contact:</h2>
             <p>For any questions about these Terms, please contact us at: support@example.com</p>


        </p>
    </div>
</div>
<div id="Privacy-modal" class="modal">
    <div class="modal-content">
        <div class="close-cover"><span class="close">✖</span></div>
        <h2 id="modalTitle">Privacy Policy</h2>
        <p id="modalText">
            <p>Your privacy matters to us.</p>
            <p>This Privacy Policy explains how we collect, use, and protect your personal information when you use our website and services.<p>

            <h2>1. Information We Collect:</h2>
             <p>We may collect personal details such as your name, email address, and phone number when you register, enroll in a course, or contact us.</p>

            <h2>2. How We Use Your Information:</h2>
             <p>Your information is used to improve our services, provide support, send important updates, and deliver a personalized learning experience.</p>

             <h2>3. Data Protection:</h2>
             <p>We apply appropriate technical and organizational measures to protect your data from unauthorized access, loss, or misuse.</p>

             <h2>4. Cookies:</h2>
             <p>Our website uses cookies to enhance your browsing experience and analyze site performance. You can disable cookies in your browser settings if you prefer.</p>

             <h2>5. Third-Party Services:</h2>
             <p>We may use trusted third-party tools (such as payment gateways or analytics providers) that follow strict data protection policies.</p>

             <h2>6. Your Rights:</h2>
             <p>You have the right to access, modify, or request deletion of your personal information by contacting us at privacy@example.com<p>

            <h2>7. Policy Updates:</h2>
             <p>We may update this Privacy Policy occasionally. Please check this page periodically for any changes.<p>


        </p>
    </div>
</div>
<!---footer-->
    <footer>
        <div class="foot-up">
           <div class="foot-left">
                <a href="index.html"><img src="images/Logo (5).png"></a>
                <div>
                    <i class="fa fa-envelope" aria-hidden="true"></i>
                    <p><a href="hello@skillbridge.com">hello@skillbridge.com</a> </p>
                </div>
                <div>
                    <i class="fa fa-phone icon" aria-hidden="true"></i>
                    <p><a href="+91 00000 00000">+91 91813 23 2309</a></p>
                </div>
                <div>
                    <i class="fa fa-map-marker icon" aria-hidden="true"></i>
                    <p><a href="https://www.google.com/maps/place/Gaza">Somewhere in the World</a></p>
                </div>
            </div>


            <div class="foot-right">
                    <div class="div-1">
                        <h2>Home</h2>
                        <ul>
                            <li><a href="index.html #Benefits">Benefits</a></li>
                            <li><a href="index.html #Courses">Our Courses</a></li>
                            <li><a href="index.html #Testimonials">Our Testimonials</a></li>
                            <li><a href="index.html #FAQ">Our FAQ</a></li>
                        </ul>
                    </div>
                    <div class="div-2">

                        <h2>About Us</h2>
                        <ul>
                            <li>Company</li>
                            <li><a href="about.html #achievements">Achievements</a></li>
                            <li><a href="about.html #goals">Our Goals</a></li>
                        </ul>

                    </div>

            </div>

              <div class="div-3">
                    <h2>Social Profiles</h2>
                    <div class="icon">
                        <a href="http://www.facebook.com/FreeCourses" target="_blank">
                            <i class="fa fa-facebook-square facebook" aria-hidden="true" title="http://www.facebook.com/FreeCourses"></i>
                        </a>

                    </div>
                    <div class="icon">
                       <a href="http://www.twitter.com/FreeCourses" target="_blank">
                        <i class="fa fa-twitter twitter" aria-hidden="true" title="http://www.twitter.com/FreeCourses"></i>
                       </a>
                    </div>
                    <div class="icon">
                        <a href="http://www.linkedin.com/FreeCourses" target="_blank">
                         <i class="fa fa-linkedin-square linkedin" aria-hidden="true" title="http://www.linkedin.com/FreeCourses"></i>

                        </a>
                    </div>

            </div>
        </div>


        <p class="foot-down">© 2023 Skillbridge. All rights reserved.</p>
    </footer>


<!-- Scripts -->
<script src="{{ asset('js/jquery.js') }}"></script> <!-- jQuery أولاً -->
<script src="{{ asset('js/bootstrap.bundle.min.js') }}"></script> <!-- Bootstrap مع Popper -->
<script src="{{ asset('js/owl.carousel.min.js') }}"></script> <!-- Owl Carousel بعد jQuery -->
<script src="{{ asset('js/main.js') }}"></script> <!-- ملفاتك الخاصة -->
<script src="{{ asset('js/darkmode.js') }}"></script>
{{-- <script src="{{ asset('js/signup.js') }}"></script> --}} <!-- فعال عند الحاجة -->


</body>
</html>

