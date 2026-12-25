<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $table = 'attendances';
    protected $pirmaryKey = 'id';
    protected $fillable = [
        'classdate',
        'post_id',
        'attcode',
        'user_id'
    ];

    public function post(){
        return $this->belongsTo(Post::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function checkattcode($classdate,$postid,$attcode){
    
        $checkresult = \DB::table("attcodegenerators")->whereDate('classdate',$classdate)->where('post_id',$postid)->where('attcode',$attcode)->where('status_id',3)->exists();
        return $checkresult; // boolean
   
    }

    public function student($userid){

        $idtoemail =User::where('id',$userid)->get()->pluck('email');
        $students = Student::where('email',$idtoemail)->get()->pluck('regnumber');
        
        foreach($students as $student){
            return $student;
        }
    }


    public function studenturl(){
        return Student::where('user_id',$this->user_id)->get(["students.id"])->first();
    }
}
