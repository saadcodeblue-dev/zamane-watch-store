@extends('layouts.admin')

@section('content')
<div class="space-y-12 reveal">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-white mb-2">Atelier Insights</h2>
            <p class="text-white/40 text-sm">Real-time performance metrics and collection statistics.</p>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-surface-dark border border-white/5 p-8 rounded-3xl space-y-4">
            <span class="material-symbols-outlined text-primary text-3xl">inventory_2</span>
            <div>
                <p class="text-[10px] uppercase font-bold tracking-widest text-white/40">Collective Assets</p>
                <h3 class="text-4xl font-bold text-white tracking-tighter">{{ $totalProducts }}</h3>
            </div>
        </div>
        <div class="bg-surface-dark border border-white/5 p-8 rounded-3xl space-y-4">
            <span class="material-symbols-outlined text-primary text-3xl">payments</span>
            <div>
                <p class="text-[10px] uppercase font-bold tracking-widest text-white/40">Market Valuation</p>
                <h3 class="text-4xl font-bold text-white tracking-tighter">${{ number_format($totalValuation) }}</h3>
            </div>
        </div>
        <div class="bg-surface-dark border border-white/5 p-8 rounded-3xl space-y-4">
            <span class="material-symbols-outlined text-primary text-3xl">mail</span>
            <div>
                <p class="text-[10px] uppercase font-bold tracking-widest text-white/40">Inquiries Received</p>
                <h3 class="text-4xl font-bold text-white tracking-tighter">{{ $totalContacts }}</h3>
            </div>
        </div>
        <div class="bg-surface-dark border border-white/5 p-8 rounded-3xl space-y-4">
            <span class="material-symbols-outlined text-primary text-3xl">trending_up</span>
            <div>
                <p class="text-[10px] uppercase font-bold tracking-widest text-white/40">Conversion Flow</p>
                <h3 class="text-4xl font-bold text-white tracking-tighter">8.4%</h3>
            </div>
        </div>
    </div>

    <div class="grid lg:grid-cols-3 gap-8">
        <!-- Distribution Chart -->
        <div class="lg:col-span-1 bg-surface-dark border border-white/5 p-10 rounded-[2.5rem] space-y-8">
            <h4 class="text-lg font-bold text-white">Curated Segments</h4>
            <div class="space-y-6">
                @foreach($categoryDistribution as $dist)
                <div class="space-y-2">
                    <div class="flex justify-between text-[10px] uppercase font-bold tracking-widest">
                        <span class="text-white/60">{{ $dist->category }}</span>
                        <span class="text-primary">{{ $dist->count }}</span>
                    </div>
                    <div class="h-1.5 w-full bg-white/5 rounded-full overflow-hidden">
                        <div class="h-full bg-primary" style="width: {{ ($dist->count / max($totalProducts, 1)) * 100 }}%"></div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- Latest Inquiries -->
        <div class="lg:col-span-2 bg-surface-dark border border-white/5 p-10 rounded-[2.5rem] space-y-8">
            <div class="flex justify-between items-center">
                <h4 class="text-lg font-bold text-white">Recent Concierge Requests</h4>
                <a href="{{ route('admin.contacts') }}" class="text-[10px] uppercase font-bold tracking-widest text-primary hover:underline">View All</a>
            </div>
            <div class="space-y-4">
                @forelse($latestInquiries as $inquiry)
                <div class="flex items-center justify-between p-5 bg-background-dark/50 border border-white/5 rounded-2xl group hover:border-primary/30 transition-all">
                    <div class="flex items-center gap-4">
                        <div class="size-10 rounded-full bg-white/5 flex items-center justify-center font-bold text-primary group-hover:bg-primary group-hover:text-black transition-all">
                            {{ substr($inquiry->name, 0, 1) }}
                        </div>
                        <div>
                            <p class="text-sm font-bold text-white">{{ $inquiry->name }}</p>
                            <p class="text-[10px] text-white/40 uppercase tracking-widest">{{ $inquiry->service ?? 'Inquiry' }}</p>
                        </div>
                    </div>
                    <p class="text-[10px] text-white/20 uppercase font-bold">{{ $inquiry->created_at->diffForHumans() }}</p>
                </div>
                @empty
                <p class="text-center text-white/20 py-10 uppercase text-[10px] tracking-widest">No recent inquiries found.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
