<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrantForm extends Model
{
    use HasFactory;
     
    protected $table = 'grant_forms';

    protected $fillable = ['fio', 'gpa', 'phone', 'email', 'faculty', 'direction', 'course', 'absences', 'lang', 'group', 'user_id', 'reg_status', 'admin_status', 'dean_status', 'grant_score', 'language_certificate', 'activity_file','grant_type','min_score','max_score'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
