@extends('layouts.admin')

@section('content')
<div class="space-y-12 reveal">
    <div class="flex flex-col lg:flex-row justify-between items-start lg:items-end gap-6">
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-white mb-2">Concierge Inbox</h2>
            <p class="text-white/40 text-sm">Managing client inquiries and private consultation requests.</p>
        </div>
        <div class="flex gap-4 w-full lg:w-auto">
            <a href="?view=active" class="flex-1 lg:flex-none px-6 py-4 rounded-xl flex items-center justify-center gap-3 transition-all {{ request('view', 'active') !== 'archived' ? 'bg-primary text-black' : 'bg-surface-dark border border-white/5 hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-sm">inbox</span>
                <span class="text-[10px] uppercase font-bold tracking-widest">Inbox</span>
            </a>
            <a href="?view=archived" class="flex-1 lg:flex-none px-6 py-4 rounded-xl flex items-center justify-center gap-3 transition-all {{ request('view') === 'archived' ? 'bg-primary text-black' : 'bg-surface-dark border border-white/5 hover:bg-white/5' }}">
                <span class="material-symbols-outlined text-sm">archive</span>
                <span class="text-[10px] uppercase font-bold tracking-widest">Archived</span>
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 gap-6" id="contacts-feed">
        @forelse($contacts as $contact)
        <div class="group bg-surface-dark border border-white/5 rounded-2xl p-8 hover:border-primary/30 transition-all reveal relative overflow-hidden">
            @if($contact->status === 'replied')
            <div class="absolute top-0 right-0 p-4">
                <div class="bg-primary/20 text-primary px-3 py-1 rounded-full text-[10px] uppercase font-bold tracking-widest flex items-center gap-2">
                    <span class="material-symbols-outlined text-sm">reply</span> Replied
                </div>
            </div>
            @endif
            
            <div class="flex flex-col md:flex-row gap-8">
                <div class="flex-1 space-y-4">
                    <div class="flex items-center gap-4">
                        <div class="size-12 rounded-full bg-white/5 border border-white/10 flex items-center justify-center font-bold text-primary group-hover:bg-primary group-hover:text-black transition-all">
                            {{ substr($contact->name, 0, 1) }}
                        </div>
                        <div>
                            <h4 class="text-xl font-bold text-white">{{ $contact->name }}</h4>
                            <p class="text-sm text-primary font-medium">{{ $contact->email }}</p>
                        </div>
                    </div>
                    
                    <div class="p-6 bg-background-dark/50 rounded-xl border border-white/5">
                        <p class="text-white/70 leading-relaxed italic">"{{ $contact->message }}"</p>
                    </div>

                    @foreach($contact->replies as $reply)
                    <div class="ml-8 p-4 bg-primary/5 rounded-xl border border-primary/10">
                        <div class="flex items-center gap-2 mb-2">
                             <span class="material-symbols-outlined text-primary text-sm">subdirectory_arrow_right</span>
                             <span class="text-[10px] uppercase font-bold tracking-widest text-primary">Concierge Response</span>
                             <span class="text-[10px] text-white/20 ml-auto">{{ $reply->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-white/60 text-sm italic">"{{ $reply->message }}"</p>
                    </div>
                    @endforeach

                    <div class="flex gap-6 items-center pt-2">
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm text-white/20">room_service</span>
                            <span class="text-[10px] uppercase font-bold tracking-widest text-white/40">{{ $contact->service ?? 'General Concierge' }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="material-symbols-outlined text-sm text-white/20">schedule</span>
                            <span class="text-[10px] uppercase font-bold tracking-widest text-white/40">{{ $contact->created_at->format('M d, Y | H:i') }}</span>
                        </div>
                    </div>
                </div>
                
                <div class="md:w-48 flex flex-row md:flex-col justify-start md:justify-end gap-3 text-right">
                    @if(request('view') !== 'archived')
                        <button onclick="openReplyModal('{{ $contact->id }}', '{{ $contact->name }}')" class="flex-1 md:flex-none px-6 py-3 rounded-lg bg-white/5 border border-white/10 text-[10px] uppercase font-bold tracking-widest hover:bg-white hover:text-black transition-all flex items-center justify-center gap-2">
                            <span class="material-symbols-outlined text-sm">reply</span> Reply
                        </button>
                        <form action="{{ route('admin.contacts.archive', $contact->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to archive this message?');" class="flex-1 md:flex-none">
                            @csrf
                            <button type="submit" class="w-full px-6 py-3 rounded-lg border border-white/10 text-[10px] uppercase font-bold tracking-widest text-white/20 hover:text-red-500 hover:border-red-500 transition-all">Archive</button>
                        </form>
                    @else
                        <span class="w-full px-6 py-3 rounded-lg border border-white/5 text-[10px] uppercase font-bold tracking-widest text-white/20 text-center block">Archived</span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="py-32 text-center bg-surface-dark border border-white/5 rounded-3xl">
            <span class="material-symbols-outlined text-6xl text-white/5 mb-6">inbox</span>
            <p class="text-white/20 uppercase tracking-[0.4em] font-bold">No Messages Found</p>
        </div>
        @endforelse
    </div>
</div>

<!-- Simple Reply Modal -->
<div id="replyModal" class="fixed inset-0 z-50 hidden flex items-center justify-center bg-black/80 backdrop-blur-sm">
    <div class="bg-surface-dark border border-white/10 p-8 rounded-2xl w-full max-w-lg space-y-6 m-4 shadow-2xl animate-float">
        <div class="flex justify-between items-center border-b border-white/10 pb-4">
            <h3 class="text-xl font-bold text-white">Concierge Reply</h3>
            <button onclick="closeReplyModal()" class="text-white/40 hover:text-white"><span class="material-symbols-outlined">close</span></button>
        </div>
        <p class="text-sm text-white/60">Replying to <span id="replyToName" class="text-primary font-bold"></span></p>
        
        <form id="replyForm" method="POST" action="">
            @csrf
            <textarea name="message" required rows="5" class="w-full bg-background-dark border border-white/10 rounded-xl p-4 text-white placeholder:text-white/20 focus:border-primary outline-none resize-none mb-6" placeholder="Compose your response..."></textarea>
            <div class="flex gap-4">
                <button type="button" onclick="closeReplyModal()" class="flex-1 py-3 border border-white/10 rounded-lg text-[10px] uppercase font-bold tracking-widest hover:bg-white/5">Cancel</button>
                <button type="submit" class="flex-1 py-3 bg-primary text-black rounded-lg text-[10px] uppercase font-bold tracking-widest hover:bg-white shadow-lg shadow-primary/20">Send Response</button>
            </div>
        </form>
    </div>
</div>

<script>
    function openReplyModal(id, name) {
        const modal = document.getElementById('replyModal');
        const form = document.getElementById('replyForm');
        const nameSpan = document.getElementById('replyToName');
        
        form.action = `/admin/contacts/${id}/reply`;
        nameSpan.innerText = name;
        modal.classList.remove('hidden');
    }

    function closeReplyModal() {
        document.getElementById('replyModal').classList.add('hidden');
    }

    // Real-time updates polling
    let lastContactId = {{ $contacts->first()->id ?? 0 }};
    
    async function pollContacts() {
        try {
            const response = await fetch('/api/admin/contacts'); // Note: This API currently fetches ALL. Ideally filter by view.
            // For now, simple reload triggers the server-side view logic again which is fine.
            const contacts = await response.json();
            
            if (contacts.length > 0 && contacts[0].id > lastContactId) {
                 location.reload(); 
            }
        } catch (e) {
            console.error("Polling error", e);
        }
    }

</script>
@endsection
