@extends('layouts.admin')

@section('content')
<div class="space-y-12 reveal">
    <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6">
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-white mb-2">Order Management</h2>
            <p class="text-white/40 text-sm">Review and process recent acquisitions.</p>
        </div>
    </div>

    <!-- Orders Table -->
    <div class="bg-surface-dark border border-white/5 rounded-2xl overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left min-w-[800px]">
                <thead class="bg-white/5">
                    <tr>
                        <th class="p-6 text-[10px] uppercase tracking-widest font-bold text-white/40">Order Ref</th>
                        <th class="p-6 text-[10px] uppercase tracking-widest font-bold text-white/40">Customer</th>
                        <th class="p-6 text-[10px] uppercase tracking-widest font-bold text-white/40">Total</th>
                        <th class="p-6 text-[10px] uppercase tracking-widest font-bold text-white/40">Payment</th>
                        <th class="p-6 text-[10px] uppercase tracking-widest font-bold text-white/40">Status</th>
                        <th class="p-6 text-[10px] uppercase tracking-widest font-bold text-white/40">Date</th>
                        <th class="p-6 text-[10px] uppercase tracking-widest font-bold text-white/40">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/5">
                    @forelse($orders as $order)
                    <tr class="hover:bg-white/5 transition-colors">
                        <td class="p-6 text-sm font-mono text-primary">{{ $order->order_reference }}</td>
                        <td class="p-6">
                            <p class="text-sm font-bold text-white">{{ $order->customer_name }}</p>
                            <p class="text-xs text-white/40">{{ $order->customer_email }}</p>
                        </td>
                        <td class="p-6 text-sm font-bold text-white">${{ number_format($order->total, 2) }}</td>
                        <td class="p-6 text-xs text-white/60">
                            <span class="block uppercase font-bold">{{ $order->payment_method }}</span>
                            <span class="block capitalize {{ $order->payment_status === 'paid' ? 'text-green-400' : 'text-yellow-400' }}">{{ $order->payment_status }}</span>
                        </td>
                        <td class="p-6">
                            <span class="inline-block px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-widest border {{ 
                                $order->status === 'delivered' || $order->status === 'approved' ? 'bg-green-500/10 border-green-500/20 text-green-500' : 
                                ($order->status === 'cancelled' || $order->status === 'rejected' ? 'bg-red-500/10 border-red-500/20 text-red-500' : 
                                'bg-primary/10 border-primary/20 text-primary') 
                            }}">
                                {{ $order->status }}
                            </span>
                        </td>
                        <td class="p-6 text-xs text-white/40">{{ $order->created_at->format('M d, Y H:i') }}</td>
                        <td class="p-6">
                            <button onclick="openOrderModal({{ $order->id }})" class="size-8 rounded-lg border border-white/10 flex items-center justify-center hover:bg-white hover:text-black transition-all">
                                <span class="material-symbols-outlined text-sm">visibility</span>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="p-12 text-center text-white/20 text-sm">No orders found.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Order Detail Modal -->
<div id="orderModal" class="fixed inset-0 z-50 hidden">
    <div class="absolute inset-0 bg-black/80 backdrop-blur-sm" onclick="closeOrderModal()"></div>
    <div class="absolute right-0 top-0 h-full w-full max-w-2xl bg-surface-dark border-l border-white/10 p-6 sm:p-8 lg:p-12 overflow-y-auto shadow-2xl transform transition-transform translate-x-full duration-300" id="orderModalContent">
        <div class="flex justify-between items-start mb-12">
            <div>
                <h3 class="text-xl sm:text-2xl font-bold text-white mb-2" id="modalOrderRef">Loading...</h3>
                <p class="text-sm text-white/40" id="modalDate">...</p>
            </div>
            <button onclick="closeOrderModal()" class="size-10 rounded-full border border-white/10 flex items-center justify-center hover:rotate-90 transition-all text-white/40 hover:text-white shrink-0 ml-4">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <div id="modalLoading" class="flex justify-center py-12">
            <div class="size-8 border-2 border-primary border-t-transparent rounded-full animate-spin"></div>
        </div>

        <div id="modalDetails" class="hidden space-y-12">
            <!-- Items -->
            <div>
                <h4 class="text-xs font-bold uppercase tracking-widest text-white/40 mb-6">Timepieces</h4>
                <div class="space-y-4" id="modalItems">
                    <!-- Items injected here -->
                </div>
            </div>

            <!-- Specs & Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-8 p-6 bg-background-dark/50 rounded-xl border border-white/5">
                 <div>
                    <h4 class="text-[10px] font-bold uppercase tracking-widest text-white/30 mb-4">Customer Details</h4>
                    <p class="text-sm font-bold text-white mb-1" id="modalCustomerName"></p>
                    <p class="text-xs text-white/50 mb-1" id="modalCustomerEmail"></p>
                    <p class="text-xs text-white/50" id="modalCustomerAddress"></p>
                </div>
                <div>
                    <h4 class="text-[10px] font-bold uppercase tracking-widest text-white/30 mb-4">Payment & Status</h4>
                    <p class="text-sm text-white mb-1">Method: <span class="font-bold uppercase" id="modalPaymentMethod"></span></p>
                    <p class="text-sm text-white mb-1">Payment: <span class="font-bold uppercase" id="modalPaymentStatus"></span></p>
                    <p class="text-sm text-white">Order: <span class="font-bold uppercase text-primary" id="modalStatus"></span></p>
                </div>
            </div>

            <!-- Financials -->
            <div class="space-y-3 pt-6 border-t border-white/5">
                <div class="flex justify-between text-sm text-white/60">
                    <span>Subtotal</span>
                    <span id="modalSubtotal"></span>
                </div>
                <div class="flex justify-between text-sm text-white/60">
                    <span>Tax</span>
                    <span id="modalTax"></span>
                </div>
                <div class="flex justify-between text-sm text-white/60">
                    <span>Shipping</span>
                    <span id="modalShipping"></span>
                </div>
                <div class="flex justify-between items-end pt-4 mt-4 border-t border-white/10">
                    <span class="text-xs uppercase tracking-widest font-bold">Total Amount</span>
                    <span class="text-2xl font-bold text-primary" id="modalTotal"></span>
                </div>
            </div>

            <!-- Actions -->
            <div id="modalActions" class="flex flex-col sm:flex-row gap-4 pt-12 border-t border-white/5">
                <button id="approveBtn" onclick="updateOrderStatus('approve')" class="w-full sm:flex-1 bg-primary text-black font-bold py-4 rounded-xl uppercase tracking-widest text-xs hover:bg-white transition-all shadow-xl shadow-primary/10">
                    Approve Acquisition
                </button>
                <button id="rejectBtn" onclick="updateOrderStatus('reject')" class="w-full sm:flex-1 border border-red-500/20 text-red-500/60 font-bold py-4 rounded-xl uppercase tracking-widest text-xs hover:bg-red-500/10 hover:text-red-500 transition-all">
                    Reject Order
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    let currentOrderId = null;
    const csrfToken = '{{ csrf_token() }}';

    function openOrderModal(id) {
        currentOrderId = id;
        document.getElementById('orderModal').classList.remove('hidden');
        setTimeout(() => {
            document.getElementById('orderModalContent').classList.remove('translate-x-full');
        }, 10);
        
        fetchOrderDetails(id);
    }

    function closeOrderModal() {
        document.getElementById('orderModalContent').classList.add('translate-x-full');
        setTimeout(() => {
            document.getElementById('orderModal').classList.add('hidden');
        }, 300);
    }

    async function fetchOrderDetails(id) {
        const loading = document.getElementById('modalLoading');
        const content = document.getElementById('modalDetails');
        const actions = document.getElementById('modalActions');
        
        loading.classList.remove('hidden');
        content.classList.add('hidden');

        try {
            const res = await fetch(`/admin/orders/${id}`);
            const data = await res.json();
            
            // Populate Data
            document.getElementById('modalOrderRef').textContent = data.order_reference;
            document.getElementById('modalDate').textContent = new Date(data.created_at).toLocaleString();
            document.getElementById('modalCustomerName').textContent = data.customer_name;
            document.getElementById('modalCustomerEmail').textContent = data.customer_email;
            document.getElementById('modalCustomerAddress').textContent = `${data.customer_address}, ${data.customer_city} ${data.customer_zip}`;
            
            document.getElementById('modalPaymentMethod').textContent = data.payment_method;
            document.getElementById('modalPaymentStatus').textContent = data.payment_status;
            document.getElementById('modalStatus').textContent = data.status;

            document.getElementById('modalSubtotal').textContent = '$' + Number(data.subtotal).toLocaleString();
            document.getElementById('modalTax').textContent = '$' + Number(data.tax).toLocaleString();
            document.getElementById('modalShipping').textContent = '$' + Number(data.shipping).toLocaleString();
            document.getElementById('modalTotal').textContent = '$' + Number(data.total).toLocaleString();

            // Handle Action Visibility
            if (data.status === 'processing' || data.status === 'pending' || data.status === 'rejected') {
                actions.classList.remove('hidden');
                // Hide reject button if already rejected
                document.getElementById('rejectBtn').style.display = (data.status === 'rejected') ? 'none' : 'block';
                // Update approve button text if re-approving
                document.getElementById('approveBtn').textContent = (data.status === 'rejected') ? 'Re-approve Acquisition' : 'Approve Acquisition';
            } else {
                actions.classList.add('hidden');
            }

            // Items
            const itemsContainer = document.getElementById('modalItems');
            itemsContainer.innerHTML = data.items.map(item => {
                let details = '';
                try {
                    const specs = JSON.parse(item.product_details || '{}');
                    if(specs.brand) details += `<span class="text-[10px] uppercase text-primary tracking-widest block mb-1">${specs.brand}</span>`;
                    if(specs.caseSize) details += `<span class="text-xs text-white/40 mr-3">Size: ${specs.caseSize}</span>`;
                    if(specs.material) details += `<span class="text-xs text-white/40">Material: ${specs.material}</span>`;
                } catch(e) {}

                return `
                <div class="flex justify-between items-start bg-white/5 p-4 rounded-lg">
                    <div>
                        ${details}
                        <h5 class="text-sm font-bold text-white">${item.product_name}</h5>
                    </div>
                    <div class="text-right">
                        <p class="text-sm font-bold text-white">$${Number(item.price).toLocaleString()}</p>
                        <p class="text-xs text-white/40">Qty: ${item.quantity}</p>
                    </div>
                </div>
                `;
            }).join('');

            loading.classList.add('hidden');
            content.classList.remove('hidden');

        } catch (error) {
            console.error(error);
            alert('Failed to load order details');
            closeOrderModal();
        }
    }

    async function updateOrderStatus(action) {
        if (!currentOrderId) return;
        
        const btn = event.target;
        const originalText = btn.textContent;
        btn.disabled = true;
        btn.textContent = 'Processing...';

        try {
            const res = await fetch(`/admin/orders/${currentOrderId}/${action}`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken
                }
            });
            const data = await res.json();
            
            if (data.success) {
                alert(data.message);
                // Reload page to show updated status in table
                window.location.reload();
            } else {
                alert('Action failed: ' + (data.message || 'Unknown error'));
            }
        } catch (error) {
            console.error(error);
            alert('Request failed');
        } finally {
            btn.disabled = false;
            btn.textContent = originalText;
        }
    }
</script>
@endsection
