@extends('layouts.admin.master')
@section('title', 'Edit '.$section->name)
@section('breadcrumb_parent', $page->title)
@section('breadcrumb_current', $section->name)

@php
    $settings = $settings ?? ($section->settings ?? []);
@endphp

@section('content')
<form
    method="POST"
    action="{{ route('admin.pages.sections.update', [$page, $section]) }}"
    id="request-estimate-form"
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

                <div class="col-md-6">
                    <label class="form-label" for="eyebrow">Overline</label>
                    <input class="form-control" id="eyebrow" name="eyebrow" value="{{ old('eyebrow', $settings['eyebrow'] ?? '') }}">
                    <div class="invalid-feedback" data-error-for="eyebrow"></div>
                </div>

                <div class="col-12">
                    <label class="form-label" for="title_lines">Heading lines</label>
                    <textarea class="form-control" id="title_lines" name="title_lines" rows="3">{{ old('title_lines', $settings['title_lines'] ?? '') }}</textarea>
                    <div class="invalid-feedback" data-error-for="title_lines"></div>
                </div>

                <div class="col-12">
                    <label class="form-label" for="text">Description</label>
                    <textarea class="form-control" id="text" name="text" rows="4">{{ old('text', $settings['text'] ?? '') }}</textarea>
                    <div class="invalid-feedback" data-error-for="text"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="button_label">Button label</label>
                    <input class="form-control" id="button_label" name="button_label" value="{{ old('button_label', $settings['button_label'] ?? '') }}">
                    <div class="invalid-feedback" data-error-for="button_label"></div>
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="button_url">Button link</label>
                    <input class="form-control" id="button_url" name="button_url" value="{{ old('button_url', $settings['button_url'] ?? '') }}">
                    <div class="invalid-feedback" data-error-for="button_url"></div>
                </div>
            </div>
        </div>

        <div class="card-footer d-flex justify-content-between">
            <a class="btn btn-light" href="{{ route('admin.pages.sections.index', $page) }}">Cancel</a>
            <button class="btn btn-primary" type="submit" id="save-btn">Save</button>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
(function () {
    const form = document.getElementById('request-estimate-form');
    const saveBtn = document.getElementById('save-btn');
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content || '';

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error-for]').forEach((el) => { el.textContent = ''; });
    }

    function showErrors(errors) {
        Object.keys(errors || {}).forEach((key) => {
            const input = form.querySelector(`[name="${key}"]`);
            const box = form.querySelector(`[data-error-for="${key}"]`);
            if (input) input.classList.add('is-invalid');
            if (box) box.textContent = (errors[key] || [])[0] || '';
        });
    }

    function resetSaveButton() {
        saveBtn.disabled = false;
        saveBtn.textContent = 'Save';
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
