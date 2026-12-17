@extends('layouts.admin.master')
@section('title', $title)
@section('breadcrumb_parent', 'Layouts')
@section('breadcrumb_current', $title)

@section('content')
<div class="card">
    <div class="card-header card-no-border">
        <h4 class="mb-0">{{ $title }}</h4>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route($location === 'header' ? 'admin.layouts.menus.header.update' : 'admin.layouts.menus.footer.update') }}" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                @include('screens.admin.pages.sections.partials.attributes-repeater', [
                    'schema' => $schema,
                    'items' => $items,
                    'rootId' => 'layout-'.$location.'-menu',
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
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script src="{{ asset('assets/admin/js/cms-attributes-repeater.js') }}"></script>
<script>
    window.initCmsAttributesRepeater(@json('layout-'.$location.'-menu'));
</script>
@endpush
