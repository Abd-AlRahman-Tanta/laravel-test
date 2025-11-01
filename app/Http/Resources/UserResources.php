<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            "name" => $this["name"],
            "email" => $this["email"],
            "Date" => $this["created_at"]->format("Y-m-d"),
            "tasks" => TasksResources::collection($this->whenLoaded("tasks"))
        ];
    }
}
