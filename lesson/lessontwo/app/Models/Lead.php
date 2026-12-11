<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
        'coverted',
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
            $lead->leadnumber = self::generateleadid();
        });
    }

    protected static function generateleadid(){
        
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
}
