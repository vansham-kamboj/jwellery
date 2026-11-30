<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

/** A video for the home page. The file is kept in the uploads folder, like the photos; only its path is saved here. */
class HomeVideo extends Model
{
    protected $fillable = ['path', 'title', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public static function visibleList(): Collection
    {
        return static::where('is_active', true)->orderBy('sort_order')->orderBy('id')->get();
    }

    public function url(): string
    {
        return asset('uploads/'.$this->path);
    }

    /** What the storefront receives. The title is escaped here, so the page can insert it as HTML safely. */
    public function toPublic(): array
    {
        return ['id' => $this->id, 'url' => $this->url(), 'title' => e((string) $this->title)];
    }
}
