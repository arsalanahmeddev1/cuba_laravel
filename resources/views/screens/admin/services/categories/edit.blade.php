@extends('layouts.admin.master')
@section('title', 'Edit '.$category->name)
@section('breadcrumb_parent', 'Categories')
@section('breadcrumb_current', $category->name)

@section('content')
<form
    method="POST"
    action="{{ route('admin.service-categories.update', $category) }}"
    enctype="multipart/form-data"
    id="service-category-form"
    novalidate
>
    @csrf
    @method('PUT')

    <div class="card mb-3">
        <div class="card-header">
            <h4 class="mb-0">{{ $category->name }}</h4>
        </div>
        <div class="card-body">
            <h5 class="mb-3">Basics</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="name">Name</label>
                    <input class="form-control" id="name" name="name" value="{{ old('name', $category->name) }}" required>
                    <div class="invalid-feedback" data-error-for="name"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="slug">Slug</label>
                    <input class="form-control" id="slug" name="slug" value="{{ old('slug', $category->slug) }}" required>
                    <div class="invalid-feedback" data-error-for="slug"></div>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="active" @selected(old('status', $category->status) === 'active')>Active</option>
                        <option value="inactive" @selected(old('status', $category->status) === 'inactive')>Inactive</option>
                    </select>
                    <div class="invalid-feedback" data-error-for="status"></div>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="sort_order">Order</label>
                    <input class="form-control" type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $category->sort_order) }}" min="0">
                    <div class="invalid-feedback" data-error-for="sort_order"></div>
                </div>
                <div class="col-md-3">
                    <label class="form-label" for="content_source">Content source</label>
                    <select class="form-select" id="content_source" name="content_source">
                        <option value="category" @selected(old('content_source', $category->content_source) === 'category')>Category</option>
                        <option value="page" @selected(old('content_source', $category->content_source) === 'page')>Page</option>
                    </select>
                    <div class="invalid-feedback" data-error-for="content_source"></div>
                </div>
                <div class="col-md-3 d-flex align-items-end flex-wrap gap-3">
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="1" id="show_in_nav" name="show_in_nav" @checked(old('show_in_nav', $category->show_in_nav))>
                        <label class="form-check-label" for="show_in_nav">Show in nav</label>
                    </div>
                    <div class="form-check mb-2">
                        <input class="form-check-input" type="checkbox" value="1" id="featured_on_homepage" name="featured_on_homepage" @checked(old('featured_on_homepage', $category->featured_on_homepage))>
                        <label class="form-check-label" for="featured_on_homepage">Featured on homepage</label>
                    </div>
                    <div class="invalid-feedback d-block" data-error-for="show_in_nav"></div>
                    <div class="invalid-feedback d-block" data-error-for="featured_on_homepage"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="meta_title">Meta title</label>
                    <input class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title', $category->meta_title) }}">
                    <div class="invalid-feedback" data-error-for="meta_title"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="meta_description">Meta description</label>
                    <input class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description', $category->meta_description) }}">
                    <div class="invalid-feedback" data-error-for="meta_description"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body">
            <h5 class="mb-3">Hero banner</h5>
            <div class="row g-3">
                @include('screens.admin.pages.sections.partials.media-upload', [
                    'label' => 'Hero image',
                    'currentPath' => $settings['hero_image'] ?? null,
                    'fileField' => 'hero_image_file',
                    'pathField' => 'hero_image',
                    'removeField' => 'remove_hero_image',
                    'imagesOnly' => true,
                ])
                <div class="col-12">
                    <div class="invalid-feedback d-block" data-error-for="hero_image_file"></div>
                    <div class="invalid-feedback d-block" data-error-for="hero_image"></div>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="hero_image_alt">Image alt text</label>
                    <input class="form-control" id="hero_image_alt" name="hero_image_alt" value="{{ old('hero_image_alt', $settings['hero_image_alt'] ?? '') }}">
                    <div class="invalid-feedback" data-error-for="hero_image_alt"></div>
                </div>
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <label class="form-label mb-0" for="content">Content</label>
                        <button type="button" class="btn btn-outline-primary btn-sm" id="insert-estimate-cta">Insert Estimate CTA</button>
                    </div>
                    <textarea id="content" name="content">{{ old('content', $settings['content'] ?? '') }}</textarea>
                    <div class="invalid-feedback d-block" data-error-for="content"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="card mb-3">
        <div class="card-body pb-5">
            <div class="row g-3">
                @include('screens.admin.pages.sections.partials.attributes-repeater', [
                    'schema' => $relatedSchema,
                    'items' => $settings['related'] ?? [],
                    'rootId' => 'category-related',
                ])
            </div>
        </div>
    </div>

    <div class="card mb-0">
        <div class="card-body pb-5">
            <h5 class="mb-3">Gallery</h5>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="gallery_title">Gallery title</label>
                    <input class="form-control" id="gallery_title" name="gallery_title" value="{{ old('gallery_title', $settings['gallery_title'] ?? 'From our projects') }}">
                    <div class="invalid-feedback" data-error-for="gallery_title"></div>
                </div>
                @include('screens.admin.pages.sections.partials.attributes-repeater', [
                    'schema' => $gallerySchema,
                    'items' => $settings['gallery'] ?? [],
                    'rootId' => 'category-gallery',
                ])
            </div>
        </div>
    </div>

    <div class="cms-section-actions">
        <a class="btn btn-light" href="{{ route('admin.service-categories.index') }}">Cancel</a>
        <button class="btn btn-primary" type="submit" id="category-save-btn">Save</button>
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
<script src="{{ asset('assets/admin/js/editor/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/admin/js/ckeditor-config.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script src="{{ asset('assets/admin/js/cms-media-preview.js') }}"></script>
<script src="{{ asset('assets/admin/js/cms-attributes-repeater.js') }}"></script>
<script src="{{ asset('assets/admin/js/sweet-alert/sweetalert.min.js') }}"></script>
<script>
(function () {
    const csrf = @json(csrf_token());
    const form = document.getElementById('service-category-form');
    const saveBtn = document.getElementById('category-save-btn');
    const schemaKeys = @json([$relatedSchema->key, $gallerySchema->key]);
    const indexUrl = @json(route('admin.service-categories.index'));

    const uploadUrl = @json(route('admin.ckeditor.upload'));
    const insertCtaHtml = @json("<a class=\"group inline-flex items-center gap-3 px-7 py-4 text-xs font-semibold uppercase tracking-[0.2em] transition-colors duration-300 bg-background text-foreground hover:bg-accent hover:text-accent-foreground\" href=\"/contact\">Request an Estimate<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" viewBox=\"0 0 24 24\" fill=\"none\" stroke=\"currentColor\" stroke-width=\"2\" stroke-linecap=\"round\" stroke-linejoin=\"round\" class=\"size-4 transition-transform duration-300 group-hover:translate-x-1\" aria-hidden=\"true\"><path d=\"M5 12h14\"></path><path d=\"m12 5 7 7-7 7\"></path></svg></a>");
    if (typeof window.initCmsEditor === 'function') {
        window.initCmsEditor('content', uploadUrl, csrf, @json($category->slug));
    }
    document.getElementById('insert-estimate-cta')?.addEventListener('click', function () {
        const editor = window.CKEDITOR?.instances?.content;
        if (editor) editor.insertHtml(insertCtaHtml);
    });

    window.initCmsAttributesRepeater('category-related');
    window.initCmsAttributesRepeater('category-gallery');

    function fieldToInputName(field) {
        if (!field || !field.includes('.')) {
            return field;
        }
        const parts = field.split('.');
        let name = parts[0];
        for (let i = 1; i < parts.length; i++) {
            name += `[${parts[i]}]`;
        }
        return name;
    }

    function findFieldInput(field) {
        if (!field) {
            return null;
        }
        return form.querySelector(`[name="${fieldToInputName(field)}"]`);
    }

    function clearErrors() {
        form.querySelectorAll('.is-invalid').forEach((el) => el.classList.remove('is-invalid'));
        form.querySelectorAll('[data-error-for]').forEach((el) => { el.textContent = ''; });
    }

    function showErrors(errors) {
        clearErrors();
        let firstField = null;
        Object.keys(errors || {}).forEach((field) => {
            const message = Array.isArray(errors[field]) ? errors[field][0] : errors[field];
            const input = findFieldInput(field);
            const feedback = form.querySelector(`[data-error-for="${field}"]`);
            if (input) {
                input.classList.add('is-invalid');
                if (!firstField) {
                    firstField = input;
                }
            }
            if (feedback) {
                feedback.textContent = message;
                feedback.style.display = 'block';
            }
            const rootKey = field.split('.')[0];
            if (!feedback && schemaKeys.includes(rootKey)) {
                const group = form.querySelector(`[data-error-for="${rootKey}"]`);
                if (group && !group.textContent) {
                    group.textContent = message;
                    group.style.display = 'block';
                }
                if (!firstField) {
                    firstField = form.querySelector(`[data-schema-key="${rootKey}"] .cms-attr-item input, [data-schema-key="${rootKey}"] .cms-attr-item textarea`);
                }
            }
        });
        if (firstField) {
            firstField.scrollIntoView({ behavior: 'smooth', block: 'center' });
            if (typeof firstField.focus === 'function') {
                firstField.focus();
            }
        }
    }

    function resetSaveButton() {
        saveBtn.disabled = false;
        saveBtn.innerHTML = 'Save';
    }

    form?.addEventListener('submit', async function (event) {
        event.preventDefault();
        clearErrors();
        if (window.CKEDITOR?.instances?.content) {
            CKEDITOR.instances.content.updateElement();
        }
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
                text: data.message || 'Saved.',
                timer: 1600,
                showConfirmButton: false,
            });
            window.location.href = data.redirect || indexUrl;
        } catch (e) {
            resetSaveButton();
            Swal.fire({ icon: 'error', title: 'Save failed', text: 'Unable to save right now.' });
        }
    });
})();
</script>
@endpush