{{--
  Reusable CMS section editor.
  Required: $page, $section, $formId
  Optional: $settings, $hasMedia, $mediaLabel, $imagesOnly, $attributeSchema, $attributesRootId,
            $insertCtaId, $insertCtaLabel, $insertCtaHtml, $contentLabel, $hasDisclaimer, $disclaimerLabel,
            $hasFooter, $footerLabel
--}}
@extends('layouts.admin.master')
@section('title', 'Edit '.$section->name)
@section('breadcrumb_parent', $page->title)
@section('breadcrumb_current', $section->name)

@php
    $settings = $settings ?? ($section->settings ?? []);
    $hasMedia = (bool) ($hasMedia ?? false);
    $mediaLabel = $mediaLabel ?? 'Background image / video';
    $imagesOnly = (bool) ($imagesOnly ?? false);
    $attributeSchema = $attributeSchema ?? null;
    $attributesRootId = $attributesRootId ?? 'cms-section-attributes';
    $hasContent = array_key_exists('content', $settings) || ($hasContent ?? true);
    $contentLabel = $contentLabel ?? 'Content';
    $hasDisclaimer = (bool) ($hasDisclaimer ?? false) || array_key_exists('disclaimer', $settings);
    $disclaimerLabel = $disclaimerLabel ?? 'Disclaimer';
    $hasFooter = (bool) ($hasFooter ?? false) || array_key_exists('footer', $settings);
    $footerLabel = $footerLabel ?? 'Also links';
    $insertCtaId = $insertCtaId ?? null;
    $insertCtaLabel = $insertCtaLabel ?? 'Insert CTA';
    $insertCtaHtml = $insertCtaHtml ?? '';
@endphp

@section('content')
<form
    method="POST"
    action="{{ route('admin.pages.sections.update', [$page, $section]) }}"
    enctype="multipart/form-data"
    id="{{ $formId }}"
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

                @if($hasMedia)
                    @include('screens.admin.pages.sections.partials.media-upload', [
                        'label' => $mediaLabel,
                        'currentPath' => $settings['media_path'] ?? null,
                        'fileField' => 'background_media_file',
                        'pathField' => 'background_media',
                        'removeField' => 'remove_background_media',
                        'imagesOnly' => $imagesOnly,
                    ])
                    <div class="col-12">
                        <div class="invalid-feedback d-block" data-error-for="background_media_file"></div>
                    </div>
                @endif

                @if($hasContent)
                    <div class="col-12">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                            <label class="form-label mb-0" for="content">{{ $contentLabel }}</label>
                            @if($insertCtaId)
                                <button type="button" class="btn btn-outline-primary btn-sm" id="{{ $insertCtaId }}">{{ $insertCtaLabel }}</button>
                            @endif
                        </div>
                        <textarea id="content" name="content">{{ old('content', $settings['content'] ?? '') }}</textarea>
                        <div class="invalid-feedback d-block" data-error-for="content"></div>
                    </div>
                @endif

                @if($attributeSchema)
                    @include('screens.admin.pages.sections.partials.attributes-repeater', [
                        'schema' => $attributeSchema,
                        'items' => $settings[$attributeSchema->key] ?? [],
                        'rootId' => $attributesRootId,
                    ])
                @endif

                @if($hasDisclaimer)
                    <div class="col-12">
                        <label class="form-label mb-2" for="disclaimer">{{ $disclaimerLabel }}</label>
                        <textarea id="disclaimer" name="disclaimer">{{ old('disclaimer', $settings['disclaimer'] ?? '') }}</textarea>
                        <div class="invalid-feedback d-block" data-error-for="disclaimer"></div>
                    </div>
                @endif

                @if($hasFooter)
                    <div class="col-12">
                        <label class="form-label mb-2" for="footer">{{ $footerLabel }}</label>
                        <textarea id="footer" name="footer">{{ old('footer', $settings['footer'] ?? '') }}</textarea>
                        <div class="invalid-feedback d-block" data-error-for="footer"></div>
                    </div>
                @endif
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
    .cms-cke-invalid .cke_chrome { border-color: #dc3545 !important; }
    .cms-attr-image .cms-media-preview-img { max-width: 220px; max-height: 140px; }
</style>
@endpush

@push('scripts')
@if($attributeSchema)
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script src="{{ asset('assets/admin/js/cms-media-preview.js') }}"></script>
<script src="{{ asset('assets/admin/js/cms-attributes-repeater.js') }}"></script>
@elseif($hasMedia)
<script src="{{ asset('assets/admin/js/cms-media-preview.js') }}"></script>
@endif
@if($hasContent || $hasDisclaimer || $hasFooter)
<script src="{{ asset('assets/admin/js/editor/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/admin/js/ckeditor-config.js') }}"></script>
@endif
<script src="{{ asset('assets/admin/js/sweet-alert/sweetalert.min.js') }}"></script>
<script>
(function () {
    const csrf = @json(csrf_token());
    const form = document.getElementById(@json($formId));
    const saveBtn = document.getElementById('section-save-btn');
    const uploadUrl = @json(route('admin.ckeditor.upload'));
    const slug = @json($page->slug);
    const hasContent = @json($hasContent);
    const hasDisclaimer = @json($hasDisclaimer);
    const hasFooter = @json($hasFooter);
    const attributesRootId = @json($attributeSchema ? $attributesRootId : null);
    const insertCtaId = @json($insertCtaId);
    const insertCtaHtml = @json($insertCtaHtml);

    if (hasContent && typeof window.initCmsEditor === 'function') {
        window.initCmsEditor('content', uploadUrl, csrf, slug);
    }
    if (hasDisclaimer && typeof window.initCmsEditor === 'function') {
        window.initCmsEditor('disclaimer', uploadUrl, csrf, slug);
    }
    if (hasFooter && typeof window.initCmsEditor === 'function') {
        window.initCmsEditor('footer', uploadUrl, csrf, slug);
    }

    if (attributesRootId) {
        window.initCmsAttributesRepeater(attributesRootId);
    }

    if (insertCtaId) {
        document.getElementById(insertCtaId)?.addEventListener('click', function () {
            const editor = window.CKEDITOR?.instances?.content;
            if (!editor) return;
            editor.insertHtml(insertCtaHtml);
            editor.focus();
        });
    }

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
            if (field === 'content' || field === 'disclaimer' || field === 'footer') {
                document.getElementById(field)?.closest('.col-12')?.classList.add('cms-cke-invalid');
                if (!firstField) firstField = document.getElementById(field);
            }
            if (feedback) { feedback.textContent = message; feedback.style.display = 'block'; }
            if (!feedback && field.startsWith('attributes')) {
                const group = form.querySelector('[data-error-for="attributes"]');
                if (group && !group.textContent) { group.textContent = message; group.style.display = 'block'; }
                if (!firstField) firstField = form.querySelector('.cms-attr-item input, .cms-attr-item textarea');
            }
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
        if (hasContent && window.CKEDITOR?.instances?.content) {
            CKEDITOR.instances.content.updateElement();
        }
        if (hasDisclaimer && window.CKEDITOR?.instances?.disclaimer) {
            CKEDITOR.instances.disclaimer.updateElement();
        }
        if (hasFooter && window.CKEDITOR?.instances?.footer) {
            CKEDITOR.instances.footer.updateElement();
        }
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
