<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StageNote extends Model
{
    protected $fillable = ['stage_id', 'user_id', 'content'];

    public function stage()
    {
        return $this->belongsTo(Stage::class);
    }

    public function author()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
