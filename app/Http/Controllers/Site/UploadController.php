<?php

namespace App\Http\Controllers\Site;

use App\Http\Controllers\Controller;
use App\Models\Album;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;
use Throwable;

class UploadController extends Controller
{
    public function create()
    {
        if (! auth('admin')->check()) {
            return redirect()->route('admin.login');
        }

        $albums = Album::latest()->get(['id', 'title']);

        return view('pages.unggah', compact('albums'));
    }

    public function store(Request $request): JsonResponse
    {
        if (! auth('admin')->check()) {
            return response()->json(['message' => 'Akses ditolak. Silakan login sebagai admin.'], 403);
        }

        $albumId = $request->input('album_id');
        $isNewAlbum = blank($albumId);

        $rules = [
            'album_id' => ['sometimes', 'nullable', 'exists:albums,id'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];

        if ($isNewAlbum) {
            $rules['title'] = ['required', 'string', 'max:120'];
        }

        $request->validate($rules, [
            'album_id.exists' => 'Album yang dipilih tidak ditemukan.',
            'title.required' => 'Judul album wajib diisi.',
            'title.max' => 'Judul album maksimal 120 karakter.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        $files = $request->file('photos', []);

        if (count($files) < 1) {
            return response()->json([
                'message' => 'Minimal pilih 1 foto dalam satu album.',
            ], 422);
        }

        if (count($files) > 30) {
            return response()->json([
                'message' => 'Maksimal 30 foto dalam satu album.',
            ], 422);
        }

        $validFiles = [];
        $failed = [];

        foreach ($files as $file) {
            $name = $file->getClientOriginalName();

            $validator = Validator::make(
                ['photo' => $file],
                ['photo' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120']],
                [
                    'photo.image' => 'File harus berupa gambar.',
                    'photo.mimes' => 'Format harus JPG, JPEG, PNG, atau WEBP.',
                    'photo.max' => 'Ukuran maksimal 5 MB per foto.',
                ]
            );

            if ($validator->fails()) {
                $failed[] = ['name' => $name, 'error' => $validator->errors()->first('photo')];

                continue;
            }

            $realPath = $file->getRealPath();

            if (! $realPath || @getimagesize($realPath) === false) {
                $failed[] = ['name' => $name, 'error' => 'File bukan gambar yang valid.'];

                continue;
            }

            $validFiles[] = $file;
        }

        if (count($validFiles) < 1) {
            return response()->json([
                'message' => 'Minimal 1 foto valid diperlukan. Periksa kembali file Anda.',
                'failed' => $failed,
            ], 422);
        }

        $album = null;
        $storedPaths = [];
        $title = $isNewAlbum ? $request->string('title')->trim()->toString() : null;
        $description = $isNewAlbum ? $request->input('description') : null;

        try {
            DB::transaction(function () use (&$album, &$storedPaths, $validFiles, $isNewAlbum, $albumId, $title, $description) {
                if ($isNewAlbum) {
                    $album = Album::create([
                        'title' => $title,
                        'slug' => Album::uniqueSlug($title),
                        'description' => $description,
                    ]);
                    $nextPosition = 1;
                } else {
                    $album = Album::findOrFail($albumId);
                    $nextPosition = (int) $album->photos()->max('position') + 1;
                }

                foreach ($validFiles as $file) {
                    $fileName = Str::random(24).'.'.strtolower($file->getClientOriginalExtension());
                    $directory = 'albums/'.$album->id;
                    $path = $directory.'/'.$fileName;

                    Storage::disk('public')->putFileAs($directory, $file, $fileName, 'public');
                    $storedPaths[] = $path;

                    $album->photos()->create([
                        'title' => pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME) ?: 'Foto '.$nextPosition,
                        'path' => $path,
                        'caption' => null,
                        'position' => $nextPosition++,
                    ]);
                }
            });
        } catch (Throwable $exception) {
            if ($storedPaths) {
                Storage::disk('public')->delete($storedPaths);
            }

            report($exception);

            return response()->json([
                'message' => 'Upload gagal. Silakan coba lagi.',
            ], 500);
        }

        $message = $isNewAlbum
            ? 'Album dan '.count($validFiles).' foto berhasil diunggah.'
            : count($validFiles).' foto berhasil ditambahkan ke album '.$album->title.'.';

        $request->session()->flash('success', $message);

        return response()->json([
            'message' => $message,
            'redirect_url' => route('admin.dashboard'),
            'uploaded' => count($validFiles),
            'failed' => $failed,
        ]);
    }
}
