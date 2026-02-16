<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Resolve agency context
        $agencyData = null;
        $currentAgency = $this->currentAgency();
        if ($currentAgency) {
            $membership = \App\Models\AgencyUser::where('user_id', $this->id)
                ->where('agency_id', $currentAgency->id)
                ->where('status', 'active')
                ->first();

            $agencyData = [
                'id' => $currentAgency->id,
                'name' => $currentAgency->name,
                'logo' => $currentAgency->logo ? asset('storage/' . $currentAgency->logo) : null,
                'agency_role' => $membership?->agency_role,
                'permissions' => $membership?->permissions() ?? [],
                'subscription_plan' => $currentAgency->subscription_plan,
            ];
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'is_verified' => (bool) $this->is_verified,
            'avatar_path' => $this->avatar_path ? asset('storage/' . $this->avatar_path) : null,
            'cover_path' => $this->cover_path ? asset('storage/' . $this->cover_path) : null,
            'cin_number' => $this->when(
                $request->user() && $request->user()->id === $this->id,
                $this->cin_number
            ),
            'agency' => $agencyData,
            'phone_verified_at' => $this->phone_verified_at?->toIso8601String(),
            'created_at' => $this->created_at?->toIso8601String(),
        ];
    }
}
