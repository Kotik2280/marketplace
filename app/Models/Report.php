<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = ["title", "description", "type", "status", "from_id", "to_id", "moder_id"];
    
    public function moder() {
        return $this->belongsTo(Moder::class, "moder_id");
    }

    public function fromUser() {
        return $this->belongsTo(User::class, "from_id");
    }

    public function toUser() {
        return $this->belongsTo(User::class, "to_id");
    }
}
