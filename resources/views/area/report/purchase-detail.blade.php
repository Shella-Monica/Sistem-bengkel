@extends('area._base')
@push('head')
@endpush
@section('content')
	<div class="row g-4">
		<div class="col-lg-12">
			<div class="card border-0 shadow-sm">
				<div class="card-header">
					<div class="d-flex justify-content-between mb-3 mt-4">
						<h5 class="text-black">Detail Pembelian Barang</h5>
						<button class="btn btn-primary btn-lg shadow-sm" type="button" onclick="window.history.back();"><i
								class="fas fa-arrow-left me-2"></i> Kembali</button>
					</div>
				</div>
				<div class="card-body">
					<div class="d-flex">
						<div class="fs-5 me-5 mt-4 text-black">
							
							<div class="mb-3">
								<p>Tanggal Nota</p>
								<strong>{{ $purchase->date ? \Carbon\Carbon::parse($purchase->date)->format('d/m/Y') : '-' }}</strong>
							</div>
							
						</div>
					</div>
					<div class="row gy-4 mt-3">
						<div class="col-lg-8">
							<table class="table border-0" id="detail_table">
								<thead>
									<tr>
										<th class="fs-5 text-black">Barang/Jasa</th>
										<th class="fs-5 text-black">Qty</th>
										<th class="fs-5 text-black">Harga</th>
										<th class="fs-5 text-black">Jumlah</th>
									</tr>
								</thead>
							</table>
							<div class="d-flex g-5 justify-content-end align-items-center mt-4">
								<p class="fs-6 me-4 text-black">Total</p>
								<p class="fs-4 text-black" id="totalDisplay"></p>
							</div>
						</div>
						{{--  <div class="d-flex justify-content-end align-items-center ms-auto mt-4 gap-3">
							<a class="btn btn-lg btn-danger" href="javascript:;" onclick="resetData()"><i
									class="fas fa-trash-alt me-2"></i>Hapus</a>
							<a class="btn btn-lg btn-primary" href="{{ url('purchase/edit/' . encryptString($purchase->id)) }}"><i
									class="fas fa-edit me-2"></i>Edit</a>
						</div>--}} 
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
@push('js')
	<script>
		let totalSubtotal = 0;

		var datatable = $('#detail_table').DataTable({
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
			"stripeClasses": [],
			"lengthMenu": [7, 10, 20, 50],
			"pageLength": 10,
			"searching": true,
			"order": [],
			responsive: true,
			processing: true,
			serverSide: true,
			ajax: {
				url: '{{ url('purchase/listDatatable/' . encryptString($purchase->id)) }}'
			},
			columns: [{
					data: 'item_name',
					name: 'item_name',
				},
				{
					data: 'qty',
					name: 'qty',
				},
				{
					data: 'price',
					name: 'price',
					render: function(data, type, row, meta) {
						return 'Rp ' + idrFormat(data);
					}
				},
				{
					"data": null,
					"name": null,
					render: function(data, type, row, meta) {
						let subtotal = data.price * data.qty;
						totalSubtotal += subtotal; // Tambahkan subtotal ke total
						return 'Rp ' + idrFormat(subtotal);
					}
				}
			],
			"drawCallback": function(settings) {
				$('#totalDisplay').text('Rp ' + idrFormat(totalSubtotal));
				totalSubtotal = 0;
			},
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


		function resetData() {
			swal.fire({
				title: 'Apakah anda yakin??',
				text: "Data pembelian akan dihapus, dan data stok akan berpengaruh",
				icon: "warning",
				showCancelButton: true,
				confirmButtonText: 'Hapus!',
				cancelButtonText: 'Batal',
				confirmButtonClass: 'btn btn-danger me-3',
				cancelButtonClass: 'btn btn-secondary',
				buttonsStyling: false
			}).then(function(result) {
				if (result.value) {
					BlockUI();
					$.ajax({
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						type: "POST",
						url: "{{ url('purchase/delete/' . encryptString($purchase->id)) }}",
						data: {
							_method: 'DELETE'
						},
						success: function(response) {
							UnBlockUI();
							if (response.status == "1") {
								swal.fire({
									icon: "success",
									title: 'Berhasil',
									text: response.msg,
									showConfirmButton: true,
									timer: 900,
								}).then((result) => {
									if (result.isConfirmed) {
										window.location.href = '{{ url('purchase') }}';
									}
								});
								setTimeout(function() {
									window.location.href = '{{ url('purchase') }}';
								}, 900);
							} else {
								swal.fire("Error!", response.msg, "error");
							}
						},
						error: function(response) {
							UnBlockUI();
							errorAjaxResponse(response);
						}
					});
				}
			});
		}
	</script>
@endpush
