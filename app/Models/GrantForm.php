<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class GrantForm extends Model
{
    use HasFactory;

    protected $table = 'grant_forms';

    protected $fillable = ['fio', 'gpa', 'phone', 'email', 'faculty', 'direction', 'course', 'absences', 'lang', 'group', 'user_id', 'reg_status', 'reg_reviewed_by', 'reg_rejection_reason', 'admin_status', 'admin_reviewed_by', 'admin_rejection_reason', 'final_status', 'final_rejection_reason', 'grant_score', 'language_certificate', 'activity_file', 'grant_type', 'min_score', 'max_score'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrarReviewer()
    {
        return $this->belongsTo(User::class, 'reg_reviewed_by');
    }

    public function adminReviewer()
    {
        return $this->belongsTo(User::class, 'admin_reviewed_by');
    }
}
