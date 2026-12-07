<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Equipment;
use App\Support\Activity;
use App\Support\StockLedger;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipmentController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q')),
            'category_id' => $request->query('category_id'),
        ];

        $equipment = Equipment::query()
            ->with('category')
            ->search($filters['q'])
            ->when($filters['category_id'], fn ($q, $id) => $q->where('category_id', $id))
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.equipment.index', [
            'equipment' => $equipment,
            'categories' => Category::query()->orderBy('name')->get(),
            'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('admin.equipment.form', [
            'categories' => Category::query()->orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('equipment', 'public');
        }

        $equipment = Equipment::query()->create($data);

        if ((int) $equipment->total_stock > 0) {
            StockLedger::record($equipment, 'manual', (int) $equipment->total_stock, null, 'Stok awal saat pembuatan alat.');
        }

        if ($request->hasFile('gallery')) {
            $this->storeGallery($request, $equipment);
        }

        Activity::log('equipment.create', 'Equipment', $equipment->id, ['name' => $equipment->name]);

        return redirect()->route('admin.equipment.index')->with('success', 'Alat "'.$equipment->name.'" berhasil ditambahkan.');
    }

    public function edit(Equipment $equipment): View
    {
        return view('admin.equipment.form', [
            'equipment' => $equipment,
            'categories' => Category::query()->orderBy('name')->get(),
            'movements' => $equipment->stockMovements()->take(15)->get(),
            'gallery' => $equipment->images,
        ]);
    }

    public function update(Request $request, Equipment $equipment): RedirectResponse
    {
        $data = $this->validated($request, $equipment);

        $oldStock = (int) $equipment->total_stock;

        if ($request->hasFile('image')) {
            if ($equipment->image_path) {
                Storage::disk('public')->delete($equipment->image_path);
            }
            $data['image_path'] = $request->file('image')->store('equipment', 'public');
        }

        $equipment->update($data);

        $newStock = (int) $equipment->total_stock;
        if ($newStock !== $oldStock) {
            StockLedger::record(
                $equipment,
                'adjustment',
                $newStock - $oldStock,
                null,
                'Stok disesuaikan dari '.$oldStock.' menjadi '.$newStock.' oleh admin.',
            );
        }

        if ($request->hasFile('gallery')) {
            $this->storeGallery($request, $equipment);
        }

        Activity::log('equipment.update', 'Equipment', $equipment->id, [
            'name' => $equipment->name,
            'stock' => ['old' => $oldStock, 'new' => $newStock],
        ]);

        return redirect()->route('admin.equipment.index')->with('success', 'Alat "'.$equipment->name.'" berhasil diperbarui.');
    }

    public function destroy(Equipment $equipment): RedirectResponse
    {
        if ($equipment->bookingItems()->exists()) {
            return back()->with('error', 'Alat "'.$equipment->name.'" sudah dipakai di riwayat booking dan tidak bisa dihapus.');
        }

        if ($equipment->packageItems()->exists()) {
            return back()->with('error', 'Alat "'.$equipment->name.'" masih menjadi isi paket. Lepaskan dulu dari paketnya.');
        }

        if ($equipment->conditionReports()->exists()) {
            return back()->with('error', 'Alat "'.$equipment->name.'" memiliki laporan kondisi dan tidak bisa dihapus.');
        }

        if ($equipment->reviews()->exists()) {
            return back()->with('error', 'Alat "'.$equipment->name.'" memiliki ulasan pengguna dan tidak bisa dihapus.');
        }

        $name = $equipment->name;

        if ($equipment->image_path) {
            Storage::disk('public')->delete($equipment->image_path);
        }

        foreach ($equipment->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        // Riwayat pergerakan stok hanya milik alat ini (FK restrict), ikut terhapus.
        $equipment->stockMovements()->delete();

        $equipment->delete();

        Activity::log('equipment.destroy', 'Equipment', $equipment->id, ['name' => $name]);

        return redirect()->route('admin.equipment.index')->with('success', 'Alat "'.$name.'" dihapus.');
    }

    public function destroyImage(Equipment $equipment, int $imageId): RedirectResponse
    {
        $image = $equipment->images()->findOrFail($imageId);
        Storage::disk('public')->delete($image->path);
        $image->delete();

        Activity::log('equipment.image.destroy', 'Equipment', $equipment->id, ['image' => $imageId]);

        return back()->with('success', 'Gambar dihapus.');
    }

    private function storeGallery(Request $request, Equipment $equipment): void
    {
        foreach ($request->file('gallery') ?? [] as $index => $file) {
            $equipment->images()->create([
                'path' => $file->store('equipment/gallery', 'public'),
                'sort_order' => $index,
            ]);
        }
    }

    private function validated(Request $request, ?Equipment $equipment = null): array
    {
        $data = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120', 'unique:equipment,name'.($equipment ? ','.$equipment->id : '')],
            'description' => ['nullable', 'string', 'max:2000'],
            'total_stock' => ['required', 'integer', 'min:0', 'max:9999'],
            'daily_rate' => ['required', 'integer', 'min:0', 'max:100000000'],
            'deposit_amount' => ['required', 'integer', 'min:0', 'max:100000000'],
            'replacement_cost' => ['required', 'integer', 'min:0', 'max:1000000000'],
            'image' => ['nullable', 'file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'gallery' => ['nullable', 'array', 'max:5'],
            'gallery.*' => ['file', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        return $data;
    }
}
