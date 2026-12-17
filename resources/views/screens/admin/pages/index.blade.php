@extends('layouts.admin.master')
@section('title', 'Pages')
@section('breadcrumb_parent', 'CMS')
@section('breadcrumb_current', 'Pages')

@section('content')
<div class="card">
    <div class="card-header card-no-border d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-0">Pages</h4>
        </div>
        <div class="d-flex gap-2 flex-wrap align-items-center">
            @unless($homeExists)
                <form method="POST" action="{{ route('admin.pages.store-home') }}">
                    @csrf
                    <button class="btn btn-success" type="submit">Create Home</button>
                </form>
            @endunless
            @unless($roofingExists)
                <form method="POST" action="{{ route('admin.pages.store-roofing') }}">
                    @csrf
                    <button class="btn btn-success" type="submit">Create Roofing Services</button>
                </form>
            @endunless
            @unless($restorationExists)
                <form method="POST" action="{{ route('admin.pages.store-restoration') }}">
                    @csrf
                    <button class="btn btn-success" type="submit">Create Restoration Services</button>
                </form>
            @endunless
            @unless($repeatedSectionsExists)
                <form method="POST" action="{{ route('admin.pages.store-repeated-sections') }}">
                    @csrf
                    <button class="btn btn-success" type="submit">Create Repeated Sections</button>
                </form>
            @endunless
            @unless($contactExists)
                <form method="POST" action="{{ route('admin.pages.store-contact') }}">
                    @csrf
                    <button class="btn btn-success" type="submit">Create Contact</button>
                </form>
            @endunless
            <a class="btn btn-primary" href="{{ route('admin.pages.create') }}">Create Page</a>
        </div>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="list-product">
            <div class="table-responsive custom-scrollbar">
                <table class="table cms-listing-table align-middle" data-empty="No pages yet.">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Slug</th>
                            <th>Sections</th>
                            <th>Status</th>
                            <th>Updated</th>
                            <th class="no-sort text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pages as $page)
                            <tr>
                                <td class="fw-semibold">{{ $page->title }}</td>
                                <td><code>{{ $page->slug }}</code></td>
                                <td>{{ $page->sections_count }}</td>
                                <td>
                                    <span class="badge {{ $page->status === 'active' ? 'badge-light-success' : 'badge-light-danger' }}">
                                        {{ ucfirst($page->status) }}
                                    </span>
                                </td>
                                <td data-order="{{ $page->updated_at?->timestamp }}">{{ $page->updated_at?->format('d M Y') }}</td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-info" href="{{ route('admin.pages.sections.index', $page) }}">
                                        View Sections
                                    </a>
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
