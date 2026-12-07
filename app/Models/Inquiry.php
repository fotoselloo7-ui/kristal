<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Inquiry extends Model
{
    protected $fillable = ['name', 'company', 'email', 'phone', 'subject', 'message', 'status', 'kind'];

    public const STATUSES = ['new' => 'Yeni', 'in_progress' => 'İşlemde', 'closed' => 'Kapandı'];
}
