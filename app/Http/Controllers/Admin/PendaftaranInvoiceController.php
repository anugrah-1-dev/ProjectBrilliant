<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PendaftaranProgramCamp;
use App\Models\PendaftaranProgramOffline;
use App\Models\PendaftaranProgramOnline;
use Carbon\Carbon;

class PendaftaranInvoiceController extends Controller
{
    public function online($id)
    {
        $pendaftaran = PendaftaranProgramOnline::with(['program', 'period'])->findOrFail($id);
        $programPrice = (float) ($pendaftaran->program->harga ?? 0);
        $accommodationPrice = (float) ($pendaftaran->akomodasi_harga ?? 0);
        $items = [
            ['description' => $pendaftaran->program->nama ?? 'Program', 'quantity' => 1, 'amount' => $programPrice],
        ];

        if ($accommodationPrice > 0) {
            $items[] = [
                'description' => 'Akomodasi ' . ($pendaftaran->akomodasi_tipe ?? ''),
                'quantity' => 1,
                'amount' => $accommodationPrice,
            ];
        }

        $total = (float) ($pendaftaran->subtotal ?? ($programPrice + $accommodationPrice));

        return $this->renderInvoice(
            $pendaftaran,
            $items,
            $total,
            $pendaftaran->program->nama ?? '-'
        );
    }

    public function offline($id)
    {
        $pendaftaran = PendaftaranProgramOffline::with([
            'program',
            'period',
            'transport',
            'caterings.cateringPackage',
            'laundries.laundryPackage',
            'holidays.holidayPackage',
        ])->findOrFail($id);

        $programPrice = (float) ($pendaftaran->program->harga ?? 0);
        $transportPrice = (float) ($pendaftaran->transport->price ?? 0);
        $accommodationPrice = (float) ($pendaftaran->akomodasi_harga ?? 0);
        $items = [
            ['description' => $pendaftaran->program->nama ?? 'Program', 'quantity' => 1, 'amount' => $programPrice],
        ];

        if ($transportPrice > 0) {
            $items[] = ['description' => 'Transportasi', 'quantity' => 1, 'amount' => $transportPrice];
        }
        if ($accommodationPrice > 0) {
            $items[] = [
                'description' => 'Akomodasi ' . ($pendaftaran->akomodasi_tipe ?? ''),
                'quantity' => 1,
                'amount' => $accommodationPrice,
            ];
        }

        $baseTotal = (float) ($pendaftaran->subtotal ?? ($programPrice + $transportPrice + $accommodationPrice));
        $addonsTotal = 0;

        foreach ($pendaftaran->caterings as $item) {
            $amount = (float) $item->harga;
            $items[] = [
                'description' => 'Catering - ' . ($item->cateringPackage->nama_paket ?? 'Paket'),
                'quantity' => $item->jumlah_porsi,
                'amount' => $amount,
            ];
            $addonsTotal += $amount;
        }

        foreach ($pendaftaran->laundries as $item) {
            $amount = (float) $item->harga;
            $items[] = [
                'description' => 'Laundry - ' . ($item->laundryPackage->nama_paket ?? 'Paket'),
                'quantity' => $item->jumlah,
                'amount' => $amount,
            ];
            $addonsTotal += $amount;
        }

        foreach ($pendaftaran->holidays as $item) {
            $amount = (float) $item->harga;
            $items[] = [
                'description' => 'Holiday - ' . ($item->holidayPackage->nama_paket ?? 'Paket'),
                'quantity' => $item->jumlah_peserta,
                'amount' => $amount,
            ];
            $addonsTotal += $amount;
        }

        return $this->renderInvoice(
            $pendaftaran,
            $items,
            $baseTotal + $addonsTotal,
            $pendaftaran->program->nama ?? '-'
        );
    }

    public function camp($id)
    {
        $pendaftaran = PendaftaranProgramCamp::with(['programCamp', 'period'])->findOrFail($id);
        $price = (float) getHargaDurasi($pendaftaran);
        $packageName = ucwords(str_replace('_', ' ', $pendaftaran->durasi_paket));
        $items = [
            [
                'description' => ($pendaftaran->programCamp->nama ?? 'Program Camp') . ' - ' . $packageName,
                'quantity' => 1,
                'amount' => $price,
            ],
        ];

        return $this->renderInvoice(
            $pendaftaran,
            $items,
            $price,
            $pendaftaran->programCamp->nama ?? '-'
        );
    }

    private function renderInvoice($pendaftaran, array $items, float $total, string $programName)
    {
        abort_unless($pendaftaran->status === 'diterima', 403, 'Invoice hanya dapat dicetak setelah pendaftaran disetujui.');

        $periodDate = $pendaftaran->period?->date;

        return view('admin.pendaftaran.invoice', [
            'pendaftaran' => $pendaftaran,
            'invoiceId' => sprintf('INV-%s-%s', $pendaftaran->trx_id, config('app.invoice_unique_code')),
            'programName' => $programName,
            'periodLabel' => $periodDate ? Carbon::parse($periodDate)->translatedFormat('d F Y') : '-',
            'items' => $items,
            'total' => $total,
        ]);
    }
}
