@extends('area._base')

@push('head')
@endpush

@section('content')
	<link href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css" rel="stylesheet">
	<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
	<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">


	<style>
		#datepicker {
			right: 20px;
			width: 250px;
			padding: 10px;
			font-size: 16px;
		}

		/* Add this to your CSS file or within a <style> tag in your Blade template */
		.table-uniform th,
		.table-uniform td {
			width: 50%;
			text-align: justify;
		}

		/* Alternate row colors */
		.table-uniform tbody tr:nth-child(odd) {
			background-color: #f2f2f2;
			/* Light gray for odd rows */
		}

		.table-uniform tbody tr:nth-child(even) {
			background-color: #e6f7ff;
			/* Light blue for even rows */
		}

		/* Ensure the header has a different background */
		.table-uniform thead th {
			background-color: #cccccc;
			/* Light gray for header */
		}

		/* Gaya untuk elemen <th> yang bisa diklik */
		.clickable-total {
			cursor: pointer;
			/* Menunjukkan bahwa elemen bisa diklik */
			background-color: #f8f9fa;
			/* Warna latar belakang yang berbeda */
			transition: background-color 0.3s;
			/* Efek transisi warna latar belakang */
		}

		.clickable-total:hover {
			background-color: #e9ecef;
			/* Warna latar belakang saat hover */
		}

		.clickable:active {
			background-color: #dee2e6;
			/* Warna latar belakang saat diklik */
		}

		.clickable {
			cursor: pointer;
			/* Menunjukkan bahwa elemen bisa diklik */
			background-color: #f8f9fa;
			/* Warna latar belakang yang berbeda */
			transition: background-color 0.3s;
			/* Efek transisi warna latar belakang */
		}

		.clickable:hover {
			background-color: #e9ecef;
			/* Warna latar belakang saat hover */
		}

		.clickable:active {
			background-color: #dee2e6;
			/* Warna latar belakang saat diklik */
		}

		/* Custom table styling */
		.custom-table {
			background-color: white;
			/* Table background color */
		}

		.custom-table thead th {
			background-color: #007bff;
			/* Blue background for table header */
			color: white;
			/* White text color */
		}

		.custom-table tbody tr:nth-child(odd) {
			background-color: #f8f9fa;
			/* Light grey background for odd rows */
		}

		.custom-table tbody tr:nth-child(even) {
			background-color: white;
			/* White background for even rows */
		}

		/* Optionally, you can also style clickable cells */
		.custom-table .clickable {
			cursor: pointer;
		}

		#start_date,
		#end_date {
			width: 150px;
			padding: 10px;
			font-size: 16px;
			margin-right: 10px;
		}

		.page-item .page-link:hover {
			background-color: #4361ee !important;
			color: white !important;
		}

		.page-item.active .page-link {
			background-color: #4361ee !important;
			color: white !important;
		}

		.page-item.next:not(.disabled) .page-link,
		.page-item.previous:not(.disabled) .page-link {
			background: #4361ee !important;
			color: white !important;
		}

		.nav-tabs .nav-link.active {
			color: white;
			background-color: #4361EE;
			border-color: #4361EE;
			border-top-left-radius: 7px !important;
			border-top-right-radius: 7px !important;
		}

		#recapModalpurchase .modal-body {
   		 padding-top: 5px; /* Kurangi jarak atas isi modal */
		}

		#recapModalpurchase table.table1 tr.bg-light td {
		font-size: 1rem; /* Bisa dibesarkan sesuai keinginan */
		font-weight: bold;
		padding-top: 4px; /* Kurangi jarak dalam cell */
		padding-bottom: 4px;
		}
		.sub-header-custom th {
			background-color:  #f1f6ff  !important; /* Biru Bootstrap */
			font-weight: 600 !important;
			color:bl !important; /* Teks putih biar kontras */
		}

        
	</style>

	<form action="{{ url('report') }}">
		<div class="row align-items-end mb-4">
			<div class="col-lg-2 form-group">
				<label class="text-white">Tanggal Awal</label>
				<input class="form-control" name="date_start" type="date" value="{{ $date_start }}" required>
			</div>
			<div class="col-lg-2 form-group">
				<label class="text-white">Tanggal Akhir</label>
				<input class="form-control" name="date_end" type="date" value="{{ $date_end }}" required>
			</div>
			<div class="col-lg-2">
				<button class="btn text-primary btn-lg shadow-sm" style="background-color: white;" type="submit">Lihat Data</button>
			</div>
		</div>
	</form>

	@isset($recap)
		<div class="card border-0 shadow-sm">
			<div class="card-body pb-0">
				<!-- Pendapatan Table -->
				<div class="table-responsive">
					<label class="fs-5 fw-bold w-100 mb-4 p-3 px-4" for="" style="background-color: #EFF4FF;">Pendapatan</label>
					<table class="table-uniform table">
						@foreach ($statistic as $year => $row)
							<thead>
								<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Transaksi Penjualan</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3" data-bs-toggle="modal"
										data-bs-target="#recapModaltransaction" style="color: blue;">
										{{ idrFormat($row['transaction_total_price'], true) }}
										<i class="bi bi-search ms-2"></i> 
									</th>
									{{--<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Total kontribusi barang</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3" data-bs-toggle="modal"
										data-bs-target="#recapModaltransaction" style="color: blue;">
										{{ idrFormat($row['total_kontribusi_barang'], true) }}
									</th>
									
									<tr>
									{{--<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Total penjualan jasa</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalpurchase" style="color: blue;">
										{{ idrFormat($row['total_service_sales'], true) }}
									</th>
									</tr>
									<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Jumlah transaksi</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalpurchase" style="color: blue;">
										{{ idrFormat($row['transaction'], true) }}
									</th>
									</tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Total Penjualan Barang</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalpurchase" style="color: blue;">
										{{ idrFormat($row['total_item_sales'], true) }}
									</th>
								</tr>
								<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">untung barang</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalpurchase" style="color: blue;">
										{{ idrFormat($row['capital_item'], true) }}
									</th>
								</tr>--}}
								</tr>
							</thead>
						@endforeach
					</table>
								
				</div>
			</div>
<!--pengeluaran Table-->
			<div class="card border-0 shadow-sm">
			<div class="card-body pb-0">
				<!-- Pendapatan Table -->
				<div class="table-responsive">
					<label class="fs-5 fw-bold w-100 mb-4 p-3 px-4" for="" style="background-color: #EFF4FF;">Pengeluaran</label>
					<table class="table-uniform table">
						@foreach ($statistic as $year => $row)
							<thead>
								<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Pembelian Barang</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3" data-bs-toggle="modal"
										data-bs-target="#recapModalpurchase" style="color: blue;">
										{{ idrFormat($row['purchase_total_price'], true) }}
										<i class="bi bi-search ms-2"></i> 
									</th>
									{{--<th class="fs-5 fw-bold bg-transparent p-3 px-4">total Penjualan barang-pembelian barang</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3" data-bs-toggle="modal"
										data-bs-target="#recapModalpurchase" style="color: blue;">
										{{ idrFormat($row['gross_profit'], true) }}
									</th>--}}
								</tr>
							</thead>
						@endforeach
					</table>
				</div>
			</div>

			


			<!-- Modal transaction -->
			<div class="modal fade" id="recapModaltransaction" aria-labelledby="recapModalLabeltransaction" aria-hidden="true" tabindex="-1">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header bg-white">
							<h5 class="modal-title" id="recapModalLabeltransaction">Transaksi Penjualan Tahun {{ $year }}</h5>
							<button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
								<i class="fas fa-times"></i>
							</button>

						</div>
						<div class="modal-body">
							<table class="table2" id="transaction_table">
								<thead>
								{{--  	<tr>
										<th>#</th>
										<th>Kode</th>
                                        <th>Nomor Plat Motor</th>
										<th>Total Harga</th>
										
									</tr>--}}
								</thead>
								<!-- Isi tabel akan ditambahkan di sini -->
							</table>
						</div>
					</div>
				</div>
			</div>
			<!-- End Modal transaction -->
			<div class="card-body pt-0">
				<!-- Laba Bersih Table -->
				<div class="table-responsive">
					<table class="table-uniform table">
						@foreach ($statistic as $year => $row)
							<thead>
								<tr style="background-color: #EFF4FF;">
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Laba Bersih</th>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">{{ idrFormat($row['Gross_Profit'], true) }}</th>
								</tr>
							</thead>
						@endforeach
					</table>
				</div>
			</div>
		</div>
			<!-- Modal Total bonus -->
			<div class="modal fade" id="recapModalBonus" aria-labelledby="recapModalLabel" aria-hidden="true" tabindex="-1">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header bg-white">
							<h5 class="modal-title" id="recapModalLabel">Bonus Mekanik Tahun {{ $year }}</h5>
							<button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
								<i class="fas fa-times"></i>
							</button>

						</div>
						<div class="modal-body">
							<table class="table">
							<thead>
								<tr>
								
									<th>Tahun</th>
									<th>Mekanik</th>
									<th>Bonus Barang</th>
									<th>Bonus Jasa</th>
									<th>Total Bonus</th>
								</tr>
							</thead>
							<tbody>
								@php $grandTotalBonus = 0; @endphp

								@foreach ($statistic as $row)
									@forelse ($row['bonus_kontribusi_barang'] ?? [] as $mechanicId => $bonus_barang)
										@php
											$bonus_jasa = $row['bonus_kontribusi_jasa'][$mechanicId] ?? 0;
											$totalBonus = $bonus_barang + $bonus_jasa;
											$grandTotalBonus += $totalBonus;
											$mechanic_name = $row['mechanic_name'][$mechanicId] ?? 'Tidak diketahui';
      
										@endphp
										<tr>
											
											<td>
											{{ ($date_start)}}
											-
											{{ ($date_end)}}
										</td>

											 <td>{{ $mechanic_name }}</td>
											<td>{{ idrFormat($bonus_barang, true, 0) }}</td>
											<td>{{ idrFormat($bonus_jasa, true, 0) }}</td>
											<td>{{ idrFormat($totalBonus, true, 0) }}</td>
										</tr>
									@empty
										<tr>
											<td colspan="5" class="text-center">Tidak ada bonus untuk periode yang dipilih.</td>
										</tr>
									@endforelse
								@endforeach
							</tbody>
							<tfoot>
								<tr style="font-weight: bold;">
									<td colspan="4" class="text-end">Total Seluruh Bonus:</td>
									<td>{{ idrFormat($grandTotalBonus, true, 0) }}</td>
								</tr>
							</tfoot>
							

						</table>
						</div>
					</div>
				</div>
			</div>
			<!-- End Modal Bonus -->



			{{--  <div class="card-body py-0">
				<!-- Gaji Mekanik Table -->
				<div class="table-responsive">
					<label class="fs-5 fw-bold w-100 mb-4 p-3 px-4" for="" style="background-color: #EFF4FF;">Gaji Mekanik</label>
					<table class="table-uniform table">
						@foreach ($statistic as $row)
							<thead>
								{{--<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Total Bonus</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalBonus" style="color: blue;">
										{{ idrFormat($row['bonus_total'], true) }}
									</th>
								</tr>--}}
								{{--<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Barang</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalpurchase" style="color: blue;">
										{{ idrFormat($row['item_bonus'], true) }}
									</th>
								</tr>
								<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Jasa</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalpurchase" style="color: blue;">
										{{ idrFormat($row['service_bonus'], true) }}
									</th>
								</tr>
								<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Total Gaji  per Bulan</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalsalary" style="color: blue;">
										{{ idrFormat($row['total_salary'], true) }}
										<i class="bi bi-search ms-2"></i> 
									</th>
								</tr>
								<tr>
									<th class="fs-5 fw-bold bg-transparent p-3 px-4">Total bonus</th>
									<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
										data-bs-target="#recapModalBonus" style="color: blue;">
										{{ idrFormat($row['bonus_total'], true) }}
										<i class="bi bi-search ms-2"></i> 
									</th>
								</tr>
								<tr>
								</thead>
								@endforeach
								</table>
								</div>
								</div>

			<div class="card-body py-0">
				<!-- Bonus per mekanik Table -->
				<div class="table-responsive">
					<label class="fs-5 fw-bold w-100 mb-4 p-3 px-4" for="" style="background-color: #EFF4FF;">Total Bonus Per mekanik</label>
					<table class="table-uniform table">
						@foreach ($statistic as $row)
							<thead>
															
					@php $grandTotalBonus = 0; @endphp

					@foreach ($statistic as  $row)
						@forelse ($row['bonus_kontribusi_barang'] ?? [] as $mechanicId => $kontribusi_barang)
							@php
								$kontribusi_jasa = $row['bonus_kontribusi_jasa'][$mechanicId] ?? 0;
								$totalBonus = $kontribusi_barang + $kontribusi_jasa;
								$grandTotalBonus += $totalBonus;
								$mechanic_name = $row['mechanic_name'][$mechanicId] ?? 'Tidak diketahui';
							@endphp
							<tr>
								<th class="fs-5 fw-bold bg-transparent p-3 px-4">{{ $mechanic_name }}</th>
								<th class="clickable fs-5 fw-bold bg-transparent p-3 px-4" data-bs-toggle="modal"
									data-bs-target="#recapModalBonuspermekanik{{ $mechanicId }}" style="color: blue;">
									{{ idrFormat($totalBonus, true) }}
									<i class="bi bi-search ms-2"></i>
								</th>
							</tr>
						@empty
							<tr>
								<th colspan="2" class="text-center">Tidak ada bonus untuk periode yang dipilih.</th>
							</tr>
						@endforelse
					@endforeach	
					<tr>
					</thead>
					@endforeach
					</table>
					</div>
					</div>--}}

<!-- Modal bonus per mekanik -->
					@foreach ($statistic as $year => $row)
			@foreach ($row['bonus_kontribusi_barang'] ?? [] as $mechanicId => $bonus_barang)
				@php
					$bonus_jasa = $row['bonus_kontribusi_jasa'][$mechanicId] ?? 0;
					$totalBonus = $bonus_barang + $bonus_jasa;
					$kontribusi_barang = $row['kontribusi_barang'][$mechanicId] ?? 0;
					$kontribusi_jasa = $row['kontribusi_jasa'][$mechanicId] ?? 0;
					$mechanic_name = $row['mechanic_name'][$mechanicId] ?? 'Tidak diketahui';
				@endphp

        <div class="modal fade" id="recapModalBonuspermekanik{{ $mechanicId }}" tabindex="-1" aria-labelledby="recapModalLabel{{ $mechanicId }}" aria-hidden="true">
            <div class="modal-dialog modal-xl">
                <div class="modal-content">
                    <div class="modal-header bg-white">
                        <h5 class="modal-title" id="recapModalLabel{{ $mechanicId }}">Bonus Mekanik {{ $mechanic_name }} Tahun {{ $year }}</h5>
                        <button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
								<i class="fas fa-times"></i>
							</button> </div>
                    <div class="modal-body">
                        <table class="table">
                            <thead>
                                <tr>
									
                                    <th>Periode</th>
                                    <th>Nama Mekanik</th>
									<th>Kontribusi Barang</th>
									<th>Kontribusi Jasa</th>
                                    <th>Bonus Barang</th>
                                    <th>Bonus Jasa</th>
                                    <th>Total Bonus</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>{{ $date_start }} - {{ $date_end }}</td>
                                    <td>{{ $mechanic_name }}</td>
									<td>{{ idrFormat($kontribusi_barang, true, 0) }}</td>
                                    <td>{{ idrFormat($kontribusi_jasa, true, 0) }}</td>
                                    <td>{{ idrFormat($bonus_barang, true, 0) }}</td>
                                    <td>{{ idrFormat($bonus_jasa, true, 0) }}</td>
                                    <td>{{ idrFormat($totalBonus, true, 0) }}</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
@endforeach
<!-- End Modal bonus per mekanik -->
  

			
			<!-- Modal Purchase -->
			<div class="modal fade" id="recapModalpurchase" aria-labelledby="recapModalLabelpurchase" aria-hidden="true" tabindex="-1">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header bg-white">
							<h5 class="modal-title" id="recapModalLabelpurchase">Transaksi Pembelian Tahun {{ $year }}</h5>
							<button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
								<i class="fas fa-times"></i>
							</button>
						</div>
						<div class="modal-body">
							<table class="table1" id="purchase_table">
								<thead>
									
								</thead>
								<!-- Isi tabel akan ditambahkan di sini -->
							</table>
						</div>
					</div>
				</div>
			</div>
			<!-- End Modal Purchases -->
			<!-- Modal Salary -->
			<div class="modal fade" id="recapModalsalary" aria-labelledby="recapModalLabel" aria-hidden="true" tabindex="-1">
				<div class="modal-dialog modal-xl">
					<div class="modal-content">
						<div class="modal-header bg-white">
							<h5 class="modal-title" id="recapModalLabel">Gaji Mekanik Tahun {{ $year }}</h5>
							<button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
								<i class="fas fa-times"></i>
							</button>
						</div>
						<div class="modal-body">
							<table class="table" id="salary_table">
								<thead>
									<tr>
										<th>#</th>
										<th>Nama Mekanik</th>
										<th>Gaji Pokok</th>
									</tr>
								</thead>
								<!-- Isi tabel akan ditambahkan di sini -->
							</table>
						</div>
					</div>
				</div>
			</div>
			<!-- End Modal Salary-->


@endisset
	@endsection


@push('js')
	@isset($recap)
		<script>
			function nullData() {
				swal.fire("Maaf", "Tidak ada transaksi pada data yang dipilih", "error");
			}
		</script>
		<link rel="stylesheet" href="https://cdn.datatables.net/rowgroup/1.3.1/css/rowGroup.dataTables.min.css">
		<script src="https://cdn.datatables.net/rowgroup/1.3.1/js/dataTables.rowGroup.min.js"></script>

		<script>
			var transactionDatatable = $('#transaction_table').DataTable({
				"dom": "<'dt--top-section'>" +
					"<''tr>" +
					"<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--length-info d-flex justify-content-center align-items-center 'l<'dt--pages-count ms-1'i>><'dt--pagination mt-sm-0 mt-3'p>>",
				"oLanguage": {
					"oPaginate": {
						"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
						"sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
					},
					"sLengthMenu": "_MENU_",
				},
				searching: false,
				ordering: false,
				responsive: true,
				processing: true,
				serverSide: true,
				"stripeClasses": [],
				"lengthMenu": [7, 10, 20, 50],
				"pageLength": 10,
				ajax: {
					url: '{{ url('report/recap-transaction-datatable/' . $date_start . '/' . $date_end) }}'
				},
				columns: [{
						"data": "DT_RowIndex",
						"name": "DT_RowIndex",
						"orderable": false,
						"searchable": false,
					}, //{
						//data: 'created_at',
						//name: 'created_at',
						//render: function(data) {
						//	var date = new Date(data);
						//	var day = date.getDate().toString().padStart(2, '0');
						//	var month = (date.getMonth() + 1).toString().padStart(2, '0');
						//	var year = date.getFullYear();
						//	return `${day}-${month}-${year}`; // Format: DD-MM-YYYY
					//	}
					//},
					 {
						data: 'code',
						name: 'code',
						className: 'text-wrap',
						render: function(data, type, row, meta) {
							 console.log(row);
							var code = row.code ? row.code : '-';
							var url =
								`{{ route('transaction.detail', ':id') }}`;
							url = url.replace(':id', row.id);
							var html = `<a class="text-primary" href="${url}">${code}</a>`;
							return html;
						}
					}, {
						data: 'plate_number',
						name: 'plate_number',
						className: 'text-wrap',
					}
					,
					 {
						data: 'price_total',
						name: 'price_total',
						className: 'text-wrap',
						render: function(data, type, row, meta) {
						return data ? 'Rp ' + idrFormat(data) : '-';
					}
					}

					
				],
					rowGroup: {
						dataSrc: 'date',
						startRender: function(rows, group) {
							let tanggalRow = '<tr ><td colspan="4" class="fw-bold fs-5"><strong>Tanggal: ' + group + ' (' + rows.count() + ' transaksi)</strong></td></tr>';
							let subHeader = '<tr class="sub-header-custom"><th>No</th><th>Kode Transaksi</th><th>No Plat Motor</th><th>Total Harga</th></tr>';
							return $(tanggalRow + subHeader);
								}},
				"initComplete": function(settings, json) {
					$('[data-kt-menu]').each(function() {
						var menu = new KTMenu(this);
					});
				},
				columnDefs: [{
					responsivePriority: 1,
					targets: [0, -1]
				}],
			});

			function reloadDataTable() {
				var currentUrl = '{{ url('report/recap-transaction-datatable') }}';
				var startDate = $("#start_date_filter").val();
				var endDate = $("#end_date_filter").val();
				var newUrl = currentUrl + '?start_date=' + startDate + '&end_date=' + endDate;
				datatable.ajax.url(newUrl).load(function() {
					$('[data-kt-menu]').each(function() {
						var menu = new KTMenu(this);
					});
				});
			}


			var purchaseDatatable = $('#purchase_table').DataTable({
				"dom": "<'dt--top-section'>" +
					"<''tr>" +
					"<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--length-info d-flex justify-content-center align-items-center 'l<'dt--pages-count ms-1'i>><'dt--pagination mt-sm-0 mt-3'p>>",
				"oLanguage": {
					"oPaginate": {
						"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
						"sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
					},
					"sLengthMenu": "_MENU_",
				},
				searching: false,
				ordering: false,
				responsive: true,
				processing: true,
				serverSide: true,
				"stripeClasses": [],
				"lengthMenu": [7, 10, 20, 50],
				"pageLength": 10,
				ajax: {
					url: '{{ url('report/recap-purchase-datatable/' . $date_start . '/' . $date_end) }}'
				},
				columns: [{
						"data": "DT_RowIndex",
						"name": "DT_RowIndex",
						"orderable": false,
						"searchable": false
					},{
					data: 'item_name',
					name: 'item_name',
				}, 
					  {
						data: 'price',
						name: 'price',
						"render": function(data, type, row) {
						return data ? 'Rp ' + idrFormat(data) : '-';
					
						}
					}, {
						data: 'qty',
						name: 'qty',
					}, 
					{
					data: null,
					name: 'total',
					render: function(data, type, row) {
						let total = row.qty * row.price;
							return data ? 'Rp ' + idrFormat(total) : '-';
									
					}},

				],

				rowGroup: {
        dataSrc: 'date',
        startRender: function(rows, group) {
            let tanggalRow = '<tr ><td colspan="4" class="fw-bold fs-5"><strong>Tanggal: ' + group + ' (' + rows.count() + ' transaksi)</strong></td></tr>';
            let subHeader = '<tr class="sub-header-custom"><th>No</th><th>Nama Barang</th><th>Harga</th><th>Qty</th><th>Total</th></tr>';
            return $(tanggalRow + subHeader);
				}},

				"initComplete": function(settings, json) {
					$('[data-kt-menu]').each(function() {
						var menu = new KTMenu(this);
					});
				},
				columnDefs: [{
					responsivePriority: 1,
					targets: [0, -1]
				}],
			});

			$('#purchase_table tbody').on('mouseenter', 'tr', function() {
				$(this).find('td').css({
					'background-color': '#f0f0f0',
					'cursor': 'pointer'
				});
			}).on('mouseleave', 'tr', function() {
				$(this).find('td').css({
					'background-color': '',
					'cursor': ''
				});
			});

			$('#purchase_table').on('click', 'tbody td', function() {
				var columnIndex = $(this).index();
				if (columnIndex != 7) {
					var table = $('#purchase_table').DataTable();
					var rowData = table.row(this).data();
					window.location.href = `{{ url('report/detail-purchase') }}/${rowData.id}`;
					console.log(rowData);
				}
			});
	var salaryDatatable = $('#salary_table').DataTable({
				"dom": "<'dt--top-section'>" +
					"<''tr>" +
					"<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--length-info d-flex justify-content-center align-items-center 'l<'dt--pages-count ms-1'i>><'dt--pagination mt-sm-0 mt-3'p>>",
				"oLanguage": {
					"oPaginate": {
						"sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
						"sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
					},
					"sLengthMenu": "_MENU_",
				},
				searching: false,
				ordering: false,
				responsive: true,
				processing: true,
				serverSide: true,
				"stripeClasses": [],
				"lengthMenu": [7, 10, 20, 50],
				"pageLength": 10,
				ajax: {
					 url: '{{ url('report/recap-salary-datatable') }}'
				},
				columns: [{
						"data": "DT_RowIndex",
						"name": "DT_RowIndex",
						"orderable": false,
						"searchable": false,
					}, {
					data: 'mechanic_name',
					name: 'mechanics.mechanic_name',
					className: 'text-wrap'
				}, {
					data: 'salary',
					name: 'salary',
					render: function(data) {
						return idrFormat(data ?? 0, true);
					}
				},

				],
				"initComplete": function(settings, json) {
					$('[data-kt-menu]').each(function() {
						var menu = new KTMenu(this);
					});
				},
				columnDefs: [{
					responsivePriority: 1,
					targets: [0, -1]
				}],
			});

		

		</script>
	@endisset
@endpush
