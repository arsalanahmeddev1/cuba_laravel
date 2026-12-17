<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CkeditorUploadController extends Controller
{
    public function __invoke(Request $request): JsonResponse
    {
        $request->validate([
            'upload' => ['required', 'file', 'max:5120', 'mimes:jpg,jpeg,png,webp,gif'],
        ]);

        $file = $request->file('upload');
        $filename = Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)).'-'.Str::random(8).'.'.$file->extension();
        $path = $file->storeAs('cms/ckeditor', $filename, 'public');
        $url = Storage::disk('public')->url($path);

        return response()->json([
            'uploaded' => 1,
            'fileName' => $filename,
            'url' => $url,
        ]);
    }
}
