<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteRedirect extends Model
{
    protected $fillable = ['source', 'destination'];
}
