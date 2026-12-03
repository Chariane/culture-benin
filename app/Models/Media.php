<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class Media extends Model
{
    protected $table = 'medias';
    protected $primaryKey = 'id_media';
    public $timestamps = false;

    protected $fillable = [
        'chemin',
        'format',
        'description',
        'id_contenu',
        'id_langue',
    ];

    public function getFormatAttribute($value): string
    {
        if (filled($value)) {
            return strtolower(ltrim((string) $value, '.'));
        }

        $path = parse_url((string) $this->chemin, PHP_URL_PATH) ?: (string) $this->chemin;
        return strtolower(pathinfo($path, PATHINFO_EXTENSION)) ?: 'file';
    }

    public function getCategoryAttribute(): string
    {
        return match (true) {
            in_array($this->format, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg', 'bmp', 'image'], true) => 'image',
            in_array($this->format, ['mp4', 'mov', 'avi', 'mkv', 'webm', 'm4v', 'video', 'youtube'], true) => 'video',
            in_array($this->format, ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'flac', 'audio'], true) => 'audio',
            in_array($this->format, ['pdf', 'doc', 'docx', 'txt', 'document'], true) => 'document',
            default => 'file',
        };
    }

    public function getTypeLabelAttribute(): string
    {
        return match ($this->category) {
            'image' => 'Image · ' . strtoupper($this->format),
            'video' => 'Vidéo · ' . strtoupper($this->format),
            'audio' => 'Audio · ' . strtoupper($this->format),
            'document' => 'Document · ' . strtoupper($this->format),
            default => strtoupper($this->format),
        };
    }

    public function scopeImages($query)
    {
        if (! Schema::hasColumn('medias', 'format')) {
            return $query->whereExists(function ($subquery) {
                $subquery->selectRaw('1')->from('type_medias')
                    ->whereColumn('type_medias.id_type_media', 'medias.id_type_media')
                    ->whereIn(DB::raw('lower(type_medias.nom_media)'), ['image', 'photo', 'photographie']);
            });
        }

        return $query->whereIn('format', ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg', 'bmp', 'image']);
    }

    public function scopeVideos($query)
    {
        if (! Schema::hasColumn('medias', 'format')) {
            return $query->whereExists(function ($subquery) {
                $subquery->selectRaw('1')->from('type_medias')
                    ->whereColumn('type_medias.id_type_media', 'medias.id_type_media')
                    ->whereIn(DB::raw('lower(type_medias.nom_media)'), ['vidéo', 'video']);
            });
        }

        return $query->whereIn('format', ['mp4', 'mov', 'avi', 'mkv', 'webm', 'm4v', 'video', 'youtube']);
    }

    public function scopeAudios($query)
    {
        if (! Schema::hasColumn('medias', 'format')) {
            return $query->whereExists(function ($subquery) {
                $subquery->selectRaw('1')->from('type_medias')
                    ->whereColumn('type_medias.id_type_media', 'medias.id_type_media')
                    ->whereIn(DB::raw('lower(type_medias.nom_media)'), ['audio', 'son']);
            });
        }

        return $query->whereIn('format', ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'flac', 'audio']);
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
