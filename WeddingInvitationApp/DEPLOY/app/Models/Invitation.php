<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invitation extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'slug',
        'groom_name',
        'bride_name',
        'wedding_date',
        'venue_name',
        'venue_address',
        'intro_text',
        'dress_code',
        'main_image_path',
        'page_1_path',
        'page_2_path',
        'page_3_path',
        'template',
        'is_published',
    ];

    protected function casts(): array
    {
        return [
            'wedding_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /** Fichiers par défaut dans <code>public/</code> (3 visuels de démonstration) */
    public static function defaultPublicPageFile(int $index): string
    {
        return 'Invitation Page '.str_pad((string) $index, 2, '0', STR_PAD_LEFT).'.jpg.jpeg';
    }

    public static function allDefaultPublicPagesPresent(): bool
    {
        foreach ([1, 2, 3] as $i) {
            if (! is_file(public_path(static::defaultPublicPageFile($i)))) {
                return false;
            }
        }

        return true;
    }

    public function hasAllPagesInDatabase(): bool
    {
        return $this->page_1_path && $this->page_2_path && $this->page_3_path;
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function sections()
    {
        return $this->hasMany(InvitationSection::class)->orderBy('sort_order');
    }

    public function programs()
    {
        return $this->hasMany(WeddingProgram::class)->orderBy('sort_order')->orderBy('starts_at');
    }

    public function guests()
    {
        return $this->hasMany(Guest::class)->latest();
    }

    public function giftRegistries()
    {
        return $this->hasMany(GiftRegistry::class);
    }

    public function assets()
    {
        return $this->hasMany(InvitationAsset::class)->orderBy('sort_order');
    }
}
