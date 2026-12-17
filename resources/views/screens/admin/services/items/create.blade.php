@extends('layouts.admin.master')
@section('title', 'Add Service')
@section('breadcrumb_parent', 'Services')
@section('breadcrumb_current', 'Add')

@section('content')
<form method="POST" action="{{ route('admin.services.store') }}" enctype="multipart/form-data">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Add Service</h4>
            <a class="btn btn-light" href="{{ route('admin.services.index') }}">Back</a>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @include('screens.admin.services.items.partials.form-fields', [
                'service' => null,
            ])
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Create</button>
        </div>
    </div>
</form>
@endsection
