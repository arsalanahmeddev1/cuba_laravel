@php
    /** @var list<array<string, mixed>> $sections */
    $sections = $sections ?? [];
@endphp

@forelse($sections as $section)
    @php
        $slug = $section['slug'];
        $settings = $section['settings'] ?? [];
        $prefix = 'sections['.$slug.']';
        $schema = $section['attribute_schema'] ?? null;
        $nestedSchema = null;
        if ($schema) {
            $nestedSchema = \App\Services\Cms\Attributes\AttributeSchema::fromArray([
                'key' => $prefix.'['.$schema->key.']',
                'label' => $schema->label,
                'item_label' => $schema->itemLabel,
                'fields' => array_map(fn ($f) => $f->toArray(), $schema->fields),
            ]);
        }
    @endphp
    <div class="col-12">
        <div class="card border shadow-none">
            <div class="card-header py-3">
                <h5 class="mb-0">{{ $section['name'] }}</h5>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    @foreach(($section['extra_fields'] ?? []) as $field)
                        @if($field === 'template')
                            <div class="col-md-4">
                                <label class="form-label" for="{{ $slug }}-template">Hero template</label>
                                <select class="form-select" id="{{ $slug }}-template" name="{{ $prefix }}[template]">
                                    <option value="default" @selected(($settings['template'] ?? 'default') === 'default')>Default</option>
                                    <option value="home" @selected(($settings['template'] ?? '') === 'home')>Home</option>
                                </select>
                            </div>
                        @elseif($field === 'media_type')
                            <div class="col-md-4">
                                <label class="form-label" for="{{ $slug }}-media_type">Media type</label>
                                <select class="form-select" id="{{ $slug }}-media_type" name="{{ $prefix }}[media_type]">
                                    <option value="image" @selected(($settings['media_type'] ?? 'image') === 'image')>Image</option>
                                    <option value="video" @selected(($settings['media_type'] ?? '') === 'video')>Video</option>
                                </select>
                            </div>
                        @elseif($field === 'title')
                            <div class="col-md-4">
                                <label class="form-label" for="{{ $slug }}-title">Title</label>
                                <input class="form-control" id="{{ $slug }}-title" name="{{ $prefix }}[title]" value="{{ $settings['title'] ?? '' }}">
                            </div>
                        @endif
                    @endforeach

                    @foreach(($section['media_fields'] ?? []) as $mediaField)
                        @include('screens.admin.pages.sections.partials.media-upload', [
                            'label' => $mediaField === 'logo_path' ? 'Logo' : 'Background image / video',
                            'currentPath' => $settings[$mediaField] ?? null,
                            'fileField' => $prefix.'['.$mediaField.'_file]',
                            'pathField' => $prefix.'['.$mediaField.']',
                            'removeField' => $prefix.'[remove_'.$mediaField.']',
                            'imagesOnly' => $mediaField === 'logo_path',
                        ])
                    @endforeach

                    @foreach(($section['html_fields'] ?? []) as $htmlField)
                        <div class="col-12">
                            <label class="form-label" for="{{ $slug }}-{{ $htmlField }}">{{ str_replace('_', ' ', ucfirst($htmlField)) }}</label>
                            <textarea
                                class="js-create-ckeditor"
                                id="{{ $slug }}-{{ $htmlField }}"
                                name="{{ $prefix }}[{{ $htmlField }}]"
                                data-ck-id="{{ $slug }}-{{ $htmlField }}"
                            >{{ $settings[$htmlField] ?? '' }}</textarea>
                        </div>
                    @endforeach

                    @if($nestedSchema)
                        @include('screens.admin.pages.sections.partials.attributes-repeater', [
                            'schema' => $nestedSchema,
                            'items' => $settings[$schema->key] ?? [],
                            'rootId' => 'create-attr-'.$slug,
                        ])
                    @endif
                </div>
            </div>
        </div>
    </div>
@empty
    <div class="col-12">
        <div class="alert alert-warning mb-0">No fields available for this template yet. Source page may be missing.</div>
    </div>
@endforelse
