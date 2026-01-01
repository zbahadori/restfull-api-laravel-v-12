<?php

namespace App\Http\Resources\Admin\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @OA\Schema(
 *   schema="UserItemSchema",
 *     @OA\Property(
*      property="id",
*      type="integer",
*      nullable=false,
*      example=1, 
*      ),
*      @OA\Property(
*      property="full_name",
*      type="string",
*      nullable=false,
*      example="zahra", 
*      )
 * )
 */
class UsersListApiResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this->id,
            'full_name' => $this->full_name,
        ]; 
    }
}
