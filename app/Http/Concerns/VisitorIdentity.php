<?php

namespace App\Http\Concerns;

use Illuminate\Http\Request;

trait VisitorIdentity
{
    /**
     * Ambil/buat token anonim. Token mentah hanya hidup di cookie terenkripsi;
     * database hanya menyimpan hash SHA-256 token tersebut.
     */
    protected function visitorIdentity(Request $request): array
    {
        $token = $request->cookie('gallery_visitor');

        $isNew = ! is_string($token) || strlen($token) < 32;

        if ($isNew) {
            $token = bin2hex(random_bytes(32));
        }

        return [
            'token' => $token,
            'hash' => hash('sha256', $token),
            'isNew' => $isNew,
        ];
    }

    protected function withVisitorCookie($response, array $identity, Request $request)
    {
        if ($identity['isNew']) {
            $response->cookie(cookie(
                'gallery_visitor',
                $identity['token'],
                60 * 24 * 365,
                '/',
                null,
                $request->secure(),
                true,
                false,
                'lax'
            ));
        }

        return $response;
    }
}
