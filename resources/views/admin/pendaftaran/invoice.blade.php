@extends('adminlte::page')

@section('title', 'Invoice Pendaftaran')

@section('content_header')
    <div class="d-flex justify-content-between align-items-center no-print">
        <h1>Invoice Pendaftaran</h1>
        <button type="button" class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print mr-1"></i> Cetak Invoice
        </button>
    </div>
@stop

@section('content')
    <div class="invoice-sheet">
        <div class="d-flex justify-content-between border-bottom pb-3 mb-4">
            <div>
                <h2 class="mb-1">INVOICE</h2>
                <div>ID Invoice: <strong>{{ $invoiceId }}</strong></div>
                <div>No. Transaksi: <strong>{{ $pendaftaran->trx_id }}</strong></div>
            </div>
            <div class="text-right">
                <div>Tanggal: {{ $pendaftaran->created_at->format('d/m/Y') }}</div>
                <span class="badge badge-success">Disetujui</span>
            </div>
        </div>

        <div class="row mb-4">
            <div class="col-sm-6">
                <h5>Ditagihkan kepada</h5>
                <div><strong>{{ $pendaftaran->nama_lengkap }}</strong></div>
                <div>{{ $pendaftaran->email ?? '-' }}</div>
                <div>{{ $pendaftaran->no_hp ?? '-' }}</div>
            </div>
            <div class="col-sm-6">
                <h5>Detail Pendaftaran</h5>
                <div>{{ $programName }}</div>
                <div>Periode: {{ $periodLabel }}</div>
            </div>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Deskripsi</th>
                    <th class="text-center">Jumlah</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item['description'] }}</td>
                        <td class="text-center">{{ $item['quantity'] }}</td>
                        <td class="text-right">Rp {{ number_format($item['amount'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <th colspan="2" class="text-right">Total</th>
                    <th class="text-right">Rp {{ number_format($total, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>
    </div>
@stop

@section('css')
    <style>
        @media print {
            .main-sidebar,
            .main-header,
            .main-footer,
            .content-header,
            .no-print {
                display: none !important;
            }

            .content-wrapper {
                margin-left: 0 !important;
            }

            .invoice-sheet {
                padding: 0;
            }
        }
    </style>
@stop
