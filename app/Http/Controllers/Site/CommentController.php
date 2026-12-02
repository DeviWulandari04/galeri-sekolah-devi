<?php

namespace App\Http\Controllers\Site;

use App\Http\Concerns\VisitorIdentity;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Photo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CommentController extends Controller
{
    use VisitorIdentity;

    public function store(Request $request, Photo $photo): JsonResponse
    {
        $data = $request->validate([
            'nama' => ['nullable', 'string', 'max:80'],
            'email' => ['nullable', 'email', 'max:120'],
            'isi' => ['required', 'string', 'min:3', 'max:1000'],
            'website' => ['sometimes', 'nullable', 'string', 'max:0'],
        ], [
            'nama.max' => 'Nama maksimal 80 karakter.',
            'email.email' => 'Format email tidak valid.',
            'isi.required' => 'Komentar wajib diisi.',
            'isi.min' => 'Komentar minimal 3 karakter.',
            'isi.max' => 'Komentar maksimal 1000 karakter.',
            'website.string' => 'Komentar ditolak.',
            'website.max' => 'Komentar ditolak.',
        ]);

        $nama = trim((string) ($data['nama'] ?? ''));

        if ($nama === '' || Comment::where('nama', $nama)->exists()) {
            $nama = $this->generateUniqueName();
        }

        $nextNama = $this->generateUniqueName([$nama]);

        $identity = $this->visitorIdentity($request);

        $comment = $photo->comments()->create([
            'user_id' => $request->user()?->id,
            'nama' => $nama,
            'email' => $data['email'] ?? null,
            'isi' => $data['isi'],
            'visitor_hash' => $request->user() ? null : $identity['hash'],
        ]);

        $html = view('components.comment-item', ['comment' => $comment->load('user')])->render();

        $response = response()->json([
            'message' => 'Komentar berhasil dikirim.',
            'html' => $html,
            'count' => $photo->comments()->count(),
            'nama' => $nama,
            'next_nama' => $nextNama,
        ]);

        return $this->withVisitorCookie($response, $identity, $request);
    }

    private function generateUniqueName(array $except = []): string
    {
        do {
            $name = 'Pengunjung-'.strtoupper(Str::random(5));
        } while (in_array($name, $except, true) || Comment::where('nama', $name)->exists());

        return $name;
    }
}
