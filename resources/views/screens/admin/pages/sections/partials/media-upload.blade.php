@php
  $fileField = $fileField ?? 'background_media_file';
  $pathField = $pathField ?? 'background_media';
  $removeField = $removeField ?? 'remove_background_media';
  $label = $label ?? 'Background media';
  $imagesOnly = (bool) ($imagesOnly ?? false);
  $media = app(\App\Services\Cms\PageMediaService::class);
  $current = old($pathField, $currentPath ?? '');
  $current = is_string($current) ? ($media->normalizeUrl($current) ?? $current) : $current;
  $isVideo = is_string($current) && (bool) preg_match('/\.(mp4|webm|mov|ogg)(\?|$)/i', $current);
  $previewUrl = filled($current) ? $current : null;
  $accept = $imagesOnly
      ? '.jpg,.jpeg,.png,.webp,.gif,image/jpeg,image/png,image/webp,image/gif'
      : '.jpg,.jpeg,.png,.webp,.mp4,.webm,.mov,image/jpeg,image/png,image/webp,video/mp4,video/webm,video/quicktime';
  $hint = $imagesOnly
      ? 'Upload an image (JPG, PNG, WebP, GIF). Max 5 MB.'
      : 'Upload an image (JPG, PNG, WebP) or video (MP4, WebM, MOV). Max 10 MB.';
  $inputId = $inputId ?? \Illuminate\Support\Str::slug(str_replace(['[', ']'], ['-', ''], $fileField), '_');
  $removeId = $removeId ?? \Illuminate\Support\Str::slug(str_replace(['[', ']'], ['-', ''], $removeField), '_');
@endphp

<div
  class="col-12"
  data-cms-media-upload
  data-saved-url="{{ $previewUrl ?? '' }}"
>
  <div class="row g-3">
    <div class="col-md-8">
      <label class="form-label" for="{{ $inputId }}">{{ $label }}</label>
      <input
        class="form-control @error($fileField) is-invalid @enderror"
        id="{{ $inputId }}"
        type="file"
        name="{{ $fileField }}"
        accept="{{ $accept }}"
        data-cms-media-file
      >
      <div class="form-text">{{ $hint }}</div>
      @error($fileField)<div class="invalid-feedback">{{ $message }}</div>@enderror
      <input type="hidden" name="{{ $pathField }}" value="{{ $current }}">
    </div>

    <div class="col-md-4 d-flex align-items-end">
      @if(filled($current))
        <div class="form-check mb-2">
          <input
            class="form-check-input"
            type="checkbox"
            value="1"
            id="{{ $removeId }}"
            name="{{ $removeField }}"
            data-cms-media-remove
          >
          <label class="form-check-label" for="{{ $removeId }}">Remove current media</label>
        </div>
      @endif
    </div>

    <div class="col-12" data-cms-media-preview @if(! $previewUrl) hidden @endif>
      <img
        data-cms-media-img
        src="{{ (! $isVideo && $previewUrl) ? $previewUrl : '' }}"
        alt="Media preview"
        class="cms-media-preview-img"
        @if($isVideo || ! $previewUrl) hidden @endif
      >
      <video
        data-cms-media-video
        src="{{ ($isVideo && $previewUrl) ? $previewUrl : '' }}"
        class="cms-media-preview-video"
        controls
        muted
        playsinline
        @if(! $isVideo || ! $previewUrl) hidden @endif
      ></video>
    </div>
  </div>
</div>

@once
@push('styles')
<style>
  .cms-media-preview-img,
  .cms-media-preview-video {
    display: block;
    max-width: 360px;
    width: auto;
    height: auto;
    max-height: 280px;
    object-fit: contain;
    border-radius: 8px;
    background: transparent;
  }
  .cms-media-preview-video {
    background: #000;
  }
</style>
@endpush
@push('scripts')
<script src="{{ asset('assets/admin/js/cms-media-preview.js') }}"></script>
@endpush
@endonce
