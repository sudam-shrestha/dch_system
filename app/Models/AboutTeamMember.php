<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutTeamMember extends Model
{
    //
    protected $table = 'about_team_members';

    public function aboutPage()
    {
        return $this->belongsTo(AboutPage::class);
    }
}
