@extends('layouts.admin')

@section('content')
<div class="space-y-6">
    <nav class="flex" aria-label="Breadcrumb">
        <ol class="flex items-center space-x-2 text-sm">
            <li><a href="{{ route('admin.dashboard') }}" class="text-gray-500 hover:text-gray-700">Dashboard</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><a href="{{ route('admin.contacts.index') }}" class="text-gray-500 hover:text-gray-700">Messages</a></li>
            <li><span class="text-gray-400">/</span></li>
            <li><span class="text-gray-900 font-medium">View Message</span></li>
        </ol>
    </nav>

    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Message from {{ $message->name }}</h1>
            <p class="text-gray-600 mt-1">Received {{ $message->created_at->format('M d, Y \a\t g:i A') }}</p>
        </div>
        <div class="flex space-x-3">
            @if(!$message->is_read)
                <form action="{{ route('admin.contacts.mark-read', $message) }}" method="POST">
                    @csrf @method('PATCH')
                    <button type="submit" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition">
                        <i class="fas fa-check mr-2"></i>Mark as Read
                    </button>
                </form>
            @endif
            <a href="mailto:{{ $message->email }}?subject=Re: {{ $message->subject }}" class="bg-indigo-600 text-white px-4 py-2 rounded-lg hover:bg-indigo-700 transition">
                <i class="fas fa-reply mr-2"></i>Reply
            </a>
            <form action="{{ route('admin.contacts.destroy', $message) }}" method="POST" onsubmit="return confirm('Delete this message?')">
                @csrf @method('DELETE')
                <button type="submit" class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700 transition">
                    <i class="fas fa-trash mr-2"></i>Delete
                </button>
            </form>
        </div>
    </div>

    @if(session('success'))
        <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg">{{ session('success') }}</div>
    @endif

    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <span class="text-sm text-gray-500">From:</span>
                    <p class="font-medium text-gray-900">{{ $message->name }}</p>
                </div>
                <div>
                    <span class="text-sm text-gray-500">Email:</span>
                    <p class="font-medium text-gray-900">
                        <a href="mailto:{{ $message->email }}" class="text-indigo-600 hover:text-indigo-700">{{ $message->email }}</a>
                    </p>
                </div>
                <div>
                    <span class="text-sm text-gray-500">Subject:</span>
                    <p class="font-medium text-gray-900">{{ $message->subject }}</p>
                </div>
                <div>
                    <span class="text-sm text-gray-500">Phone:</span>
                    <p class="font-medium text-gray-900">{{ $message->phone ?? 'Not provided' }}</p>
                </div>
            </div>
        </div>
        <div class="p-6">
            <div class="prose max-w-none">
                {!! nl2br(e($message->message)) !!}
            </div>
        </div>
    </div>

    <a href="{{ route('admin.contacts.index') }}" class="text-gray-600 hover:text-gray-800">
        <i class="fas fa-arrow-left mr-1"></i> Back to messages
    </a>
</div>
@endsection