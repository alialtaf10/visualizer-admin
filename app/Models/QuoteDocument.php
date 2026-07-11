<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuoteDocument extends Model
{
    protected $fillable = ['draft_id', 'type', 'file_path', 'status'];
    public function draft() { return $this->belongsTo(Draft::class); }
}
