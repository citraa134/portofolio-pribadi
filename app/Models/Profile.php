<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'username',
        'photo_profile',
        'short_bio',
        'professional_vision',
        'mission',
        'location',
        'date_of_birth',
    ];
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function skills()
    {
        return $this->hasMany(Skill::class);
    }
    
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
    
    public function experiences()
    {
        return $this->hasMany(Experience::class);
    }
    
    public function contacts()
    {
        return $this->hasMany(Contact::class);
    }
    
}
