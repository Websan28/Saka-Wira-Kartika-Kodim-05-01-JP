<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class KasPaymentController extends Controller
{
    /**
     * Peserta mengunggah foto screenshot bukti pembayaran kas mingguan.
     */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'period_month' => ['required', 'regex:/^\d{4}-\d{2}$/'],
            'weeks' => ['required', 'array', 'min:1'],
            'weeks.*' => ['in:W1,W2,W3,W4'],
            'method' => ['required', 'string', 'max:60'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($data['method'] !== 'Tunai ke Bendahara' && ! $request->hasFile('proof_image')) {
            return back()->withErrors(['proof_image' => 'Foto screenshot bukti pembayaran wajib diunggah.']);
        }

        $path = $request->hasFile('proof_image')
            ? $request->file('proof_image')->store('kas_proofs', 'public')
            : null;

        $weeklyRate = (int) (DB::table('kas_settings')->where('angkatan', $request->user()->angkatan)->value('weekly_rate') ?? 5000);

        DB::table('kas_payments')->insert([
            'user_id' => $request->user()->id,
            'period_month' => $data['period_month'],
            'weeks_json' => json_encode(array_values($data['weeks'])),
            'amount' => count($data['weeks']) * $weeklyRate,
            'method' => $data['method'],
            'proof_image_path' => $path,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Foto bukti pembayaran kas terkirim untuk diverifikasi Bendahara.');
    }

    /**
     * Bendahara / Ketua / Super Admin menyetujui atau menolak pembayaran kas.
     */
    public function verify(Request $request, int $paymentId): RedirectResponse
    {
        $request->validate(['decision' => ['required', 'in:paid,rejected']]);

        DB::table('kas_payments')->where('id', $paymentId)->update([
            'status' => $request->input('decision'),
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'updated_at' => now(),
        ]);

        AuditLog::record(
            $request->user()->id,
            'Kas',
            "Memverifikasi pembayaran kas #{$paymentId} dengan status: {$request->input('decision')}.",
            $request->ip()
        );

        return back()->with('success', 'Status pembayaran kas berhasil diperbarui.');
    }
    /**
     * Bendahara / Ketua / Super Admin mencatat pengeluaran kas organisasi.
     */
    public function storeExpense(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'expense_date' => ['required', 'date'],
            'description' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:80'],
            'amount' => ['required', 'integer', 'min:1000'],
        ]);

        DB::table('kas_expenses')->insert([
            ...$data,
            'recorded_by' => $request->user()->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        AuditLog::record(
            $request->user()->id,
            'Kas',
            "Mencatat pengeluaran kas: {$data['description']} (Rp " . number_format($data['amount'], 0, ',', '.') . ').',
            $request->ip()
        );

        return back()->with('success', 'Pengeluaran kas berhasil dicatat.');
    }
}
