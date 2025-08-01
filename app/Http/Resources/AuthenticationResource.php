<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AuthenticationResource extends JsonResource
{
	public function toArray(Request $request): array
	{
		return [
			'id' => $this->resource->id,
			'name' => $this->resource->name,
			'email' => $this->resource->email,
			'isActive' => $this->resource->is_active,
			'createdAt' => $this->resource->created_at,
			'token' => $this->resource->token,
		];
	}
}
