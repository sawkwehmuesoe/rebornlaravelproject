<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\User;

class StatusesCollection extends ResourceCollection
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
                    'user_id'=>$data->user_id,
                    'created_at'=>$data->created_at->format("d m Y"),
                    'updated_at'=>$data->updated_at->format("d m Y"),            
                    'user'=>User::where('id',$data->user_id)->select('id',"name")->first()
                ];
            })
        ];
    }
}
