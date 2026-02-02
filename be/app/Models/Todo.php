<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Todo extends Model
{
    protected $fillable = [
        "file_path",
        "message",
        "status",
        "user_id"
    ];

    public function user(){
        return $this->belongsTo(User::class, "user_id", "id");
    }
}
