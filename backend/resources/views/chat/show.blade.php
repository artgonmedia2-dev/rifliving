@extends('layouts.app')

@section('title', 'Conversation avec ' . $otherUser->name)

@section('content')
<div class="min-h-screen py-10 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        {{-- Livewire Chat Component --}}
        @livewire('chat-room', ['userId' => $otherUser->id, 'listingId' => request('listing_id')])
    </div>
</div>
@endsection
