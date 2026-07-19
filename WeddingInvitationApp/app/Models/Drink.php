<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Drink extends Model
{
    use HasFactory;

    public const ALCOHOL = 'alcohol';

    public const NO_ALCOHOL = 'no_alcohol';

    protected $fillable = [
        'category',
        'name',
        'is_other',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_other' => 'boolean',
        ];
    }

    public function guests()
    {
        return $this->hasMany(Guest::class);
    }

    public function labelInLocale(): string
    {
        return $this->name;
    }
}
