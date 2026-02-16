<?php

namespace App\Http\Controllers;

use App\Models\Subscription;
use App\Models\UpgradeRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth')->except(['pricing']);
    }

    /**
     * Page publique de tarifs
     */
    public function pricing()
    {
        $plans = config('plans');
        $currency = config('plans.currency', 'DH');

        return view('pricing', compact('plans', 'currency'));
    }

    /**
     * Mon plan actuel (dashboard utilisateur)
     */
    public function myPlan()
    {
        $user = auth()->user();

        // Sécurité : Seuls les propriétaires et semsars ont des plans
        if (!in_array($user->role, ['proprietaire', 'semsar'])) {
            return redirect()->route('welcome')->with('error', 'Votre compte n\'est pas éligible aux plans d\'abonnement.');
        }

        $subscription = $user->activeSubscription();
        $planConfig = config("plans.{$user->role}");
        $currency = config('plans.currency', 'DH');

        // Stats d'utilisation
        $usage = $this->getUsageStats($user);

        // Demande d'upgrade en cours
        $pendingRequest = UpgradeRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->latest()
            ->first();

        return view('subscription.my-plan', compact(
            'user', 'subscription', 'planConfig', 'currency', 'usage', 'pendingRequest'
        ));
    }

    /**
     * Formulaire de demande d'upgrade
     */
    public function showUpgradeForm()
    {
        $user = auth()->user();

        // Sécurité : Validation du rôle
        if (!in_array($user->role, ['proprietaire', 'semsar'])) {
            return redirect()->route('welcome')->with('error', 'Seuls les propriétaires et semsars peuvent s\'abonner.');
        }

        $currentPlan = $user->activeSubscription();
        $targetPlan = $user->role === 'proprietaire' ? 'premium' : 'pro';
        $planConfig = config("plans.{$user->role}.{$targetPlan}");
        $currency = config('plans.currency', 'DH');

        // Check if already premium/pro
        if ($currentPlan && $currentPlan->isPremium()) {
            return redirect()->route('subscription.my-plan')
                ->with('info', 'Vous avez déjà un abonnement actif.');
        }

        // Check if already has pending request
        $pendingRequest = UpgradeRequest::where('user_id', $user->id)
            ->where('status', 'pending')
            ->first();

        if ($pendingRequest) {
            return redirect()->route('subscription.my-plan')
                ->with('info', 'Vous avez déjà une demande en attente de traitement.');
        }

        return view('subscription.upgrade', compact(
            'user', 'currentPlan', 'targetPlan', 'planConfig', 'currency'
        ));
    }

    /**
     * Soumettre une demande d'upgrade
     */
    public function requestUpgrade(Request $request)
    {
        $user = auth()->user();

        // Sécurité : Validation du rôle
        if (!in_array($user->role, ['proprietaire', 'semsar'])) {
            return redirect()->route('welcome')->with('error', 'Action non autorisée.');
        }

        $validated = $request->validate([
            'payment_method' => 'required|in:cash,bank_transfer,check',
            'payment_proof'  => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120',
            'user_message'   => 'nullable|string|max:500',
        ]);

        $targetPlan = $user->role === 'proprietaire' ? 'premium' : 'pro';

        // Handle file upload
        $proofPath = null;
        if ($request->hasFile('payment_proof')) {
            $proofPath = $request->file('payment_proof')->store('upgrade-proofs', 'public');
        }

        $upgradeRequest = UpgradeRequest::create([
            'user_id'        => $user->id,
            'target_plan'    => $targetPlan,
            'user_role'      => $user->role,
            'status'         => 'pending',
            'payment_method' => $validated['payment_method'],
            'payment_proof'  => $proofPath,
            'user_message'   => $validated['user_message'] ?? null,
        ]);

        return redirect()->route('subscription.my-plan')
            ->with('success', 'Votre demande d\'upgrade a été envoyée ! Notre équipe la traitera dans les plus brefs délais.');
    }

    /**
     * Admin: List upgrade requests
     */
    public function adminRequests(Request $request)
    {
        $this->authorizeAdmin();

        $query = UpgradeRequest::with('user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        } else {
            $query->where('status', 'pending');
        }

        $requests = $query->latest()->paginate(20);

        $stats = [
            'pending'  => UpgradeRequest::where('status', 'pending')->count(),
            'approved' => UpgradeRequest::where('status', 'approved')->count(),
            'rejected' => UpgradeRequest::where('status', 'rejected')->count(),
        ];

        return view('admin.roles.upgrade-requests', compact('requests', 'stats'));
    }

    /**
     * Admin: Approve an upgrade request
     */
    public function approveRequest(Request $request, $id)
    {
        $this->authorizeAdmin();

        $upgradeRequest = UpgradeRequest::findOrFail($id);

        if (!$upgradeRequest->isPending()) {
            return redirect()->back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $user = $upgradeRequest->user;
        $planConfig = $upgradeRequest->getPlanConfig();

        // Cancel existing active subscription
        Subscription::where('user_id', $user->id)
            ->where('user_role', $upgradeRequest->user_role)
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);

        // Create new subscription
        Subscription::create([
            'user_id'           => $user->id,
            'plan_type'         => $upgradeRequest->target_plan,
            'user_role'         => $upgradeRequest->user_role,
            'starts_at'         => Carbon::now(),
            'ends_at'           => Carbon::now()->addMonth(),
            'status'            => 'active',
            'price'             => $planConfig['price'] ?? 0,
            'payment_method'    => $upgradeRequest->payment_method,
            'payment_reference' => 'UPG-' . $upgradeRequest->id,
            'payment_date'      => Carbon::now(),
            'notes'             => 'Approuvé via demande d\'upgrade #' . $upgradeRequest->id,
        ]);

        // Mark request as approved
        $upgradeRequest->approve(auth()->id(), $request->input('admin_notes'));

        return redirect()->back()
            ->with('success', "Abonnement {$upgradeRequest->target_plan} activé pour {$user->name} !");
    }

    /**
     * Admin: Reject an upgrade request
     */
    public function rejectRequest(Request $request, $id)
    {
        $this->authorizeAdmin();

        $upgradeRequest = UpgradeRequest::findOrFail($id);

        if (!$upgradeRequest->isPending()) {
            return redirect()->back()->with('error', 'Cette demande a déjà été traitée.');
        }

        $upgradeRequest->reject(auth()->id(), $request->input('admin_notes'));

        return redirect()->back()
            ->with('success', 'Demande refusée.');
    }

    // ── Private helpers ──────────────────────────

    private function getUsageStats(User $user): array
    {
        if ($user->role === 'proprietaire') {
            $subscription = $user->activeSubscription();
            $limit = 1; // default gratuit
            if ($subscription && $subscription->isPremium()) {
                $limit = -1; // unlimited
            }
            return [
                'type'  => 'listings',
                'used'  => $user->listings()->count(),
                'limit' => $limit,
                'label' => 'Annonces',
            ];
        }

        if ($user->role === 'semsar') {
            $subscription = $user->activeSubscription();
            $limit = 3; // default gratuit
            if ($subscription && $subscription->isPremium()) {
                $limit = -1; // unlimited
            }

            // Count leads this month
            $leadsThisMonth = \App\Models\Booking::where('status', 'en_attente')
                ->whereHas('listing', function ($q) use ($user) {
                    $q->assignedToSemsar($user->id);
                })
                ->whereMonth('created_at', now()->month)
                ->whereYear('created_at', now()->year)
                ->count();

            return [
                'type'  => 'leads',
                'used'  => $leadsThisMonth,
                'limit' => $limit,
                'label' => 'Leads ce mois',
            ];
        }

        return ['type' => 'none', 'used' => 0, 'limit' => 0, 'label' => ''];
    }

    private function authorizeAdmin(): void
    {
        if (!auth()->check() || auth()->user()->role !== 'admin') {
            abort(403, 'Accès non autorisé');
        }
    }
}
