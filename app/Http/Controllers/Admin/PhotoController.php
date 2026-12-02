<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PhotoController extends Controller
{
    public function index(Request $request)
    {
        $photos = Photo::with('album')
            ->withCount(['likes', 'comments'])
            ->when($request->input('album_id'), fn ($query, $albumId) => $query->where('album_id', $albumId))
            ->when($request->input('q'), fn ($query, $q) => $query->where('title', 'like', '%'.$q.'%'))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $albums = Album::orderBy('title')->get(['id', 'title']);

        return view('admin.photos.index', compact('photos', 'albums'));
    }

    public function edit(Photo $photo)
    {
        $albums = Album::orderBy('title')->get(['id', 'title']);

        return view('admin.photos.edit', compact('photo', 'albums'));
    }

    public function update(Request $request, Photo $photo)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'caption' => ['nullable', 'string', 'max:1000'],
            'album_id' => ['required', 'exists:albums,id'],
            'position' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'title.required' => 'Judul foto wajib diisi.',
            'album_id.exists' => 'Album tidak ditemukan.',
        ]);

        $photo->update([
            'title' => $data['title'],
            'caption' => $data['caption'] ?: null,
            'album_id' => $data['album_id'],
            'position' => $data['position'] ?? $photo->position,
        ]);

        return redirect()->route('admin.photos.index')->with('success', 'Informasi foto berhasil diperbarui.');
    }

    public function destroy(Photo $photo)
    {
        $path = $photo->path;

        DB::transaction(fn () => $photo->delete());

        Storage::disk('public')->delete($path);

        return redirect()->route('admin.photos.index')->with('success', 'Foto berhasil dihapus.');
    }

    public function bulkDestroy(Request $request)
    {
        $data = $request->validate([
            'ids' => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', 'exists:photos,id'],
        ], [
            'ids.required' => 'Pilih minimal satu foto.',
            'ids.min' => 'Pilih minimal satu foto.',
        ]);

        $photos = Photo::whereIn('id', $data['ids'])->get();
        $paths = $photos->pluck('path')->all();

        DB::transaction(function () use ($photos) {
            foreach ($photos as $photo) {
                $photo->delete();
            }
        });

        Storage::disk('public')->delete($paths);

        return redirect()->route('admin.photos.index')
            ->with('success', count($photos).' foto berhasil dihapus.');
    }
}
