<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Http\Request;
use Carbon\Carbon;

class SubscriptionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }
    
    private function checkAdmin()
    {
        if (auth()->user()->role !== 'admin') {
            abort(403, 'Accès non autorisé');
        }
    }

    /**
     * Liste des abonnements
     */
    public function index(Request $request)
    {
        $this->checkAdmin();
        
        $query = Subscription::with('user');
        
        // Filtres
        if ($request->filled('role')) {
            $query->where('user_role', $request->role);
        }
        
        if ($request->filled('plan_type')) {
            $query->where('plan_type', $request->plan_type);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('search')) {
            $query->whereHas('user', function($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%');
            });
        }
        
        $subscriptions = $query->latest()->paginate(20);
        
        // Statistiques
        $stats = [
            'total' => Subscription::count(),
            'active' => Subscription::where('status', 'active')->count(),
            'expired' => Subscription::where('status', 'expired')->count(),
            'proprietaires_premium' => Subscription::where('user_role', 'proprietaire')
                ->where('plan_type', 'premium')
                ->where('status', 'active')
                ->count(),
            'semsars_pro' => Subscription::where('user_role', 'semsar')
                ->where('plan_type', 'pro')
                ->where('status', 'active')
                ->count(),
        ];
        
        return view('admin.roles.subscriptions', compact('subscriptions', 'stats'));
    }

    /**
     * Créer un nouvel abonnement
     */
    public function store(Request $request)
    {
        $this->checkAdmin();
        
        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
            'plan_type' => 'required|in:gratuit,premium,pro',
            'user_role' => 'required|in:proprietaire,semsar',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'price' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'payment_reference' => 'nullable|string|max:255',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        
        // Vérifier que l'utilisateur a le bon rôle
        $user = User::findOrFail($validated['user_id']);
        if ($user->role !== $validated['user_role']) {
            return redirect()->back()->withErrors(['user_id' => 'Le rôle de l\'utilisateur ne correspond pas au type d\'abonnement.']);
        }
        
        // Désactiver les anciens abonnements actifs du même type
        Subscription::where('user_id', $validated['user_id'])
            ->where('user_role', $validated['user_role'])
            ->where('status', 'active')
            ->update(['status' => 'cancelled']);
        
        $validated['status'] = 'active';
        $validated['starts_at'] = $validated['starts_at'] ?? Carbon::now();
        
        $subscription = Subscription::create($validated);
        
        return redirect()->route('admin.roles.subscriptions')
            ->with('success', 'Abonnement créé avec succès.');
    }

    /**
     * Mettre à jour un abonnement
     */
    public function update(Request $request, $id)
    {
        $this->checkAdmin();
        
        $subscription = Subscription::findOrFail($id);
        
        $validated = $request->validate([
            'plan_type' => 'sometimes|required|in:gratuit,premium,pro',
            'starts_at' => 'nullable|date',
            'ends_at' => 'nullable|date|after:starts_at',
            'status' => 'sometimes|required|in:active,expired,cancelled',
            'price' => 'nullable|numeric|min:0',
            'payment_method' => 'nullable|string|max:255',
            'payment_reference' => 'nullable|string|max:255',
            'payment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);
        
        $subscription->update($validated);
        
        return redirect()->back()->with('success', 'Abonnement mis à jour avec succès.');
    }

    /**
     * Supprimer un abonnement
     */
    public function destroy($id)
    {
        $this->checkAdmin();
        
        $subscription = Subscription::findOrFail($id);
        $subscription->delete();
        
        return redirect()->route('admin.roles.subscriptions')
            ->with('success', 'Abonnement supprimé avec succès.');
    }
}
