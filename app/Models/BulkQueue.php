<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BulkQueue extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'device_id', 'phone', 'message', 'attachment', 'status', 'error_message'];

    public function device()
    {
        return $this->belongsTo('App\Models\Device');
    }

    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }
}
