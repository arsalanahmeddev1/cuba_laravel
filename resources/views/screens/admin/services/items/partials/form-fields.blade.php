@php
    $service = $service ?? null;
@endphp
<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label" for="title">Title</label>
        <input class="form-control" id="title" name="title" value="{{ old('title', $service->title ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="slug">Slug</label>
        <input class="form-control" id="slug" name="slug" value="{{ old('slug', $service->slug ?? '') }}" required>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="service_category_id">Category</label>
        <select class="form-select" id="service_category_id" name="service_category_id">
            <option value="">No category</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected((string) old('service_category_id', $service->service_category_id ?? '') === (string) $category->id)>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="status">Status</label>
        <select class="form-select" id="status" name="status">
            <option value="active" @selected(old('status', $service->status ?? 'active') === 'active')>Active</option>
            <option value="inactive" @selected(old('status', $service->status ?? '') === 'inactive')>Inactive</option>
        </select>
    </div>
    <div class="col-md-3">
        <label class="form-label" for="sort_order">Order</label>
        <input class="form-control" type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0">
    </div>
    <div class="col-12">
        <label class="form-label" for="heading_lines">Heading lines</label>
        <textarea class="form-control" id="heading_lines" name="heading_lines" rows="3">{{ old('heading_lines', $service->heading_lines ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label" for="description">Description</label>
        <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $service->description ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label class="form-label" for="points">Points</label>
        <textarea class="form-control" id="points" name="points" rows="4">{{ old('points', $service->points ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label class="form-label" for="image_alt">Image alt text</label>
        <input class="form-control" id="image_alt" name="image_alt" value="{{ old('image_alt', $service->image_alt ?? '') }}">
    </div>
    @include('screens.admin.pages.sections.partials.media-upload', [
        'label' => 'Image',
        'currentPath' => old('image_path', $service->image_path ?? null),
        'fileField' => 'image_file',
        'pathField' => 'image_path',
        'removeField' => 'remove_image',
        'imagesOnly' => true,
    ])
</div>
