<x-admin-layout>
    <section class="py-10 bg-slate-50 min-h-screen" style="padding-top: 120px;">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <a href="{{ route('admin.messages.index') }}" class="inline-flex items-center text-xs font-medium text-gray-500 hover:text-gray-800 mb-6 transition">
                &larr; Back to Messages
            </a>

            <div class="bg-white rounded-2xl shadow-xs border border-gray-200/80 p-8 space-y-6">
                
                <!-- Header -->
                <div class="flex items-start justify-between border-b border-gray-100 pb-6">
                    <div>
                        <h1 class="text-xl font-bold text-gray-900">{{ $message->name }}</h1>
                        <p class="text-xs text-gray-500 mt-1">{{ $message->email }} &bull; {{ $message->phone }}</p>
                    </div>
                    <span class="text-xs text-gray-400">
                        {{ $message->created_at->format('F d, Y \a\t h:i A') }}
                    </span>
                </div>

                <!-- Message Body -->
                <div class="space-y-2">
                    <h3 class="text-xs font-semibold uppercase tracking-wider text-gray-400">Message Body</h3>
                    <p class="text-gray-800 text-sm leading-relaxed bg-slate-50 p-5 rounded-xl border border-gray-100 whitespace-pre-line">
                        {{ $message->message }}
                    </p>
                </div>

                <!-- Quick Actions -->
                <div class="pt-4 flex items-center justify-between border-t border-gray-100">
                    <a href="mailto:{{ $message->email }}" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white font-medium text-xs rounded-xl transition">
                        Reply via Email
                    </a>

                    <form action="{{ route('admin.messages.destroy', $message->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this message?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="px-4 py-2.5 text-rose-600 hover:bg-rose-50 font-medium text-xs rounded-xl transition">
                            Delete Message
                        </button>
                    </form>
                </div>

            </div>

        </div>
    </section>
</x-admin-layout>