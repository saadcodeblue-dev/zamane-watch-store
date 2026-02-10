@extends('layouts.admin')

@section('content')
<div class="max-w-5xl mx-auto space-y-12 reveal">
    <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 sm:gap-6">
        <a href="{{ route('admin.index') }}" class="size-10 sm:size-12 rounded-full border border-white/10 flex items-center justify-center hover:border-primary transition-all shrink-0">
            <span class="material-symbols-outlined text-base">arrow_back</span>
        </a>
        <div>
            <h2 class="text-3xl lg:text-4xl font-bold tracking-tight text-white mb-1">New Acquisition</h2>
            <p class="text-white/40 text-sm">Registering a new masterpiece into the collection.</p>
        </div>
    </div>

    <form action="{{ route('admin.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-12">
        @csrf
        @if($errors->any())
            <div class="col-span-full bg-red-500/10 border border-red-500/20 text-red-500 p-6 rounded-2xl text-sm font-medium mb-8">
                <ul class="list-disc ml-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <!-- Left: Media -->
        <div class="space-y-8">
            <div class="space-y-4">
                <div class="space-y-4">
                    <label class="text-[10px] uppercase font-bold tracking-[0.4em] text-white/30 ml-2">Master Artifact (Thumbnail)</label>
                    <div class="aspect-square bg-white/5 border-2 border-dashed border-white/10 rounded-3xl flex flex-col items-center justify-center p-12 text-center group hover:border-primary/50 transition-all cursor-pointer relative overflow-hidden">
                        <img src="" class="absolute inset-0 w-full h-full object-contain p-8 group-hover:scale-105 transition-transform hidden" id="thumbnail-preview">
                        <div id="placeholder-icon" class="flex flex-col items-center gap-4">
                            <span class="material-symbols-outlined text-4xl text-white/10 group-hover:text-primary transition-colors">add_photo_alternate</span>
                            <p class="text-[10px] uppercase font-bold tracking-widest text-white/20">Upload Preview</p>
                        </div>
                        <input type="file" name="image" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewImage(event)">
                    </div>
                    <div class="px-2">
                        <p class="text-[10px] uppercase font-bold tracking-widest text-white/20 mb-3">Or provide Direct Link</p>
                        <input type="text" name="image_url" id="image_url" class="w-full bg-white/5 border border-white/10 rounded-xl px-4 py-3 text-xs text-white outline-none focus:border-primary transition-all" placeholder="https://..." oninput="previewImageUrl(this.value)">
                    </div>
                </div>
            </div>

            <div class="space-y-4">
                <div class="flex justify-between items-center px-2">
                    <label class="text-[10px] uppercase font-bold tracking-[0.4em] text-white/30">Gallery Vault</label>
                    <span class="text-[10px] text-primary font-bold uppercase tracking-widest cursor-pointer hover:underline">Add Assets</span>
                </div>
                <div class="grid grid-cols-2 gap-4">
                    @for($i=0; $i<4; $i++)
                    <div class="aspect-square bg-white/5 border border-white/10 rounded-2xl flex items-center justify-center group hover:border-primary/30 transition-all cursor-pointer relative overflow-hidden">
                        <img src="" class="absolute inset-0 w-full h-full object-contain p-4 hidden" id="gallery-preview-{{ $i }}">
                        <span class="material-symbols-outlined text-white/10 group-hover:text-primary/40" id="gallery-icon-{{ $i }}">add</span>
                        <input type="file" name="gallery[]" class="absolute inset-0 opacity-0 cursor-pointer" onchange="previewGallery(event, {{ $i }})">
                    </div>
                    @endfor
                </div>
            </div>
        </div>

        <!-- Right: Details -->
        <div class="lg:col-span-2 space-y-12">
            <div class="bg-surface-dark border border-white/10 rounded-[2rem] p-6 sm:p-8 lg:p-12 space-y-10">
                <div class="space-y-10">
                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest font-bold text-white/30 ml-1">Product Model / Title</label>
                            <input name="model" id="model" required class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 text-white focus:border-primary outline-none transition-all font-bold" placeholder="e.g., Royal Oak Perpetual" oninput="generateSlug(this.value)">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest font-bold text-white/30 ml-1">SEO URL Slug</label>
                            <input name="slug" id="slug" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 text-white focus:border-primary outline-none transition-all font-mono text-xs text-primary" placeholder="auto-generated-slug">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest font-bold text-white/30 ml-1">Legacy Brand</label>
                            <input name="brand" required class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 text-white focus:border-primary outline-none transition-all" placeholder="Audemars Piguet">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest font-bold text-white/30 ml-1">Market Valuation (USD)</label>
                            <input type="number" name="price" required class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 text-white focus:border-primary outline-none transition-all font-bold text-primary" placeholder="150000">
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest font-bold text-white/30 ml-1">Offer Label (Opt)</label>
                            <input name="offer_label" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 text-white focus:border-primary outline-none transition-all italic" placeholder="Limited Edition">
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 gap-8">
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest font-bold text-white/30 ml-1">Category</label>
                            <select name="category" required class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 text-white focus:border-primary outline-none transition-all">
                                <option value="Masterpieces">Masterpieces</option>
                                <option value="Heritage">Heritage</option>
                                <option value="Professional">Professional</option>
                                <option value="Artisans">Artisans</option>
                            </select>
                        </div>
                        <div class="space-y-2">
                            <label class="text-[10px] uppercase tracking-widest font-bold text-white/30 ml-1">Movement Type</label>
                            <select name="movement" required class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 text-white focus:border-primary outline-none transition-all">
                                <option value="Automatic">Automatic</option>
                                <option value="Mechanical">Mechanical</option>
                                <option value="Manual">Manual</option>
                            </select>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] uppercase tracking-widest font-bold text-white/30 ml-1">Editorial Narrative</label>
                        <textarea name="description" required rows="5" class="w-full bg-white/5 border border-white/10 rounded-xl px-6 py-4 text-white focus:border-primary outline-none transition-all resize-none font-light leading-relaxed"></textarea>
                    </div>
                </div>

                <!-- Features & Specs -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-12 pt-8 border-t border-white/5">
                    <div class="space-y-6">
                        <h4 class="text-[10px] uppercase tracking-[0.4em] font-bold text-white/30 px-2">Technical Specs</h4>
                        <div class="space-y-4">
                            <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 sm:items-center">
                                <span class="text-[10px] text-white/20 font-bold uppercase w-20">Case</span>
                                <input name="specs[caseSize]" required class="flex-1 bg-white/5 border border-white/10 rounded-lg px-4 py-3 sm:py-2 text-xs text-white outline-none focus:border-primary" placeholder="44mm">
                            </div>
                            <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 sm:items-center">
                                <span class="text-[10px] text-white/20 font-bold uppercase w-20">Bezel</span>
                                <input name="specs[bezel]" required class="flex-1 bg-white/5 border border-white/10 rounded-lg px-4 py-3 sm:py-2 text-xs text-white outline-none focus:border-primary" placeholder="Platinum">
                            </div>
                            <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 sm:items-center">
                                <span class="text-[10px] text-white/20 font-bold uppercase w-20">Strap</span>
                                <input name="specs[strap]" required class="flex-1 bg-white/5 border border-white/10 rounded-lg px-4 py-3 sm:py-2 text-xs text-white outline-none focus:border-primary" placeholder="Alligator">
                            </div>
                            <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 sm:items-center">
                                <span class="text-[10px] text-white/20 font-bold uppercase w-20">Water</span>
                                <input name="specs[waterResistance]" required class="flex-1 bg-white/5 border border-white/10 rounded-lg px-4 py-3 sm:py-2 text-xs text-white outline-none focus:border-primary" placeholder="100m">
                            </div>
                        </div>
                    </div>
                    <div class="space-y-6">
                        <h4 class="text-[10px] uppercase tracking-[0.4em] font-bold text-white/30 px-2">Hallmark Features</h4>
                        <div class="space-y-3" id="features-container">
                            <div class="flex gap-2">
                                <input name="features[]" class="flex-1 bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-primary" placeholder="e.g., Tourbillon">
                                <button type="button" onclick="this.parentElement.remove()" class="text-white/20 hover:text-red-500 transition-colors"><span class="material-symbols-outlined text-sm">remove_circle</span></button>
                            </div>
                            <button type="button" onclick="addFeature()" class="text-[10px] uppercase font-bold text-primary px-2 transition-all hover:tracking-widest">+ Add Hallmark</button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row justify-end gap-4 pt-12">
                    <a href="{{ route('admin.index') }}" class="px-10 py-5 rounded-xl border border-white/10 text-white/40 font-bold uppercase tracking-widest text-[10px] hover:bg-white/5 hover:text-white transition-all text-center">Cancel</a>
                    <button type="submit" class="px-10 py-5 rounded-xl bg-primary text-black font-bold uppercase tracking-widest text-[10px] hover:bg-white transition-all shadow-xl shadow-primary/20 text-center">
                        Archive Masterpiece
                    </button>
                </div>
            </div>
        </div>
    </form>
</div>

<script>
    function previewImageUrl(url) {
        if (!url) return;
        const preview = document.getElementById('thumbnail-preview');
        const placeholder = document.getElementById('placeholder-icon');
        preview.src = url;
        preview.classList.remove('hidden');
        placeholder.classList.add('hidden');
    }

    function previewImage(event) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('thumbnail-preview');
            const placeholder = document.getElementById('placeholder-icon');
            preview.src = reader.result;
            preview.classList.remove('hidden');
            placeholder.classList.add('hidden');
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    function previewGallery(event, index) {
        const reader = new FileReader();
        reader.onload = function() {
            const preview = document.getElementById('gallery-preview-' + index);
            const icon = document.getElementById('gallery-icon-' + index);
            preview.src = reader.result;
            preview.classList.remove('hidden');
            icon.classList.add('hidden');
        }
        reader.readAsDataURL(event.target.files[0]);
    }

    function addFeature() {
        const container = document.getElementById('features-container');
        const div = document.createElement('div');
        div.className = 'flex gap-2';
        div.innerHTML = `
            <input name="features[]" class="flex-1 bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-xs text-white outline-none focus:border-primary" placeholder="New Feature">
            <button type="button" onclick="this.parentElement.remove()" class="text-white/20 hover:text-red-500 transition-colors"><span class="material-symbols-outlined text-sm">remove_circle</span></button>
        `;
        container.insertBefore(div, container.lastElementChild);
    }

    function generateSlug(text) {
        const slug = text.toLowerCase()
            .replace(/[^\w ]+/g, '')
            .replace(/ +/g, '-');
        document.getElementById('slug').value = slug;
    }
</script>
@endsection
