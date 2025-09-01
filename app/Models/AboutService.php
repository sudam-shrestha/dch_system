<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AboutService extends Model
{
    //
    protected $table = 'about_services';

    public function aboutPage()
    {
        return $this->belongsTo(AboutPage::class);
    }
}
