@extends('area._base')
@push('head')
	<style>
		.text-small {
			font-size: 10px;
			margin: 0px;
			font-weight: 900;
		}

		.text-medium {
			font-size: 12px;
			margin: 0px;
			font-weight: 900;
		}
	</style>
@endpush
@section('content')
	<a class="btn btn-warning btn-lg shadow-sm"
		href="{{ $web['page'] == 'cashier' ? url('cashier') : url('transaction/detail/' . encryptString($transaction->id)) }}"><i
			class="fas fa-arrow-left me-2"></i> Kembali</a>
	<a class="btn btn-primary btn-lg ms-1 shadow-sm" href="javascript:;" onclick="printDiv()"><i
			class="fas fa-print me-2"></i>Cetak Struk</a>

	<div class="d-flex mt-4" id="print">
		<div class="bg-white px-3 py-3 shadow-sm" style="width: 58mm">
			<p class="fw-bold m-0 text-center" style="color:black;"><u>Sunrise Jaya Motor</u></p>
			<p class="text-small text-center" style="color:black;">{{ dateTimeFormatter($transaction->created_at) }}</p>
			<p class="text-small text-center" style="color:black;">{{ $transaction->code }}</p>
			<p class="m-0">-----------------------------</p>
			<table class="text-small">
				<tr>
					<td class="text-small" style="color:black;">Nomor Plat Motor</td>
					<td class="text-small" style="color:black;">:</td>
					<td class="text-small" style="color:black;">{{ $transaction->plate_number ?? '-' }}</td>
				</tr>
			</table>
			<p class="m-0" style="color:black;">-----------------------------</p>
			@php
				$sub_total = 0;
				$discount_total = 0;
				$total = 0;
			@endphp
			@foreach ($transaction->list as $index => $row)
				@php
					// Menghitung sub_total dengan aturan untuk service
					if ($row->type == 'service' && $row->qty > 1) {
					    $row->sub_total = $row->selling_price; // hanya 1x selling_price
					} else {
					    $row->sub_total = $row->selling_price * $row->qty;
					}

					// Menghitung total dan diskon
					$sub_total += $row->sub_total;
					$discount_total += $row->discount;
					$total += $row->sub_total - $row->discount;

					$brand_strip = $row->brand ? ' - ' : '';
				@endphp
				<div class="{{ $index + 1 < count($transaction->list) ? 'mb-2' : '' }}">
					<p class="text-small" style="color:black;">{{ $row->name . $brand_strip . $row->brand }}</p>
					<div class="d-flex justify-content-between">
						<p class="text-small" style="color:black;">
							@if ($row->type == 'service' && $row->qty > 1)
								{{ '1 X ' . idrFormat($row->selling_price) }}
							@else
								{{ $row->qty . ' X ' . idrFormat($row->selling_price) }}
							@endif
						</p>
						<p class="text-small" style="color:black;">{{ idrFormat($row->selling_price, true) }}</p>
					</div>
					@if ($row->discount != null || $row->discount > 0)
						<div class="d-flex justify-content-between">
							<p class="text-small" style="color:black;">Disc</p>
							<p class="text-small" style="color:black;">{{ idrFormat($row->discount, true) }}</p>
						</div>
					@endif
				</div>
			@endforeach
            <p class="m-0" style="color:black;">-----------------------------</p>
			<!-- Menampilkan total akhir -->
			<div class="d-flex justify-content-between">
				<p class="text-small" style="color:black;">Total</p>
				<p class="text-small" style="color:black;">{{ idrFormat($total, true) }}</p>
			</div>

			<div class="d-flex justify-content-between">
				<p class="text-small" style="color:black;">Bayar</p>
				<p class="text-small" style="color:black;">{{ idrFormat($transaction->pay, true) }}</p>
			</div>
			<div class="d-flex justify-content-between">
				<p class="text-small" style="color:black;">Kembali</p>
				<p class="text-small" style="color:black;">{{ idrFormat($transaction->pay - $total, true) }}</p>
			</div>
		</div>
	</div>
@endsection
@push('js')
	<script>
		function printDiv() {
			var printContents = document.getElementById('print').innerHTML;
			var originalContents = document.body.innerHTML;

			document.body.innerHTML = `
            <html>
                <head>
                    <style>
                        html{
                            color:black;
                        }
                        @media print {
                            @page {
                                size: auto;
                                margin: 0;
                            }
                            body {
                                margin: 0;
                                padding: 0;
                            }
                            #print {
                                width: 58mm;
                                overflow: hidden;
                            }
                                
                        }
                    </style>
                </head>
                <body>
                    ${printContents}
                </body>
            </html>`;

			window.print();

			document.body.innerHTML = originalContents;
		}
	</script>
@endpush
