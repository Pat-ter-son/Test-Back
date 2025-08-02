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
			'lastName' => $this->resource->last_name,
			'firstName' => $this->resource->first_name,
			'email' => $this->resource->email,
			'createdAt' => $this->resource->created_at,
			'token' => $this->resource->token,
		];
	}
}
