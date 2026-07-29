@extends('area._base')
@push('head')
@endpush
@section('content')
    <a href="{{ url('cashier') }}" class="btn btn-warning shadow-sm btn-lg"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
    <div class="card shadow-sm border-0 mt-3">
        <div class="card-body">
            <a href="#" class="btn btn-primary shadow-sm btn-lg"><i class="fas fa-print me-2"></i>Cetak Struk</a>
            <div class="row mt-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm">
                        <table class="table">
                            <thead>
                                <tr>
                                    <th>Barang/Jasa</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Sub Total</th>
                                    <th>Potongan</th>
                                    <th>Total</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php
                                    $price_total = 0;
                                @endphp
                                @foreach ($transaction->list as $row)
                                    @php
                                        $total = $row->qty * $row->selling_price;
                                        $sub_total = $total - $row->discount;
                                        $price_total = $price_total + $sub_total;
                                    @endphp
                                    <tr>
                                        <td>{{ $row->name }}</td>
                                        <td>{{ idrFormat($row->selling_price) }}</td>
                                        <td>{{ $row->qty }}</td>
                                        <td>{{ idrFormat($total) }}</td>
                                        <td>{{ idrFormat($row->discount) }}</td>
                                        <td>{{ idrFormat($sub_total) }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="text-end">
                            <h5 class="me-4">{{ idrFormat($price_total, true) }}</h5>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="row gy-2">
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Status Pengerjaan</p>
                            <p class="text-muted m-0">{{ $transaction->status }}</p>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Nomor Plat</p>
                            <p class="text-muted m-0">{{ $transaction->plate_number ?? '-' }}</p>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Nama Pelanggan</p>
                            <p class="text-muted m-0">{{ $transaction->name ?? '-' }}</p>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Nomor Telepon</p>
                            <p class="text-muted m-0">{{ $transaction->phone ?? '-' }}</p>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Mekanik</p>
                            <p class="text-muted m-0">
                                @php
                                    if (count($transaction->mechanic) > 0 && $transaction->mechanic_id != null) {
                                        foreach ($transaction->mechanic as $val => $row) {
                                            echo $row->mechanic->mechanic_name;
                                            if ($val + 1 < count($transaction->mechanic)) {
                                                echo ', ';
                                            }
                                        }
                                    } else {
                                        '-';
                                    }
                                @endphp
                            </p>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Deskripsi</p>
                            <p class="text-muted m-0">{{ $transaction->description ?? '-' }}</p>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Bayar</p>
                            <p class="text-muted m-0">{{ idrFormat($transaction->pay, true) }}</p>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Kembalian</p>
                            <p class="text-muted m-0">{{ idrFormat($transaction->pay - $price_total, true) }}</p>
                        </div>
                        <div class="col-lg-6">
                            <p class="text-dark m-0">Status Transaksi</p>
                            <p class="text-muted m-0">{{ $transaction->pay - $price_total < 0 ? 'Belum Lunas' : 'Lunas' }}</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
@endpush
