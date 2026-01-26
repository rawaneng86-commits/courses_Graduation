<?php

namespace App\Models;

use App\Models\AdminMessage;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Contact extends Model
{
    use HasFactory;

    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'whatsapp',
        'subject',
        'message',
    ];


    public function adminMessage()
{
    return $this->hasOne(AdminMessage::class, 'contact_id');
}

}
