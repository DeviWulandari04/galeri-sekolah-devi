<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Foreign key photo_id memakai index unik visitor_hash sebagai index pendukung.
        // Buat index biasa dulu supaya unique index bisa dilepas.
        if (! $this->hasIndex('likes_photo_id_index')) {
            DB::statement('CREATE INDEX likes_photo_id_index ON likes (photo_id)');
        }

        foreach (['likes_photo_id_user_id_unique', 'likes_photo_id_visitor_hash_unique'] as $index) {
            if ($this->hasIndex($index)) {
                DB::statement("ALTER TABLE likes DROP INDEX `{$index}`");
            }
        }
    }

    public function down(): void
    {
        if (! $this->hasIndex('likes_photo_id_user_id_unique')) {
            DB::statement('ALTER TABLE likes ADD UNIQUE KEY likes_photo_id_user_id_unique (photo_id, user_id)');
        }

        if (! $this->hasIndex('likes_photo_id_visitor_hash_unique')) {
            DB::statement('ALTER TABLE likes ADD UNIQUE KEY likes_photo_id_visitor_hash_unique (photo_id, visitor_hash)');
        }

        if ($this->hasIndex('likes_photo_id_index')) {
            DB::statement('DROP INDEX likes_photo_id_index ON likes');
        }
    }

    private function hasIndex(string $name): bool
    {
        return (bool) DB::selectOne(
            "SELECT 1 FROM information_schema.statistics
             WHERE table_schema = DATABASE() AND table_name = 'likes' AND index_name = ? LIMIT 1",
            [$name]
        );
    }
};
