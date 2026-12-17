@php
    /** @var \App\Services\Cms\Attributes\AttributeSchema $schema */
    $item = $item ?? [];
    $index = $index ?? 0;
    $idValue = old($schema->key.'.'.$index.'.id', $item['id'] ?? '');
    $isSingleField = count($schema->fields) === 1;
    $media = app(\App\Services\Cms\PageMediaService::class);
@endphp
<div class="cms-attr-item{{ $isSingleField ? ' is-single-field' : '' }}">
    <span class="cms-attr-handle" title="Drag to reorder" aria-label="Drag to reorder">⠿</span>

    <div class="cms-attr-fields">
        <input type="hidden" data-attr-name="id" name="{{ $schema->key }}[{{ $index }}][id]" value="{{ $idValue }}">
        <div class="row g-2">
            @foreach($schema->fields as $field)
                @php
                    $rawValue = old($schema->key.'.'.$index.'.'.$field->name, $item[$field->name] ?? ($field->type === 'checkbox' ? false : ''));
                    $inputId = $schema->key.'_'.$index.'_'.$field->name;
                    $placeholder = $field->placeholder ?: ($isSingleField ? $field->label : null);
                @endphp
                <div class="col-12">
                    @if($field->type === 'checkbox')
                        <div class="form-check mt-1">
                            <input type="hidden" data-attr-name="{{ $field->name }}" name="{{ $schema->key }}[{{ $index }}][{{ $field->name }}]" value="0">
                            <input
                                class="form-check-input"
                                type="checkbox"
                                id="{{ $inputId }}"
                                data-attr-name="{{ $field->name }}"
                                name="{{ $schema->key }}[{{ $index }}][{{ $field->name }}]"
                                value="1"
                                @checked(filter_var($rawValue, FILTER_VALIDATE_BOOLEAN))
                            >
                            <label class="form-check-label" for="{{ $inputId }}">{{ $field->label }}</label>
                        </div>
                    @elseif($field->type === 'image')
                        @php
                            $imagePath = is_string($rawValue) ? ($media->normalizeUrl($rawValue) ?? $rawValue) : '';
                        @endphp
                        <label class="form-label">{{ $field->label }}</label>
                        <div
                            class="cms-attr-image"
                            data-cms-media-upload
                            data-saved-url="{{ $imagePath }}"
                        >
                            <input type="hidden" data-attr-name="{{ $field->name }}" name="{{ $schema->key }}[{{ $index }}][{{ $field->name }}]" value="{{ $imagePath }}">
                            <input
                                class="form-control"
                                type="file"
                                accept=".jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif"
                                data-attr-name="{{ $field->name }}_file"
                                data-cms-media-file
                                name="{{ $schema->key }}[{{ $index }}][{{ $field->name }}_file]"
                            >
                            @if(filled($imagePath))
                                <div class="form-check mt-2">
                                    <input
                                        class="form-check-input"
                                        type="checkbox"
                                        value="1"
                                        data-attr-name="remove_{{ $field->name }}"
                                        data-cms-media-remove
                                        name="{{ $schema->key }}[{{ $index }}][remove_{{ $field->name }}]"
                                        id="{{ $inputId }}_remove"
                                    >
                                    <label class="form-check-label" for="{{ $inputId }}_remove">Remove current media</label>
                                </div>
                            @endif
                            <div class="mt-2" data-cms-media-preview @if(! filled($imagePath)) hidden @endif>
                                <img
                                    data-cms-media-img
                                    src="{{ $imagePath }}"
                                    alt=""
                                    class="cms-media-preview-img"
                                    @if(! filled($imagePath)) hidden @endif
                                >
                                <video data-cms-media-video class="cms-media-preview-video" muted playsinline hidden></video>
                            </div>
                        </div>
                    @elseif($field->type === 'textarea')
                        <label class="form-label" for="{{ $inputId }}">{{ $field->label }}</label>
                        <textarea
                            class="form-control"
                            id="{{ $inputId }}"
                            data-attr-name="{{ $field->name }}"
                            name="{{ $schema->key }}[{{ $index }}][{{ $field->name }}]"
                            rows="3"
                            @if($placeholder) placeholder="{{ $placeholder }}" @endif
                        >{{ $rawValue }}</textarea>
                    @elseif($field->type === 'select')
                        <label class="form-label" for="{{ $inputId }}">{{ $field->label }}</label>
                        <select
                            class="form-select"
                            id="{{ $inputId }}"
                            data-attr-name="{{ $field->name }}"
                            name="{{ $schema->key }}[{{ $index }}][{{ $field->name }}]"
                        >
                            <option value="">{{ $placeholder ?: 'Select…' }}</option>
                            @foreach(($field->options ?? []) as $optionValue => $optionLabel)
                                <option value="{{ $optionValue }}" @selected((string) $rawValue === (string) $optionValue)>{{ $optionLabel }}</option>
                            @endforeach
                        </select>
                    @else
                        <label class="form-label" for="{{ $inputId }}">{{ $field->label }}</label>
                        <input
                            class="form-control"
                            id="{{ $inputId }}"
                            type="{{ $field->type === 'number' ? 'number' : 'text' }}"
                            data-attr-name="{{ $field->name }}"
                            name="{{ $schema->key }}[{{ $index }}][{{ $field->name }}]"
                            value="{{ $rawValue }}"
                            @if($placeholder) placeholder="{{ $placeholder }}" @endif
                        >
                    @endif
                    <div class="invalid-feedback" data-error-for="{{ $schema->key }}.{{ $index }}.{{ $field->name }}"></div>
                </div>
            @endforeach
        </div>
    </div>

    <button type="button" class="btn btn-outline-danger btn-sm" data-attr-remove title="Remove" aria-label="Remove">×</button>
</div>
