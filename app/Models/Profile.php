<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $table = "profiles";
    protected $fillable = ["phone", "address", "birth_of_date", "bio", "user_id"];
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
