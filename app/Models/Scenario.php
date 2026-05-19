<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Scenario extends Model
{
    use HasFactory;

    protected $guarded = [];

    public function legalDocument()
    {
        return $this->belongsTo(LegalDocument::class);
    }
}
