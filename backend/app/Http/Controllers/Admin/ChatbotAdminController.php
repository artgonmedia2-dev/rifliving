<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotKnowledge;
use App\Models\ChatbotConversation;
use App\Models\ChatbotMessage;
use Illuminate\Http\Request;

class ChatbotAdminController extends Controller
{
    /**
     * Knowledge Base — Index
     */
    public function index(Request $request)
    {
        $query = ChatbotKnowledge::query();

        if ($search = $request->get('search')) {
            $query->where('question', 'like', "%{$search}%")
                  ->orWhere('intent', 'like', "%{$search}%");
        }

        if ($category = $request->get('category')) {
            $query->where('category', $category);
        }

        $entries = $query->orderByDesc('priority')
                         ->orderByDesc('hit_count')
                         ->paginate(20);

        $categories = ChatbotKnowledge::distinct()->pluck('category');

        // Stats
        $stats = [
            'total_entries' => ChatbotKnowledge::count(),
            'active_entries' => ChatbotKnowledge::where('is_active', true)->count(),
            'total_conversations' => ChatbotConversation::count(),
            'total_messages' => ChatbotMessage::count(),
            'avg_rating' => ChatbotConversation::whereNotNull('satisfaction_rating')->avg('satisfaction_rating'),
            'top_intents' => ChatbotKnowledge::orderByDesc('hit_count')->take(5)->pluck('question', 'intent'),
        ];

        return view('admin.chatbot.index', compact('entries', 'categories', 'stats'));
    }

    /**
     * Knowledge Base — Create Form
     */
    public function create()
    {
        $categories = ChatbotKnowledge::distinct()->pluck('category');
        return view('admin.chatbot.create', compact('categories'));
    }

    /**
     * Knowledge Base — Store
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'intent' => 'required|string|max:100|unique:chatbot_knowledge_bases,intent',
            'category' => 'required|string|max:50',
            'keywords' => 'required|string',
            'question' => 'required|string',
            'answer' => 'required|string',
            'role_targets' => 'nullable|array',
            'suggested_actions' => 'nullable|string',
            'priority' => 'integer|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $validated['keywords'] = array_map('trim', explode(',', $validated['keywords']));
        $validated['suggested_actions'] = !empty($validated['suggested_actions']) 
            ? json_decode($validated['suggested_actions'], true) 
            : null;
        $validated['is_active'] = $request->boolean('is_active', true);

        ChatbotKnowledge::create($validated);

        return redirect()->route('admin.chatbot.index')
            ->with('success', 'Entrée de connaissance créée avec succès.');
    }

    /**
     * Knowledge Base — Edit Form
     */
    public function edit(ChatbotKnowledge $chatbot)
    {
        $categories = ChatbotKnowledge::distinct()->pluck('category');
        return view('admin.chatbot.edit', compact('chatbot', 'categories'));
    }

    /**
     * Knowledge Base — Update
     */
    public function update(Request $request, ChatbotKnowledge $chatbot)
    {
        $validated = $request->validate([
            'intent' => 'required|string|max:100|unique:chatbot_knowledge_bases,intent,' . $chatbot->id,
            'category' => 'required|string|max:50',
            'keywords' => 'required|string',
            'question' => 'required|string',
            'answer' => 'required|string',
            'role_targets' => 'nullable|array',
            'suggested_actions' => 'nullable|string',
            'priority' => 'integer|min:0|max:100',
            'is_active' => 'boolean',
        ]);

        $validated['keywords'] = array_map('trim', explode(',', $validated['keywords']));
        $validated['suggested_actions'] = !empty($validated['suggested_actions']) 
            ? json_decode($validated['suggested_actions'], true) 
            : null;
        $validated['is_active'] = $request->boolean('is_active', true);

        $chatbot->update($validated);

        return redirect()->route('admin.chatbot.index')
            ->with('success', 'Entrée mise à jour avec succès.');
    }

    /**
     * Knowledge Base — Delete
     */
    public function destroy(ChatbotKnowledge $chatbot)
    {
        $chatbot->delete();

        return redirect()->route('admin.chatbot.index')
            ->with('success', 'Entrée supprimée avec succès.');
    }

    /**
     * Conversations — View History
     */
    public function conversations(Request $request)
    {
        $conversations = ChatbotConversation::with('user:id,name,email,role')
            ->withCount('messages')
            ->latest()
            ->paginate(20);

        return view('admin.chatbot.conversations', compact('conversations'));
    }

    /**
     * Conversations — View Detail
     */
    public function conversationDetail(ChatbotConversation $conversation)
    {
        $conversation->load(['user:id,name,email,role', 'messages']);
        return view('admin.chatbot.conversation-detail', compact('conversation'));
    }
}
