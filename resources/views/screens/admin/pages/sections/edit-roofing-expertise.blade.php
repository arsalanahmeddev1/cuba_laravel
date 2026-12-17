@extends('layouts.admin.master')
@section('title', 'Edit '.$section->name)
@section('breadcrumb_parent', $page->title)
@section('breadcrumb_current', $section->name)

@php
    $settings = $section->settings ?? [];
@endphp

@section('content')
<form
    method="POST"
    action="{{ route('admin.pages.sections.update', [$page, $section]) }}"
    enctype="multipart/form-data"
    id="roofing-expertise-form"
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

                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label mb-0" for="content">Content</label>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="insert-explore-cta">Insert Explore CTA</button>
                    </div>
                    <textarea id="content" name="content">{{ old('content', $settings['content'] ?? '') }}</textarea>
                    <div class="invalid-feedback d-block" data-error-for="content"></div>
                </div>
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
        align-items: center;
        gap: 0.75rem;
        margin-top: 1.5rem;
        margin-bottom: 1.25rem;
        background: transparent;
    }
    .cms-cke-invalid .cke_chrome { border-color: #dc3545 !important; }
</style>
@endpush

@push('scripts')
<script src="{{ asset('assets/admin/js/editor/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/admin/js/ckeditor-config.js') }}"></script>
<script src="{{ asset('assets/admin/js/sweet-alert/sweetalert.min.js') }}"></script>
<script>
(function () {
    const uploadUrl = @json(route('admin.ckeditor.upload'));
    const csrf = @json(csrf_token());
    const slug = @json($page->slug);
    const form = document.getElementById('roofing-expertise-form');
    const saveBtn = document.getElementById('section-save-btn');
    const exploreCta = `<a class="group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-background text-foreground hover:bg-accent hover:text-accent-foreground" href="/roofing">Explore roofing<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="size-4 transition-transform duration-300 group-hover:translate-x-1" aria-hidden="true"><path d="M5 12h14"></path><path d="m12 5 7 7-7 7"></path></svg></a>`;

    if (typeof window.initCmsEditor === 'function') {
        window.initCmsEditor('content', uploadUrl, csrf, slug);
    }

    document.getElementById('insert-explore-cta')?.addEventListener('click', function () {
        const editor = window.CKEDITOR?.instances?.content;
        if (!editor) return;
        editor.insertHtml(exploreCta);
        editor.focus();
    });

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error-for]').forEach((el) => { el.textContent = ''; });
        form.querySelectorAll('.cms-cke-invalid').forEach((el) => el.classList.remove('cms-cke-invalid'));
    }

    function showErrors(errors) {
        clearErrors();
        let firstField = null;
        Object.keys(errors || {}).forEach((field) => {
            const message = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            const input = form.querySelector(`[name="${field}"]`);
            const feedback = form.querySelector(`[data-error-for="${field}"]`);
            if (input) { input.classList.add('is-invalid'); if (!firstField) firstField = input; }
            if (field === 'content') {
                document.getElementById('content')?.closest('.col-12')?.classList.add('cms-cke-invalid');
                if (!firstField) firstField = document.getElementById('content');
            }
            if (feedback) { feedback.textContent = message; feedback.style.display = 'block'; }
        });
        if (firstField) {
            firstField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (firstField.id && window.CKEDITOR?.instances?.[firstField.id]) {
                window.CKEDITOR.instances[firstField.id].focus();
            } else if (typeof firstField.focus === 'function') firstField.focus();
        }
    }

    function resetSaveButton() {
        saveBtn.disabled = false;
        saveBtn.innerHTML = 'Save Changes';
    }

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();
        if (window.CKEDITOR?.instances?.content) CKEDITOR.instances.content.updateElement();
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
