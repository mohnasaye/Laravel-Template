<?php
//
//namespace App\Http\Resources\Api\User;
//
//use App\Http\Resources\CountryResource;
//use Illuminate\Http\Request;
//use Illuminate\Http\Resources\Json\JsonResource;
//
///**
// * A class defines a mini user resource
// */
//class UserMiniResource extends JsonResource
//{
//    /**
//     * Transform the resource into an array.
//     *
//     * @param Request $request
//     *
//     * @return array
//     */
//    public function toArray($request): array
//    {
//        return [
//            'name' => $this->name,
//            'email' => $this->email,
//            'mobile' => $this->mobile,
//            'country' => CountryResource::make($this->whenLoaded('country'))
//        ];
//    }
//}
