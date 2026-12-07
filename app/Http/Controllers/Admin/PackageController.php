<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Equipment;
use App\Models\Package;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;

class PackageController extends Controller
{
    public function index(): View
    {
        $packages = Package::query()->withCount('items')->orderBy('name')->paginate(10)->withQueryString();

        return view('admin.packages.index', compact('packages'));
    }

    public function create(): View
    {
        return view('admin.packages.form', [
            'equipment' => Equipment::query()->with('category')->orderBy('name')->get(),
            'selected' => [],
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $selected = $this->selectedMap($request);

        if ($selected === []) {
            return back()->withInput()->withErrors(['items' => 'Pilih minimal satu alat untuk isi paketnya.']);
        }

        $package = Package::query()->create(Arr::only($data, ['name', 'description', 'daily_rate']));
        $package->equipment()->sync($selected);

        Activity::log('package.create', 'Package', $package->id, ['name' => $package->name, 'alat' => count($selected)]);

        return redirect()->route('admin.package.index')->with('success', 'Paket "'.$package->name.'" berhasil ditambahkan.');
    }

    public function edit(Package $package): View
    {
        $selected = $package->items()->pluck('qty', 'equipment_id')->all();

        return view('admin.packages.form', [
            'package' => $package,
            'equipment' => Equipment::query()->with('category')->orderBy('name')->get(),
            'selected' => $selected,
        ]);
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $this->validated($request);
        $selected = $this->selectedMap($request);

        if ($selected === []) {
            return back()->withInput()->withErrors(['items' => 'Pilih minimal satu alat untuk isi paketnya.']);
        }

        $package->update(Arr::only($data, ['name', 'description', 'daily_rate']));
        $package->equipment()->sync($selected);

        Activity::log('package.update', 'Package', $package->id, ['name' => $package->name, 'alat' => count($selected)]);

        return redirect()->route('admin.package.index')->with('success', 'Paket "'.$package->name.'" berhasil diperbarui.');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $name = $package->name;
        $package->delete();

        Activity::log('package.destroy', 'Package', $package->id, ['name' => $name]);

        return redirect()->route('admin.package.index')->with('success', 'Paket "'.$name.'" dihapus.');
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:2000'],
            'daily_rate' => ['required', 'integer', 'min:0', 'max:100000000'],
            'items' => ['nullable', 'array'],
            'items.*' => ['exists:equipment,id'],
            'qty' => ['nullable', 'array'],
        ]);
    }

    private function selectedMap(Request $request): array
    {
        $checked = array_map('intval', (array) $request->input('items', []));
        $qty = (array) $request->input('qty', []);
        $map = [];

        foreach ($checked as $equipmentId) {
            $amount = max(1, min(999, (int) ($qty[$equipmentId] ?? 1)));
            $map[$equipmentId] = ['qty' => $amount];
        }

        return $map;
    }
}
