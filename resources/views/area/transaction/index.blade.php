@extends('area._base')
@push('head')
@endpush
@section('content')
	<div class="mb-3 mt-4">
	</div>
	<div class="card border-0 shadow-sm">
		<div class="card-body">
			<div class="row g-3 p-0">
				{{-- <div class="col-lg-3 col-sm-6">
					<input class="form-control" id="search_filter" type="text" placeholder="Cari Tanggal Transaksi Penjualan" />
				</div> --}}
				<div class="col-lg-2 col-sm-6">
					<input class="form-control" id="date_filter" type="date" placeholder="Tanggal..." onchange="reloadDataTable()" />
				</div>
				
			</div>
			<div class="table-responsive">
				<table class="table" id="transaction_table">
					<thead>
						<tr>
							<th>Nomor Transaksi</th>
							<th>Tanggal</th>
							<th>Plat Nomor</th>
							<th>Barang/Jasa</th>
							<th>Kuantitas</th>
							<th>Harga</th>
							{{--  <th>harga modal</th>--}}
							<th>Mekanik</th>
							<th>Total</th>
							<th>Aksi</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>
@endsection
@push('js')
	<script>
	    $(document).ready(function() {
			var savedFilterValue = localStorage.getItem('searchFilterValue');
			if (savedFilterValue) {
				$("#date_filter").val(savedFilterValue);
				reloadDataTable();
			}
// 			localStorage.removeItem('searchFilterValue');
		});
		
		var datatable = $('#transaction_table').DataTable({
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
				url: '{{ url('transaction/datatable') }}'
			},
			columns: [{
					data: 'code',
					name: 'code',
					className: 'text-wrap',
					render: function(data, type, row, meta) {
						//var code = row.code ? row.code : '-';
						//var url = `{{ url('transaction/detail') }}/${row.id}`;
						//var html = `<a class="text-primary detail" href="${url}">${code}</a>`;
						//return html;
						return data;
					}
				}, 
				 {
					data: 'created_at',
					name: 'created_at',
					"searchable": false,
					className: 'text-wrap'		
				},
				{
					data: 'plate_number',
					name: 'plate_number',
					className: 'text-wrap',
					render: function(data, type, row, meta) {
						return data ? data : '-';
					}
				},
				{
					"data": 'name',
					"name": 'name',
					className: 'text-wrap',
					"render": function(data, type, row) {
						var html = '<div><p class="item-name-text">' + row.name + '</p>';
						if (row.brand !== null && row.brand !== '') {
							html += '<p class="brand-text">' + row.brand + '</p>';
						}
						html += '</div>';

						return html;
					}
				},
				 {
					data: 'qty',
					name: 'qty',
					render: function(data, type, row) {
					return data;
					}
				},
				{
					data: 'selling_price',
					name: 'selling_price',
					width: '15%',
					"render": function(data, type, row) {
						return 'Rp ' + idrFormat((row.selling_price), false);
					}
				},
			//	{
			//		data: 'capital_price',
			//		name: 'capital_price',
			//		width: '15%',
			//		"render": function(data, type, row) {
			//			return 'Rp ' + idrFormat((row.capital_price), false);
			//		}
			//	},
				 {
					data: 'mechanic_name',
					name: 'mechanics.mechanic_name',
					"searchable": false,
					className: 'text-wrap',
					render: function(data, type, row, meta) {
						return data ? data : '-';
					}
				},
               // {
				//	data: 'price_total',
				//	name: 'price_total',
				//	"searchable": false,
				//	className: 'text-wrap',
				//	render: function(data, type, row, meta) {
				//		return data ? 'Rp ' + idrFormat(data) : '-';
				//	}
				//},
				{
				"data": null,
				"name": null,
					render: function(data, type, row) {
					let total = row.qty * row.selling_price;
							return  'Rp ' + idrFormat(total);
									
					}
				},
			//--	{
				//	data: 'status',
				//	name: 'status',
				//	render: function(data, type, row, meta) {
				//		var textColor;
//
//						if (data === 'Belum Dikerjakan') {
//							textColor = '#dc3545';
//						} else if (data === 'Sedang Dikerjakan') {
//							textColor = '#ffc107';
//						} else if (data === 'Selesai') {
//							textColor = '#28a745';
//						}
//
//						var html = `<select class="form-select border-none" onchange="updateStatus('${row.id}', this.value)" style="width: 15rem; color: ${textColor};">
  //      <option class="bg-white text-black" value="Belum Dikerjakan" ${data == 'Belum Dikerjakan' ? 'selected' : ''}>Belum Dikerjakan</option>
    //    <option class="bg-white text-black" value="Sedang Dikerjakan" ${data == 'Sedang Dikerjakan' ? 'selected' : ''}>Sedang Dikerjakan</option>
      //  <option class="bg-white text-black" value="Selesai" ${data == 'Selesai' ? 'selected' : ''}>Selesai</option>
   // </select>`;
					//	return html;
					//},
			//	}, 
				{
					"orderable": false,
					"searchable": false,
					"data": null,
					"render": function(data, type, row, meta) {
						var url = `{{ url('transaction/edit-transaction') }}/${row.transaction_id}`;
						
							 var html = `<a class="btn btn-lg detail p-2 btn-primary shadow-sm" href="${url}">Edit</a>`;
   
						return html;
					},
					className: 'text-center'
				}
			],
			"initComplete": function(settings, json) {
    			var savedPage = localStorage.getItem('transactionPage');
    				if (savedPage !== null) {
    					setTimeout(function() {
    						datatable.page(parseInt(savedPage)).draw(false);
    					}, 100);
    				}
    				localStorage.removeItem('transactionPage');
			},
			columnDefs: [{
				responsivePriority: 1,
				targets: [0, -1]
			}],
		});
		
		$('#transaction_table').on('click', '.edit-transaction', function(e) {
			e.preventDefault();
			var currentPage = datatable.page.info().page;
			localStorage.setItem('transactionPage', currentPage);
			window.location.href = $(this).attr('href');
		});
		
		$('#transaction_table tbody').on('mouseenter', 'tr', function() {
			$(this).find('td').css({
				'background-color': '#f0f0f0'
			});
		}).on('mouseleave', 'tr', function() {
			$(this).find('td').css({
				'background-color': ''
			});
		});

		function updateStatus(transactionId, newStatus) {
			$.ajax({
				url: '{{ url('transaction/update-status') }}',
				type: 'POST',
				data: {
					id: transactionId,
					status: newStatus,
					_token: $('meta[name="csrf-token"]').attr('content')
				},
				success: function(response) {
					if (response.status === 1) {
						// Berhasil mengupdate status
						Swal.fire({
							icon: 'success',
							title: 'Status berhasil diupdate',
							showConfirmButton: false,
							timer: 1500
						});

						var textColor;
						if (newStatus === 'Belum Dikerjakan') {
							textColor = '#dc3545';
						} else if (newStatus === 'Sedang Dikerjakan') {
							textColor = '#ffc107';
						} else if (newStatus === 'Selesai') {
							textColor = '#28a745';
						}
						$(`select[onchange="updateStatus('${transactionId}', this.value)"]`).css('color',
							textColor);
					} else {
						Swal.fire({
							icon: 'error',
							title: 'Gagal mengupdate status',
							text: response.msg,
						});
					}
				},
				error: function() {
					Swal.fire({
						icon: 'error',
						title: 'Terjadi kesalahan',
						text: 'Tidak dapat mengupdate status.',
					});
				}
			});
		}


		$("#search_filter").on("keyup", function() {
			datatable.search($(this).val()).draw();
		});

		function reloadDataTable() {
			var currentUrl = '{{ url('transaction/datatable') }}';
			var date = $("#date_filter").val();
			var name = $("#item_name_filter").val();
			localStorage.setItem('searchFilterValue', date);
			var newUrl = currentUrl + '?date_filter=' + date;
			datatable.ajax.url(newUrl).load(function() {
				$('[data-kt-menu]').each(function() {
					var menu = new KTMenu(this);
				});
			});
		}
	</script>
@endpush
