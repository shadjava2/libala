<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GiftRegistry extends Model
{
    use HasFactory;

    protected $fillable = ['invitation_id', 'title', 'description', 'link'];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}
