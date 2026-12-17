@extends('layouts.admin.master')
@section('title', 'Header')
@section('breadcrumb_parent', 'Layouts')
@section('breadcrumb_current', 'Header')

@section('content')
<div class="card">
    <div class="card-header card-no-border">
        <h4 class="mb-0">Header</h4>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.layouts.header.update') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                <div class="col-md-8">
                    <label class="form-label" for="site_name">Site name</label>
                    <input class="form-control" type="text" id="site_name" name="site_name" value="{{ old('site_name', $layout->site_name) }}">
                    @error('site_name')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="header_button_label">Button label</label>
                    <input class="form-control" type="text" id="header_button_label" name="header_button_label" value="{{ old('header_button_label', $layout->header_button_label) }}">
                    @error('header_button_label')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="header_button_url">Button URL</label>
                    <input class="form-control" type="text" id="header_button_url" name="header_button_url" value="{{ old('header_button_url', $layout->header_button_url) }}">
                    @error('header_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                @include('screens.admin.pages.sections.partials.media-upload', [
                    'label' => 'Header logo',
                    'currentPath' => $layout->header_logo_path,
                    'fileField' => 'header_logo_file',
                    'pathField' => 'header_logo_path',
                    'removeField' => 'remove_header_logo',
                    'imagesOnly' => true,
                ])

                @include('screens.admin.pages.sections.partials.media-upload', [
                    'label' => 'Favicon',
                    'currentPath' => $layout->favicon_path,
                    'fileField' => 'favicon_file',
                    'pathField' => 'favicon_path',
                    'removeField' => 'remove_favicon',
                    'imagesOnly' => true,
                ])
            </div>

            <div class="mt-4 d-flex gap-2">
                <button class="btn btn-primary" type="submit">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('assets/admin/js/cms-media-preview.js') }}"></script>
@endpush
