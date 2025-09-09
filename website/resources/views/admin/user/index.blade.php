@extends('admin.layouts.admin')

@section('title', 'User')

@section('content')
    
<div class="page-content">

    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <a href="{{route ('user.create')}}" class="btn btn-info">
                Add Users
            </a>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">User Management</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    {{-- <th>Password</th> --}}
                                    {{-- <th>Phone</th>
                                    <th>Address</th> --}}
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($users as $key => $user)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $user->name }}</td>
                                        <td>{{ $user->email }}</td>
                                        {{-- <td>{{ $user->password }}</td> --}}
                                        <td>{{ $user->role }}</td>
                                        
                                        <td>  @if($user->status === 'active')
                                            <span class="badge bg-success">Active</span>
                                              @else
                                            <span class="badge bg-danger">Inactive</span>
                                              @endif
                                      </td>
                                        
                                        <td class="text-center">
                                            <a href="{{ route('user.edit', $user->id) }}"
                                                class="btn btn-warning">Edit</a>

                                            <a href="{{ route('user.delete', $user->id) }}"
                                                class="btn btn-danger" id="delete">Delete</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection