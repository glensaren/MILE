<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function things(): HasMany
    {
        return $this->hasMany(Thing::class, 'master');
    }

    public function uses(): HasMany
    {
        return $this->hasMany(Uses::class);
    }

    public function assignedThings()
    {
        return $this->belongsToMany(Thing::class, 'uses')
                    ->withPivot('place_id', 'amount')
                    ->withTimestamps();
    }
}