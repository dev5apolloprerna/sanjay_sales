<?php

namespace App\Models;

use App\Models\Concerns\HasImageUrl;
use Illuminate\Database\Eloquent\Model;

class Catalogue extends Model
{
    use HasImageUrl;

    // "image" column is no longer used (catalogues have no cover image)
    protected $fillable = ['title', 'file', 'sort_order', 'status'];

    protected $casts = ['status' => 'boolean', 'sort_order' => 'integer'];

    protected $appends = ['file_url'];

    public function getFileUrlAttribute(): ?string
    {
        return $this->fileUrl($this->file);
    }

    /** Lowercase extension, e.g. "pdf". */
    public function getFileTypeAttribute(): ?string
    {
        return $this->file ? strtolower(pathinfo($this->file, PATHINFO_EXTENSION)) : null;
    }
}
