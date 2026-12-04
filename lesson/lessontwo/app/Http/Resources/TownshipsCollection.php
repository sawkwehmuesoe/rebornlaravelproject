<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Country;
use App\Models\Region;
use App\Models\City;
use App\Models\Status;
use App\Models\User;

class TownshipsCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data'=>$this->collection->transform(function($data){
                return[
                    'id'=>$data->id,
                    'name'=>$data->name,            
                    'country_id'=>$data->country_id,
                    'region_id'=>$data->region_id,
                    'city_id'=>$data->city_id,
                    'status_id'=>$data->status_id,
                    'user_id'=>$data->user_id,
                    'created_at'=>$data->created_at->format("d m Y"),
                    'updated_at'=>$data->updated_at->format("d m Y"),
                    'country'=>Country::where('id',$data->country_id)->select('id',"name")->first(),
                    'region'=>Region::where('id',$data->region_id)->select('id',"name")->first(),
                    'city'=>City::where('id',$data->city_id)->select('id',"name")->first(),
                    'status'=>Status::where('id',$data->status_id)->select('id',"name")->first(),
                    'user'=>User::where('id',$data->user_id)->select('id',"name")->first()
                ];
            })
        ];
    }
}
