<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KategoriBuku extends Model
{
    // Jika nama tabel di database kamu adalah 'kategori_bukus'
    protected $table = 'kategori_bukus';

    protected $fillable = ['nama_kategori'];

    public function books(): HasMany
    {
        return $this->hasMany(Book::class, 'kategori_id');
    }
}
