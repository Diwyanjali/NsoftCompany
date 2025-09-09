@extends("admin.layouts.admin")

@section('title', 'Dashboard')

@section("content")

<div class="page-content">
 <div class="row profile-body">
    <div class="col-md-12">
     <div class="row">
        <div class="container py-4">
            <div class="row g-4">

                
                @php
                    $tiles = [
                        ['count' => $activeUsersCount, 'label' => 'Active Users', 'color' => 'primary', 'icon' => 'users'],
                        ['count' => $activeCareerCount, 'label' => 'Careers', 'color' => 'success', 'icon' => 'briefcase'],
                        ['count' => $inactiveUserCount, 'label' => 'Inactive Users', 'color' => 'danger', 'icon' => 'user-x'],
                    ];
                @endphp

                @foreach ($tiles as $tile)
                <div class="col-md-3 col-sm-6">
                    <div class="card text-white bg-{{ $tile['color'] }} h-100 position-relative overflow-hidden">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-center">
                                <div class="display-6 fw-bold">{{ $tile['count'] }}</div>
                                <i data-feather="{{ $tile['icon'] }}" class="feather-icon" style="font-size: 3rem; opacity: 0.3;"></i>
                            </div>
                            <div class="mt-2 fs-6">{{ $tile['label'] }}</div>
                        </div>
                        <div class="card-footer text-white-50 small d-flex justify-content-between align-items-center">
                            <span>More info</span>
                            {{-- <i data-feather="arrow-right"></i> --}}
                        </div>
                    </div>
                </div>
                @endforeach

            </div>
        </div>
     </div>
    </div>
 </div>
</div> 

@endsection
