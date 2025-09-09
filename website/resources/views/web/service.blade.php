@extends('layouts.web.master')
@section('title', 'service')
@section('content')
  <!-- Header Start -->
  <div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Services</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{ route('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('service') }}">Pages</a></li>
            <li class="breadcrumb-item active text-primary">Service</li>
        </ol>    
    </div>
</div>
<!-- Header End -->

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
                        <img src="assets/img2/erp.jpg" class="img-fluid rounded-top w-100" alt="">
                        <div class="service-icon p-3">
                            <i class="fa fa-hospital fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="#" class="d-inline-block h4 mb-4">Odoo ERP </a>
                            <p class="mb-4">Transform your business with Odoo ERP Services, delivering streamlined, optimized, and integrated solutions tailored to your enterprise needs. </p>
                            {{-- <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a> --}}
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.4s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="assets/img2/consult.jpg" class="img-fluid rounded-top w-100" alt="">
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
                        <img src="assets/img2/web.jpg" class="img-fluid rounded-top w-100" alt="">
                        <div class="service-icon p-3">
                            <i class="fa fa-laptop fa-2x"></i>                        </div>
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
            {{-- <div class="col-md-6 col-lg-6 col-xl-3 wow fadeInUp" data-wow-delay="0.8s">
                <div class="service-item">
                    <div class="service-img">
                        <img src="img/blog-4.png" class="img-fluid rounded-top w-100" alt="">
                        <div class="service-icon p-3">
                            <i class="fa fa-home fa-2x"></i>
                        </div>
                    </div>
                    <div class="service-content p-4">
                        <div class="service-content-inner">
                            <a href="#" class="d-inline-block h4 mb-4">Home Insurance</a>
                            <p class="mb-4">Lorem ipsum dolor sit amet consectetur adipisicing elit. Perspiciatis, eum!</p>
                            <a class="btn btn-primary rounded-pill py-2 px-4" href="#">Read More</a>
                        </div>
                    </div>
                </div>
            </div> --}}
            {{-- <div class="col-12 text-center wow fadeInUp" data-wow-delay="0.2s">
                <a class="btn btn-primary rounded-pill py-3 px-5" href="#">More Services</a>
            </div> --}}
        </div>
    </div>
</div>

{{-- ERP --}}
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h4 class="text-primary">SERVICES WE OFFER</h4>
            <h1 class="display-4 mb-4">Odoo ERP</h1>
            <p>At Nerosoft, we take great pride in offering our flagship service, ERP for Startups, using the Odoo ERP software tailored for businesses across diverse industries. Our team excels in customizing Odoo to align with the unique contours of your startup, providing scalable solutions that empower your enterprise.</p>       
        </div>

        <div class="row g-5">
            {{-- Left Card --}}
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item-content bg-dark rounded p-5 h-100">
                    <h4 class="text-white">Why should your Business choose Odoo?</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-primary me-2"></i> Unified Business Management Apps</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Adaptability & Scalability of the eco-system</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Tailored Customization Options</li>
                        <li><i class="fa fa-check text-primary me-2"></i> User Friendly Interfaces</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Customer Support and Community</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Seamless Integrations Support</li>
                    </ul>
                </div>
            </div>

            {{-- Right Card --}}
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item-content bg-dark rounded p-5 h-100">
                    <h4 class="text-white">Our Odoo ERP Services Include:</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-primary me-2"></i> Comprehensive ERP Solutions</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Modules Implementation</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Customization</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Integration</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Migration</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Training and Support</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Consultation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Consult --}}
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h1 class="display-4 mb-4">Business Consultation</h1>
            <p>As businesses navigate the complex and ever-changing landscape of the market, it can be challenging to identify the way forward towards growth and sustainability. That’s why Nerosoft’s Business Consultation service is here to help. Our team of seasoned advisors has a keen understanding of market dynamics, enabling them to provide strategic insights tailored to your enterprise’s unique needs. From optimizing your processes to identifying untapped opportunities, count on Nerosoft to provide holistic guidance that elevates your business. Whether you’re a startup, an IT solution company, or a full-service digital marketing agency, our business consultation services are designed to propel your growth trajectory.</p>       
        </div>

        <div class="row g-5">
            {{-- Left Card --}}
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item-content bg-dark rounded p-5 h-100">
                    <h4 class="text-white">Why should you focus on Business Consultation?</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-primary me-2"></i> Unified Business Management Apps</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Adaptability & Scalability of the eco-system</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Tailored Customization Options</li>
                        <li><i class="fa fa-check text-primary me-2"></i> User Friendly Interfaces</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Customer Support and Community</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Seamless Integrations Support</li>
                    </ul>
                </div>
            </div>

            {{-- Right Card --}}
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item-content bg-dark rounded p-5 h-100">
                    <h4 class="text-white">Our Business Consultation services include:</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-primary me-2"></i> Comprehensive ERP Solutions</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Modules Implementation</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Customization</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Integration</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Migration</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Training and Support</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Consultation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- WEb Development --}}
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            <h1 class="display-4 mb-4">Website Development</h1>
            <p>At Nerosoft, we take great pride in offering customized solutions for various businesses, ensuring their website aligns with the unique contours of their business. Our team of experts excels at crafting innovative websites that prioritize user centrality, providing tailored services for IT solution companies.</p>       
        </div>

        <div class="row g-5">
            {{-- Left Card --}}
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item-content bg-dark rounded p-5 h-100">
                    <h4 class="text-white">Why Should Your Business Invest in Website Development?</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-primary me-2"></i> First Impressions Matter</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Mobile-Optimized Design </li>
                        <li><i class="fa fa-check text-primary me-2"></i> SEO-Friendly Architecture</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Customizable and Scalable </li>
                        <li><i class="fa fa-check text-primary me-2"></i>Fast Loading Speeds</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Secure and Reliable</li>
                    </ul>            
                </div>
            </div>
            {{-- Right Card --}}
            <div class="col-xl-6 wow fadeInLeft" data-wow-delay="0.2s">
                <div class="about-item-content bg-dark rounded p-5 h-100">
                    <h4 class="text-white">Our Website Development Services Include:</h4>
                    <ul class="list-unstyled">
                        <li><i class="fa fa-check text-primary me-2"></i> Custom Website Design and Development</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Responsive Design</li>
                        <li><i class="fa fa-check text-primary me-2"></i> E-commerce Development</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Content Management Systems (CMS)</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Search Engine Optimization (SEO)</li>
                        <li><i class="fa fa-check text-primary me-2"></i> Website Maintenance and Support</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Client Review Section --}}
<div class="container-fluid testimonial pb-5">
    <div class="container pb-5">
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
                            <img src="assets/img2/c1.jpg" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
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
                            <img src="assets/img2/c2.jpg" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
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
                            <img src="assets/img2/c3.jpg" class="img-fluid h-100 rounded" style="object-fit: cover;" alt="">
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

    @endsection