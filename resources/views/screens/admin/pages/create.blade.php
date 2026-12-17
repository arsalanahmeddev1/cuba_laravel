@extends('layouts.admin.master')
@section('title', 'Create Page')
@section('breadcrumb_parent', 'Pages')
@section('breadcrumb_current', 'Create')

@section('content')
<form id="create-page-form" method="POST" action="{{ route('admin.pages.store') }}" enctype="multipart/form-data" novalidate>
    @csrf
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h4 class="mb-0">Create Page</h4>
            <a class="btn btn-light" href="{{ route('admin.pages.index') }}">Back</a>
        </div>
        <div class="card-body">
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="title">Title</label>
                    <input class="form-control" id="title" name="title" value="{{ old('title') }}" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="slug">Slug</label>
                    <input class="form-control" id="slug" name="slug" value="{{ old('slug') }}" placeholder="auto-from-title">
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="status">Status</label>
                    <select class="form-select" id="status" name="status">
                        <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                        <option value="inactive" @selected(old('status') === 'inactive')>Inactive</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="template">Template</label>
                    <select class="form-select" id="template" name="template">
                        @foreach(\App\Models\CmsPage::TEMPLATES as $value => $label)
                            <option value="{{ $value }}" @selected(old('template', 'default') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="meta_title">Meta title</label>
                    <input class="form-control" id="meta_title" name="meta_title" value="{{ old('meta_title') }}">
                </div>
                <div class="col-12">
                    <label class="form-label" for="meta_description">Meta description</label>
                    <input class="form-control" id="meta_description" name="meta_description" value="{{ old('meta_description') }}">
                </div>
            </div>

            <hr class="my-4">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="mb-0">Template content</h5>
                <span id="template-fields-status" class="text-muted small"></span>
            </div>
            <div id="template-fields" class="row g-3">
                @include('screens.admin.pages.partials.create-template-fields', ['sections' => $sections])
            </div>
        </div>
        <div class="card-footer text-end">
            <button class="btn btn-primary" type="submit" id="create-page-btn">Create</button>
        </div>
    </div>
</form>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/admin/css/vendors/sweetalert2.css') }}">
@endpush

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>
<script src="{{ asset('assets/admin/js/editor/ckeditor/ckeditor.js') }}"></script>
<script src="{{ asset('assets/admin/js/ckeditor-config.js') }}"></script>
<script src="{{ asset('assets/admin/js/cms-media-preview.js') }}"></script>
<script src="{{ asset('assets/admin/js/cms-attributes-repeater.js') }}"></script>
<script src="{{ asset('assets/admin/js/sweet-alert/sweetalert.min.js') }}"></script>
<script>
(function () {
    const title = document.getElementById('title');
    const slug = document.getElementById('slug');
    const templateSelect = document.getElementById('template');
    const fieldsRoot = document.getElementById('template-fields');
    const statusEl = document.getElementById('template-fields-status');
    const form = document.getElementById('create-page-form');
    const fieldsUrl = @json(route('admin.pages.template-fields'));
    const uploadUrl = @json(route('admin.ckeditor.upload'));
    const csrf = @json(csrf_token());
    let slugTouched = Boolean(slug?.value);
    let loadSeq = 0;

    slug?.addEventListener('input', function () {
        slugTouched = slug.value.trim() !== '';
    });

    title?.addEventListener('input', function () {
        if (slugTouched) return;
        slug.value = title.value
            .toLowerCase()
            .trim()
            .replace(/[^a-z0-9]+/g, '-')
            .replace(/^-+|-+$/g, '');
    });

    function destroyEditors(scope) {
        (scope || document).querySelectorAll('.js-create-ckeditor').forEach(function (el) {
            if (window.CKEDITOR?.instances?.[el.id]) {
                window.CKEDITOR.instances[el.id].destroy(true);
            }
        });
    }

    function initEditors(scope) {
        (scope || document).querySelectorAll('.js-create-ckeditor').forEach(function (el) {
            if (!el.id) return;
            if (typeof window.initCmsEditor === 'function') {
                window.initCmsEditor(el.id, uploadUrl, csrf, 'new-page');
            } else if (window.CKEDITOR) {
                CKEDITOR.replace(el.id, {
                    height: 280,
                    allowedContent: true,
                    extraAllowedContent: '*(*);*{*};*[data-*]',
                    removePlugins: 'exportpdf',
                });
            }
        });
    }

    function initRepeaters(scope) {
        (scope || document).querySelectorAll('[id^="create-attr-"]').forEach(function (root) {
            if (typeof window.initCmsAttributesRepeater === 'function') {
                window.initCmsAttributesRepeater(root.id);
            }
        });
    }

    function initMedia(scope) {
        if (typeof window.initCmsMediaPreviews === 'function') {
            window.initCmsMediaPreviews(scope || document);
        }
    }

    async function loadTemplateFields(template) {
        const seq = ++loadSeq;
        statusEl.textContent = 'Loading fields…';
        destroyEditors(fieldsRoot);
        try {
            const response = await fetch(fieldsUrl + '?template=' + encodeURIComponent(template), {
                headers: { 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'text/html' },
                credentials: 'same-origin',
            });
            const html = await response.text();
            if (seq !== loadSeq) return;
            fieldsRoot.innerHTML = html;
            initMedia(fieldsRoot);
            initRepeaters(fieldsRoot);
            initEditors(fieldsRoot);
            statusEl.textContent = '';
        } catch (e) {
            if (seq !== loadSeq) return;
            statusEl.textContent = 'Failed to load template fields.';
        }
    }

    templateSelect?.addEventListener('change', function () {
        loadTemplateFields(templateSelect.value);
    });

    form?.addEventListener('submit', function () {
        Object.keys(window.CKEDITOR?.instances || {}).forEach(function (id) {
            window.CKEDITOR.instances[id].updateElement();
        });
    });

    initMedia(fieldsRoot);
    initRepeaters(fieldsRoot);
    initEditors(fieldsRoot);
})();
</script>
@endpush
