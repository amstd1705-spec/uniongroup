<?php

namespace App\Http\Controllers\Portal;

use App\Http\Controllers\Controller;
use App\Models\PaymentInvoice;
use App\Models\User;
use App\Support\SimpleXlsx;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class KeuanganDashboardController extends Controller
{
    public function index(Request $request): View
    {
        $tab = (string) $request->query('tab', 'ringkasan');
        if (! in_array($tab, ['ringkasan', 'tagihan', 'buat'], true)) {
            $tab = 'ringkasan';
        }

        if ($request->session()->has('errors')) {
            $errBag = $request->session()->get('errors');
            if ($errBag->hasAny(['payer_name', 'payer_email', 'category'])) {
                $tab = 'buat';
            }
        }

        $statusFilter = (string) $request->query('status', '');
        $search = trim((string) $request->query('q', ''));

        $baseQuery = PaymentInvoice::query()->with(['user', 'verifier']);

        $stats = [
            'verified_total' => (int) PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->sum('total_amount_idr'),
            'verified_count' => PaymentInvoice::where('status', PaymentInvoice::STATUS_VERIFIED)->count(),
            'pending_count' => PaymentInvoice::where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)->count(),
            'unpaid_count' => PaymentInvoice::where('status', PaymentInvoice::STATUS_UNPAID)->count(),
            'rejected_count' => PaymentInvoice::where('status', PaymentInvoice::STATUS_REJECTED)->count(),
            'total_count' => PaymentInvoice::count(),
        ];

        $pendingInvoices = PaymentInvoice::query()
            ->where('status', PaymentInvoice::STATUS_PENDING_VERIFICATION)
            ->orderByDesc('updated_at')
            ->get();

        $listQuery = clone $baseQuery;
        if ($statusFilter !== '') {
            $listQuery->where('status', $statusFilter);
        }
        if ($search !== '') {
            $listQuery->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('payer_name', 'like', "%{$search}%")
                    ->orWhere('payer_email', 'like', "%{$search}%")
                    ->orWhere('transfer_reference', 'like', "%{$search}%")
                    ->orWhere('unique_code', 'like', "%{$search}%");
            });
        }

        $invoices = $listQuery
            ->orderByRaw("CASE WHEN status = 'pending_verification' THEN 0 WHEN status = 'unpaid' THEN 1 WHEN status = 'rejected' THEN 2 ELSE 3 END")
            ->orderByDesc('updated_at')
            ->get();

        return view('portal.keuangan.index', [
            'tab' => $tab,
            'stats' => $stats,
            'pendingInvoices' => $pendingInvoices,
            'invoices' => $invoices,
            'statusFilter' => $statusFilter,
            'search' => $search,
            'categories' => PaymentInvoice::categoriesWithLiveRates(),
            'statuses' => PaymentInvoice::STATUSES,
            'methods' => PaymentInvoice::PAYMENT_METHODS,
            'participants' => User::where('role', User::ROLE_PESERTA)->orderBy('name')->get(),
        ]);
    }

    public function storeInvoice(Request $request): RedirectResponse
    {
        $allowedCategories = array_keys(PaymentInvoice::CATEGORIES);

        $validated = $request->validate([
            'user_id' => ['nullable', 'exists:users,id'],
            'payer_name' => ['required', 'string', 'max:255'],
            'payer_email' => ['required', 'email', 'max:255'],
            'phone_whatsapp' => ['nullable', 'string', 'max:40'],
            'affiliation' => ['nullable', 'string', 'max:255'],
            'category' => ['required', 'in:' . implode(',', $allowedCategories)],
            'payment_method' => ['required', 'in:' . implode(',', array_keys(PaymentInvoice::PAYMENT_METHODS))],
            'finance_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $meta = PaymentInvoice::resolveCategory($validated['category']);
        $uniqueCode = PaymentInvoice::generateUniqueCode();

        $invoice = PaymentInvoice::create([
            'user_id' => $validated['user_id'] ?: null,
            'payer_name' => $validated['payer_name'],
            'payer_email' => $validated['payer_email'],
            'phone_whatsapp' => $validated['phone_whatsapp'] ?? null,
            'affiliation' => $validated['affiliation'] ?? null,
            'category' => $validated['category'],
            'amount_usd' => $meta['usd'],
            'base_amount_idr' => $meta['idr'],
            'unique_code' => $uniqueCode,
            'total_amount_idr' => $meta['idr'] + $uniqueCode,
            'payment_method' => $validated['payment_method'],
            'status' => PaymentInvoice::STATUS_UNPAID,
            'finance_notes' => $validated['finance_notes'] ?? null,
        ]);

        return back()->with('portal_success', "Tagihan {$invoice->invoice_number} dibuat ({$invoice->formattedTotalIdr()}, kode unik +{$invoice->formattedUniqueCode()}).");
    }

    public function verifyInvoice(Request $request, PaymentInvoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'finance_notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $invoice->update([
            'status' => PaymentInvoice::STATUS_VERIFIED,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'finance_notes' => $validated['finance_notes'] ?: ($invoice->finance_notes ?: 'Pembayaran diverifikasi sesuai kode unik ' . $invoice->formattedUniqueCode() . '.'),
        ]);

        return back()->with('portal_success', "Tagihan {$invoice->invoice_number} ({$invoice->payer_name}) ditandai Terverifikasi Lunas.");
    }

    public function rejectInvoice(Request $request, PaymentInvoice $invoice): RedirectResponse
    {
        $validated = $request->validate([
            'finance_notes' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'finance_notes.required' => 'Tuliskan alasan penolakan agar peserta dapat memperbaiki konfirmasi transfer.',
        ]);

        $invoice->update([
            'status' => PaymentInvoice::STATUS_REJECTED,
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
            'finance_notes' => $validated['finance_notes'],
        ]);

        return back()->with('portal_success', "Tagihan {$invoice->invoice_number} ditolak dan dikembalikan ke peserta untuk konfirmasi ulang.");
    }

    public function destroyInvoice(PaymentInvoice $invoice): RedirectResponse
    {
        $code = $invoice->invoice_number;
        $invoice->delete();

        return back()->with('portal_success', "Tagihan {$code} telah dihapus.");
    }

    public function exportExcel(): Response
    {
        $headers = [
            'Nomor Tagihan',
            'Nama Pembayar',
            'Email',
            'WhatsApp',
            'Institusi',
            'Kategori',
            'Nominal USD',
            'Nominal Dasar (IDR)',
            'Kode Unik',
            'Total Transfer (IDR)',
            'Metode',
            'Referensi Transfer',
            'Tanggal Transfer',
            'Status',
            'Diverifikasi Oleh',
            'Waktu Verifikasi',
            'Catatan Keuangan',
        ];

        $rows = [];
        foreach (PaymentInvoice::with('verifier')->orderByDesc('created_at')->get() as $inv) {
            $rows[] = [
                (string) $inv->invoice_number,
                (string) $inv->payer_name,
                (string) $inv->payer_email,
                (string) ($inv->phone_whatsapp ?? ''),
                (string) ($inv->affiliation ?? ''),
                $inv->categoryLabel(),
                'US$ ' . $inv->amount_usd,
                (string) $inv->base_amount_idr,
                $inv->formattedUniqueCode(),
                (string) $inv->total_amount_idr,
                $inv->paymentMethodLabel(),
                (string) ($inv->transfer_reference ?? ''),
                $inv->transfer_date ? $inv->transfer_date->format('Y-m-d') : '',
                $inv->statusLabel(),
                (string) ($inv->verifier?->name ?? ''),
                $inv->verified_at ? $inv->verified_at->format('Y-m-d H:i') : '',
                (string) ($inv->finance_notes ?? ''),
            ];
        }

        $xlsx = SimpleXlsx::build('Laporan Keuangan ICSoLT', $headers, $rows);
        $filename = 'ICSoLT-Keuangan-' . now()->format('Y-m-d') . '.xlsx';

        return response($xlsx, 200, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Content-Length' => (string) strlen($xlsx),
        ]);
    }
}
