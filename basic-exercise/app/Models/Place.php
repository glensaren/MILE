<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Place extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'repair',
        'work',
    ];

    protected $casts = [
        'repair' => 'boolean',
        'work' => 'boolean',
    ];

    public function things(): BelongsToMany
    {
        return $this->belongsToMany(Thing::class, 'uses')
                    ->withPivot('user_id', 'amount')
                    ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'uses')
                    ->withPivot('thing_id', 'amount')
                    ->withTimestamps();
    }

    public function uses()
    {
        return $this->hasMany(Uses::class);
    }
}