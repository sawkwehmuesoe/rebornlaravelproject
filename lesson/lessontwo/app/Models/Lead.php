<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Support\Facade\DB;

class Lead extends Model
{
    protected $table = 'leads';
    protected $pirmaryKey = 'id';
    protected $fillable = [
        'leadnumber',
        'firstname',
        'lastname',
        'gender_id',
        'age',
        'email',
        'country_id',
        'region_id',
        'city_id',
        'user_id',
        'converted',
        'student_id',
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

    public function user(){
        return $this->belongsTo(User::class);
    }   

    protected static function boot(){
        parent::boot();

        static::creating(function($lead){
            $lead->leadnumber = self::generateleadnumber();
        });
    }

    protected static function generateleadnumber(){
        
        $lastestlead = \DB::table('leads')->orderBy('id','desc')->first();
        $latestid = $lastestlead ? $lastestlead->id : 0;

        $newleadid = "LD".str_pad($latestid+1,8,'0',STR_PAD_LEFT);

        // +1 again and again if the new lead id is unique 
        while(\DB::table('leads')->where('leadnumber',$newleadid)->exists()){
            $latestid++;
            $newleadid = "LD".str_pad($latestid,8,'0',STR_PAD_LEFT);
        }

        return $newleadid;
    }

    function isconverted(){
        return $this->converted === 1;
    }

    public function converttostudent(){
        // student create 

        $student = Student::create([
             
            'firstname'=>$this->firstname,
            'lastname'=>$this->lastname,
            'slug'=>Str::slug($this->leadnumber),
            'gender_id'=>$this->gender_id,
            'age'=>$this->age,
            'email'=>$this->email,
            'country_id'=>$this->country_id,
            'region_id'=>$this->region_id,
            'city_id'=>$this->city_id,
            'user_id'=>$this->user_id,
            'converted'=>$this->converted,
            'student_id'=>$this->student_id,
            'user_id'=>$this->user_id


            // 'regnumber',
            // 'image',           
            // 'dob',           
            // 'township_id',
            // 'address',
            // 'religion_id',
            // 'nationalid',
            // 'remark',
            // 'status_id',
        ]);

        // student create empty phone  

        StudentPhone::create([
            'student_id' => $student->id,
            'phone'=>null
        ]);

        // lead update 
        $this->update([
            'converted'=>true,
            'student_id' => $student->id,
        ]);

        return true;

    }
}
