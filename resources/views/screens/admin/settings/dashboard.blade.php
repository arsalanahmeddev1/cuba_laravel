@extends('layouts.admin.master')
@section('title', 'Dashboard Settings')
@section('breadcrumb_parent', 'Settings')
@section('breadcrumb_current', 'Dashboard Settings')

@section('content')
<div class="card">
    <div class="card-header card-no-border">
        <h4 class="mb-0">Dashboard Settings</h4>
    </div>
    <div class="card-body">
        <form id="dashboard-settings-form" method="POST" action="{{ route('admin.settings.dashboard.update') }}" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            <div class="row g-3">
                @include('screens.admin.pages.sections.partials.media-upload', [
                    'label' => 'Logo light',
                    'currentPath' => $settings->logo_light_path,
                    'fileField' => 'logo_light_file',
                    'pathField' => 'logo_light_path',
                    'removeField' => 'remove_logo_light',
                    'imagesOnly' => true,
                ])

                @include('screens.admin.pages.sections.partials.media-upload', [
                    'label' => 'Logo dark',
                    'currentPath' => $settings->logo_dark_path,
                    'fileField' => 'logo_dark_file',
                    'pathField' => 'logo_dark_path',
                    'removeField' => 'remove_logo_dark',
                    'imagesOnly' => true,
                ])

                @include('screens.admin.pages.sections.partials.media-upload', [
                    'label' => 'Favicon',
                    'currentPath' => $settings->favicon_path,
                    'fileField' => 'favicon_file',
                    'pathField' => 'favicon_path',
                    'removeField' => 'remove_favicon',
                    'imagesOnly' => true,
                ])
            </div>

            <div class="mt-4 d-flex gap-2">
                <button id="dashboard-settings-save-btn" class="btn btn-primary" type="submit">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/vendors/sweetalert2.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/admin/js/cms-media-preview.js') }}"></script>
<script src="{{ asset('assets/admin/js/sweet-alert/sweetalert.min.js') }}"></script>
<script>
(function () {
    const form = document.getElementById('dashboard-settings-form');
    const saveBtn = document.getElementById('dashboard-settings-save-btn');
    const csrf = @json(csrf_token());

    function clearErrors() {
        form?.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form?.querySelectorAll('[data-error-for]').forEach((el) => { el.textContent = ''; });
    }

    function showErrors(errors) {
        Object.keys(errors || {}).forEach((key) => {
            const messages = errors[key];
            const message = Array.isArray(messages) ? messages[0] : String(messages);
            const field = form.querySelector(`[name="${key}"]`);
            if (field) field.classList.add('is-invalid');
            const holder = form.querySelector(`[data-error-for="${key}"]`);
            if (holder) holder.textContent = message;
        });
        const firstInvalid = form.querySelector('.is-invalid');
        if (firstInvalid) {
            firstInvalid.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (typeof firstInvalid.focus === 'function') firstInvalid.focus();
        }
    }

    function resetSaveButton() {
        saveBtn.disabled = false;
        saveBtn.innerHTML = 'Save';
    }

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();
        clearErrors();
        saveBtn.disabled = true;
        saveBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Saving...';

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrf,
                },
                body: new FormData(form),
                credentials: 'same-origin',
            });
            const data = await response.json().catch(() => ({}));
            if (response.status === 422) {
                showErrors(data.errors || {});
                resetSaveButton();
                return;
            }
            if (!response.ok || !data.success) {
                resetSaveButton();
                Swal.fire({ icon: 'error', title: 'Save failed', text: data.message || 'Something went wrong.' });
                return;
            }
            resetSaveButton();
            await Swal.fire({
                icon: 'success',
                title: 'Saved',
                text: data.message || 'Dashboard settings saved.',
                timer: 1600,
                showConfirmButton: false,
            });
            window.location.href = data.redirect || @json(route('admin.settings.dashboard.edit'));
        } catch (e) {
            resetSaveButton();
            Swal.fire({ icon: 'error', title: 'Save failed', text: 'Unable to save right now.' });
        }
    });
})();
</script>
@endpush
