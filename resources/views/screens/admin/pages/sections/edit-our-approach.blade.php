@extends('layouts.admin.master')
@section('title', 'Edit '.$section->name)
@section('breadcrumb_parent', $page->title)
@section('breadcrumb_current', $section->name)

@php
    $settings = $section->settings ?? [];
    $attributeSchema = \App\Services\Cms\Attributes\SectionAttributeRegistry::ourApproach();
@endphp

@section('content')
<form
    method="POST"
    action="{{ route('admin.pages.sections.update', [$page, $section]) }}"
    enctype="multipart/form-data"
    id="our-approach-form"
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

                <div class="col-md-3">
                    <label class="form-label" for="logo_alt">Logo alt text</label>
                    <input class="form-control" id="logo_alt" name="logo_alt" value="{{ old('logo_alt', $settings['logo_alt'] ?? 'San Souci Roofing & General Contracting') }}">
                    <div class="invalid-feedback" data-error-for="logo_alt"></div>
                </div>

                @include('screens.admin.pages.sections.partials.media-upload', [
                    'label' => 'Logo image',
                    'currentPath' => $settings['logo_path'] ?? null,
                    'fileField' => 'logo_file',
                    'pathField' => 'logo_path',
                    'removeField' => 'remove_logo',
                    'imagesOnly' => true,
                ])
                <div class="col-12">
                    <div class="invalid-feedback d-block" data-error-for="logo_file"></div>
                </div>

                <div class="col-12">
                    <label class="form-label" for="left_content">Left column content</label>
                    <textarea id="left_content" name="left_content">{{ old('left_content', $settings['left_content'] ?? '') }}</textarea>
                    <div class="invalid-feedback d-block" data-error-for="left_content"></div>
                </div>

                @include('screens.admin.pages.sections.partials.attributes-repeater', [
                    'schema' => $attributeSchema,
                    'items' => $settings['attributes'] ?? [],
                    'rootId' => 'our-approach-attributes',
                ])

                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label mb-0" for="right_content">Right column content</label>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="insert-about-cta">Insert About CTA</button>
                    </div>
                    <textarea id="right_content" name="right_content">{{ old('right_content', $settings['right_content'] ?? '') }}</textarea>
                    <div class="invalid-feedback d-block" data-error-for="right_content"></div>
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
        padding: 0;
        border: 0;
        background: transparent;
        box-shadow: none;
    }

    #our-approach-form { padding-bottom: 1.5rem; }

    .cms-cke-invalid .cke_chrome {
        border-color: #dc3545 !important;
    }

    @media (max-width: 575.98px) {
        .cms-section-actions {
            bottom: 0.75rem;
            margin-bottom: 0.75rem;
            flex-wrap: wrap;
        }
        .cms-section-actions .btn { flex: 1 1 auto; }
    }
</style>
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script src="{{ asset('assets/admin/js/editor/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/admin/js/ckeditor-config.js') }}"></script>
<script src="{{ asset('assets/admin/js/cms-attributes-repeater.js') }}"></script>
<script src="{{ asset('assets/admin/js/sweet-alert/sweetalert.min.js') }}"></script>
<script>
(function () {
    const uploadUrl = @json(route('admin.ckeditor.upload'));
    const csrf = @json(csrf_token());
    const slug = @json($page->slug);
    const form = document.getElementById('our-approach-form');
    const saveBtn = document.getElementById('section-save-btn');
    const aboutCta = `<a class="link-underline inline-block text-sm font-semibold uppercase tracking-[0.18em] text-foreground" href="/about">About San Souci</a>`;

    if (typeof window.initCmsEditor === 'function') {
        window.initCmsEditor('left_content', uploadUrl, csrf, slug);
        window.initCmsEditor('right_content', uploadUrl, csrf, slug);
    } else if (window.CKEDITOR) {
        ['left_content', 'right_content'].forEach(function (id) {
            CKEDITOR.replace(id, { height: 320, allowedContent: true, extraAllowedContent: '*(*);*{*};*[data-*]', removePlugins: 'exportpdf' });
        });
    }

    window.initCmsAttributesRepeater('our-approach-attributes');

    document.getElementById('insert-about-cta')?.addEventListener('click', function () {
        const editor = window.CKEDITOR?.instances?.right_content;
        if (!editor) return;
        editor.insertHtml(aboutCta);
        editor.focus();
    });

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error-for]').forEach((el) => {
            el.textContent = '';
            el.style.display = '';
        });
        form.querySelectorAll('.cms-cke-invalid').forEach((el) => el.classList.remove('cms-cke-invalid'));
    }

    function showErrors(errors) {
        clearErrors();
        let firstField = null;

        Object.keys(errors || {}).forEach((field) => {
            const message = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            const input = form.querySelector(`[name="${field}"]`) || form.querySelector(`[name="${field}[]"]`);
            const feedback = form.querySelector(`[data-error-for="${field}"]`);
            const topKey = field.split('.')[0];

            if (input) {
                input.classList.add('is-invalid');
                if (!firstField) firstField = input;
            }

            if (field === 'left_content' || field === 'right_content') {
                document.getElementById(field)?.closest('.col-12')?.classList.add('cms-cke-invalid');
                if (!firstField) firstField = document.getElementById(field);
            }

            if (feedback) {
                feedback.textContent = message;
                feedback.style.display = 'block';
            } else if (topKey === 'attributes') {
                const group = form.querySelector('[data-error-for="attributes"]');
                if (group && !group.textContent) {
                    group.textContent = message;
                    group.style.display = 'block';
                }
                if (!firstField) firstField = form.querySelector('.cms-attr-item input');
            }
        });

        if (firstField) {
            firstField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (firstField.id && window.CKEDITOR?.instances?.[firstField.id]) {
                window.CKEDITOR.instances[firstField.id].focus();
            } else if (typeof firstField.focus === 'function') {
                try { firstField.focus({ preventScroll: true }); } catch (e) { firstField.focus(); }
            }
        }
    }

    function resetSaveButton() {
        saveBtn.disabled = false;
        saveBtn.innerHTML = 'Save Changes';
    }

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();

        ['left_content', 'right_content'].forEach(function (id) {
            if (window.CKEDITOR?.instances?.[id]) {
                CKEDITOR.instances[id].updateElement();
            }
        });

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
                Swal.fire({
                    icon: 'error',
                    title: 'Save failed',
                    text: data.message || 'Something went wrong. Please try again.',
                });
                return;
            }

            resetSaveButton();
            await Swal.fire({
                icon: 'success',
                title: 'Saved',
                text: data.message || 'Our Approach saved.',
                timer: 1600,
                showConfirmButton: false,
            });

            window.location.href = data.redirect || @json(route('admin.pages.sections.index', $page));
        } catch (error) {
            resetSaveButton();
            Swal.fire({
                icon: 'error',
                title: 'Save failed',
                text: 'Unable to save right now. Please try again.',
            });
        }
    });
})();
</script>
@endpush
