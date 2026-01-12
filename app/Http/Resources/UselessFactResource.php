<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class UselessFactResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id'         => $this->id,
            'text'       => $this->text,
            'source'     => $this->source,
            'source_url' => $this->source_url,
            'language'   => $this->language,
            'permalink'  => $this->permalink,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}