@extends('layouts.web.master')

@section('title', 'About')

@section('content')


  <!-- Header Start -->
  <div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our About</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{ route('/') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('about')}}">Pages</a></li>
            <li class="breadcrumb-item active text-primary">About</li>
        </ol>    
    </div>
</div>
<!-- Header End -->


    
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
                                <img src="assets/img2/about.jpg" class="img-fluid rounded w-100" alt="">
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

@endsection