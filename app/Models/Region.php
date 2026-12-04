<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Region extends Model
{
    protected $table = 'regions';
    protected $primaryKey = 'id_region';
    protected $fillable = [
        'nom_region', 'description', 'population', 'superficie', 'localisation', 'slug',
        'chef_lieu', 'presentation_culturelle', 'repere_geographique', 'latitude', 'longitude', 'image_couverture',
        'annee_population', 'source_donnees', 'image_description', 'image_credit', 'image_source_url',
    ];

    protected $casts = [
        'population' => 'integer',
        'annee_population' => 'integer',
        'superficie' => 'decimal:2',
        'latitude' => 'decimal:7',
        'longitude' => 'decimal:7',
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

    public function parcoursCulturels()
    {
        return $this->hasMany(ParcoursCulturel::class, 'id_region', 'id_region');
    }

    public function getImageCouvertureUrlAttribute(): string
    {
        if (blank($this->image_couverture)) {
            return asset('images/culture-beninoise.jpg');
        }

        $path = ltrim($this->image_couverture, '/');

        return str_starts_with($path, 'images/')
            ? asset($path)
            : asset('storage/' . $path);
    }
}

