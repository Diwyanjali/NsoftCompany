@extends('layouts.web.master')

@section('content')

<!-- Modal Search Start -->
<div class="modal fade" id="searchModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content rounded-0">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Search by keyword</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body d-flex align-items-center bg-primary">
                <div class="input-group w-75 mx-auto d-flex">
                    <input type="search" class="form-control p-3" placeholder="keywords" aria-describedby="search-icon-1">
                    <span id="search-icon-1" class="btn bg-light border nput-group-text p-3"><i class="fa fa-search"></i></span>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Modal Search End -->

<!-- Carousel Start -->
<div class="header-carousel owl-carousel">
    <div class="header-carousel-item" style="background:rgb(3, 2, 10);">
        <div class="carousel-caption">
            <div class="container">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-7 animated fadeInLeft">
                        <div class="text-sm-center text-md-start">
                            {{-- <h4 class="text-white text-uppercase fw-bold mb-4">Welcome To LifeSure</h4> --}}
                            <h1 class="display-1 text-white mb-4">Solutions Takes Shape of Your Business</h1>
                            <p class="mb-5 fs-5">Experience the transformative power of Nerosoft’s adaptive strategies, ensuring your success journey is unparalleled and future-proof.
                            </p>
                            <div class="d-flex justify-content-center justify-content-md-start flex-shrink-0 mb-4">
                                {{-- <a class="btn btn-light rounded-pill py-3 px-4 px-md-5 me-2" href="#"><i class="fas fa-play-circle me-2"></i> Watch Video</a> --}}
                                <a class="btn btn-dark rounded-pill py-3 px-4 px-md-5 ms-2" href="">Get In Touch</a>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 animated fadeInRight">
                        <div class="calrousel-img" style="object-fit: cover;">
                            <img src="{{asset('assets/img/carousel-2.png')}}" class="img-fluid w-100" alt="">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- Carousel End -->

<!-- Feature Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">OUR SERVICES</h4>
            <h1 class="display-4 mb-4">We Provide Best Services</h1>
            <p class="mb-0">Explore services designed for your business growth
                Join us in our journey defined by passion, innovation, and the pursuit of your triumphant success story
            </p>
        </div>
        <div class="row g-4 justify-content-center">
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{asset('assets/img2/erp.jpg')}}" class="img-fluid rounded-top w-100" alt="">
                        <div class="service-icon p-3">
                            <i class="fa fa-hospital fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <h3 class="d-inline-block h4 mb-4">Odoo ERP </h3>
                            <p class="mb-4">Transform your business with Odoo ERP Services, delivering streamlined, optimized, and integrated solutions tailored to your enterprise needs. </p>
                            {{-- <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a> --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{asset('assets/img2/consult.jpg')}}" class="img-fluid rounded-top w-100" alt="">
                        <div class="service-icon p-3">
                            <i class="fa fa-users fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="#" class="d-inline-block h4 mb-4">Business Consultations
                            </a>
                            <p class="mb-4">Position your business for a competitive edge with insights, expert guidance, and solutions through Business Consultation—solving challenges with Advanced Business Solutions.</p>
                            {{-- <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a> --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="{{asset('assets/img2/web.jpg')}}" class="img-fluid rounded-top w-100" alt="">
                        <div class="service-icon p-3">
                            <i class="fa fa-laptop fa-2x"></i>                     
                           </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="#" class="d-inline-block h4 mb-4">Website Development</a>
                            <p class="mb-4" >Create user-centric, high-performing websites that elevate your digital experience. We craft solutions tailored to your needs, ensuring satisfaction and success with Advanced Business IT Solutions.</p>
                            {{-- <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a> --}}
                        </div>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
</div>
<!-- Feature End -->

<!-- About Start -->
<div class="container-fluid bg-light about py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item-content bg-white rounded p-5 h-100">
                    <h4 class="text-primary text-uppercase">About Our Company</h4>
                    <h1 class="display-4 mb-4">High Range of Exploring Protection</h1>
                    <p>At Nerosoft Solutions, we sculpt innovative and adaptive business solutions, ensuring your enterprise sails smoothly through the digital age. With a team of industry mavens, we amalgamate years of expertise, knowledge, and innovative strategies to ensure your business not only thrives but also resonates with technological prowess and sustainability in the digital realm. Dive into a world where solutions are not just provided but are shaped meticulously to align with your business contours, ensuring enhanced functionality and sustainable growth.
                    </p>
                    <p>Nerosoft Solutions is one of the Best Managed IT Service Provider and is dedicated to elevating your business. We cater to your unique needs, streamlining everything from Odoo ERP Services to personalized Web and Mobile Application Development, along with meticulous Bookkeeping Services for your financial landscape. As your committed IT support and service partner, we provide Digital Marketing Solutions crafted to make your brand shine online. Your business is our commitment
                    </p>
                  
                    {{-- <a class="btn btn-primary rounded-pill py-3 px-5" href="#">More Information</a> --}}
                </div>
            </div>
            <div class="col-xl-6 wow fadeInRight" data-wow-delay="0.2s">
                <div class="bg-white rounded p-5 h-100">
                    <h4 class="text-primary text-uppercase">Elevate your business with our innovative solutions</h4>
                    <h5 class=" mb-4">Connect with us today to discuss and kickstart your project with expert guidance and support

                    </h5>

                    <div class="row g-4 justify-content-center">
                        <div class="col-12">
                            <div class="rounded bg-light">
                                <img src="{{asset('assets/img2/about.jpg')}}" class="img-fluid rounded w-100" alt="">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="counter-item bg-dark rounded p-3 h-100">
                                <div class="counter-counting">
                                    <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">129</span>
                                    <span class="h1 fw-bold text-primary">+</span>
                                </div>
                                <h4 class="mb-0 text-white">Successful Projects</h4>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="counter-item bg-dark rounded p-3 h-100">
                                <div class="counter-counting">
                                    <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">99</span>
                                    <span class="h1 fw-bold text-primary">+</span>
                                </div>
                                <h4 class="mb-0 text-white">Active Clients</h4>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="counter-item bg-dark rounded p-3 h-100">
                                <div class="counter-counting">
                                    <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">556</span>
                                    <span class="h1 fw-bold text-primary">+</span>
                                </div>
                                <h4 class="mb-0 text-white">Skilled Agents</h4>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="counter-item bg-dark rounded p-3 h-100">
                                <div class="counter-counting">
                                    <span class="text-primary fs-2 fw-bold" data-toggle="counter-up">967</span>
                                    <span class="h1 fw-bold text-primary">+</span>
                                </div>
                                <h4 class="mb-0 text-white">Years of Experience</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- About End -->

<!-- services odoo Start -->
<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Our Core</h4>
            <h1 class="display-4 mb-4">Odoo ERP Services</h1>
            {{-- <p class="mb-0">Join Nerosoft Solutions for a vibrant and collaborative workplace where innovation thrives. We’re not just a company; we’re a community driven by shared goals and a passion for excellence. Discover a fulfilling career where your talents are valued, and your growth is our priority.
            </p> --}}
        </div>

        <div class="row g-4 justify-content-center wow fadeInUp" data-wow-delay="0.2s"  style="gap: 7px;">
                     
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="cardd text-white mb-3 ml-3 h-100">
                    
                    {{-- <div class="service-content p-4"> --}}
                        <div class="service-content-inner flex-grow-1 p-4">
                            <h1 class="text-primary mb-0 ">odoo</h1>
                            <h2 class="d-inline-block h4 mb-4 text-white">Consultancy</h2>
                            <p class="mb-4">Expert guidance to align Odoo with your business needs</p>
                          
                        </div>
                    {{-- </div> --}}
                </div>
            </div>

            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="cardd text-white mb-3 ml-3 h-100">
                    
                    {{-- <div class="service-content p-4"> --}}
                        <div class="service-content-inner flex-grow-1 p-4">
                            <h1 class="text-primary mb-0 ">odoo</h1>
                            <h2 class="d-inline-block h4 mb-4 text-white">Implementation</h2>
                            <p class="mb-4">Seamless deployment of Odoo tailored to your operations</p>
                          
                        </div>
                    {{-- </div> --}}
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="cardd text-white mb-3 ml-3 h-100">
                    
                    {{-- <div class="service-content p-4"> --}}
                        <div class="service-content-inner flex-grow-1 p-4">
                            <h1 class="text-primary mb-0 ">odoo</h1>
                            <h2 class="d-inline-block h4 mb-4 text-white">Customization</h2>
                            <p class="mb-4">Tailored Odoo solutions to fit your unique business processes</p>
                          
                        </div>
                    {{-- </div> --}}
                </div>
            </div>

            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="cardd text-white mb-3 ml-3 h-100">
                    
                    {{-- <div class="service-content p-4"> --}}
                        <div class="service-content-inner flex-grow-1 p-4">
                            <h1 class="text-primary mb-0 ">odoo</h1>
                            <h2 class="d-inline-block h4 mb-4 text-white">Migration</h2>
                            <p class="mb-4">Smooth transition of your data and systems to the latest Odoo version</p>
                          
                        </div>
                    {{-- </div> --}}
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="cardd text-white mb-3 ml-3 h-100">
                    
                    {{-- <div class="service-content p-4"> --}}
                        <div class="service-content-inner flex-grow-1 p-4">
                            <h1 class="text-primary mb-0 ">odoo</h1>
                            <h2 class="d-inline-block h4 mb-4 text-white">Integration</h2>
                            <p class="mb-4">Connect Odoo with your existing systems for streamlined operations</p>
                          
                        </div>
                    {{-- </div> --}}
                </div>
            </div>

            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="cardd text-white mb-3 ml-3 h-100">
                    
                    {{-- <div class="service-content p-4"> --}}
                        <div class="service-content-inner flex-grow-1 p-4">
                            <h1 class="text-primary mb-0 ">odoo</h1>
                            <h2 class="d-inline-block h4 mb-4 text-white">Support</h2>
                            <p class="mb-4">Ongoing support to ensure your Odoo system runs efficiently</p>
                          
                        </div>
                    {{-- </div> --}}
                </div>
            </div>             
        </div>
    </div>
</div>


<!-- Work Process Section -->
<div class="text-center mt-3" style="background: var(--primary-bg);">
    <div class="container py-5 mt-4 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
        <h5 class="text-light text-uppercase">Work Process</h5>
        <h2 class="text-white fw-bold">Solutions to Company & Individuals</h2>
    </div>

    <div class="container">
        <div class="row justify-content-center align-items-center mt-5 wow fadeInUp flex-wrap" data-wow-delay="0.2s">
            <!-- Step 1 -->
            <div class="col-lg-2 col-md-3 col-sm-6 text-center mb-4">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow mx-auto" style="width: 100px; height: 100px;">
                    <i class="fas fa-file-alt fa-3x text-primary"></i>
                </div>
                <h5 class="text-white mt-3">Step 01</h5>
                <p class="text-light">Requirement Analysis</p>
            </div>

            <!-- Arrow -->
            <div class="col-lg-1 col-md-1 d-none d-md-block text-center">
                <i class="fas fa-arrow-right fa-2x text-white"></i>
            </div>

            <!-- Step 2 -->
            <div class="col-lg-2 col-md-3 col-sm-6 text-center mb-4">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow mx-auto" style="width: 100px; height: 100px;">
                    <i class="fas fa-eye fa-3x text-primary"></i>
                </div>
                <h5 class="text-white mt-3">Step 02</h5>
                <p class="text-light">Gap Analysis of Requirement vs Odoo</p>
            </div>

            <!-- Arrow -->
            <div class="col-lg-1 col-md-1 d-none d-md-block text-center">
                <i class="fas fa-arrow-right fa-2x text-white"></i>
            </div>

            <!-- Step 3 -->
            <div class="col-lg-2 col-md-3 col-sm-6 text-center mb-4">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow mx-auto" style="width: 100px; height: 100px;">
                    <i class="fas fa-cogs fa-3x text-primary"></i>
                </div>
                <h5 class="text-white mt-3">Step 03</h5>
                <p class="text-light">Implementation</p>
            </div>

            <!-- Arrow -->
            <div class="col-lg-1 col-md-1 d-none d-md-block text-center">
                <i class="fas fa-arrow-right fa-2x text-white"></i>
            </div>

            <!-- Step 4 -->
            <div class="col-lg-2 col-md-3 col-sm-6 text-center mb-4">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow mx-auto" style="width: 100px; height: 100px;">
                    <i class="fas fa-chalkboard-teacher fa-3x text-primary"></i>
                </div>
                <h5 class="text-white mt-3">Step 04</h5>
                <p class="text-light">User Training and Go-Live</p>
            </div>

            <!-- Arrow -->
            <div class="col-lg-1 col-md-1 d-none d-md-block text-center">
                <i class="fas fa-arrow-right fa-2x text-white"></i>
            </div>

            <!-- Step 5 -->
            <div class="col-lg-2 col-md-3 col-sm-6 text-center mb-4">
                <div class="bg-white rounded-circle d-flex align-items-center justify-content-center shadow mx-auto" style="width: 100px; height: 100px;">
                    <i class="fas fa-handshake fa-3x text-primary"></i>
                </div>
                <h5 class="text-white mt-3">Step 05</h5>
                <p class="text-light">Support and Improvements</p>
            </div>
        </div>
    </div>
</div>

{{-- Client Review Section --}}
<div class="container-fluid testimonial pb-5">
    <div class="container py-5 mt-4 ">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">TESTIMONIAL</h4>
            <h1 class="display-4 mb-4">What Our Customers Are Saying</h1>
            <p class="mb-0">Experience the transformative power of Nerosoft Solutions. Hear from our satisfied clients as they share their success stories. Our innovative strategies and expert solutions have revolutionized businesses, creating unparalleled functionality and sustainable growth. Discover how our meticulously crafted solutions, tailored to your needs, can navigate you through the digital landscape with unmatched expertise and adaptability. Our clients are at the heart of our success, and we’re ready to make you our next success story.
            </p>
        </div>
        <div class="owl-carousel testimonial-carousel wow fadeInUp" data-wow-delay="0.2s">
            <div class="testimonial-item bg-light rounded">
                <div class="row g-0">
                    <div class="col-4  col-lg-4 col-xl-3">
                        <div class="h-100">
                            <img src="{{asset('assets/img2/c1.jpg')}}" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
                        </div>
                    </div>
                    <div class="col-8 col-lg-8 col-xl-9">
                        <div class="d-flex flex-column my-auto text-start p-4">
                            <h4 class="text-dark mb-0">Kyle Merwin</h4>
                            <p class="mb-3">CO-owner</p>
                            <div class="d-flex text-primary mb-3">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                            </div>
                            <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam,
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonial-item bg-light rounded">
                <div class="row g-0">
                    <div class="col-4  col-lg-4 col-xl-3">
                        <div class="h-100">
                            <img src="{{asset('assets/img2/c2.jpg')}}" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
                        </div>
                    </div>
                    <div class="col-8 col-lg-8 col-xl-9">
                        <div class="d-flex flex-column my-auto text-start p-4">
                            <h4 class="text-dark mb-0">Olivia</h4>
                            <p class="mb-3">CO-owner</p>
                            <div class="d-flex text-primary mb-3">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star text-body"></i>
                            </div>
                            <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam,
                            </p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="testimonial-item bg-light rounded">
                <div class="row g-0">
                    <div class="col-4  col-lg-4 col-xl-3">
                        <div class="h-100">
                            <img src="{{asset('assets/img2/c3.jpg')}}" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
                        </div>
                    </div>
                    <div class="col-8 col-lg-8 col-xl-9">
                        <div class="d-flex flex-column my-auto text-start p-4">
                            <h4 class="text-dark mb-0">Liam</h4>
                            <p class="mb-3">CO-owner</p>
                            <div class="d-flex text-primary mb-3">
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star"></i>
                                <i class="fas fa-star text-body"></i>
                                <i class="fas fa-star text-body"></i>
                            </div>
                            <p class="mb-0">Lorem, ipsum dolor sit amet consectetur adipisicing elit. Enim error molestiae aut modi corrupti fugit eaque rem nulla incidunt temporibus quisquam,
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Team Start -->
<div class="container-fluid team pb-5">
    <div class="container pb-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">Our Team</h4>
            <h1 class="display-4 mb-4">Meet Our Expert Team Members</h1>
            <p class="mb-0">Lorem ipsum dolor, sit amet consectetur adipisicing elit. Tenetur adipisci facilis cupiditate recusandae aperiam temporibus corporis itaque quis facere, numquam, ad culpa deserunt sint dolorem autem obcaecati, ipsam mollitia hic.
            </p>
        </div>
        <div class="row g-4">
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.2s">
                <div class="team-item">
                    <div class="team-img">
                        <img src="{{asset('assets/img/team-1.jpg')}}" class="img-fluid rounded-top w-100" alt="">
                        <div class="team-icon">
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-0" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-title p-4">
                        <h4 class="mb-0">David James</h4>
                        <p class="mb-0">Profession</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                <div class="team-item">
                    <div class="team-img">
                        <img src="{{asset('assets/img/team-4.jpg')}}" class="img-fluid rounded-top w-100" alt="">
                        <div class="team-icon">
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-0" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-title p-4">
                        <h4 class="mb-0">David James</h4>
                        <p class="mb-0">Profession</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.6s">
                <div class="team-item">
                    <div class="team-img">
                        <img src="{{asset('assets/img/team-3.jpg')}}" class="img-fluid rounded-top w-100" alt="">
                        <div class="team-icon">
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-0" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-title p-4">
                        <h4 class="mb-0">David James</h4>
                        <p class="mb-0">Profession</p>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="team-item">
                    <div class="team-img">
                        <img src="{{asset('assets/img/team-4.jpg')}}" class="img-fluid rounded-top w-100" alt="">
                        <div class="team-icon">
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-facebook-f"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-twitter"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-2" href=""><i class="fab fa-linkedin-in"></i></a>
                            <a class="btn btn-primary btn-sm-square rounded-pill mb-0" href=""><i class="fab fa-instagram"></i></a>
                        </div>
                    </div>
                    <div class="team-title p-4">
                        <h4 class="mb-0">David James</h4>
                        <p class="mb-0">Profession</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<!-- Team End -->

<!-- Vision Section -->
  <div class="container-fluid bg-light about py-5">
    <div class="container">
        <div class="row g-5 justify-content-center text-center">
            <!-- Main About Section -->
            <div class="col-lg-6 col-md-10 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item-content bg-white rounded p-5 h-100 shadow">
                    <h1 class="display-4 mb-4">Elevating Business with Odoo Innovation</h1>
                    <p>Empowering Your Business with Customized, Cutting-Edge Solutions as Certified Odoo Implementors and Silver Implementation Partners</p>
                    <img src="{{asset('assets/img2/odoo.jpeg')}}" alt="Odoo Logo" class="img-fluid mb-2" style="max-width: 150px;">
                    {{-- <img src="assets/img2/siva.png" alt="Odoo Logo" class="img-fluid" style="max-width: 150px;"> --}}

                </div>
            </div>

            <!-- Vision & Mission Sections -->
            <div class="col-lg-6 col-md-10 d-flex flex-column align-items-center">
                <div class="col-12 col-sm-10 wow fadeInRight mb-3" data-wow-delay="0.2s">
                    <div class="about-item-content bg-white rounded p-5 h-100 shadow">
                        <h4 class="text-primary text-uppercase">Our Vision</h4>
                        <p>To be the leading provider of innovative and sustainable business solutions, empowering enterprises to thrive in the digital age.</p>
                    </div>
                </div>
                <div class="col-12 col-sm-10 wow fadeInRight" data-wow-delay="0.2s">
                    <div class="about-item-content text-white rounded p-5 h-100 shadow" style="background: var(--primary-bg); ">
                        <h4 class="text-primary text-uppercase">Our Mission</h4>
                        <p>Our mission is to shape innovative IT solutions that align with your business needs, driving growth and sustainability as certified Odoo Implementors and Silver Partners.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>



@endsection
