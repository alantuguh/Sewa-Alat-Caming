<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Voucher;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class VoucherController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q'));

        $vouchers = Voucher::query()
            ->when($q, fn ($query, $search) => $query
                ->where(fn ($w) => $w
                    ->where('code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")))
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.vouchers.index', compact('vouchers', 'q'));
    }

    public function create(): View
    {
        return view('admin.vouchers.form');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['code'] = strtoupper($data['code']);
        $voucher = Voucher::query()->create($data);

        Activity::log('voucher.create', 'Voucher', $voucher->id, ['code' => $voucher->code]);

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher "'.$voucher->code.'" dibuat.');
    }

    public function edit(Voucher $voucher): View
    {
        return view('admin.vouchers.form', compact('voucher'));
    }

    public function update(Request $request, Voucher $voucher): RedirectResponse
    {
        $data = $this->validated($request, $voucher);
        $data['code'] = strtoupper($data['code']);

        $voucher->update($data);

        Activity::log('voucher.update', 'Voucher', $voucher->id, ['code' => $voucher->code]);

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher "'.$voucher->code.'" diperbarui.');
    }

    public function destroy(Voucher $voucher): RedirectResponse
    {
        $code = $voucher->code;
        $voucher->delete();

        Activity::log('voucher.destroy', 'Voucher', $voucher->id, ['code' => $code]);

        return redirect()->route('admin.voucher.index')->with('success', 'Voucher "'.$code.'" dihapus.');
    }

    private function validated(Request $request, ?Voucher $voucher = null): array
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:40', 'unique:vouchers,code'.($voucher ? ','.$voucher->id : '')],
            'name' => ['required', 'string', 'max:120'],
            'type' => ['required', 'in:percentage,amount'],
            'value' => ['required', 'integer', 'min:1'],
            'max_uses' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'per_user_limit' => ['nullable', 'integer', 'min:1', 'max:1000'],
            'min_booking_amount' => ['nullable', 'integer', 'min:0'],
            'starts_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
        ]);

        if (($data['type'] ?? null) === 'percentage' && (int) ($data['value'] ?? 0) > 100) {
            abort(422, 'Persentase diskon maksimal 100%.');
        }

        return $data;
    }
}
