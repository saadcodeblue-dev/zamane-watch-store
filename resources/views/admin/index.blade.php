@extends('layouts.admin')

@section('content')
<div class="space-y-12 reveal">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-white mb-2">Atelier Overview</h2>
            <p class="text-white/40 text-sm">Real-time supervision of the ZAMANÉ ecosystem.</p>
        </div>
        <a href="{{ route('admin.create') }}" class="w-full md:w-auto bg-primary text-black px-8 py-4 rounded-xl font-bold uppercase tracking-widest text-xs hover:bg-white transition-all shadow-xl shadow-primary/10 flex items-center justify-center gap-3">
            <span class="material-symbols-outlined text-sm">add</span>
            New Acquisition
        </a>
    </div>

    @if(session('success'))
        <div class="bg-primary/10 border border-primary/20 text-primary p-4 rounded-xl text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    <!-- Quick Stats Row -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-surface-dark border border-white/5 rounded-2xl p-6 flex flex-col justify-between h-32 hover:border-primary/20 transition-all">
            <div class="flex justify-between items-start">
                <span class="text-[10px] text-white/40 uppercase tracking-widest font-bold">Total Inventory</span>
                <span class="material-symbols-outlined text-white/20">inventory_2</span>
            </div>
            <span class="text-3xl font-bold text-white" id="stat-products">{{ $totalProducts }}</span>
        </div>
        <div class="bg-surface-dark border border-white/5 rounded-2xl p-6 flex flex-col justify-between h-32 hover:border-primary/20 transition-all">
            <div class="flex justify-between items-start">
                <span class="text-[10px] text-white/40 uppercase tracking-widest font-bold">Pending Orders</span>
                <span class="material-symbols-outlined text-white/20 text-primary" id="icon-orders">pending_actions</span>
            </div>
            <span class="text-3xl font-bold text-white" id="stat-orders">{{ $recentOrders->where('status', 'processing')->count() }}</span>
        </div>
        <div class="bg-surface-dark border border-white/5 rounded-2xl p-6 flex flex-col justify-between h-32 hover:border-primary/20 transition-all">
            <div class="flex justify-between items-start">
                <span class="text-[10px] text-white/40 uppercase tracking-widest font-bold">New Inquiries</span>
                <span class="material-symbols-outlined text-white/20">mail</span>
            </div>
            <span class="text-3xl font-bold text-white" id="stat-messages">{{ $recentContacts->where('status', 'active')->count() }}</span>
        </div>
    </div>

    <!-- Main Dashboard Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        
        <!-- Recent Orders -->
        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <h3 class="text-xs font-bold uppercase tracking-widest text-white/40">Recent Acquisitions</h3>
                <a href="{{ route('admin.orders') }}" class="text-[10px] uppercase text-primary hover:text-white transition-colors">View All</a>
            </div>
            <div class="bg-surface-dark border border-white/5 rounded-2xl overflow-hidden" id="orders-container">
                @forelse($recentOrders as $order)
                <div class="p-4 border-b border-white/5 hover:bg-white/5 transition-all flex items-center justify-between group">
                    <div>
                        <p class="text-xs font-bold text-white mb-1">{{ $order->order_reference }}</p>
                        <p class="text-[10px] text-white/40">{{ $order->customer_name }}</p>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-primary">${{ number_format($order->total) }}</p>
                        <p class="text-[10px] text-white/30 uppercase tracking-widest">{{ $order->status }}</p>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-white/20 text-sm italic">No recent orders</div>
                @endforelse
            </div>
        </div>

        <!-- Recent Inquiries -->
        <div class="space-y-6">
            <div class="flex justify-between items-center">
                <h3 class="text-xs font-bold uppercase tracking-widest text-white/40">Concierge Inbox</h3>
                <a href="{{ route('admin.contacts') }}" class="text-[10px] uppercase text-primary hover:text-white transition-colors">View All</a>
            </div>
            <div class="bg-surface-dark border border-white/5 rounded-2xl overflow-hidden" id="contacts-container">
                @forelse($recentContacts as $contact)
                <div class="p-4 border-b border-white/5 hover:bg-white/5 transition-all flex items-center gap-4 group">
                    <div class="size-8 rounded-full bg-white/5 flex items-center justify-center text-[10px] font-bold text-white/50 border border-white/5">
                        {{ substr($contact->name, 0, 2) }}
                    </div>
                    <div class="flex-1 min-w-0">
                        <div class="flex justify-between mb-1">
                            <p class="text-xs font-bold text-white truncate">{{ $contact->name }}</p>
                            <span class="text-[8px] text-white/30 uppercase tracking-widest">{{ $contact->created_at->diffForHumans() }}</span>
                        </div>
                        <p class="text-[10px] text-white/40 truncate">{{ $contact->message }}</p>
                    </div>
                </div>
                @empty
                <div class="p-8 text-center text-white/20 text-sm italic">No new messages</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Latest Products (Exhibition Vault) -->
    <div class="space-y-6">
        <div class="flex justify-between items-center">
            <h3 class="text-xs font-bold uppercase tracking-widest text-white/40">Inventory Vault</h3>
            <span class="text-[10px] uppercase text-white/20">All Curated Pieces</span>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4" id="products-container">
            @foreach($products as $product)
            <div class="bg-surface-dark border border-white/5 rounded-xl p-4 flex flex-col gap-3 hover:border-primary/30 transition-all group relative">
                <div class="aspect-square bg-background-dark rounded-lg border border-white/5 p-2 overflow-hidden relative">
                    <img src="{{ Str::startsWith($product->image, 'http') ? $product->image : asset($product->image) }}" class="w-full h-full object-contain transform group-hover:scale-110 transition-transform duration-500" alt="{{ $product->model }}">
                </div>
                <div>
                     <p class="text-[8px] uppercase tracking-widest text-primary font-bold mb-1 truncate">{{ $product->brand }}</p>
                     <h4 class="text-xs font-bold text-white truncate mb-1">{{ $product->model }}</h4>
                     <p class="text-xs text-white/40">${{ number_format($product->price) }}</p>
                </div>
                <!-- Edit Actions Overlay -->
                <div class="absolute inset-0 bg-black/80 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-2 backdrop-blur-sm rounded-xl">
                    <a href="{{ route('admin.edit', $product->id) }}" class="bg-white text-black px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-primary transition-colors">Edit</a>
                    <!-- Optional: Add delete form here if needed, but Edit page usually handles delete or separate button -->
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<script>
    // Real-time Polling (Slowed down to 30s to reduce server load)
    function fetchDashboardData() {
        console.log('Fetching dashboard updates...');
        fetch("{{ route('admin.dashboard.data') }}")
            .then(res => res.json())
            .then(data => {
                updateStats(data.stats);
                updateOrders(data.orders);
                updateContacts(data.contacts);
                updateProducts(data.products);
            })
            .catch(err => console.error('Dashboard sync error:', err));
    }

    function updateStats(stats) {
        document.getElementById('stat-products').innerText = stats.total_products;
        document.getElementById('stat-orders').innerText = stats.pending_orders;
        document.getElementById('stat-messages').innerText = stats.new_messages;
        
        const orderIcon = document.getElementById('icon-orders');
        if (stats.pending_orders > 0) {
            orderIcon.classList.add('text-primary');
            orderIcon.classList.remove('text-white/20');
        } else {
            orderIcon.classList.remove('text-primary');
            orderIcon.classList.add('text-white/20');
        }
    }

    function updateOrders(orders) {
        const container = document.getElementById('orders-container');
        if (orders.length === 0) {
            container.innerHTML = '<div class="p-8 text-center text-white/20 text-sm italic">No recent orders</div>';
            return;
        }
        
        const html = orders.map(order => `
            <div class="p-4 border-b border-white/5 hover:bg-white/5 transition-all flex items-center justify-between group animate-pulse-once">
                <div>
                    <p class="text-xs font-bold text-white mb-1">${order.order_reference}</p>
                    <p class="text-[10px] text-white/40">${order.customer_name}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-bold text-primary group-hover:text-white transition-colors">$${Number(order.total).toLocaleString()}</p>
                    <p class="text-[10px] uppercase tracking-widest font-bold ${
                        order.status === 'approved' ? 'text-green-500' : 
                        (order.status === 'rejected' ? 'text-red-500' : 'text-white/30')
                    }">${order.status}</p>
                </div>
            </div>
        `).join('');
        container.innerHTML = html;
    }

    function updateContacts(contacts) {
        const container = document.getElementById('contacts-container');
        if (contacts.length === 0) {
            container.innerHTML = '<div class="p-8 text-center text-white/20 text-sm italic">No new messages</div>';
            return;
        }
        
        const html = contacts.map(contact => `
            <div class="p-4 border-b border-white/5 hover:bg-white/5 transition-all flex items-center gap-4 group">
                <div class="size-8 rounded-full bg-white/5 flex items-center justify-center text-[10px] font-bold text-white/50 border border-white/5">
                    ${contact.name.substring(0, 2)}
                </div>
                <div class="flex-1 min-w-0">
                    <div class="flex justify-between mb-1">
                        <p class="text-xs font-bold text-white truncate">${contact.name}</p>
                        <span class="text-[8px] text-white/30 uppercase tracking-widest">New</span>
                    </div>
                    <p class="text-[10px] text-white/40 truncate">${contact.message}</p>
                </div>
            </div>
        `).join('');
        container.innerHTML = html;
    }

    function updateProducts(products) {
        const container = document.getElementById('products-container');
        const html = products.map(product => {
            const imageUrl = product.image.startsWith('http') ? product.image : (product.image.startsWith('/') ? product.image : '/' + product.image);
            
            return `
            <div class="bg-surface-dark border border-white/5 rounded-xl p-4 flex flex-col gap-3 hover:border-primary/30 transition-all group relative">
                <div class="aspect-square bg-background-dark rounded-lg border border-white/5 p-2 overflow-hidden relative">
                    <img src="${imageUrl}" class="w-full h-full object-contain transform group-hover:scale-110 transition-transform duration-500" alt="${product.model}">
                </div>
                <div>
                     <p class="text-[8px] uppercase tracking-widest text-primary font-bold mb-1 truncate">${product.brand}</p>
                     <h4 class="text-xs font-bold text-white truncate mb-1">${product.model}</h4>
                     <p class="text-xs text-white/40">$${Number(product.price).toLocaleString()}</p>
                </div>
                <div class="absolute inset-0 bg-black/80 opacity-0 group-hover:opacity-100 transition-opacity flex flex-col items-center justify-center gap-2 backdrop-blur-sm rounded-xl">
                    <a href="/admin/product/${product.id}/edit" class="bg-white text-black px-4 py-2 rounded-lg text-xs font-bold uppercase tracking-widest hover:bg-primary transition-colors">Edit</a>
                </div>
            </div>
        `}).join('');
        container.innerHTML = html;
    }

    // Initial fetch
    fetchDashboardData();

    // Poll every 5 seconds (matched with React)
    setInterval(fetchDashboardData, 5000);
</script>
@endsection
