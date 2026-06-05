<?php

namespace App\Http\Controllers;

use App\Models\Media;
use App\Services\MediaService;
use Illuminate\Http\Request;

class MediaController extends Controller
{
    public function __construct(private readonly MediaService $mediaService)
    {
    }

    public function index()
    {
        $mediaItems = Media::with('user')->latest()->paginate(24);

        return view('media.index', compact('mediaItems'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'file' => ['required', 'file', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif,pdf,doc,docx,xls,xlsx'],
        ]);

        $this->mediaService->store($data['file'], $request->user()->id);

        return redirect()->route('media.index')->with('success', 'Media berhasil diupload');
    }

    public function editorUpload(Request $request)
    {
        $data = $request->validate([
            'upload' => ['required', 'image', 'max:10240', 'mimes:jpg,jpeg,png,webp,gif'],
        ]);

        $media = $this->mediaService->store($data['upload'], $request->user()->id);

        return response()->json([
            'url' => $media->url,
            'location' => $media->url,
            'media_id' => $media->id,
        ]);
    }

    public function ckeditorUpload(Request $request)
    {
        return $this->editorUpload($request);
    }

    public function destroy(Media $medium)
    {
        $this->mediaService->delete($medium);

        return redirect()->route('media.index')->with('success', 'Media berhasil dihapus');
    }
}
