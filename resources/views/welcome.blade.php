<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Free Courses-Home </title>
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="fonts/BeVietnamPro-Black.ttf">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/owl.carousel.min.css">

    <link rel="stylesheet" href="css/darkmode.css">
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
<!--load-page-->
         <div class="fixed-secreen-home">
            <img src="images/61fa30e18114819a29576391_online-ads.gif" alt="Student Coding" class="student-gif">
            <p>Loading, please wait...</p>
    </div>


    <button class="btn-top" title="Go back to top">
    <a href="#head"><i class="fa fa-arrow-up" aria-hidden="true"></i></a>
  </button>
<!--header-->

    <header id="head">


        <div class="top-banner " >
            <button class="mode-btn" title="Change Mode"><i class="fa fa-moon-o" aria-hidden="true"></i></button>
             <p>Free Courses  <i class="fa fa-star" aria-hidden="true" style="color: gold;"></i> Sale Ends Soon, Get It Now <i class="fa fa-arrow-right" aria-hidden="true"></i></p>


        </div>

        <!--Navbar-->

        <nav class="navbar navbar-expand-lg bg-body-tertiary nav-sec">
        <div class="container-fluid">
            <a class="navbar-brand" href="{{ url('/') }}"><img src="images/Logo (5).png"></a>
            <!--form-media-->
            <div class="d-flex form-media">
                <a class="btn btn-outline-success" href="{{ route('register') }}">Sign Up</a>
                <a class="btn btn-outline-success ms-2" href="{{ route('login') }}">Login</a>
            </div>
            <!--form-media-->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">

                <li class="nav-item">
                <a class="nav-link active" aria-current="page" href="{{ url('/') }}">Home</a>
                </li>
                <li class="nav-item">
                <a class="nav-link link " href="#courses" >Courses</a>
                </li>
                <li class="nav-item">
                <a class="nav-link link" href="#about">About Us</a>
                </li>
                <li class="nav-item">
                <a class="nav-link link" href="#pricing">Pricing</a>
                </li>
                <li class="nav-item">
                <a class="nav-link link" href="#contact">Contact</a>
                </li>

            </ul>

            </div>
            <form class="d-flex form-lg buttons" role="search">
                       <a class="btn btn-outline-success" href="{{ route('register') }}">Sign Up</a>
                <a class="btn btn-outline-success ms-2" href="{{ route('login') }}">Login</a>    </form>
        </div>
        </nav>

    </header>

<!--hero-section-->
    <section class="hero-section">

        <div class="content">
            <div class="container">
                <div class="top-p">
                    <img src="images/Abstract Line (1).png" class="img-1">
                    <p>
                        <span class="icon-wrapper"><img src="images/Icon (2).png"></span>
                        <span class="hero-span">Unlock </span>
                        <span class="hero-text"> Your Creative Potential</span>
                    </p>
                </div>

                <p class="parg1">with Online Design and <br class="br-media">Development Courses.</p>
                <p class="parg2">Learn from Industry Experts and Enhance Your Skills.</p>
            </div>

            <div class="buttons">
                <button><a href="#Courses">Explore Courses</a></button>
                <button><a href="#Pricing">View Pricing</a></button>
            </div>
        </div>
    </section>
<!--sec-cards-->
    <section class="sec-cards">
         <div class="owl-carousel owl-theme cards">
             <div class="card"><img src="images/Logo6.png"></div>
            <div class="card"><img src="images/Logo (12).png"></div>
            <div class="card"><img src="images/Vector (13).png"></div>
            <div class="card"><img src="images/Logo8.png"></div>
            <div class="card"><img src="images/Logo9.png"></div>
            <div class="card"><img src="images/Logo10.png"></div>
            <div class="card "><img src="images/Logo11.png"></div><!--class='card-s' -->
         </div>


    </section>
<!--sec-3-->
    <section class="sec-3">

        <div class="video-sec" >
            <div class="loading">
                <div class="button-load-out">
                    <i class="fa fa-play play" aria-hidden="true"></i>
                </div>
           </div>
            <video  poster="images/poster.png"    class="video" id="" >
                <source src="videos/intro.mp4" type="video/mp4">
            </video>

        </div>
    </section>
<!--sec-4-->
    <section class="sec-4" id="Benefits">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8">
                    <div class="content-up hide-sec4">
                        <h1>Benefits</h1>
                        <p>Lorem ipsum dolor sit amet consectetur. Tempus tincidunt etiam eget elit id imperdiet et. Cras eu sit dignissim lorem nibh et. Ac cum eget habitasse in velit fringilla feugiat senectus in.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="content-left hide-sec4">
                        <button><a href="#">View All</a></button>
                    </div>
                </div>






                    <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">

                        <div class="card content right " style="width: 18rem;">

                                <div><h1>01</h1></div>
                                <div class="p-content">
                                    <h3>Flexible Learning Schedule</h3>
                                    <p>Fit your coursework around your existing commitments and obligations.</p>
                                </div>
                                <div class="icon"><i class="fa fa-arrow-right" aria-hidden="true"></i></div>
                        </div>

                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">

                        <div class="card content right" style="width: 18rem;">

                        <div><h1>02</h1></div>
                        <div>
                            <h3>Expert Instruction</h3>
                            <p>Learn from industry experts who have hands-on experience in design and development.</p>
                        </div>
                        <div class="icon"><i class="fa fa-arrow-right" aria-hidden="true"></i></div>

                        </div>

                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">

                        <div class="card content right" style="width: 18rem;">

                        <div><h1>03</h1></div>
                        <div>
                            <h3>Diverse Course Offerings</h3>
                            <p>Explore a wide range of design and development courses covering various topics.</p>
                        </div>
                        <div class="icon"><i class="fa fa-arrow-right" aria-hidden="true"></i></div>
                    </div>

                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">

                        <div class="card content left" style="width: 18rem;">
                        <div><h1>04</h1></div>
                        <div>
                            <h3>Updated Curriculum</h3>
                            <p>Access courses with up-to-date content reflecting the latest trends and industry practices.</p>
                        </div>
                        <div class="icon"><i class="fa fa-arrow-right" aria-hidden="true"></i></div>
                    </div>

                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">

                        <div class="card content left" style="width: 18rem;">
                        <div><h1>05</h1></div>
                        <div>
                            <h3>Practical Projects and Assignments</h3>
                            <p>Develop a portfolio showcasing your skills and abilities to potential employers.</p>
                        </div>
                        <div class="icon"><i class="fa fa-arrow-right" aria-hidden="true"></i></div>
                    </div>

                </div>
                <div class="col-lg-4 col-md-6 col-sm-12 col-xs-12">

                        <div class="card content left" style="width: 18rem;">
                        <div><h1>06</h1></div>
                        <div>
                            <h3>Interactive Learning Environment</h3>
                            <p>Collaborate with fellow learners, exchanging ideas and feedback to enhance your understanding.</p>
                        </div>
                        <div class="icon"><i class="fa fa-arrow-right" aria-hidden="true"></i></div>
                    </div>

                </div>
            </div>
        </div>

    </section>
<!--sec-5-->
    <section class="sec-5" id="Courses">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8">
                    <div class="content-up hide-sec5" id="courses">
                        <h1>Our Courses</h1>
                        <p>Lorem ipsum dolor sit amet consectetur. Tempus tincidunt etiam eget elit id imperdiet et. Cras eu sit dignissim lorem nibh et. Ac cum eget habitasse in velit fringilla feugiat senectus in.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="content-left hide-sec5">
                        <button><a href="#courses">View All</a></button>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec5-left1" style="width: 18rem;">
                                <img src="images/Image(10).png" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="content-up">
                                        <div>
                                            <button>4 Weeks</button>
                                            <button>Beginner</button>
                                        </div>
                                       <h5>By John Smith</h5>
                                    </div>

                                    <h5 class="card-title">Web Design Fundamentals</h5>
                                    <p class="card-text">Learn the fundamentals of web design, including HTML, CSS, and responsive design principles. Develop the skills to create visually appealing and user-friendly websites.</p>
                                    <button class="btn"><a href="#courses #web">Get it Now</a></button>
                                </div>
                        </div>

                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec5-right1" style="width: 18rem;">
                                <img src="images/Image(8).png" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="content-up">
                                        <div>
                                            <button>6 Weeks</button>
                                            <button>Intermediate</button>
                                        </div>
                                       <h5>By Emily Johnson</h5>
                                    </div>

                                    <h5 class="card-title">UI/UX Design</h5>
                                    <p class="card-text">Master the art of creating intuitive user interfaces (UI) and enhancing user experiences (UX). Learn design principles, wireframing, prototyping, and usability testing techniques.</p>
                                    <button class="btn"><a href="#courses #UI/UX">Get it Now</a></button>
                                </div>
                        </div>

                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec5-left2" style="width: 18rem;">
                                <img src="images/Image(17).png" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="content-up">
                                        <div>
                                            <button>8 Weeks</button>
                                            <button>Intermediate</button>
                                        </div>
                                       <h5>By David Brown</h5>
                                    </div>

                                    <h5 class="card-title">Mobile App Development</h5>
                                    <p class="card-text">Dive into the world of mobile app development. Learn to build native iOS and Android applications using industry-leading frameworks like Swift and Kotlin.</p>
                                    <button class="btn"><a href="#courses #mobile">Get it Now</a></button>
                                </div>
                        </div>

                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec5-right2" style="width: 18rem;">
                                <img src="images/Image(18).png" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="content-up">
                                        <div>
                                            <button>10 Weeks</button>
                                            <button>Beginner</button>
                                        </div>
                                       <h5>By Sarah Thompson</h5>
                                    </div>

                                    <h5 class="card-title">Graphic Design for Beginners</h5>
                                    <p class="card-text">Discover the fundamentals of graphic design, including typography, color theory, layout design, and image manipulation techniques. Create visually stunning designs for print and digital media.</p>
                                    <button class="btn"><a href="#courses #graphic">Get it Now</a></button>
                                </div>
                        </div>

                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec5-left3" style="width: 18rem;">
                                <img src="images/Image(13).png" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="content-up">
                                        <div>
                                            <button>10 Weeks</button>
                                            <button>Intermediate</button>
                                        </div>
                                       <h5>By Michael Adams</h5>
                                    </div>

                                    <h5 class="card-title">Front-End Web Development</h5>
                                    <p class="card-text">Become proficient in front-end web development. Learn HTML, CSS, JavaScript, and popular frameworks like Bootstrap and React. Build interactive and responsive websites.</p>
                                    <button class="btn"><a href="#courses #front">Get it Now</a></button>
                                </div>
                        </div>

                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec5-right3" style="width: 18rem;">
                                <img src="images/Image(14).png" class="card-img-top" alt="...">
                                <div class="card-body">
                                    <div class="content-up">
                                        <div>
                                            <button>6 Weeks</button>
                                            <button>Advance</button>
                                        </div>
                                       <h5>By Jennifer Wilson</h5>
                                    </div>

                                    <h5 class="card-title">Advanced JavaScript</h5>
                                    <p class="card-text">Take your JavaScript skills to the next level. Explore advanced concepts like closures, prototypes, asynchronous programming, and ES6 features. Build complex applications with confidence.</p>
                                    <button class="btn"><a href="#courses">Get it Now</a></button>
                                </div>
                        </div>

                </div>














            </div>
        </div>

    </section>
<!--sec-6-->
    <section class="sec-6" id="Testimonials">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8">
                    <div class="content-up hide-sec6">
                        <h1>Our Testimonials</h1>
                        <p>Lorem ipsum dolor sit amet consectetur. Tempus tincidunt etiam eget elit id imperdiet et. Cras eu sit dignissim lorem nibh et. Ac cum eget habitasse in velit fringilla feugiat senectus in.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="content-left hide-sec6">
                        <button><a href="#">View All</a></button>
                    </div>
                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content  sec6-left1" style="width: 18rem;">
                                <div class="content-up">
                                    <p>The web design course provided a solid foundation for me. The instructors were knowledgeable and supportive, and the interactive learning environment was engaging. I highly recommend it!</p>
                                </div>
                               <div class="loading-down">
                                    <div class="content-down">
                                    <div class="content-name">
                                        <img src="images/girl1.png">
                                        <h1>Sarah L</h1>
                                    </div>

                                    <button class="button-1">Read Full Story</button>
                                </div>
                               </div>

                        </div>

                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec6-right1" style="width: 18rem;">
                                <div class="content-up">
                                    <p>The UI/UX design course exceeded my expectations. The instructor's expertise and practical assignments helped me improve my design skills. I feel more confident in my career now. Thank you!</p>
                                </div>

                                <div class="content-down">
                                    <div class="content-name">
                                        <img src="images/boy1.png">
                                        <h1>Jason M</h1>
                                    </div>

                                    <button class="button-2">Read Full Story</button>
                                </div>
                        </div>

                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec6-left2" style="width: 18rem;">
                                <div class="content-up">
                                    <p>The mobile app development course was fantastic! The step-by-step tutorials and hands-on projects helped me grasp the concepts easily. I'm now building my own app. Great course!</p>
                                </div>

                                <div class="content-down">
                                    <div class="content-name">
                                        <img src="images/girl2.png">
                                        <h1>Emily R</h1>
                                    </div>

                                    <button class="button-3">Read Full Story</button>
                                </div>
                        </div>

                </div>
                <div class="col-lg-6 col-md-12">

                        <div class="card content sec6-right2" style="width: 18rem;">
                                <div class="content-up">
                                    <p>I enrolled in the graphic design course as a beginner, and it was the perfect starting point. The instructor's guidance and feedback improved my design abilities significantly. I'm grateful for this course!</p>
                                </div>

                                <div class="content-down">
                                    <div class="content-name">
                                        <img src="images/boy2.png">
                                        <h1>Michael K</h1>
                                    </div>

                                    <button class="button-4">Read Full Story</button>
                                </div>
                        </div>

                </div>

            </div>
        </div>


    </section>
<!--sec-7-->
    <section class="sec-7" id="Pricing">
        <div class="container">
            <div class="row">
                <div class="col-lg-8 col-md-8" id="pricing">
                    <div class="content-up content-right hide-sec7">
                        <h1>Our Pricing</h1>
                        <p>Lorem ipsum dolor sit amet consectetur. Tempus tincidunt etiam eget elit id imperdiet et. Cras eu sit dignissim lorem nibh et. Ac cum eget habitasse in velit fringilla feugiat senectus in.</p>
                    </div>
                </div>
                <div class="col-lg-4 col-md-4">
                    <div class="content-left hide-sec7">
                        <button id="btn-yearly">Yearly</button>
                        <button id="btn-monthly" class="active">Monthly</button>

                    </div>
                </div>



                <div class="container-down monthly">
                <div class="col-lg-6 col-md-12 ">

                        <div class=" content sec7-left1" >
                                <div class="content-up">
                                    <button>Free Plan</button>
                                    <h1>$0<sub>/month</sub></h1>
                                </div>

                                <div class="content-down">
                                    <h3>Available Features</h3>

                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Access to selected free courses.</p>
                                    </div>
                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Limited course materials and resources.</p>
                                    </div>
                                    <div class="slies">
                                       <div>✔</div>
                                        <p>Basic community support.</p>
                                    </div>
                                    <div class="slies">
                                       <div>✔</div>
                                        <p>No certification upon completion.</p>
                                    </div>
                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Ad-supported platform.</p>
                                    </div>
                                    <div class="slies">
                                        <div class="pos">✖</div>
                                        <p>Access to exclusive Pro Plan community forums.</p>
                                    </div>
                                    <div class="slies">
                                        <div class="pos">✖</div>
                                        <p>Early access to new courses and updates.</p>
                                    </div>
                                </div>
                                <button class="go-btn">Get Started</button>

                        </div>
                </div>
                <div class="col-lg-6 col-md-12">
                    <div class="content sec7-right1" >
                                <div class="content-up">
                                    <button>Pro Plan</button>
                                    <h1>$79<sub>/month</sub></h1>
                                </div>

                                <div class="content-down">
                                    <h3>Available Features</h3>

                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Unlimited access to all courses.</p>
                                    </div>
                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Unlimited course materials and resources.</p>
                                    </div>
                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Priority support from instructors.</p>
                                    </div>
                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Course completion certificates.</p>
                                    </div>
                                    <div class="slies">
                                       <div>✔</div>
                                        <p>Ad-free experience.</p>
                                    </div>
                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Access to exclusive Pro Plan community forums.</p>
                                    </div>
                                    <div class="slies">
                                        <div>✔</div>
                                        <p>Early access to new courses and updates.</p>
                                    </div>
                                </div>
                                <button class="go-btn">Get Started</button>

                        </div>


                </div>
                </div>

                <div class="container-down yearly" >
                        <div class="col-lg-6 col-md-12">
                            <div class="content">
                            <div class="content-up">
                                <button>Basic Yearly</button>
                                <h1>$0<sub>/year</sub></h1>
                            </div>

                            <div class="content-down">
                                <h3>Available Features</h3>

                                <div class="slies">
                                    <div>✔</div>
                                    <p>Access to selected free courses all year.</p>
                                </div>
                                <div class="slies">
                                    <div>✔</div>
                                    <p>Limited downloadable resources.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Basic community support (email only).</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Ad-supported learning experience.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Monthly newsletter with free learning tips.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Access to selected live events once per quarter.</p>
                                </div>
                                <div class="slies">
                                <div class="pos">✖</div>
                                <p>Certificates upon completion.</p>
                                </div>
                                <div class="slies">
                                <div class="pos">✖</div>
                                <p>Access to premium discussions.</p>
                                </div>
                            </div>
                            <button class="go-btn">Get Started</button>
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

                                <div class="slies">
                                <div>✔</div>
                                <p>Unlimited access to all current & future courses.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Exclusive yearly webinars & workshops.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>1-on-1 mentoring sessions with instructors.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Certificates with yearly validation.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Access to downloadable premium resources.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Exclusive Pro Community + Private groups.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Early access to new courses and beta programs.</p>
                                </div>
                                <div class="slies">
                                <div>✔</div>
                                <p>Dedicated 24/7 priority support.</p>
                                </div>
                            </div>
                            <button class="go-btn">Get Started</button>
                            </div>
                        </div>
                </div>

            </div>
        </div>


    </section>

<!--sec-8-->
    <section class="sec-8" id="FAQ">
        <div class="container">
            <div class="row">
                <div class="container-content">
                <div class="col-lg-4 col-md-12 ">
                    <div class="content-r sec8-left1">
                        <h1>Frequently Asked Questions</h1>
                       <p>Still you have any questions? Contact our Team via support@skillbridge.com</p>
                       <button ><a href="#pricing #FAQ">See All FAQ’s</a></button>
                    </div>

                </div>
                <div class="col-lg-8 col-md-12">
                    <div class="content-l sec8-right1" >
                                <div class="content-up">
                                    <div class="div-1">
                                        <p>Can I enroll in multiple courses at once?</p>
                                        <button id="close">✖</button>
                                    </div>
                                    <div class="div-2" id="">
                                        <p>Absolutely! You can enroll in multiple courses simultaneously and access them at your convenience.</p>

                                        <div class="div-3" id="div-2">
                                            <p>Enrollment Process for Different Courses</p>
                                            <button><i class="fa fa-arrow-right" aria-hidden="true"></i></button>
                                        </div>
                                   </div>
                                </div>

                                <div class="content-down">
                                    <div class="slies">
                                        <p>What kind of support can I expect from instructors?</p>
                                        <button><i class="fa fa-plus" aria-hidden="true"></i></button>
                                    </div>
                                    <div class="slies">
                                        <p>Are the courses self-paced or do they have specific start and end dates?</p>
                                        <button><i class="fa fa-plus" aria-hidden="true"></i></button>
                                    </div>
                                    <div class="slies">
                                        <p>Are there any prerequisites for the courses?</p>
                                        <button><i class="fa fa-plus" aria-hidden="true"></i></button>
                                    </div>
                                    <div class="slies">
                                        <p>Can I download the course materials for offline access?</p>
                                        <button><i class="fa fa-plus" aria-hidden="true"></i></button>
                                    </div>


                                </div>


                        </div>


                </div>
                </div>

            </div>
        </div>


    </section>





<!-- Modal from-sec-6 -->
     <!--Sarah Modal -->
<div id="testimonialModal-1" class="modal">
  <div class="modal-content">
        <span class="close">✖</span>

        <!-- قسم الصورة والاسم والوظيفة -->
    <div class="profile">
      <img src="images/girl1.png" alt="Sarah L">
      <div class="profile-info">
        <h2>Sarah L</h2>
        <h4>Web Designer & Front-end Developer</h4>
      </div>
    </div>
    <!-- فقرة تعريفية -->
    <p class="intro">Sarah is a passionate web designer and front-end developer with over 5 years of experience. She enjoys creating responsive, user-friendly websites and mentoring junior designers.</p>



    <!-- قائمة الأعمال -->
    <h5>Projects & Achievements:</h5>
    <ul>
      <li>Redesigned company website increasing traffic by 40%</li>
      <li>Developed responsive UI for multiple clients</li>
      <li>Mentored 10+ junior designers</li>
    </ul>
  </div>
</div>
    <!-- Jason Modal -->
<div id="testimonialModal-2" class="modal">
  <div class="modal-content">
    <span class="close">✖</span>
        <!-- قسم الصورة والاسم والوظيفة -->
    <div class="profile">
      <img src="images/boy1.png" alt="Jason M">
      <div class="profile-info">
        <h2>Jason M</h2>
        <h4>UI/UX Designer</h4>
      </div>
    </div>
    <!-- فقرة تعريفية -->
    <p class="intro">Jason is a passionate web designer and front-end developer with over 5 years of experience. She enjoys creating responsive, user-friendly websites and mentoring junior designers.</p>



    <!-- قائمة الأعمال -->
    <h5>Projects & Achievements:</h5>
    <ul>
      <li>Redesigned company website increasing traffic by 40%</li>
      <li>Developed responsive UI for multiple clients</li>
      <li>Mentored 10+ junior designers</li>
    </ul>
  </div>
</div>
    <!-- Emily Modal -->
<div id="testimonialModal-3" class="modal">
  <div class="modal-content">
    <span class="close">✖</span>
        <!-- قسم الصورة والاسم والوظيفة -->
    <div class="profile">
      <img src="images/girl2.png" alt="Emily R">
      <div class="profile-info">
        <h2>Emily R</h2>
        <h4>Mobile App Developer</h4>
      </div>
    </div>
    <!-- فقرة تعريفية -->
    <p class="intro">Emily is a passionate web designer and front-end developer with over 5 years of experience. She enjoys creating responsive, user-friendly websites and mentoring junior designers.</p>



    <!-- قائمة الأعمال -->
    <h5>Projects & Achievements:</h5>
    <ul>
      <li>Redesigned company website increasing traffic by 40%</li>
      <li>Developed responsive UI for multiple clients</li>
      <li>Mentored 10+ junior designers</li>
    </ul>
  </div>
</div>
    <!-- Michael Modal -->
<div id="testimonialModal-4" class="modal">
  <div class="modal-content">
    <span class="close">✖</span>
        <!-- قسم الصورة والاسم والوظيفة -->
    <div class="profile">
      <img src="images/boy2.png" alt="Michael K">
      <div class="profile-info">
        <h2>Michael K</h2>
        <h4>Graphic Designer</h4>
      </div>
    </div>
    <!-- فقرة تعريفية -->
    <p class="intro">Michael is a passionate web designer and front-end developer with over 5 years of experience. She enjoys creating responsive, user-friendly websites and mentoring junior designers.</p>



    <!-- قائمة الأعمال -->
    <h5>Projects & Achievements:</h5>
    <ul>
      <li>Redesigned company website increasing traffic by 40%</li>
      <li>Developed responsive UI for multiple clients</li>
      <li>Mentored 10+ junior designers</li>
    </ul>
  </div>
</div>
<!---footer-->
    <footer>
        <div class="foot-up">
           <div class="foot-left">
                <a href="{{ url('/') }}"><img src="images/Logo (5).png"></a>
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
                            <li><a href="#Benefits">Benefits</a></li>
                            <li><a href="#Courses">Our Courses</a></li>
                            <li><a href="#Testimonials">Our Testimonials</a></li>
                            <li><a href="#FAQ">Our FAQ</a></li>
                        </ul>
                    </div>
                    <div class="div-2">

                        <h2 id="about">About Us</h2>
                        <ul>
                            <li>Company</li>
                            <li><a href="#about #achievements">Achievements</a></li>
                            <li><a href="#about #goals">Our Goals</a></li>
                        </ul>

                    </div>

            </div>

              <div class="div-3" id="contact">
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




    <script src="js/jQuery.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/owl.carousel.min.js"></script>
    <script src="js/main.js"></script>
    <script src="js/pricing.js"></script>
    <script src="js/darkmode.js"></script>
</body>
</html>
