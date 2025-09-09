@extends('admin.layouts.admin')

@section('title', 'Career')

@section('content')

<div class="page-content">

    <nav class="page-breadcrumb">
        <ol class="breadcrumb">
            <a href="{{ route('career.create') }}" class="btn btn-info">
                Add Career
            </a>
        </ol>
    </nav>

    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h6 class="card-title">Career Management</h6>
                    <div class="table-responsive">
                        <table id="dataTableExample" class="table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Title</th>
                                    <th>description</th>
                                    <th>location</th>
                                    <th>email</th>
                                    <th>phone</th>
                                    <th>deadline</th>
                                    <th>Status</th>
                                    <th class="text-center">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($careers as $key => $career)
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $career->title }}</td>
                                        <td>{{ $career->description }}</td>
                                        <td>{{ $career->location }}</td>
                                        <td>{{ $career->email }}</td>
                                        <td>{{ $career->phone }}</td>
                                        <td>{{ $career->deadline }}</td>
                                        <td>
                                          @if ($career->status == 1)
                                              <span class="badge bg-success">ACTIVE</span>
                                          @elseif ($career->status == 0)
                                              <span class="badge bg-danger">INACTIVE</span>
                                          @endif
                                      </td>
                                        
                                        <td class="text-center">
                                            <a href="{{route ('career.edit', $career->id )}}"
                                                class="btn btn-warning">Edit</a>

                                            <a href="{{route ('career.delete', $career->id )}}"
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