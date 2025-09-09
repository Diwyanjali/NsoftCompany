

<!-- Navbar & Hero Start -->
<div class="container-fluid nav-bar px-0 px-lg-4 py-lg-0">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <a href="{{route('/')}}" class="navbar-brand p-0">
                {{-- <h1 class="text-primary mb-0"> --}}
                    <img src="{{asset('assets/img2/S&M.png')}}" alt="Logo" class="img-fluid" style="max-width: 500px; height: auto;">
                    {{-- NeroSoft</h1> --}}
                 
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                <span class="fa fa-bars"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarCollapse">
                <div class="navbar-nav nav-pills mx-0 mx-lg-auto">
                    <a href="{{route('/')}}" class="nav-item nav-link  {{ Request::is('/') ? 'active' : '' }}">Home</a>
                    <a href="{{route('about')}}" class="nav-item nav-link {{ Request::is('about') ? 'active' : '' }}">About</a>
                    <a href="{{route('service') }}" class="nav-item nav-link {{ request::is('service') ? 'active': ''}}">Services</a>                    
                    <a href="{{route('contact')}}" class="nav-item nav-link {{ Request::is('contact') ? 'active' : '' }}">Contact</a>
                    <a href="{{route('career')}}" class="nav-item nav-link {{ Request::is('career') ? 'active' : '' }}">Career</a>

                   

                    <div class="nav-btn px-3">
                        @if (Route::has('login'))

                        @auth
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown"
                                    aria-expanded="false">
                                    Hi {{ Auth::user()->name }}
                                </a>
                                <ul class="dropdown-menu">
                                    <li>
                                        @if (Auth::user()->role == 'user')
                                            <a class="dropdown-item" href="{{ route('user.dashboard') }}">
                                                Profile
                                            </a>
                                        @elseif(Auth::user()->role == 'admin')
                                            <a class="dropdown-item" href="{{ route('admin.dashboard') }}">
                                                Admin Dashboard
                                            </a>
                                       
                                        @endif
                                    </li> 

                                    <li>
                                        <form method="POST" action="{{ route('logout') }}">
                                            @csrf
                                            <a class="dropdown-item" href="{{ route('logout') }}"
                                                onclick="event.preventDefault(); this.closest('form').submit();">
                                                Logout
                                            </a>
                                        </form>
                                    </li>
                                </ul>
                            </li>
                        @else
                            <a href="{{ route('login') }}"
                                class="nav-item nav-link {{ Request::is('login') ? 'active' : '' }}">
                                Login
                            </a>
                            @if (Route::has('register'))
                                <a href="{{ route('register') }}"
                                    class=" nav-item nav-link {{ Request::is('register') ? 'active' : '' }}">
                                    Register
                                </a>
                            @endif
                        @endauth

                        @endif
                    </div>
                </div>
            </div>
                  
        </nav>
    </div>
</div>
<!-- Navbar & Hero End -->


