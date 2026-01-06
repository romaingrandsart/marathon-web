<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public function mesArticles() {
        return $this->hasMany(Article::class, "user_id");
    }

    public function avis() {
        return $this->hasMany(Avis::class, "user_id");
    }

    public function likes() {
        return $this->belongsToMany(Article::class, 'likes');
    }

    public function suivis() {
        return $this->belongsToMany(User::class, 'suivis', 'suiveur_id', 'suivi_id')->orderBy('suivi_id');
    }

    public function suiveurs() {
        return $this->belongsToMany(User::class, 'suivis', 'suivi_id', 'suiveur_id');
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function recommendedUsers()
    {
        $myLikedArticles = $this->likes()->pluck('article_id')->toArray();

        if (empty($myLikedArticles)) {
            return collect();
        }

        $favoriteRythme = DB::table('articles')
            ->whereIn('id', $myLikedArticles)
            ->select('rythme_id')
            ->groupBy('rythme_id')
            ->orderByRaw('count(*) desc')
            ->limit(1)
            ->first();

        if (!$favoriteRythme) {
            return collect();
        }

        $recommendations = User::where('id', '!=', $this->id)
            ->get()
            ->map(function ($user) use ($favoriteRythme) {
                $userLikedArticles = $user->likes()->pluck('article_id')->toArray();

                $commonRythmeCount = DB::table('articles')
                    ->whereIn('id', $userLikedArticles)
                    ->where('rythme_id', $favoriteRythme->rythme_id)
                    ->count();

                $user->common_count = $commonRythmeCount;
                return $user;
            })
            ->filter(function ($user) {
                return $user->common_count > 0;
            })
            ->sortByDesc('common_count')
            ->take(5);

        return $recommendations;
    }
}
