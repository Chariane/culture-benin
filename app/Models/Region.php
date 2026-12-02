<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Region extends Model
{
    protected $table = 'regions';
    protected $primaryKey = 'id_region';
    protected $fillable = [
        'nom_region', 'description', 'population', 'superficie', 'localisation', 'slug'
    ];

    protected static function booted(): void
    {
        static::creating(function (Region $region) {
            if (blank($region->slug)) {
                $region->slug = static::slugForName($region->nom_region);
            }
        });
    }

    public static function slugForName(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'territoire';
        $slug = $base;
        $suffix = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id_region', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    public function contenus()
    {
        return $this->hasMany(Contenu::class, 'id_region');
    }

    public function langues()
    {
        return $this->belongsToMany(Langue::class, 'parler', 'id_region', 'id_langue');
    }
}

