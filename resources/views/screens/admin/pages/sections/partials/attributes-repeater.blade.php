@php
    /** @var \App\Services\Cms\Attributes\AttributeSchema $schema */
    $items = old($schema->key, $items ?? []);
    if (! is_array($items)) {
        $items = [];
    }
    $rootId = $rootId ?? 'cms-attributes-repeater';
@endphp

<div
    class="col-12"
    id="{{ $rootId }}"
    data-schema-key="{{ $schema->key }}"
>
    <div class="mb-2">
        <label class="form-label mb-0">{{ $schema->label }}</label>
        @if($schema->help !== '')
            <div class="form-text">{{ $schema->help }}</div>
        @endif
    </div>

    <div class="cms-attr-list">
        @foreach($items as $index => $item)
            @include('screens.admin.pages.sections.partials.attributes-repeater-item', [
                'schema' => $schema,
                'item' => is_array($item) ? $item : [],
                'index' => $index,
            ])
        @endforeach
    </div>

    <div class="invalid-feedback d-block" data-error-for="{{ $schema->key }}"></div>

    <div class="mt-2">
        <button type="button" class="btn btn-outline-primary btn-sm" data-attr-add>
            Add {{ $schema->itemLabel }}
        </button>
    </div>

    <template>
        @include('screens.admin.pages.sections.partials.attributes-repeater-item', [
            'schema' => $schema,
            'item' => [],
            'index' => 0,
        ])
    </template>
</div>

@once
@push('styles')
<style>
    /* Global CMS attributes repeater: one full-width row per item */
    .cms-attr-list {
        display: flex;
        flex-direction: column;
        gap: 0.75rem;
        width: 100%;
    }

    .cms-attr-item {
        display: flex;
        flex-direction: row;
        align-items: center;
        gap: 0.75rem;
        width: 100%;
    }

    .cms-attr-handle {
        cursor: grab;
        user-select: none;
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 1.5rem;
        height: 2.375rem;
        color: #6c757d;
        font-size: 1.1rem;
        line-height: 1;
    }

    .cms-attr-handle:active {
        cursor: grabbing;
    }

    .cms-attr-fields {
        flex: 1 1 auto;
        min-width: 0;
        width: 100%;
        padding: 0.65rem 0.85rem;
        border: 1px solid var(--bs-border-color, #dee2e6);
        border-radius: 0.5rem;
        background: var(--bs-body-bg, #fff);
    }

    .cms-attr-fields .row {
        margin: 0;
    }

    .cms-attr-fields .row > [class*="col-"] {
        padding: 0;
        width: 100%;
        max-width: 100%;
    }

    .cms-attr-item .form-label {
        font-size: 0.75rem;
        margin-bottom: 0.25rem;
    }

    /* Single-field rows stay compact: hide redundant label, use placeholder */
    .cms-attr-item.is-single-field .form-label {
        display: none;
    }

    .cms-attr-item .form-control,
    .cms-attr-item textarea.form-control {
        width: 100%;
    }

    .cms-attr-item [data-attr-remove] {
        flex: 0 0 auto;
        align-self: center;
        min-width: 2.25rem;
        height: 2.375rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    body.dark-only .cms-attr-fields {
        background: #1d1e26;
        border-color: rgba(255, 255, 255, 0.12);
    }
</style>
@endpush
@endonce
