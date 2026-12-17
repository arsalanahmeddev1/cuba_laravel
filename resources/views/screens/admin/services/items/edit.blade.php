@extends('layouts.admin.master')
@section('title', 'Edit '.$service->title)
@section('breadcrumb_parent', 'Services')
@section('breadcrumb_current', $service->title)

@section('content')
<form method="POST" action="{{ route('admin.services.update', $service) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">{{ $service->title }}</h4>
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
                'service' => $service,
            ])
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Save</button>
        </div>
    </div>
</form>
@endsection
