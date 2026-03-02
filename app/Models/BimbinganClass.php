<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BimbinganClass extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama_kelas',
        'guru_id',
        'jenis',
        'student_id',
        'group_id',
        'status',
    ];

    public function guru()
    {
        return $this->belongsTo(User::class, 'guru_id');
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function group()
    {
        return $this->belongsTo(Group::class, 'group_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'bimbingan_class_id');
    }

    public function reports()
    {
        return $this->hasMany(Report::class, 'bimbingan_class_id');
    }
}
