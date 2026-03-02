<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Report extends Model
{
    protected $fillable = [
        'user_id',
        'bimbingan_class_id',
        'pertemuan_ke',
        'jenis_bimbingan',
        'bimbingan_name',
        'target_pembelajaran',
        'pencapaian',
        'keterangan',
        'latitude',
        'longitude',
        'location_name',
        'patokan_lokasi',
        'waktu_capture',
        'photo_base64'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function bimbinganClass()
    {
        return $this->belongsTo(BimbinganClass::class);
    }
}
