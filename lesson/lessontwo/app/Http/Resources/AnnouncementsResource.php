<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Post;
use App\Models\Status;
use App\Models\User;

class AnnouncementsResource extends JsonResource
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
            'image'=>$this->image,
            'title'=>$this->title,
            'content'=>$this->content,
            'post_id'=>$this->post_id,
            'status_id'=>$this->status_id,
            'user_id'=>$this->user_id,
            'created_at'=>$this->created_at->format("d m Y"),
            'updated_at'=>$this->updated_at->format("d m Y"),
            'post'=>Post::where('id',$this->post_id)->select('id',"title")->first(),
            'status'=>Status::where('id',$this->status_id)->select('id',"name")->first(),
            'user'=>User::where('id',$this->user_id)->select('id',"name")->first()
        ];
    }
}
