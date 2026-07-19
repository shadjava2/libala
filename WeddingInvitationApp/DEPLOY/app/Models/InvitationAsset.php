<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvitationAsset extends Model
{
    use HasFactory;

    protected $fillable = ['invitation_id', 'type', 'path', 'caption', 'sort_order'];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}
