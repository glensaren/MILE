<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Thing extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'wrnt',
        'master',
    ];

    protected $casts = [
        'wrnt' => 'date',
    ];

    public function owner(): BelongsTo
    {
        return $this->belongsTo(User::class, 'master');
    }

    public function places(): BelongsToMany
    {
        return $this->belongsToMany(Place::class, 'uses')
                    ->withPivot('user_id', 'amount')
                    ->withTimestamps();
    }

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'uses')
                    ->withPivot('place_id', 'amount')
                    ->withTimestamps();
    }

    public function uses()
    {
        return $this->hasMany(Uses::class);
    }
}