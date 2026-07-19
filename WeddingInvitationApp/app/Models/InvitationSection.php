<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InvitationSection extends Model
{
    use HasFactory;

    protected $fillable = ['invitation_id', 'title', 'body', 'image_path', 'sort_order'];

    public function invitation()
    {
        return $this->belongsTo(Invitation::class);
    }
}
