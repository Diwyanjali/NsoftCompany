@extends('admin.layouts.admin')

@section('title', 'User')

@section('content')


<div class="page-content">
    <div class="row profile-body">
        <div class="col-md-8 col-xl-8 middle-wrapper">
            <div class="row">

                <div class="card">
                    <div class="card-body">

                        <h6 class="card-title">Update Career</h6>

                        <form method="POST" action="{{ route('user.update', $user->id) }}">
                            @csrf
                            @method('PUT')

                            <!--id-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Id <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="id"
                                    class="form-control @error('id') is-invalid @enderror" placeholder=" ID"
                                    value="{{ $user->id }}" disabled>
                                @error('id')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            <!--name-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">name<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="name"
                                    class="form-control @error('name') is-invalid @enderror" placeholder=" name"
                                    value="{{ $user->name }}" readonly>
                                @error('name')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            
                             {{-- <--email--> --}}
                             <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="email" value="{{ $user->email }}" readonly>
                                @error('email')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>


                            <!--password-->
                            {{-- <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Password<span
                                    class="text-danger">*</span></label>
                                <input type="text" name="password"
                                    class="form-control @error('password') is-invalid @enderror" placeholder="password" value="{{ $user->password }}" readonly>
                                @error('password')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div> --}}

                            <!--role-->
                               <div class="mb-3">
                                    <label for="exampleInputUsername1" class="form-label">Role <span
                                            class="text-danger">*</span></label>
                                    <select name="role" class="form-control @error('role') is-invalid @enderror">
                                        <option value="user" @selected(old('role', $user->role) == 'user')>User</option>
                                        <option value="admin" @selected(old('role', $user->role) == 'admin')>Admin</option>
                                    </select>
                                    @error('role')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror                         

                         <!-- Status -->
                            <div class="mb-3">
                                <label class="form-label">Status <span class="text-danger">*</span></label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="active" @selected(old('status', $user->status) == 'active')>Active</option>
                                    <option value="inactive" @selected(old('status', $user->status) == 'inactive')>Inactive</option>
                                </select>
                                @error('status')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-primary me-2">Update</button>
                           <a href="{{ route('user.index') }}" class="btn btn-secondary">Cancel</a>         
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

    
@endsection