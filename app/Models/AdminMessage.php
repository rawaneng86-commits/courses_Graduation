<?php

namespace App\Models;

use App\Models\User;
use App\Models\Contact;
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



    public function contact()
{
    return $this->belongsTo(Contact::class, 'contact_id');
}


    public function user() {
    return $this->belongsTo(User::class, 'user_id');
}

public function admin() {
    return $this->belongsTo(User::class, 'admin_id');
}

}
