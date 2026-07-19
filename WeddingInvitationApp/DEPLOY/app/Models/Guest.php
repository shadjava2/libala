<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'full_name',
        'phone',
        'email',
        'attendance',
        'people_count',
        'drink_id',
        'drink_custom',
        'gift_type',
        'gift_description',
        'gift_song',
        'message',
    ];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }

    public function drink()
    {
        return $this->belongsTo(Drink::class);
    }

    public function drinkLabel(): string
    {
        if (! $this->drink) {
            return $this->drink_custom ? (string) $this->drink_custom : '—';
        }
        if ($this->drink->is_other && $this->drink_custom) {
            return 'Autre : '.$this->drink_custom;
        }
        if ($this->drink->is_other) {
            return 'Autre (non précisé)';
        }

        return $this->drink->name;
    }
}
