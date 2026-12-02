<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'medias';
    protected $primaryKey = 'id_media';
    public $timestamps = false;

    protected $fillable = [
        'chemin',
        'description',
        'id_type_media',
        'id_contenu',
        'id_langue',
    ];

    /**
     * Type du média
     */
    public function typeMedia()
    {
        return $this->belongsTo(TypeMedia::class, 'id_type_media', 'id_type_media');
    }

    public function langue()
    {
        return $this->belongsTo(Langue::class, 'id_langue', 'id_langue');
    }

    /**
     * Contenu lié au média
     */
    public function contenu()
    {
        return $this->belongsTo(Contenu::class, 'id_contenu', 'id_contenu');
    }

    public function getUrlAttribute(): string
    {
        if (filter_var($this->chemin, FILTER_VALIDATE_URL)) {
            return $this->chemin;
        }

        if (str_starts_with($this->chemin, 'images/')) {
            return asset($this->chemin);
        }

        return Storage::disk('public')->url($this->chemin);
    }

    public function getYoutubeEmbedUrlAttribute(): ?string
    {
        $host = strtolower(parse_url($this->chemin, PHP_URL_HOST) ?? '');
        $videoId = null;

        if (in_array($host, ['youtu.be', 'www.youtu.be'], true)) {
            $videoId = trim(parse_url($this->chemin, PHP_URL_PATH) ?? '', '/');
        } elseif (in_array($host, ['youtube.com', 'www.youtube.com', 'm.youtube.com', 'youtube-nocookie.com', 'www.youtube-nocookie.com'], true)) {
            $path = trim(parse_url($this->chemin, PHP_URL_PATH) ?? '', '/');
            if ($path === 'watch') {
                parse_str(parse_url($this->chemin, PHP_URL_QUERY) ?? '', $query);
                $videoId = $query['v'] ?? null;
            } elseif (preg_match('~^(?:embed|shorts)/([\w-]+)~', $path, $matches)) {
                $videoId = $matches[1];
            }
        }

        return $videoId && preg_match('/^[\w-]{11}$/', $videoId)
            ? 'https://www.youtube-nocookie.com/embed/' . $videoId
            : null;
    }
}
