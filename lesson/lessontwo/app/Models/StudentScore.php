<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StudentScore extends Model
{
    protected $table = 'student_scores';
    protected $pirmaryKey = 'id';
    protected $fillable = [
        'student_id',
        'subject',
        'score'
    ];

    public function user(){
        return $this->belongsTo(User::class);
    }
}
