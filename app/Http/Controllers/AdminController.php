<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AdminController extends Controller
{
    public function loginForm()
    {
        if (session('admin_logged_in')) return redirect()->route('admin.index');
        return view('admin.login');
    }

    public function login(Request $request)
    {
        // Simple mock login for demo
        if ($request->email === 'admin@zamane.com' && $request->password === 'admin123') {
            session(['admin_logged_in' => true]);
            return redirect()->route('admin.index');
        }
        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function logout()
    {
        session()->forget('admin_logged_in');
        return redirect()->route('admin.login');
    }

    public function index()
    {
        // Initial load data
        $products = Product::latest()->get();
        $totalProducts = Product::count();
        $recentOrders = \App\Models\Order::latest()->get();
        $recentContacts = Contact::where('status', '!=', 'archived')->latest()->get();
        
        return view('admin.index', compact('products', 'recentOrders', 'recentContacts', 'totalProducts'));
    }

    public function dashboardData()
    {
        return response()->json([
            'products' => Product::latest()->get(),
            'orders' => \App\Models\Order::latest()->get(),
            'contacts' => Contact::where('status', '!=', 'archived')->latest()->with('replies')->get(),
            'stats' => [
                'total_products' => Product::count(),
                'pending_orders' => \App\Models\Order::where('status', 'processing')->count(),
                'new_messages' => Contact::where('status', 'active')->count()
            ]
        ]);
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'model' => 'required',
            'brand' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'offer_label' => 'nullable',
            'category' => 'required',
            'movement' => 'required',
            'slug' => 'nullable|unique:products,slug',
            'specs.caseSize' => 'required',
            'specs.bezel' => 'required',
            'specs.strap' => 'required',
            'specs.waterResistance' => 'required',
            'features' => 'array',
            'gallery' => 'array',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['model']);
        } else {
            $data['slug'] = Str::slug($data['slug']);
        }

        $gallery = [];
        if ($request->hasFile('gallery')) {
            foreach ($request->file('gallery') as $file) {
                if ($file) {
                    $path = $file->store('products/gallery', 'public');
                    $gallery[] = '/storage/' . $path;
                }
            }
        }
        $data['gallery'] = $gallery;
        $data['id'] = (string) \Illuminate\Support\Str::uuid();

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        } else {
            $data['image'] = 'https://images.unsplash.com/photo-1547996160-81dfa63595aa?q=80&w=1000&auto=format&fit=crop';
        }

        Product::create($data);

        return redirect()->route('admin.index')->with('success', 'New timepiece successfully curated.');
    }

    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.edit', compact('product'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        
        $data = $request->validate([
            'model' => 'required',
            'brand' => 'required',
            'price' => 'required|numeric',
            'description' => 'required',
            'offer_label' => 'nullable',
            'category' => 'required',
            'movement' => 'required',
            'slug' => 'nullable|unique:products,slug,' . $id,
            'specs.caseSize' => 'required',
            'specs.bezel' => 'required',
            'specs.strap' => 'required',
            'specs.waterResistance' => 'required',
            'features' => 'array',
            'gallery' => 'array',
        ]);

        if (empty($data['slug'])) {
            $data['slug'] = Str::slug($data['model']);
        } else {
            $data['slug'] = Str::slug($data['slug']);
        }

        if ($request->hasFile('gallery')) {
            $currentGallery = is_array($product->gallery) ? $product->gallery : json_decode($product->gallery ?? '[]', true);
            foreach ($request->file('gallery') as $index => $file) {
                if ($file) {
                    $path = $file->store('products/gallery', 'public');
                    $currentGallery[$index] = '/storage/' . $path;
                }
            }
            $data['gallery'] = array_values($currentGallery);
        }

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $data['image'] = '/storage/' . $path;
        } elseif ($request->filled('image_url')) {
            $data['image'] = $request->image_url;
        }

        $product->update($data);

        return redirect()->route('admin.index')->with('success', 'Product updated successfully');
    }

    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();
        return redirect()->route('admin.index')->with('success', 'Product deleted');
    }

    public function analytics()
    {
        $totalProducts = Product::count();
        $totalContacts = Contact::count();
        $totalValuation = Product::sum('price');
        $latestInquiries = Contact::latest()->take(5)->get();
        $categoryDistribution = Product::select('category', \DB::raw('count(*) as count'))->groupBy('category')->get();
        
        return view('admin.analytics', compact('totalProducts', 'totalContacts', 'totalValuation', 'latestInquiries', 'categoryDistribution'));
    }

    public function contacts(Request $request)
    {
        $view = $request->get('view', 'active');
        $loadingArchive = $view === 'archived';
        $contacts = Contact::where(function($q) use ($loadingArchive) {
            if ($loadingArchive) {
                $q->where('status', 'archived');
            } else {
                $q->whereIn('status', ['active', 'replied']);
            }
        })
            ->latest()
            ->with('replies')
            ->get();
            
        return view('admin.contacts', compact('contacts', 'view'));
    }

    public function replyContact(Request $request, $id)
    {
        $request->validate(['message' => 'required']);
        
        $contact = Contact::findOrFail($id);
        $contact->replies()->create(['message' => $request->message]);
        
        // Mock email sending log
        \Log::info("Email sent to {$contact->email}: {$request->message}");
        
        // Logic: Should we verify if status was just active, maybe change to 'replied' but keep active in list?
        // Or 'replied' is a sub-status?
        // Let's keep status 'active' but visual indicator, OR we can intro 'replied' status.
        // User request says "Status updates (New / Replied / Archived) should reflect".
        // Let's update status to 'replied' if it's currently active.
        if ($contact->status === 'active') {
            $contact->update(['status' => 'replied']);
        }
        
        return back()->with('success', 'Reply sent successfully.');
    }

    public function archiveContact($id)
    {
        $contact = Contact::findOrFail($id);
        $contact->update(['status' => 'archived']);
        return back()->with('success', 'Message archived.');
    }

    public function apiContacts()
    {
        return response()->json(Contact::latest()->get());
    }

    public function orders()
    {
        $orders = \App\Models\Order::latest()->with('items')->get();
        return view('admin.orders', compact('orders'));
    }

    public function orderDetails($id)
    {
        $order = \App\Models\Order::with('items')->findOrFail($id);
        
        return response()->json($order);
    }

    public function approveOrder($id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->update([
            'status' => 'approved',
            'payment_status' => 'paid'
        ]);

        // Mock Email Notification
        \Log::info("AUTO-G: Order Approved Email sent to {$order->customer_email} for Order #{$order->order_reference}");

        return response()->json(['success' => true, 'message' => 'Order approved and customer notified.']);
    }

    public function rejectOrder($id)
    {
        $order = \App\Models\Order::findOrFail($id);
        $order->update([
            'status' => 'rejected'
        ]);

        // Mock Email Notification
        \Log::info("AUTO-G: Order Rejected Email sent to {$order->customer_email} for Order #{$order->order_reference}");

        return response()->json(['success' => true, 'message' => 'Order rejected and customer notified.']);
    }
}
