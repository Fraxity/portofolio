<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Certificate extends Model
{
    protected $fillable = [
        'title', 'type', 'issuer', 'issued_at', 'image', 'description',
    ];

    public function getImageUrlAttribute(): string
    {
        if ($this->image) {
            if (Storage::disk('public')->exists('assets/img/' . $this->image)) {
                return asset('storage/assets/img/' . $this->image);
            }
            if (file_exists(public_path('assets/img/' . $this->image))) {
                return asset('assets/img/' . $this->image);
            }
        }

        return 'https://via.placeholder.com/600x400/1e293b/ffffff?text=Certificate';
    }
}
