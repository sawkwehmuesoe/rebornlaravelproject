<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Gender;
use App\Models\Country;
use App\Models\Region;
use App\Models\City;
use App\Models\Township;
use App\Models\Religion;
use App\Models\Status;
use App\Models\User;

class StudentsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'=>$this->id,
            'regnumber'=>$this->regnumber,
            'image'=>$this->image,
            'firstname'=>$this->firstname,
            'lastname'=>$this->lastname,            
            'dob'=>$this->dob,
            'gender_id'=>$this->gender_id,
            'age'=>$this->age,
            'email'=>$this->email,
            'country_id'=>$this->country_id,
            'region_id'=>$this->region_id,
            'city_id'=>$this->city_id,
            'township_id'=>$this->township_id,
            'address'=>$this->address,
            'religion_id'=>$this->religion_id,
            'nationalid'=>$this->nationalid,
            'remark'=>$this->remark,
            'status_id'=>$this->status_id,
            'user_id'=>$this->user_id,
            'created_at'=>$this->created_at->format("d m Y"),
            'updated_at'=>$this->updated_at->format("d m Y"),
            'gender'=>Gender::where('id',$this->gender_id)->select('id',"name")->first(),
            'country'=>Country::where('id',$this->country_id)->select('id',"name")->first(),
            'region'=>Region::where('id',$this->region_id)->select('id',"name")->first(),
            'city'=>City::where('id',$this->city_id)->select('id',"name")->first(),
            'township'=>Township::where('id',$this->township_id)->select('id',"name")->first(),
            'religion'=>Religion::where('id',$this->religion_id)->select('id',"name")->first(),
            'status'=>Status::where('id',$this->status_id)->select('id',"name")->first(),
            'user'=>User::where('id',$this->user_id)->select('id',"name")->first()
        ];
    }
}
