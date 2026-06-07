<?php

namespace App\Http\Resources\Admin\Users;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * A class defines users resource
 */
class UsersResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param Request $request
     *
     * @return array
     */
    public function toArray($request): array
    {
        return [
            'id' => $this->uuid,
            'name' => $this->name,
            'email' => $this->email,
            'mobile' => $this->mobile,
            'role' => $this->getRoleNames()[0],
            'mobile_verified_at' => $this->mobile_verified_at?->format('Y-m-d'),
            'email_verified_at' => $this->email_verified_at?->format('Y-m-d'),
            'created_at' => $this->created_at?->format('Y-m-d'),
        ];
    }
}
