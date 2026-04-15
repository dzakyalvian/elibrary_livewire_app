<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use App\Models\KategoriBuku;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'isbn',
        'stok',
        'kategori_id', // Disesuaikan menjadi ID untuk relasi
        'deskripsi',
    ];

    /**
     * Otomatis menyertakan average_rating saat model dikonversi ke Array/JSON
     */
    protected $appends = ['average_rating'];

    /**
    
     * Relasi: Satu buku bisa dipinjam berkali-kali
     */
    public function loans(): HasMany
    {
        return $this->hasMany(Loan::class);
    }

    /**
     * Relasi ke User yang memfavoritkan buku ini (Wishlist)
     */
    public function favoredBy(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'wishlists');
    }

    /**
     * Relasi ke Review/Ulasan
     */
    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    /**
     * Accessor: Menghitung rata-rata rating secara otomatis
     */
    public function getAverageRatingAttribute()
    {
        $avg = $this->reviews()->avg('rating');
        return $avg ? round($avg, 1) : 0;
    }

    /**
     * Helper: Cek stok tersedia
     */
    public function isAvailable(): bool
    {
        return $this->stok > 0;
    }

    /**
     * Helper: Cek apakah buku sudah ada di wishlist user tertentu
     */
    public function isWishlistedBy($user): bool
    {
        if (!$user) return false;

        return $this->favoredBy()
            ->where('user_id', $user->id)
            ->exists();
    }
}
