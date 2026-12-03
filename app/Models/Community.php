<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Community extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'banner_image',
        'leader_name',
        'contact_email',
        'contact_phone',
    ];

    public function posts()
    {
        return $this->hasMany(CommunityPost::class, 'community_id');
    }
}
