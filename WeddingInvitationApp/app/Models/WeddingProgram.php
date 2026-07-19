<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeddingProgram extends Model
{
    use HasFactory;

    protected $fillable = ['invitation_id', 'title', 'starts_at', 'location', 'description', 'sort_order'];

    protected function casts(): array
    {
        return ['starts_at' => 'datetime'];
    }

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}
