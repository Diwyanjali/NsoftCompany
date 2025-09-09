@extends('layouts.web.master')

@section('title', 'Career')

@section('content')

  <!-- Header Start -->
  <div class="container-fluid bg-breadcrumb">
    <div class="container text-center py-5" style="max-width: 900px;">
        <h4 class="text-white display-4 mb-4 wow fadeInDown" data-wow-delay="0.1s">Our Career</h4>
        <ol class="breadcrumb d-flex justify-content-center mb-0 wow fadeInDown" data-wow-delay="0.3s">
            <li class="breadcrumb-item"><a href="{{route('/')}}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{route('career')}}">Pages</a></li>
            <li class="breadcrumb-item active text-primary">Career</li>
        </ol>    
    </div>
</div>
<!-- Header End -->


<div class="container-fluid service py-5">
    <div class="container py-5">
        <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
            {{-- <h4 class="text-primary">OUR SERVICES</h4> --}}
            <h1 class="display-4 mb-4">About working here</h1>
            <p class="mb-0">Join Nerosoft Solutions for a vibrant and collaborative workplace where innovation thrives. We’re not just a company; we’re a community driven by shared goals and a passion for excellence. Discover a fulfilling career where your talents are valued, and your growth is our priority.
            </p>
        </div>

        <div class="row g-4 justify-content-center wow fadeInUp" data-wow-delay="0.2s"  style="gap: 7px;">
            <div class="card text-white mb-3 ml-3 wow fadeInUp" data-wow-delay="0.2s"  style="max-width: 18rem; background: var(--primary-bg); ">
                <div class="card-header"><i class="fa-solid fa-trophy"></i> Conductive environment</div>
                <hr class="my-2" style="border-top: 1px solid #fff;">

                <div class="card-body">
                  {{-- <h5 class="card-title text-primary">Primary card title</h5> --}}
                  <p class="card-text">At Nerosoft Solutions, our workplace is more than just desks and chairs; it's a dynamic space designed to foster creativity and collaboration. With open communication channels and a supportive atmosphere, we cultivate an environment where your ideas can flourish, and success becomes a shared journey.</p>
                </div>
              </div>


              <div class="card text-white mb-3 ml-3 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 18rem; background: var(--primary-bg);">
                <div class="card-header"><i class="fa-solid fa-handshake"></i> Shared success</div>
                <hr class="my-2" style="border-top: 1px solid #fff;">

                <div class="card-body">
                  {{-- <h5 class="card-title text-primary">Primary card title</h5> --}}
                  <p class="card-text">Experience the power of shared success at our company. We believe that individual accomplishments contribute to our collective achievement. As you grow professionally, so does the entire team. Join us, and let's celebrate milestones together as we build a legacy of success.</p>
                </div>
              </div>

              <div class="card text-white mb-3 ml-3 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 18rem; background: var(--primary-bg);">
                <div class="card-header"><i class="fa-solid fa-book-open"></i> Culture of learning</div>
                <hr class="my-2" style="border-top: 1px solid #fff;">

                <div class="card-body">
                  {{-- <h5 class="card-title text-primary">Primary card title</h5> --}}
                  <p class="card-text">We invest in your development, offering chances to enhance skills and stay ahead in industry trends. Join a team where curiosity is celebrated, and daily opportunities to expand your knowledge abound. Your colleagues aren't just team members; they're mentors, ready to guide you at every step. Questions are not just welcomed but encouraged in our collaborative atmosphere, where everyone contributes to each other's success.</p>
                </div>
              </div>

              <div class="card text-white  mb-3 ml-3 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 18rem; background: var(--primary-bg);">
                <div class="card-header"><i class="fa-solid fa-chart-line"></i> Fast growing</div>
                <hr class="my-2" style="border-top: 1px solid #fff;">

                <div class="card-body">
                  {{-- <h5 class="card-title text-primary">Primary card title</h5> --}}
                  <p class="card-text">Nerosoft Solutions is on the fast track to global success, breaking boundaries and expanding across borders. Join our dynamic and rapidly growing company, where exciting challenges and unparalleled opportunities for career advancement await. Your skills will be instrumental in shaping the future of our organization as we continue to push the limits and redefine success on a global scale. Come be a part of our journey – where growth knows no bounds!</p>
                </div>
              </div>

              <div class="card text-white  mb-3 ml-3 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 18rem; background: var(--primary-bg);">
                <div class="card-header"><i class="fa-solid fa-microchip"></i> Latest technology stack</div>
                <hr class="my-2" style="border-top: 1px solid #fff;">

                <div class="card-body">
                  {{-- <h5 class="card-title text-primary">Primary card title</h5> --}}
                  <p class="card-text">Become a part of our tech-forward community! Explore exciting opportunities to work with cutting-edge tools and platforms, keeping your skills sharp and your projects innovative. Join us and be a driving force in the ever-evolving world of technology.</p>
                </div>
              </div>

              <div class="card text-white  mb-3 ml-3 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 18rem; background: var(--primary-bg);">
                <div class="card-header"><i class="fa-solid fa-users"></i> Great colleagues</div>
                <hr class="my-2" style="border-top: 1px solid #fff;">

                <div class="card-body">
                  {{-- <h5 class="card-title text-primary">Primary card title</h5> --}}
                  <p class="card-text">Our workplace is filled with talented individuals who collaborate, support, and inspire one another. Experience the joy of working alongside great colleagues who share your commitment to excellence and create a positive and uplifting work environment.</p>
                </div>
              </div>

             
        </div>
    </div>
</div>


<div class="container-fluid service py-5">
  <div class="container py-5">
      <div class="text-center mx-auto pb-5 wow fadeInUp" data-wow-delay="0.2s" style="max-width: 800px;">
          {{-- <h4 class="text-primary">OUR SERVICES</h4> --}}
          <h1 class="display-4 mb-4">Open positions</h1>
           <p class="mb-0">Join Nerosoft Solutions for a career that blends innovation with work-life balance. Explore open positions and step into a future of meaningful work experiences. Your journey starts here!
          </p>
      </div>

      <div class="container mt-5 wow fadeInUp" data-wow-delay="0.2s">
        
      
        @if($careers->isEmpty())
            <div class="alert alert-info text-center">No job positions available at the moment.</div>
        @else
            <div class="row mb-3">
                @foreach ($careers as $career)
                    <div class="col-md-6 mb-4 bg-red-200">
                        <div class="cardd w-auto text-white mb-3">
                            <div class="card-body">
                                <h4 class="card-header text-white">{{ $career->title }}</h4>
                                <hr class="my-2" style="border-top: 1px solid #fff;">
                                <p class="card-body">{{ $career->description }}</p>
                                <p><strong>Location:</strong> {{ $career->location }}</p>
                                <p><strong>Phone Number:</strong> {{ $career->phone }}</p>
                                <p><strong>Email:</strong>{{$career->email}}</p>
                                <p><strong class="text-danger">Deadline:</strong> {{ date('F d, Y', strtotime($career->deadline)) }}</p>
                                <a href="javascript:void(0)" onclick="openApplyModal({{ $career->id }})" class="text-blue-600 hover:underline hover:text-blue-800">
                                  Apply Now →
                                </a>
                            </div>
                        </div>
                    </div>      
                @endforeach
            </div>
        @endif
      </div>      
  </div>
</div>

<!-- Apply Now Modal -->
<div class="modal fade" id="applyModal" tabindex="-1" aria-labelledby="applyModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="applyModalLabel">Apply for Job</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="jobApplicationForm" enctype="multipart/form-data" method="POST">
          @csrf
          <input type="hidden" id="job_id" name="job_id">
          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control  @error('name') is-invalid @enderror" id="name" name="name" placeholder="Enter your full name" value="{{ old('name') }}" required>
            @error('name')
            <span class="text-danger small">{{ $message }}</span>
        @enderror
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" placeholder="Enter your email" value="{{ old('email')}}" required>
            @error('email')
            <span class="text-danger small">{{ $message }}</span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="number" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone" placeholder="Enter your Phone No" required>
            @error('phone')
            <span class="text-danger small">{{ $message }}</span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="cv" class="form-label">Upload CV</label>
            <input type="file" class="form-control" id="cv" name="cv" accept=".pdf,.doc,.docx" required>
          </div>
          <button type="submit" class="btn btn-primary">Submit Application</button>
        </form>
      </div>
    </div>
  </div>
</div>






@endsection