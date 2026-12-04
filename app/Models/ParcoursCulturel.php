<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class ParcoursCulturel extends Model
{
    protected $table = 'parcours_culturels';
    protected $primaryKey = 'id_parcours';

    protected $fillable = [
        'id_region', 'id_createur', 'titre', 'slug', 'accroche', 'description',
        'duree_minutes', 'point_depart', 'conseils_pratiques', 'statut', 'date_publication',
    ];

    protected $casts = ['date_publication' => 'datetime'];

    public static function slugForTitle(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'parcours-culturel';
        $slug = $base;
        $suffix = 2;

        while (static::where('slug', $slug)
            ->when($ignoreId, fn ($query) => $query->where('id_parcours', '!=', $ignoreId))
            ->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'id_region', 'id_region');
    }

    public function createur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_createur', 'id_utilisateur');
    }

    public function etapes()
    {
        return $this->hasMany(EtapeParcours::class, 'id_parcours', 'id_parcours')->orderBy('ordre');
    }

    public function getDureeLabelAttribute(): string
    {
        $minutes = (int) $this->duree_minutes;
        if ($minutes >= 480) {
            return 'Une journée';
        }

        $hours = intdiv($minutes, 60);
        $remainingMinutes = $minutes % 60;

        return trim(($hours ? $hours . ' h ' : '') . ($remainingMinutes ? $remainingMinutes . ' min' : ''));
    }
}
