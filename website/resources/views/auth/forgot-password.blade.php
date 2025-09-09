@extends('layouts.web.master')

@section('content')
<div class="bg-light">
    <div class="container py-5">
      <div class="row d-flex justify-content-center align-items-center">
        <div class="col col-xl-10">
          <div class="card" style="border-radius: 1rem;">
            <div class="row g-0">
              <div class="col-md-6 col-lg-5 d-none d-md-block">
                <img src="assets/img2/log.jpg"
                  alt="login form" class="img-fluid" style="border-radius: 1rem 0 0 1rem;" />
              </div>
              <div class="col-md-6 col-lg-7 d-flex align-items-center">
                <div class="card-body p-4 p-lg-5 text-black">
  
                  <form class="mb-4" method="POST" action="{{ route('password.email') }}">
                    @csrf
  
                    <div class="d-flex align-items-center mb-3 pb-1">
                      <i class="fas fa-cubes fa-2x me-3" style="color: #2820c5;"></i>
                      <span class="h1 fw-bold mb-0">NeroSoft</span>
                    </div>
  
                    <h5 class="fw-normal mb-3 pb-3" style="letter-spacing: 1px;">Forgot Password ?</h5>
  
                    {{-- email --}}
                    <div data-mdb-input-init class="form-outline mb-2">
                        <label class="form-label" for="email">Email address <span class="text-danger">*</span></label>
                      <input type="email" id="email" class="form-control form-control @error('email') is-invalid @enderror" 
                      id="email" placeholder="Email" name="email"   value="{{ old('email') }}"/>
                      @error('email')
                      <span class="text-danger">{{ $message }} </span>
                      @enderror
                    </div>
                      
  
                    <div class="pt-1 mb-4">
                      <button data-mdb-button-init data-mdb-ripple-init class="btn btn-primary btn-icon-text" type="submit">Email Password Reset Link
                    </button>
                    </div>
  
                    <p class="mb-2 pb-lg-2"> Already registered?<a  href="{{ route('login') }}">Login</a>

        
                    <a href="#!" class="small text-muted">Terms of use.</a>
                    <a href="#!" class="small text-muted">Privacy policy</a>
                  </form>
  
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
</div>
@endsection