@extends('layouts.admin.master')
@section('title', 'Footer')
@section('breadcrumb_parent', 'Layouts')
@section('breadcrumb_current', 'Footer')

@section('content')
<div class="card">
    <div class="card-header card-no-border">
        <h4 class="mb-0">Footer</h4>
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <form method="POST" action="{{ route('admin.layouts.footer.update') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                @include('screens.admin.pages.sections.partials.media-upload', [
                    'label' => 'Footer logo',
                    'currentPath' => $layout->footer_logo_path,
                    'fileField' => 'footer_logo_file',
                    'pathField' => 'footer_logo_path',
                    'removeField' => 'remove_footer_logo',
                    'imagesOnly' => true,
                ])

                <div class="col-12">
                    <label class="form-label" for="footer_paragraph">Paragraph</label>
                    <textarea class="form-control" id="footer_paragraph" name="footer_paragraph" rows="4">{{ old('footer_paragraph', $layout->footer_paragraph) }}</textarea>
                    @error('footer_paragraph')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="footer_parent_line">Parent line</label>
                    <input class="form-control" type="text" id="footer_parent_line" name="footer_parent_line" value="{{ old('footer_parent_line', $layout->footer_parent_line) }}">
                    @error('footer_parent_line')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="footer_contact_text">Get in touch text</label>
                    <textarea class="form-control" id="footer_contact_text" name="footer_contact_text" rows="3">{{ old('footer_contact_text', $layout->footer_contact_text) }}</textarea>
                    @error('footer_contact_text')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="footer_button_label">Button label</label>
                    <input class="form-control" type="text" id="footer_button_label" name="footer_button_label" value="{{ old('footer_button_label', $layout->footer_button_label) }}">
                    @error('footer_button_label')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="footer_button_url">Button URL</label>
                    <input class="form-control" type="text" id="footer_button_url" name="footer_button_url" value="{{ old('footer_button_url', $layout->footer_button_url) }}">
                    @error('footer_button_url')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                </div>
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
