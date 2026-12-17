@extends('layouts.admin.master')
@section('title', 'Add Category')
@section('breadcrumb_parent', 'Categories')
@section('breadcrumb_current', 'Add')

@section('content')
<form method="POST" action="{{ route('admin.service-categories.store') }}">
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h4 class="mb-0">Add Category</h4>
            <a class="btn btn-light" href="{{ route('admin.service-categories.index') }}">Back</a>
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

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="name">Name</label>
                    <input class="form-control" id="name" name="name" value="{{ old('name') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="slug">Slug</label>
                    <input class="form-control" id="slug" name="slug" value="{{ old('slug') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                        <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="sort_order">Order</label>
                    <input class="form-control" type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', 0) }}" min="0">
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="content_source">Content source</label>
                    <select class="form-select" id="content_source" name="content_source">
                        <option value="category" @selected(old('content_source', 'category') === 'category')>Category</option>
                        <option value="page" @selected(old('content_source') === 'page')>Page</option>
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end flex-wrap gap-3">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="1" id="show_in_nav" name="show_in_nav" @checked(old('show_in_nav', true))>
                        <label class="form-check-label" for="show_in_nav">Show in nav</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="1" id="featured_on_homepage" name="featured_on_homepage" @checked(old('featured_on_homepage', false))>
                        <label class="form-check-label" for="featured_on_homepage">Featured on homepage</label>
                    </div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="meta_title">Meta title</label>
                    <input class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title') }}">
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="meta_description">Meta description</label>
                    <input class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description') }}">
                </div>
            </div>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit">Create</button>
        </div>
    </div>
</form>
@endsection
