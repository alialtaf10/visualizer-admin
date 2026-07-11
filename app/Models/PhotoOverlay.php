<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PhotoOverlay extends Model
{
    protected $fillable = ['draft_id', 'original_photo', 'perspective_data', 'rendered_output'];
    protected $casts = ['perspective_data' => 'array'];
    public function draft() { return $this->belongsTo(Draft::class); }
}
