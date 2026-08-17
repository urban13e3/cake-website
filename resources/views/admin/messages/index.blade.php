<x-admin-layout>
    <section class="py-10 bg-slate-50 min-h-screen" style="padding-top: 120px;">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Page Header -->
            <div class="flex items-center justify-between mb-8">
                <div>
                    <h1 class="text-2xl font-bold brand-text-brown flex items-center gap-2">
                        <i class="fa-solid fa-message"></i>Customer Messages</h1>
                    <p class="text-xs text-gray-500 mt-1">Manage and respond to customer inquiries.</p>
                </div>
                @if($unreadCount > 0)
                    <span class="px-3 py-1 bg-amber-100 text-amber-800 text-xs font-semibold rounded-full border border-amber-200">
                        {{ $unreadCount }} Unread {{ Str::plural('Message', $unreadCount) }}
                    </span>
                @endif
            </div>

            <!-- Notifications -->
            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Messages Table -->
            <div class="bg-white rounded-2xl shadow-sm border border-[#5e1f12]/10 overflow-x-auto">
                <table class="w-full text-left text-xs border-collapse">
                    <thead>
                    <tr class="bg-gray-50/80 border-b border-gray-100 text-gray-500 font-semibold uppercase tracking-wider">
                        <th class="py-3.5 px-6">Sender</th>
                        <th class="py-3.5 px-6">Subject / Message</th>
                        <th class="py-3.5 px-6">Date</th>
                        <th class="py-3.5 px-6 text-right">Actions</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                    @forelse($messages as $message)
                        <tr class="hover:bg-gray-50/50 transition">
                        <td class="py-4 px-6 font-bold text-gray-900 whitespace-nowrap">
                            {{ $message->name }}
                            <span class="block text-gray-400 font-normal text-[11px]">{{ $message->email }}</span>
                        </td>
                        <td class="py-4 px-6 text-gray-600 max-w-xs truncate">
                            {{ Str::limit($message->subject ?? $message->message, 40) }}
                        </td>
                        <td class="py-4 px-6 text-gray-500 whitespace-nowrap">
                            {{ $message->created_at->format('M d, Y • h:i A') }}
                        </td>
                        <td class="py-4 px-6 text-right whitespace-nowrap">
                            <div class="inline-flex items-center justify-end gap-2">
                            {{-- View Button --}}
                            <a href="{{ route('admin.messages.show', $message->id) }}" 
                                class="brand-bg-brown text-white px-3 py-1.5 rounded-lg font-semibold hover:opacity-90 transition shadow-sm">
                                View
                            </a>

                            {{-- Delete Button Form --}}
                            <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="bg-rose-50 text-rose-600 border border-rose-200 px-3 py-1.5 rounded-lg font-semibold hover:bg-rose-100 transition">
                                Delete
                                </button>
                            </form>
                            </div>
                        </td>
                        </tr>
                    @empty
                        <tr>
                        <td colspan="4" class="py-8 text-center text-gray-400 italic">
                            No messages found.
                        </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-6">
                {{ $messages->links() }}
            </div>

        </div>
    </section>
</x-admin-layout>