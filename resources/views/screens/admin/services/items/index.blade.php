@extends('layouts.admin.master')
@section('title', 'Services')
@section('breadcrumb_parent', 'Services')
@section('breadcrumb_current', 'All Services')

@section('content')
<div class="card">
    <div class="card-header card-no-border d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-0">Services</h4>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <form class="d-flex gap-2" method="GET">
                <select class="form-select" name="category" onchange="this.form.submit()">
                    <option value="">All categories</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}" @selected((string) request('category') === (string) $category->id)>
                            {{ $category->name }}
                        </option>
                    @endforeach
                </select>
            </form>
            <a class="btn btn-success" href="{{ route('admin.services.create') }}">Add Service</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="list-product">
            <div class="table-responsive custom-scrollbar">
                <table class="table cms-listing-table align-middle" data-empty="No services yet.">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Order</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="no-sort text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $service)
                            <tr>
                                <td class="fw-semibold">{{ $service->title }}</td>
                                <td>{{ $service->category?->name ?? '—' }}</td>
                                <td>{{ $service->sort_order }}</td>
                                <td>
                                    <span class="badge {{ $service->status === 'active' ? 'badge-light-success' : 'badge-light-danger' }}">
                                        {{ ucfirst($service->status) }}
                                    </span>
                                </td>
                                <td data-order="{{ $service->updated_at?->timestamp }}">{{ $service->updated_at?->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-primary" href="{{ route('admin.services.edit', $service) }}">Edit</a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.services.destroy', $service) }}" onsubmit="return confirm('Delete this service?');">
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
