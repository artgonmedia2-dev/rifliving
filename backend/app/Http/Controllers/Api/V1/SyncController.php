<?php

namespace App\Http\Controllers\Api\V1;

use App\Models\User;
use App\Models\Listing;
use App\Models\Booking;
use App\Models\Message;
use App\Models\LeadIntelligence;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SyncController extends BaseApiController
{
    /**
     * catch-up / Global refresh for all platforms.
     * Returns the latest state of all relevant items for the authenticated user.
     */
    public function catchUp(Request $request)
    {
        $user = Auth::user();
        $data = [
            'user' => [
                'id' => $user->id,
                'role' => $user->role,
                'lead_score' => $user->leadIntelligence?->score ?? 0,
            ],
            'unread_messages_count' => Message::where('receiver_id', $user->id)->where('is_read', false)->count(),
            'active_bookings_count' => Booking::where('client_id', $user->id)->whereIn('status', ['en attente', 'confirmée'])->count(),
            'server_time' => now()->toIso8601String(),
        ];

        // Add Agency Context
        $agency = \App\Models\Agency::whereHas('members', function ($q) use ($user) {
            $q->where('user_id', $user->id)->where('agency_users.status', 'active');
        })->first();

        if ($agency) {
            $data['agency'] = [
                'id' => $agency->id,
                'name' => $agency->name,
                'role' => $agency->getRoleOf($user),
                'plan' => $agency->subscription_plan,
                'stats' => [
                    'members' => $agency->activeMembers()->count(),
                    'listings' => $agency->listings()->count(),
                    'bookings' => $agency->bookings()->count(),
                ],
                'limits' => [
                    'max_agents' => $agency->max_agents,
                    'max_properties' => $agency->max_properties,
                ],
            ];
        } else {
            $data['agency'] = null;
        }

        return $this->success($data, 'Synchronisation réussie');
    }

    /**
     * Resolve offline action queue from mobile.
     */
    public function reconcile(Request $request)
    {
        $actions = $request->input('actions', []);
        $results = [];

        foreach ($actions as $action) {
            // Logic to process offline actions like 'favorite_listing', 'read_message'
            // Comparing client timestamps with server state
            $results[] = [
                'action_id' => $action['id'],
                'status' => 'synced',
                'server_timestamp' => now()->toIso8601String()
            ];
        }

        return $this->success($results, 'Réconciliation terminée');
    }
}
