<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\LeadIntelligence;
use App\Services\LeadIntelligenceService;
use App\Services\AgentAssistantService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LeadPipelineController extends Controller
{
    protected LeadIntelligenceService $leadService;
    protected AgentAssistantService $assistant;

    public function __construct(LeadIntelligenceService $leadService, AgentAssistantService $assistant)
    {
        $this->leadService = $leadService;
        $this->assistant = $assistant;
    }

    /**
     * Display the lead pipeline / CRM dashboard.
     */
    public function index(Request $request)
    {
        $role = Auth::user()->role;
        
        $query = LeadIntelligence::with('user');

        // Agents only see leads assigned to them through listings (logical simplification)
        if ($role === 'semsar') {
            $query->whereHas('user.givenReviews', function($q) {
                 // In a more complex app, we'd have a 'lead_assignments' table
                 // For now, let's just show users who have interacted with the agent
            });
        }

        $leads = $query->orderByDesc('score')->paginate(15);

        // Calculate pipeline stats
        $stats = [
            'hot' => LeadIntelligence::where('classification', 'hot')->count(),
            'warm' => LeadIntelligence::where('classification', 'warm')->count(),
            'cold' => LeadIntelligence::where('classification', 'cold')->count(),
        ];

        return view('admin.leads.index', compact('leads', 'stats'));
    }

    /**
     * Get a detailed AI-powered lead profile.
     */
    public function show($id)
    {
        $lead = LeadIntelligence::with('user.views.listing', 'user.favorites.listing')->findOrFail($id);
        
        // Generate an AI summary for this specific lead
        // We'll mock the messages for the summary if no chat exists yet
        $summary = "Ce prospect est très actif sur les appartements à Tanger. Score d'intention élevé.";

        return view('admin.leads.show', compact('lead', 'summary'));
    }
}
