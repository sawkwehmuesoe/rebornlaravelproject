<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use App\Models\Post;
use App\Models\Status;
use App\Models\User;

class AnnouncementsCollection extends ResourceCollection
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
                    'post_id'=>$data->post_id,
                    'status_id'=>$data->status_id,
                    'user_id'=>$data->user_id,
                    'created_at'=>$this->created_at->format("d m Y"),
                    'updated_at'=>$this->updated_at->format("d m Y"),
                    'post'=>Post::where('id',$data->post_id)->select('id',"title")->first(),
                    'status'=>Status::where('id',$data->status_id)->select('id',"name")->first(),
                    'user'=>User::where('id',$data->user_id)->select('id',"name")->first()
                ];
            })
        ];
    }
}


            