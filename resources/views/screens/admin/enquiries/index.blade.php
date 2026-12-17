@extends('layouts.admin.master')
@section('title', 'Enquiries')
@section('breadcrumb_parent', 'Admin')
@section('breadcrumb_current', 'Enquiries')

@section('content')
<div class="card">
    <div class="card-header card-no-border">
        <h4 class="mb-0">Enquiries</h4>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="list-product">
            <div class="table-responsive custom-scrollbar">
                <table class="table cms-listing-table align-middle" data-empty="No enquiries yet.">
                    <thead>
                        <tr>
                            <th data-type="string" class="dt-left">Date</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th data-type="string" class="dt-left">Phone</th>
                            <th>Service</th>
                            <th>Preferred contact</th>
                            <th class="no-sort text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($enquiries as $enquiry)
                            <tr>
                                <td class="dt-left" data-order="{{ $enquiry->created_at?->timestamp }}">{{ $enquiry->created_at?->format('d M Y') }}</td>
                                <td class="fw-semibold">{{ $enquiry->full_name }}</td>
                                <td>{{ $enquiry->email }}</td>
                                <td class="dt-left">{{ $enquiry->phone ?: '—' }}</td>
                                <td>{{ $enquiry->service }}</td>
                                <td>
                                    <span class="badge badge-light-primary text-capitalize">{{ $enquiry->preferred_contact }}</span>
                                </td>
                                <td class="text-end">
                                    <a class="btn btn-sm btn-primary" href="{{ route('admin.enquiries.show', $enquiry) }}">View</a>
                                    <form class="d-inline" method="POST" action="{{ route('admin.enquiries.destroy', $enquiry) }}" onsubmit="return confirm('Delete this enquiry?');">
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
