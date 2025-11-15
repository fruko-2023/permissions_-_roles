@extends('panel.layouts.app')

@section('content')


<div class="pagetitle">
    <h1>Role</h1>
</div>

<section class="section">
    <div class="row">
        <div class="col-lg-12">
            @include('auth._message')
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="card-title">Roles list</h5>
                        </div>
                        <div class="col-md-6" style="text-align:right">
                            @if(!empty($PermissionAdd))
                            <a href="{{ url('/panel/role/add') }}" class="btn btn-primary"
                                style="margin-top:10px;">Add</a>
                            @endif
                        </div>
                    </div>



                    <table class="table table-striped">

                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Name</th>
                                <th scope="col">Date</th>
                                @if(!empty($PermissionEdit) || !empty($PermissionDelete))
                                <th scope="col">Action</th>
                                @endif

                            </tr>
                        </thead>
                        <tbody>
                            @foreach($getRecord as $value)
                            <tr>
                                <th scope="row">{{ $loop->iteration }}</th>
                                <td>{{ $value->name }}</td>
                                <td>{{ $value->created_at }}</td>
                                <td>
                                    @if(!empty($PermissionEdit))
                                    <a href="{{ url('/panel/role/edit/'.$value->id) }}"
                                        class="btn btn-primary btn-sm">Edit</a>
                                    @endif
                                    @if(!empty($PermissionDelete))
                                    <a href="{{ url('/panel/role/delete/'.$value->id) }}"
                                        class="btn btn-danger btn-sm">Delete</a>
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>
            </div>
        </div>
    </div>
</section>

@endsection