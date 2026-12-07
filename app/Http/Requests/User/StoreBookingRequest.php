<?php

namespace App\Http\Requests\User;

use App\Models\Equipment;
use App\Models\Package;
use App\Services\AvailabilityService;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Collection;
use Illuminate\Validation\Validator;

class StoreBookingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'mode' => ['required', 'in:items,package'],
            'package_id' => ['nullable', 'required_if:mode,package', 'integer', 'exists:packages,id'],
            'items' => ['exclude_if:mode,package', 'nullable', 'required_if:mode,items', 'array', 'min:1'],
            'items.*.equipment_id' => ['required_with:items', 'integer', 'exists:equipment,id'],
            'items.*.qty' => ['required_with:items', 'integer', 'min:1', 'max:99'],
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'contact_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'contact_phone' => ['required', 'string', 'max:20'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty() || ! $this->hasDateRange()) {
                return;
            }

            $this->checkStock($validator);
        });
    }

    private function hasDateRange(): bool
    {
        return $this->filled('start_date') && $this->filled('end_date');
    }

    private function checkStock(Validator $validator): void
    {
        $availability = app(AvailabilityService::class);
        $start = $this->string('start_date')->toString();
        $end = $this->string('end_date')->toString();

        $lines = $this->normalizeLines();
        $equipment = $this->resolveEquipment($lines->pluck('equipment_id'));

        foreach ($lines as $line) {
            $item = $equipment->get($line['equipment_id']);
            if (! $item) {
                $validator->errors()->add('items', 'Ada alat yang tidak ditemukan.');

                continue;
            }

            $available = $availability->available($item, $start, $end);
            if ($line['qty'] > $available) {
                $validator->errors()->add('items', "Stok {$item->name} tersedia {$available} unit pada tanggal tersebut.");
            }
        }
    }

    /**
     * Baris item bisa berasal dari mode manual atau isi paket.
     */
    public function normalizeLines(): Collection
    {
        if ($this->input('mode') === 'package') {
            /** @var Package|null $package */
            $package = Package::query()->find($this->input('package_id'));
            if (! $package) {
                return collect();
            }

            return $package->items()->get()->map(fn ($item) => [
                'equipment_id' => (int) $item->equipment_id,
                'qty' => (int) $item->qty,
            ]);
        }

        return collect($this->input('items'))
            ->filter(fn ($item) => filled($item['equipment_id'] ?? null) && (int) ($item['qty'] ?? 0) > 0)
            ->map(fn ($item) => ['equipment_id' => (int) $item['equipment_id'], 'qty' => (int) $item['qty']])
            ->values();
    }

    public function resolveEquipment(Collection $ids): Collection
    {
        if ($ids->isEmpty()) {
            return collect();
        }

        return Equipment::query()->whereIn('id', $ids)->active()->get()->keyBy('id');
    }
}
