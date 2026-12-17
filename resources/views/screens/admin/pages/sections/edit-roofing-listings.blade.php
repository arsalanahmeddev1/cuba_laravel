@extends('layouts.admin.master')
@section('title', 'Edit '.$section->name)
@section('breadcrumb_parent', $page->title)
@section('breadcrumb_current', $section->name)

@php
    $settings = $section->settings ?? [];
    $attributeSchema = \App\Services\Cms\Attributes\SectionAttributeRegistry::roofingListings();
@endphp

@section('content')
<form
    method="POST"
    action="{{ route('admin.pages.sections.update', [$page, $section]) }}"
    enctype="multipart/form-data"
    id="roofing-listings-form"
    novalidate
>
    @csrf
    @method('PUT')

    <div class="card mb-0">
        <div class="card-header">
            <h4 class="mb-0">{{ $section->name }}</h4>
        </div>

        <div class="card-body pb-5">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="name">Section name</label>
                    <input class="form-control" id="name" name="name" value="{{ old('name', $section->name) }}" required>
                    <div class="invalid-feedback" data-error-for="name"></div>
                </div>

                <div class="col-md-3">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="active" @selected(old('status', $section->status) === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $section->status) === 'inactive')>Inactive</option>
                    </select>
                    <div class="invalid-feedback" data-error-for="status"></div>
                </div>

                @include('screens.admin.pages.sections.partials.attributes-repeater', [
                    'schema' => $attributeSchema,
                    'items' => $settings['attributes'] ?? [],
                    'rootId' => 'roofing-listings-attributes',
                ])
            </div>
        </div>
    </div>

    <div class="cms-section-actions">
        <a class="btn btn-light" href="{{ route('admin.pages.sections.index', $page) }}">Back to Sections</a>
        <button class="btn btn-primary" type="submit" id="section-save-btn">Save Changes</button>
    </div>
</form>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/cms-editor.css') }}">
<link rel="stylesheet" href="{{ asset('assets/admin/css/vendors/sweetalert2.css') }}">
<style>
    .cms-section-actions {
        position: sticky;
        bottom: 1.25rem;
        z-index: 20;
        display: flex;
        justify-content: flex-end;
        gap: 0.75rem;
        margin-top: 1.5rem;
        margin-bottom: 1.25rem;
        background: transparent;
    }
    .cms-attr-image .cms-media-preview-img {
        max-width: 220px;
        max-height: 140px;
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script src="{{ asset('assets/admin/js/cms-media-preview.js') }}"></script>
<script src="{{ asset('assets/admin/js/cms-attributes-repeater.js') }}"></script>
<script src="{{ asset('assets/admin/js/sweet-alert/sweetalert.min.js') }}"></script>
<script>
(function () {
    const csrf = @json(csrf_token());
    const form = document.getElementById('roofing-listings-form');
    const saveBtn = document.getElementById('section-save-btn');

    window.initCmsAttributesRepeater('roofing-listings-attributes');

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error-for]').forEach((el) => { el.textContent = ''; });
    }

    function showErrors(errors) {
        clearErrors();
        let firstField = null;
        Object.keys(errors || {}).forEach((field) => {
            const message = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            const input = form.querySelector(`[name="${field}"]`);
            const feedback = form.querySelector(`[data-error-for="${field}"]`);
            if (input) { input.classList.add('is-invalid'); if (!firstField) firstField = input; }
            if (feedback) { feedback.textContent = message; feedback.style.display = 'block'; }
            if (!feedback && field.startsWith('attributes')) {
                const group = form.querySelector('[data-error-for="attributes"]');
                if (group && !group.textContent) { group.textContent = message; group.style.display = 'block'; }
                if (!firstField) firstField = form.querySelector('.cms-attr-item input, .cms-attr-item textarea');
            }
        });
        if (firstField) {
            firstField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (typeof firstField.focus === 'function') firstField.focus();
        }
    }

    function resetSaveButton() {
        saveBtn.disabled = false;
        saveBtn.innerHTML = 'Save Changes';
    }

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();
        clearErrors();
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json', 'X-CSRF-TOKEN': csrf },
                body: new FormData(form),
                credentials: 'same-origin',
            });
            const data = await response.json().catch(() => ({}));
            if (response.status === 422) { showErrors(data.errors || {}); resetSaveButton(); return; }
            if (!response.ok || !data.success) {
                resetSaveButton();
                Swal.fire({ icon: 'error', title: 'Save failed', text: data.message || 'Something went wrong.' });
                return;
            }
            resetSaveButton();
            await Swal.fire({ icon: 'success', title: 'Saved', text: data.message || 'Saved.', timer: 1600, showConfirmButton: false });
            window.location.href = data.redirect || @json(route('admin.pages.sections.index', $page));
        } catch (e) {
            resetSaveButton();
            Swal.fire({ icon: 'error', title: 'Save failed', text: 'Unable to save right now.' });
        }
    });
})();
</script>
@endpush
