<x-panel-layout :heading="isset($voucher) ? 'Edit Voucher' : 'Voucher Baru'" :title="isset($voucher) ? 'Edit Voucher' : 'Voucher Baru'">
    <div class="max-w-xl">
        <a href="{{ route('admin.voucher.index') }}" class="link-forest text-sm font-semibold">← Kembali ke daftar voucher</a>

        <form method="POST" action="{{ isset($voucher) ? route('admin.voucher.update', $voucher) : route('admin.voucher.store') }}"
              class="glass sheen mt-4 space-y-4 p-5">
            @csrf
            @if (isset($voucher)) @method('PUT') @endif

            <div>
                <label class="form-label">Kode *</label>
                <input type="text" name="code" value="{{ old('code', $voucher->code ?? '') }}" required maxlength="40"
                       class="field uppercase" placeholder="MIS. CAMPING10">
                @error('code') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="form-label">Nama *</label>
                <input type="text" name="name" value="{{ old('name', $voucher->name ?? '') }}" required maxlength="120" class="field">
                @error('name') <p class="form-error">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Tipe *</label>
                    <select name="type" id="voucher-type" class="field" required>
                        <option value="percentage" @selected(old('type', $voucher->type ?? '') === 'percentage')>Persen (%)</option>
                        <option value="amount" @selected(old('type', $voucher->type ?? '') === 'amount')>Nominal (Rp)</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Nilai *</label>
                    <input type="number" name="value" value="{{ old('value', $voucher->value ?? '') }}" min="1" required class="field">
                    @error('value') <p class="form-error">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-3">
                <div>
                    <label class="form-label">Batas pakai</label>
                    <input type="number" name="max_uses" value="{{ old('max_uses', $voucher->max_uses ?? '') }}" min="1" class="field" placeholder="∞">
                </div>
                <div>
                    <label class="form-label">Batas/user</label>
                    <input type="number" name="per_user_limit" value="{{ old('per_user_limit', $voucher->per_user_limit ?? '') }}" min="1" class="field">
                </div>
                <div>
                    <label class="form-label">Min. total</label>
                    <input type="number" name="min_booking_amount" value="{{ old('min_booking_amount', $voucher->min_booking_amount ?? 0) }}" min="0" class="field">
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="form-label">Berlaku mulai</label>
                    <input type="date" name="starts_at" value="{{ old('starts_at', isset($voucher) && $voucher->starts_at ? $voucher->starts_at->format('Y-m-d') : '') }}" class="field">
                </div>
                <div>
                    <label class="form-label">Berakhir</label>
                    <input type="date" name="expires_at" value="{{ old('expires_at', isset($voucher) && $voucher->expires_at ? $voucher->expires_at->format('Y-m-d') : '') }}" class="field">
                </div>
            </div>
            @error('expires_at') <p class="form-error">{{ $message }}</p> @enderror

            <div class="flex justify-end gap-3 pt-2">
                <a href="{{ route('admin.voucher.index') }}" class="btn btn-secondary">Batal</a>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</x-panel-layout>
