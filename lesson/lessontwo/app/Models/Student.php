<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $table = 'students';
    protected $pirmaryKey = 'id';
    protected $fillable = [
        'regnumber',
        'image',
        'firstname',
        'lastname',
        'slug',
        'dob',
        'gender_id',
        'age',
        'email',
        'country_id',
        'region_id',
        'city_id',
        'township_id',
        'address',
        'religion_id',
        'nationalid',
        'remark',
        'status_id',
        'user_id',
    ];

    public function gender(){
        return $this->belongsTo(Gender::class);
    }

    public function country(){
        return $this->belongsTo(Country::class);
    }

    public function region(){
        return $this->belongsTo(Region::class);
    }

    public function city(){
        return $this->belongsTo(City::class);
    }

    public function township(){
        return $this->belongsTo(Township::class);
    }

    public function religion(){
        return $this->belongsTo(Religion::class);
    }

    public function status(){
        return $this->belongsTo(Status::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }
    
    public function studentphones(){
        return $this->hasMany(StudentPhone::class);
    }

    protected static function boot(){
        parent::boot();

        static::creating(function($student){
            $student->regnumber = self::generateregnumber();
        });
    }

    protected static function generateregnumber(){
        
        $lasteststudent = \DB::table('students')->orderBy('id','desc')->first();
        $latestid = $lasteststudent ? $lasteststudent->id : 0;

        $newstudentid = "WDF".str_pad($latestid+1,8,'0',STR_PAD_LEFT);

        // +1 again and again if the new lead id is unique 
        while(\DB::table('students')->where('regnumber',$newstudentid)->exists()){
            $latestid++;
            $newstudentid = "LD".str_pad($latestid,8,'0',STR_PAD_LEFT);
        }

        return $newstudentid;
    }

    public function calculateProfileScore(){

        $fields = [
            'firstname',
            'lastname',            
            'dob',
            'gender_id',
            'age',
            'email',
            'country_id',
            'region_id',
            'city_id',
            'township_id',
            'address',
            'religion_id',
            'nationalid',
            'profile_score'
        ];

        $score = 0;



        foreach($fields as $field){
            if(!empty($this->$field)){
                $score += 10;
            }
        }

        // profile picture uploaded 
        if($this->hasprofilepicture()){
            $score += 10; // 10 score
        }


        $phonescores = $this->studentphones()->count();

        if($phonescores > 0){
            $phonescores = $phonescores * 10; // 30 score
        }

        $score = $this->convertScoreToPercentage(170,$score+$phonescores);

        // save  

        $this->profile_score = $score;
        $this->save();

        return true;

    }

    public function hasprofilepicture(){
        return !empty($this->image); 
    }


    public function convertScoreToPercentage($maxscore,$score){
        $percentage = ($score/$maxscore) * 100;
        return $percentage;
    }

    public function isProfileLocked(){
        return $this->profile_score === 100;
    }

    
}
