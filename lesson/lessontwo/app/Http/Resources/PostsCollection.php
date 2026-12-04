<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Type;
use App\Models\Tag;
use App\Models\User;

class PostsCollection extends ResourceCollection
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
                    'image'=>$data->image,
                    'title'=>$data->title,            
                    'content'=>$data->content,
                    'fee'=>$data->fee,
                    'startdate'=>$data->startdate,
                    'enddate'=>$data->enddate,
                    'starttime'=>$data->starttime,
                    'endtime'=>$data->endtime,
                    'type_id'=>$data->type_id,
                    'tag_id'=>$data->tag_id,
                    'attshow'=>$data->attshow,
                    'status_id'=>$data->status_id,
                    'user_id'=>$data->user_id,
                    'created_at'=>$data->created_at->format("d m Y"),
                    'updated_at'=>$data->updated_at->format("d m Y"),
                    'type'=>Type::where('id',$data->type_id)->select('id',"name")->first(),
                    'tag'=>Tag::where('id',$data->tag_id)->select('id',"name")->first(),
                    'user'=>User::where('id',$data->user_id)->select('id',"name")->first()
                ];
            })
        ];
    }
}
