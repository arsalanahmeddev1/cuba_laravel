@extends('layouts.admin.master')
@section('title', 'Enquiry')
@section('breadcrumb_parent', 'Enquiries')
@section('breadcrumb_current', $enquiry->full_name)

@section('content')
<div class="card">
    <div class="card-header card-no-border d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h4 class="mb-0">Enquiry details</h4>
        <a class="btn btn-light" href="{{ route('admin.enquiries.index') }}">Back</a>
    </div>
    <div class="card-body">
        <div class="row g-3">
            <div class="col-md-6">
                <div class="text-muted small">Date</div>
                <div class="fw-semibold">{{ $enquiry->created_at?->format('d M Y') }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Preferred contact</div>
                <div class="fw-semibold text-capitalize">{{ $enquiry->preferred_contact }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Full name</div>
                <div class="fw-semibold">{{ $enquiry->full_name }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Email</div>
                <div><a href="mailto:{{ $enquiry->email }}">{{ $enquiry->email }}</a></div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Phone</div>
                <div>{{ $enquiry->phone ?: '—' }}</div>
            </div>
            <div class="col-md-6">
                <div class="text-muted small">Service</div>
                <div>{{ $enquiry->service }}</div>
            </div>
            <div class="col-12">
                <div class="text-muted small">Location</div>
                <div>{{ $enquiry->project_location ?: '—' }}</div>
            </div>
            <div class="col-12">
                <div class="text-muted small">Project details</div>
                <div class="mt-1" style="white-space: pre-wrap;">{{ $enquiry->description }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
