<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
        $users = User::withCount(['listings', 'bookings'])
            ->latest()
            ->paginate(20);
        
        return view('admin.users.index', compact('users'));
    }
    
    public function show($id)
    {
        $user = User::with(['listings', 'bookings'])->findOrFail($id);
        return view('admin.users.show', compact('user'));
    }
    
    public function verify($id)
    {
        $user = User::findOrFail($id);
        $user->update(['is_verified' => true]);
        
        return redirect()->back()->with('success', 'Utilisateur vérifié avec succès');
    }
    
    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        
        return redirect()->route('admin.users.index')->with('success', 'Utilisateur supprimé avec succès');
    }
}
