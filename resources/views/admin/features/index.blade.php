@extends('layouts.admin')

@section('content')
<div class="space-y-12">
    <header class="flex items-center justify-between">
        <div>
            <h1 class="text-4xl font-bold text-gray-900 dark:text-white tracking-tight">Why Us Features</h1>
            <p class="text-gray-400 dark:text-slate-400 font-medium mt-1">Manage the icons and content in the grid.</p>
        </div>
        <button onclick="toggleModal('feature-modal')" class="bg-[#E67E22] text-white px-8 py-4 rounded-2xl font-bold flex items-center gap-3 transition-all hover:bg-[#D35400] shadow-lg shadow-orange-500/20">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
            ADD FEATURE
        </button>
    </header>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
        @foreach($features as $feature)
        <div class="bg-white dark:bg-slate-800 p-8 rounded-[2.5rem] shadow-sm border border-gray-50 dark:border-slate-700 flex flex-col gap-6 group hover:shadow-xl transition-all duration-500">
            <div class="flex items-center justify-between">
                <div class="h-14 w-14 {{ $feature->bg_color }} {{ $feature->text_color }} rounded-2xl flex items-center justify-center bg-opacity-10 border border-current/10">
                    {!! $feature->icon_svg !!}
                </div>
                <div class="flex items-center gap-2">
                    <button onclick='editFeature(@json($feature))' class="h-10 w-10 bg-gray-50 dark:bg-slate-700 text-gray-400 hover:text-[#E67E22] rounded-xl flex items-center justify-center transition-colors">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" /></svg>
                    </button>
                    <form action="{{ route('admin.features.destroy', $feature) }}" method="POST" onsubmit="return confirm('Delete this feature?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="h-10 w-10 bg-gray-50 dark:bg-slate-700 text-gray-400 hover:text-red-500 rounded-xl flex items-center justify-center transition-colors">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                        </button>
                    </form>
                </div>
            </div>
            
            <div>
                <h3 class="text-xl font-bold text-gray-900 dark:text-white tracking-tight">{{ $feature->title }}</h3>
                <p class="text-gray-400 dark:text-slate-500 text-sm leading-relaxed mt-2 line-clamp-3">
                    {{ $feature->description }}
                </p>
            </div>

            <div class="pt-4 border-t border-gray-50 dark:border-slate-700 flex items-center justify-between uppercase tracking-widest text-[10px] font-black text-gray-400">
                <span>Order: {{ $feature->sort_order }}</span>
                <span class="{{ $feature->is_active ? 'text-green-500' : 'text-red-500' }}">{{ $feature->is_active ? 'Active' : 'Inactive' }}</span>
            </div>
        </div>
        @endforeach
    </div>
</div>

<!-- Feature Modal -->
<div id="feature-modal" class="fixed inset-0 z-[100] hidden">
    <div class="absolute inset-0 bg-black/60 backdrop-blur-sm transition-opacity" onclick="toggleModal('feature-modal')"></div>
    <div class="absolute top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 w-full max-w-2xl">
        <div class="bg-white dark:bg-slate-800 rounded-[3rem] p-12 shadow-2xl space-y-8">
            <header>
                <h2 id="modal-title" class="text-3xl font-black text-gray-900 dark:text-white uppercase tracking-tight">Add Feature</h2>
                <p class="text-gray-400 dark:text-slate-400 font-bold mt-1 uppercase tracking-widest text-xs">Why Work with Books Academy</p>
            </header>

            <form id="feature-form" action="{{ route('admin.features.store') }}" method="POST" class="space-y-6">
                @csrf
                <input type="hidden" name="_method" id="form-method" value="POST">
                
                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Title</label>
                        <input type="text" name="title" id="feature-title" required class="w-full bg-gray-50 dark:bg-slate-700 text-gray-900 dark:text-white px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#E67E22] transition-all font-bold">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Sort Order</label>
                        <input type="number" name="sort_order" id="feature-order" value="0" class="w-full bg-gray-50 dark:bg-slate-700 text-gray-900 dark:text-white px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#E67E22] transition-all font-bold">
                    </div>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Description</label>
                    <textarea name="description" id="feature-description" rows="3" required class="w-full bg-gray-50 dark:bg-slate-700 text-gray-900 dark:text-white px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#E67E22] transition-all font-bold"></textarea>
                </div>

                <div class="space-y-2">
                    <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">SVG Icon Code</label>
                    <textarea name="icon_svg" id="feature-svg" rows="4" required class="w-full bg-gray-50 dark:bg-slate-700 text-gray-900 dark:text-white px-6 py-4 rounded-2xl border-none font-mono text-xs focus:ring-2 focus:ring-[#E67E22] transition-all"></textarea>
                </div>

                <div class="grid grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Background Class (e.g. bg-orange-50)</label>
                        <input type="text" name="bg_color" id="feature-bg" class="w-full bg-gray-50 dark:bg-slate-700 text-gray-900 dark:text-white px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#E67E22] transition-all font-bold">
                    </div>
                    <div class="space-y-2">
                        <label class="text-[10px] font-black text-gray-400 uppercase tracking-widest px-1">Text Color Class (e.g. text-[#E67E22])</label>
                        <input type="text" name="text_color" id="feature-text" class="w-full bg-gray-50 dark:bg-slate-700 text-gray-900 dark:text-white px-6 py-4 rounded-2xl border-none focus:ring-2 focus:ring-[#E67E22] transition-all font-bold">
                    </div>
                </div>

                <div class="flex items-center gap-4 pt-4">
                    <button type="submit" class="flex-1 bg-[#E67E22] text-white py-5 rounded-[1.5rem] font-black text-xs uppercase tracking-widest hover:bg-[#D35400] transition-all shadow-xl shadow-orange-500/20 active:scale-95">Save Changes</button>
                    <button type="button" onclick="toggleModal('feature-modal')" class="px-10 bg-gray-50 dark:bg-slate-700 text-gray-400 py-5 rounded-[1.5rem] font-black text-xs uppercase tracking-widest hover:bg-gray-100 dark:hover:bg-slate-600 transition-all active:scale-95">Cancel</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function toggleModal(id) {
        const modal = document.getElementById(id);
        modal.classList.toggle('hidden');
        if(modal.classList.contains('hidden')) {
            document.getElementById('feature-form').reset();
            document.getElementById('form-method').value = 'POST';
            document.getElementById('modal-title').textContent = 'Add Feature';
            document.getElementById('feature-form').action = "{{ route('admin.features.store') }}";
        }
    }

    function editFeature(feature) {
        document.getElementById('modal-title').textContent = 'Edit Feature';
        document.getElementById('form-method').value = 'PUT';
        document.getElementById('feature-form').action = `/admin/features/${feature.id}`;
        
        document.getElementById('feature-title').value = feature.title;
        document.getElementById('feature-order').value = feature.sort_order;
        document.getElementById('feature-description').value = feature.description;
        document.getElementById('feature-svg').value = feature.icon_svg;
        document.getElementById('feature-bg').value = feature.bg_color;
        document.getElementById('feature-text').value = feature.text_color;
        
        toggleModal('feature-modal');
    }
</script>
@endsection
