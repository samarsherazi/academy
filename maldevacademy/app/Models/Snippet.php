<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Snippet extends Model
{
    use HasFactory;

    protected $fillable = [
        'id', 'title', 'description', 'usage', 'modules', 
        'external_files', 'improvement_metric', 'code', 
        'languages', 'tags'
    ];

    protected $casts = [
        'modules' => 'array',
        'external_files' => 'array',
        'languages' => 'array',
        'tags' => 'array',
    ];

    public function usersWhoStarred()
    {
        return $this->belongsToMany('App\Models\User', 'snippet_users')->withTimestamps();
    }

    public function getFormattedStarsCountAttribute()
    {
        $count = $this->stars_count;

        if ($count < 1000) {
            return (string) $count;
        }

        $divisor = 1000;
        $precision = 1;

        if ($count < 10000) {
            // Format numbers less than 10,000 to one decimal place
            $precision = 1;
        } else {
            // Format numbers 10,000 and above without decimal places
            $precision = 0;
        }

        return number_format($count / $divisor, $precision, '.', '') . 'k';
    }


}
