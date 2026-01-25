<x-app-layout>
    <x-slot name="header"></x-slot>

    {{-- Load Screen --}}
    <div class="fixed-secreen-home">
        <img src="{{ asset('images/61fa30e18114819a29576391_online-ads.gif') }}" alt="Student Coding" class="student-gif">
        <p>Loading, please wait...</p>
    </div>

    {{-- Header --}}
    <header>
        <div class="top-banner">
            <button class="mode-btn" title="Go back to top"><i class="fa fa-moon-o"></i></button>
            <p> Courses <i class="fa fa-star" style="color: gold;"></i> Sale Ends Soon, Get It Now <i class="fa fa-arrow-right"></i></p>
        </div>

        {{-- Navbar --}}
        <nav class="navbar navbar-expand-lg bg-body-tertiary nav-sec">
            <div class="container-fluid">
                <a class="navbar-brand" href="{{ url('/') }}"><img src="{{ asset('images/Logo (5).png') }}"></a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        <li class="nav-item"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/courses') }}">Courses</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/about') }}">About Us</a></li>
                        <li class="nav-item"><a class="nav-link active" href="{{ url('/pricing') }}">Pricing</a></li>
                        <li class="nav-item"><a class="nav-link" href="{{ url('/contact') }}">Contact</a></li>
                    </ul>
                    <div class="d-flex form-lg buttons">
                        <a class="btn btn-outline-success" href="{{ route('register') }}">Sign Up</a>
                        <a class="btn btn-outline-success" href="{{ route('login') }}">Login</a>
                    </div>
                </div>
            </div>
        </nav>
    </header>

    {{-- CSS --}}
    <link rel="stylesheet" href="{{ asset('css/font-awesome.min.css') }}">
    <link rel="preload" href="{{ asset('fonts/BeVietnamPro-Black.ttf') }}" as="font" type="font/ttf" crossorigin>
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/courses.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pricing.css') }}">
    <link rel="stylesheet" href="{{ asset('css/darkmode.css') }}">

    {{-- Pricing Section --}}
    <section class="sec-11">
        <div class="content-left">
            <h2>Our Pricings</h2>
        </div>
        <div class="content-right">
            <p>Welcome to SkillBridge's Pricing Plan page, where we offer two comprehensive options to cater to your needs: Free and Pro. Explore our pricing options below and choose the one that best fits your requirements.</p>
        </div>
    </section>

    {{-- Pricing Cards --}}
    <section class="sec-7" id="Pricing">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 col-md-4">
                    <div class="content-left">
                        <button id="btn-yearly">Yearly</button>
                        <button id="btn-monthly" class="active">Monthly</button>
                    </div>
                </div>

                <div class="container-down monthly row">
                    {{-- Free Plan --}}
                    <div class="col-lg-6 col-md-12">
                        <div class="content">
                            <div class="content-up">
                                <button>Free Plan</button>
                                <h1>$0<sub>/month</sub></h1>
                            </div>
                            <div class="content-down">
                                <h3>Available Features</h3>
                                <div class="slies"><div>✔</div><p>Access to selected free courses.</p></div>
                                <div class="slies"><div>✔</div><p>Limited course materials and resources.</p></div>
                                <div class="slies"><div>✔</div><p>Basic community support.</p></div>
                                <div class="slies"><div>✔</div><p>No certification upon completion.</p></div>
                                <div class="slies"><div>✔</div><p>Ad-supported platform.</p></div>
                                <div class="slies"><div class="pos">✖</div><p>Access to exclusive Pro Plan community forums.</p></div>
                                <div class="slies"><div class="pos">✖</div><p>Early access to new courses and updates.</p></div>
                            </div>
<a href="{{ route('plan-request.create', ['plan' => 'Free']) }}"
   style="
       display: inline-block;
       background-color: orange;
       color: black;
       padding: 12px 120px;   /* هذا اللي ضاعف الطول */
       border-radius: 8px;
        margin-left: 40px;
        margin-top: 20px;
       font-weight: bold;
       text-decoration: none;
       text-align: center;
       transition: all 0.3s ease;
   "
   onmouseover="this.style.backgroundColor='#ff9800'; this.style.transform='scale(1.05)'"
   onmouseout="this.style.backgroundColor='orange'; this.style.transform='scale(1)'"
>
   Get Started
</a>
                        </div>
                    </div>

                    {{-- Pro Plan --}}
                    <div class="col-lg-6 col-md-12">
                        <div class="content">
                            <div class="content-up">
                                <button>Pro Plan</button>
                                <h1>$79<sub>/month</sub></h1>
                            </div>
                            <div class="content-down">
                                <h3>Available Features</h3>
                                <div class="slies"><div>✔</div><p>Unlimited access to all courses.</p></div>
                                <div class="slies"><div>✔</div><p>Unlimited course materials and resources.</p></div>
                                <div class="slies"><div>✔</div><p>Priority support from instructors.</p></div>
                                <div class="slies"><div>✔</div><p>Course completion certificates.</p></div>
                                <div class="slies"><div>✔</div><p>Ad-free experience.</p></div>
                                <div class="slies"><div>✔</div><p>Access to exclusive Pro Plan community forums.</p></div>
                                <div class="slies"><div>✔</div><p>Early access to new courses and updates.</p></div>
                            </div>
<a href="{{ route('plan-request.create', ['plan' => 'Pro']) }}"  style="
       display: inline-block;
       background-color: orange;
       color: black;
       padding: 12px 120px;   /* هذا اللي ضاعف الطول */
       border-radius: 8px;
        margin-left: 40px;
        margin-top: 20px;
       font-weight: bold;
       text-decoration: none;
       text-align: center;
       transition: all 0.3s ease;
   "
   onmouseover="this.style.backgroundColor='#ff9800'; this.style.transform='scale(1.05)'"
   onmouseout="this.style.backgroundColor='orange'; this.style.transform='scale(1)'"
>
   Get Started
</a>
                        </div>
                    </div>
                </div>

                {{-- Yearly Plans --}}
                <div class="container-down yearly row">
                    <div class="col-lg-6 col-md-12">
                        <div class="content">
                            <div class="content-up">
                                <button>Basic Yearly</button>
                                <h1>$0<sub>/year</sub></h1>
                            </div>
                            <div class="content-down">
                                <h3>Available Features</h3>
                                <div class="slies"><div>✔</div><p>Access to selected free courses all year.</p></div>
                                <div class="slies"><div>✔</div><p>Limited downloadable resources.</p></div>
                                <div class="slies"><div>✔</div><p>Basic community support (email only).</p></div>
                                <div class="slies"><div>✔</div><p>Ad-supported learning experience.</p></div>
                            </div>
<a href="{{ route('plan-request.create', ['plan' => 'Basic Yearly']) }}"  style="
       display: inline-block;
       background-color: orange;
       color: black;
       padding: 12px 120px;   /* هذا اللي ضاعف الطول */
       border-radius: 8px;
        margin-left: 40px;
        margin-top: 20px;
       font-weight: bold;
       text-decoration: none;
       text-align: center;
       transition: all 0.3s ease;
   "
   onmouseover="this.style.backgroundColor='#ff9800'; this.style.transform='scale(1.05)'"
   onmouseout="this.style.backgroundColor='orange'; this.style.transform='scale(1)'"
>
   Get Started
</a>
                        </div>
                    </div>

                    <div class="col-lg-6 col-md-12">
                        <div class="content">
                            <div class="content-up">
                                <button>Pro Yearly</button>
                                <h1>$799<sub>/year</sub></h1>
                            </div>
                            <div class="content-down">
                                <h3>Available Features</h3>
                                <div class="slies"><div>✔</div><p>Unlimited access to all current & future courses.</p></div>
                                <div class="slies"><div>✔</div><p>Exclusive yearly webinars & workshops.</p></div>
                                <div class="slies"><div>✔</div><p>1-on-1 mentoring sessions with instructors.</p></div>
                                <div class="slies"><div>✔</div><p>Certificates with yearly validation.</p></div>
                                <div class="slies"><div>✔</div><p>Access to downloadable premium resources.</p></div>
                                <div class="slies"><div>✔</div><p>Exclusive Pro Community + Private groups.</p></div>
                                <div class="slies"><div>✔</div><p>Early access to new courses and beta programs.</p></div>
                                <div class="slies"><div>✔</div><p>Dedicated 24/7 priority support.</p></div>
                            </div>
<a href="{{ route('plan-request.create', ['plan' => 'Pro Yearly']) }}" style="
       display: inline-block;
       background-color: orange;
       color: black;
       padding: 12px 120px;   /* هذا اللي ضاعف الطول */
       border-radius: 8px;
        margin-left: 40px;
        margin-top: 20px;
       font-weight: bold;
       text-decoration: none;
       text-align: center;
       transition: all 0.3s ease;
   "
   onmouseover="this.style.backgroundColor='#ff9800'; this.style.transform='scale(1.05)'"
   onmouseout="this.style.backgroundColor='orange'; this.style.transform='scale(1)'"
>
   Get Started
</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Footer --}}
    <footer>
        <div class="foot-up">
            <div class="foot-left">
                <a href="{{ url('/') }}"><img src="{{ asset('images/Logo (5).png') }}"></a>
                <div><i class="fa fa-envelope"></i><p><a href="mailto:hello@skillbridge.com">hello@skillbridge.com</a></p></div>
                <div><i class="fa fa-phone"></i><p><a href="tel:+9191813232309">+91 91813 23 2309</a></p></div>
                <div><i class="fa fa-map-marker"></i><p><a href="https://www.google.com/maps/place/Gaza">Somewhere in the World</a></p></div>
            </div>
        </div>
        <p class="foot-down">© 2023 Skillbridge. All rights reserved.</p>
    </footer>

    {{-- Scripts --}}
    <script src="{{ asset('js/jQuery.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/pricing.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
    <script src="{{ asset('js/darkmode.js') }}"></script>

</x-app-layout>
