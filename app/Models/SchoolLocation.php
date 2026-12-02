<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SchoolLocation extends Model
{
    protected $fillable = [
        'name',
        'address',
        'google_maps_url',
        'latitude',
        'longitude',
    ];

    public static function defaults(): array
    {
        return [
            'name' => 'SMK TI Dwiguna',
            'address' => 'Jl. Raya Citayam Jl. H. Dul No.100, Bojong Pd. Terong, Kec. Cipayung, Kota Depok, Jawa Barat 16444',
            'google_maps_url' => 'https://maps.app.goo.gl/twHxCWNwKxE5bRCY9',
            'latitude' => -6.4520192,
            'longitude' => 106.807296,
        ];
    }

    public static function current(): self
    {
        return static::first() ?? new static(static::defaults());
    }
}
