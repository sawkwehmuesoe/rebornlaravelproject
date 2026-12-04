<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use App\Models\Type;
use App\Models\Tag;
use App\Models\User;

class PostsResource extends JsonResource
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
            'fee'=>$this->fee,
            'startdate'=>$this->startdate,
            'enddate'=>$this->enddate,
            'starttime'=>$this->starttime,
            'endtime'=>$this->endtime,
            'type_id'=>$this->type_id,
            'tag_id'=>$this->tag_id,
            'attshow'=>$this->attshow,
            'status_id'=>$this->status_id,
            'user_id'=>$this->user_id,
            'created_at'=>$this->created_at->format("d m Y"),
            'updated_at'=>$this->updated_at->format("d m Y"),
            'type'=>Type::where('id',$this->type_id)->select('id',"name")->first(),
            'tag'=>Tag::where('id',$this->tag_id)->select('id',"name")->first(),
            'user'=>User::where('id',$this->user_id)->select('id',"name")->first()
        ];
    }
}
