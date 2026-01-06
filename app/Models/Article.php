<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;

class Article extends Model
{
    protected $guarded = [];

    protected $casts = [
        'en_ligne' => 'boolean',
        'nb_vues' => 'integer',
    ];

    public function editeur()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function avis()
    {
        return $this->hasMany(Avis::class);
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'likes')->withPivot('nature');
    }

    public function accessibilite()
    {
        return $this->belongsTo(Accessibilite::class);
    }

    public function conclusion()
    {
        return $this->belongsTo(Conclusion::class);
    }

    public function rythme()
    {
        return $this->belongsTo(Rythme::class);
    }

    public function scopeVisiblePour(Builder $query, ?User $user)
    {
        if ($user) {
            return $query->where('en_ligne', true)
                ->orWhere('user_id', $user->id);
        }

        return $query->where('en_ligne', true);
    }
}