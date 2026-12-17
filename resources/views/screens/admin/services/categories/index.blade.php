@extends('layouts.admin.master')
@section('title', 'Service Categories')
@section('breadcrumb_parent', 'Services')
@section('breadcrumb_current', 'Categories')

@section('content')
<div class="card">
    <div class="card-header card-no-border d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-0">Categories</h4>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a class="btn btn-success" href="{{ route('admin.service-categories.create') }}">Add Category</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="list-product">
            <div class="table-responsive custom-scrollbar">
                <table class="table cms-listing-table align-middle" data-empty="No categories yet.">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Slug</th>
                            <th>Order</th>
                            <th>Nav</th>
                            <th>Featured</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="no-sort text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($categories as $category)
                            <tr>
                                <td class="fw-semibold">{{ $category->name }}</td>
                                <td><code>{{ $category->slug }}</code></td>
                                <td>{{ $category->sort_order }}</td>
                                <td>
                                    <span class="badge {{ $category->show_in_nav ? 'badge-light-success' : 'badge-light-secondary' }}">
                                        {{ $category->show_in_nav ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $category->featured_on_homepage ? 'badge-light-success' : 'badge-light-secondary' }}">
                                        {{ $category->featured_on_homepage ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td>
                                    <span class="badge {{ $category->status === 'active' ? 'badge-light-success' : 'badge-light-danger' }}">
                                        {{ ucfirst($category->status) }}
                                    </span>
                                </td>
                                <td data-order="{{ $category->updated_at?->timestamp }}">{{ $category->updated_at?->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-primary" href="{{ route('admin.service-categories.edit', $category) }}">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.service-categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('screens.admin.partials.listing-scripts')
@endsection
