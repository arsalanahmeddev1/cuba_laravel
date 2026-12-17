<?php

namespace App\Services\Cms;

use App\Services\Cms\Attributes\AttributeSchema;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;

/**
 * Applies image uploads / removals on schema-driven attribute repeater rows.
 */
class AttributeImageProcessor
{
    public function __construct(
        private readonly PageMediaService $media,
    ) {}

    /**
     * @param  list<array<string, mixed>>  $items
     * @return list<array<string, mixed>>
     */
    public function apply(
        array $items,
        Request $request,
        AttributeSchema $schema,
        string $pageSlug,
        string $sectionSlug
    ): array {
        $files = $request->file($schema->key) ?? [];

        foreach ($items as $index => &$item) {
            if (! is_array($item)) {
                continue;
            }

            foreach ($schema->fields as $field) {
                if ($field->type !== 'image') {
                    continue;
                }

                $name = $field->name;
                $removeKey = 'remove_'.$name;
                $fileKey = $name.'_file';

                if (! empty($item[$removeKey])) {
                    if ($this->media->relativeStoragePath($item[$name] ?? null) !== null) {
                        $this->media->delete($item[$name] ?? null);
                    }
                    $item[$name] = null;
                    if ($name === 'image') {
                        $item['image_w'] = null;
                        $item['image_h'] = null;
                    }
                    if ($name === 'second_image') {
                        $item['second_image_w'] = null;
                        $item['second_image_h'] = null;
                    }
                }

                $upload = data_get($files, $index.'.'.$fileKey);
                if ($upload instanceof UploadedFile) {
                    if ($this->media->relativeStoragePath($item[$name] ?? null) !== null) {
                        $this->media->delete($item[$name] ?? null);
                    }
                    $item[$name] = $this->media->store($upload, $pageSlug, $sectionSlug);
                    $size = @getimagesize($upload->getPathname());
                    if (is_array($size)) {
                        if ($name === 'image') {
                            $item['image_w'] = $size[0];
                            $item['image_h'] = $size[1];
                        }
                        if ($name === 'second_image') {
                            $item['second_image_w'] = $size[0];
                            $item['second_image_h'] = $size[1];
                        }
                    }
                } else {
                    $item[$name] = $this->media->normalizeUrl($item[$name] ?? null);
                }

                unset($item[$removeKey], $item[$fileKey]);
            }
        }
        unset($item);

        return array_values($items);
    }
}
