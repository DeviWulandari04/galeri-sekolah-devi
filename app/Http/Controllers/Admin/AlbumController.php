<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AlbumController extends Controller
{
    public function index()
    {
        $albums = Album::withCount('photos')->latest()->paginate(15);

        return view('admin.albums.index', compact('albums'));
    }

    public function create()
    {
        return view('admin.albums.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateAlbum($request);

        Album::create([
            'title' => $data['title'],
            'slug' => Album::uniqueSlug($data['title']),
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil ditambahkan.');
    }

    public function edit(Album $album)
    {
        return view('admin.albums.edit', compact('album'));
    }

    public function update(Request $request, Album $album)
    {
        $data = $this->validateAlbum($request, $album->id);

        $album->update([
            'title' => $data['title'],
            'slug' => Album::uniqueSlug($data['title'], $album->id),
            'description' => $data['description'] ?? null,
        ]);

        return redirect()->route('admin.albums.index')->with('success', 'Album berhasil diperbarui.');
    }

    public function destroy(Album $album)
    {
        DB::transaction(function () use ($album) {
            $album->delete();
        });

        Storage::disk('public')->deleteDirectory('albums/'.$album->id);

        return redirect()->route('admin.albums.index')->with('success', 'Album beserta foto terkait berhasil dihapus.');
    }

    private function validateAlbum(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'slug' => ['sometimes', 'required', 'string', 'max:140', Rule::unique('albums', 'slug')->ignore($ignoreId)],
            'description' => ['nullable', 'string', 'max:1000'],
        ], [
            'title.required' => 'Judul album wajib diisi.',
            'slug.unique' => 'Slug sudah digunakan.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);
    }
}
