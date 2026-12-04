<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Status;
use App\Models\User;

class ReligionsCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data'=>$this->collection->transform(function(){
                return [
                    'id'=>$this->id,
                    'name'=>$this->name,            
                    'status_id'=>$this->status_id,
                    'user_id'=>$this->user_id,
                    'created_at'=>$this->created_at->format("d m Y"),
                    'updated_at'=>$this->updated_at->format("d m Y"),
                    'status'=>Status::where('id',$this->status_id)->select('id',"name")->first(),
                    'user'=>User::where('id',$this->user_id)->select('id',"name")->first()
                ];
            })
        ];
    }
}
