@csrf
<div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
    <div>
        <label class="mb-1 block text-sm font-medium">Kategori</label>
        <select name="category_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            @foreach($categories as $category)
                <option value="{{ $category->id }}" @selected(old('category_id', $product->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Nama Produk</label>
        <input type="text" name="name" value="{{ old('name', $product->name ?? '') }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Harga (Rp)</label>
        <input type="number" name="price" min="0" step="1" value="{{ old('price', $product->price ?? 0) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Stok</label>
        <input type="number" name="stock" min="0" step="1" value="{{ old('stock', $product->stock ?? 0) }}" required
               class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Status</label>
        <select name="status" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">
            <option value="aktif" @selected(old('status', $product->status ?? 'aktif') === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected(old('status', $product->status ?? '') === 'nonaktif')>Nonaktif</option>
        </select>
    </div>
    <div>
        <label class="mb-1 block text-sm font-medium">Foto Produk (opsional, maks 2 MB)</label>
        <input type="file" name="image" accept="image/*" class="w-full text-sm">
        @if(!empty($product->image_path))
            <img src="{{ asset('storage/'.$product->image_path) }}" class="mt-2 h-20 rounded-lg object-cover">
        @endif
    </div>
    <div class="sm:col-span-2">
        <label class="mb-1 block text-sm font-medium">Deskripsi</label>
        <textarea name="description" rows="3" class="w-full rounded-lg border border-slate-300 px-3 py-2.5 text-sm focus:border-brand-500 focus:outline-none">{{ old('description', $product->description ?? '') }}</textarea>
    </div>
</div>
