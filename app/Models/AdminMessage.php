<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;

class AdminMessage extends Model
{
    //

    protected $fillable = [
        'admin_id',
        'user_id',
        'message',
        'is_read',
    ];


    public function user() {
    return $this->belongsTo(User::class, 'user_id');
}

public function admin() {
    return $this->belongsTo(User::class, 'admin_id');
}

}
