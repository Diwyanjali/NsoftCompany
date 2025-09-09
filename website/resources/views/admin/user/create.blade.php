@extends('admin.layouts.admin')

@section('title', 'User')

@section('content')


<div class="page-content">
    <div class="row profile-body">
        <div class="col-md-8 col-xl-8 middle-wrapper">
            <div class="row">

                <div class="card">
                    <div class="card-body">

                        <h6 class="card-title">Add Uses </h6>

                        <form method="POST" action="{{route ('user.store')}}">
                            @csrf

                            <!--name-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label"> Name <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="name" value="{{ old('name') }}">
                                @error('name')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            <!--email-->
                           
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="email" value="{{ old('email') }}">
                                @error('email')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            <!--password-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Password <span
                                        class="text-danger">*</span></label>
                                <input type="password" name="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="password" value="{{ old('password') }}">
                                @error('password')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>


                            {{-- <--role--> --}}
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Role <span
                                        class="text-danger">*</span></label>
                                <select name="role" class="form-control @error('role') is-invalid @enderror">
                                    <option value="">Select Status</option>
                                    <option value="user">User</option>
                                    <option value="admin">Admin</option>
                                </select>
                                @error('role')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>


                            <!--status-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Status <span
                                        class="text-danger">*</span></label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="">Select Status</option>
                                    <option value="1" @selected(old('status') == 1)>Active</option>
                                    <option value="0" @selected(old('status') == 0)>Inactive</option>
                                </select>
                                @error('status')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary me-2">Create</button>
                            <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancel</a>                            </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div> 
@endsection