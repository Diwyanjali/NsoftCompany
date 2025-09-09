@extends('admin.layouts.admin')

@section('title', 'Career')

@section('content')

<div class="page-content">
    <div class="row profile-body">
        <div class="col-md-8 col-xl-8 middle-wrapper">
            <div class="row">

                <div class="card">
                    <div class="card-body">

                        <h6 class="card-title">Update Career</h6>

                        <form method="POST" action="{{ route('career.update', $career->id) }}">
                            @csrf
                            @method('PUT')

                            <!--id-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Id <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="id"
                                    class="form-control @error('id') is-invalid @enderror" placeholder=" ID"
                                    value="{{ $career->id }}" disabled>
                                @error('id')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            <!--title-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Title<span
                                        class="text-danger">*</span></label>
                                <input type="text" name="title"
                                    class="form-control @error('title') is-invalid @enderror" placeholder=" title"
                                    value="{{ $career->title }}">
                                @error('title')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            <!--description-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Description<span
                                    class="text-danger">*</span></label>
                                <textarea type="text" name="description" class="form-control @error('description') is-invalid @enderror"
                                    placeholder="description">{{ $career->description }}</textarea>
                                @error('description')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            <!--Location-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Location <span
                                        class="text-danger">*</span></label>
                                <input type="text" name="location"
                                    class="form-control @error('location') is-invalid @enderror" placeholder="location" value="{{ $career->location }}">
                                @error('location')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                             {{-- <--email--> --}}
                             <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Email <span
                                        class="text-danger">*</span></label>
                                <input type="email" name="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="email" value="{{ $career->email }}">
                                @error('email')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                             {{-- phone --}}
                             <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Phone <span
                                        class="text-danger">*</span></label>
                                <input type="number" name="phone"
                                    class="form-control @error('phone') is-invalid @enderror" placeholder="phone" value="{{$career->phone}}">
                                @error('phone')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>

                            {{-- deadline --}}
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Deadline <span
                                        class="text-danger">*</span></label>
                                <input type="date" name="deadline"
                                    class="form-control @error('deadline') is-invalid @enderror" placeholder="deadline" value="{{ $career->deadline }}">
                                @error('deadline')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror                           
                            </div>


                            <!--status-->
                            <div class="mb-3">
                                <label for="exampleInputUsername1" class="form-label">Status <span
                                        class="text-danger">*</span></label>
                                <select name="status" class="form-control @error('status') is-invalid @enderror">
                                    <option value="">Select Status</option>
                                    <option value="1" @if($career->status == 1) selected @endif>Active</option>
                                    <option value="0" @if($career->status == 0) selected @endif>Inactive</option>
                                </select>
                                @error('status')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>


                            <button type="submit" class="btn btn-primary me-2">Update</button>
                           <a href="{{ route('career.index') }}" class="btn btn-secondary">Cancel</a>         
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection