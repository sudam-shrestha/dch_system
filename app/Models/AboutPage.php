<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutPage extends Model
{
    //
    protected $table = 'about_pages';

    protected $casts=   [
        'CEO_quotes' => 'array',
    ];


    public function services()
    {
        return $this->hasMany(AboutService::class);
    }
    public function teamMembers()
    {
        return $this->hasMany(AboutTeamMember::class);
    }
}
