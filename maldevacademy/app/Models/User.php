<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Support\Facades\Http;


class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'terms_accepted',
        'session_id',
        'ip_address',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function starredSnippets()
    {
        return $this->belongsToMany('App\Models\Snippet', 'snippet_users')->withTimestamps();
    }

     /**
     * Determine if the user has starred a specific snippet.
     *
     * @param  int  $snippetId
     * @return bool
     */
    public function hasStarredSnippet($snippetId)
    {
        return $this->starredSnippets()->where('snippet_id', $snippetId)->exists();
    }

    public function hasActiveSubscription() {
        $today = now()->toDateTimeString();
    
        // Assuming Subscription model is related to User through user_id
        $subscription = \App\Models\Subscription::where('user_id', $this->id)
                        ->where('subscription_expiry_date', '>', $today)
                        ->orderBy('created_at', 'desc')
                        ->first();
    
        return $subscription ? true : false;
    }

    public function logoutFromSSO()
    {
        $access_token = session()->get("access_token");
        $response = Http::withHeaders([
            "Accept" => "application/json",
            "Authorization" => "Bearer " . $access_token
        ])->get(config("auth.sso_host") .  "/api/logmeout");
        //dd($response->json());
    }
}
