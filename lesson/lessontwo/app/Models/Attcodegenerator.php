<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Attcodegenerator extends Model
{
    protected $table = 'attcodegenerators';
    protected $pirmaryKey = 'id';
    protected $fillable = [
        'classdate',
        'post_id',
        'attcode',
        'status_id',
        'user_id'
    ];

    public function post(){
        return $this->belongsTo(Post::class);
    }

    public function status(){
        return $this->belongsTo(Status::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function generateattcode($length){
  
        $randomstring = '';
        $characters = "0123456789ABCDEFGHIJKLMNOPQRSTUVWXYZ"; // index 0 to 35
        $characterlength = strlen($characters);

        for($x=0; $x<$length; $x++){
            $randomstring .= $characters[rand(0,$characterlength-1)];
        }


        return $randomstring;
  
    }
}
