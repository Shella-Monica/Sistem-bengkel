@extends('area._base')
@push('head')
	<link type="text/css" href="{{ asset('asset/cork/src/assets/css/light/elements/alert.css') }}" rel="stylesheet">
@endpush
@section('content')
	<div class="col-lg-12">
		<div class="card border-0 shadow-sm">
			<div class="card-header">
				<div class="d-flex justify-content-between mb-3 mt-4">
					<h5>Detail Transaksi <strong class="text-black">{{ $transaction->code }}</strong></h5>
				{{-- <a class="btn btn-primary btn-lg shadow-sm" href="{{ url('transaction') }}"><i class="fas fa-arrow-left me-2"></i>
						Kembali</a> --}}	
				
				<button class="btn btn-primary btn-lg shadow-sm" type="button" onclick="window.history.back();"><i
								class="fas fa-arrow-left me-2"></i> Kembali</button>
					
			</div>
			<div class="card-body">
				<div class="d-flex justify-content-between">
					<p
						class="fs-6 text-{{ $transaction->status == 'Selesai' ? 'success' : ($transaction->status == 'Belum Dikerjakan' ? 'danger' : 'warning') }}">
						{{ $transaction->status }}</p>
					
				</div>
				<div class="d-flex">
					<div class="fs-5 me-5 mt-4 text-black">
						<div class="mb-6">
							<p>Tanggal Transaksi</p>
							<strong>{{ $transaction->created_at ? \Carbon\Carbon::parse($transaction->created_at)->format('d/m/Y') : '-' }}</strong>
						</div>
						<div class="mb-6">
							<p>Plat Nomor</p>
							<strong>{{ $transaction->plate_number? $transaction->plate_number : '-' }}</strong>
						</div>
						<div class="mb-6">
							<p>Nama Mekanik</p>
							<strong>{{ $transaction->mechanic->mechanic_name ?? '-' }}</strong>
						</div>
				</div>
				</div>
				<div class="row gy-4 mt-3">
					<div class="col-lg-8">
						<div class="card shadow-sm">
							<table class="table border-0" id="list_table">
								<thead>
									<tr>
										<th class="fs-5 text-black">Barang/Jasa</th>
										<th class="fs-5 text-black">Qty</th>
										<th class="fs-5 text-black">Harga</th>
										<th class="fs-5 text-black">Jumlah</th>
									</tr>
								</thead>
							</table>
						</div>
					</div>
					<div class="col-lg-4">
						<div class="card shadow-sm">
							<div class="card-body">
								<div class="mb-4 text-black">
									<h5>Total</h5>
									<strong class="fs-4">{{ 'Rp. ' . idrFormat($transaction->price_total) }}</strong>
								</div>
								<div class="mb-4 text-black">
									<h5>Dibayar</h5>
									<strong class="fs-4">{{ 'Rp. ' . idrFormat($transaction->pay) }}</strong>
								</div>
								<div class="mb-4 text-black">
									<h5>kembalian</h5>
									<strong class="fs-4">{{ 'Rp. ' . idrFormat($remainingPayment) }}</strong>
								</div>
							</div>
						</div>
					{{--  <div class="my-4 text-end">
							<button class="btn btn-lg btn-danger me-3 shadow-none" id="btn_delete" type="button"
								onclick="deleteData({{ $transaction->id }})"><i class="far fa-trash-alt me-2"></i> Hapus</button>
							<a class="btn btn-primary btn-lg"
								href="{{ url('transaction/edit-transaction/' . encryptString($transaction->id)) }}"><i
									class="fas fa-pencil-alt me-2"></i> Edit</a>
						</div>--}}	
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
@push('js')
	<script>
		initializeSelect2('category_item_id', 'Kategori Barang', '{{ url('item-category/list') }}', 'category');
		initializeSelect2('category_service_id', 'Kategori Service', '{{ url('service-category/list') }}', 'category');
		initializeSelect2('mechanic_id', 'Mekanik', '{{ url('mechanic/list') }}', 'mechanic');

		$("#status").val('{{ $transaction->status }}').change();

		var mechanic = @json($mechanic);
		$('#mechanic_id').empty();
		if (mechanic != null && mechanic.length > 0) {
			for (var i = 0; i < mechanic.length; i++) {
				var name = mechanic[i]['mechanic_name'];
				var option = new Option(name, mechanic[i]['mechanic_id'], true, true);
				$('#mechanic_id').append(option).trigger('change');
			}
		}
	</script>
	<script>
		var itemDataTable = $('#item_table').DataTable({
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
			"lengthMenu": [5],
			"pageLength": 5,
			"searching": false,
			"ordering": false,
			responsive: true,
			processing: true,
			serverSide: true,
			ajax: {
				url: '{{ url('item/datatable') }}'
			},
			columns: [{
				"orderable": false,
				"searchable": false,
				"data": null,
				className: 'text-wrap',
				"render": function(data, type, row, meta) {
					var imageUrl = "{{ asset('') }}" + row.image;
					var brand = row.brand ? row.brand : '-';
					var itemName = row.item_name ? row.item_name : '-';
					var category = row.category_name ? row.category_name : '-';

					var html = '<div class="d-flex">' +
						'<a href="javascript:;" onclick="modalImage(\'' + imageUrl + '\')">' +
						'<img class="image-item" src="' + imageUrl + '" alt="">' +
						'</a>' +
						'<div class="ms-2">' +
						'<p class="brand-text" id="brand_row">' + brand + '</p>' +
						'<p class="item-name-text" id="item_name_row">' + itemName + '</p>' +
						'<p class="category-text" id="category_row">' + category + '</p>' +
						'</div>' +
						'</div>';
					return html;
				}
			}, {
				data: 'stock',
				name: 'stock',
				width: '10%',
			}, {
				data: 'selling_price',
				name: 'selling_price',
				width: '20%',
				render: function(data, type, row, meta) {
					return idrFormat(data);
				}
			}, {
				data: 'tags',
				name: 'tags',
				"orderable": false,
				"searchable": false,
				className: 'text-wrap',
				render: function(data, type, row, meta) {
					if (data) {
						var tags = data.split(',');
						var html = '';
						tags.forEach(function(tag) {
							html += '<span class="badge badge-light-dark mb-1 me-1 tags-row">' +
								tag.trim() + '</span>';
						});
						return html;
					}
					return '';
				}
			}, {
				"orderable": false,
				"searchable": false,
				"data": null,
				"render": function(data, type, row, meta) {
					var html =
						'<a href="javascript:;" data-bs-placement="bottom" title="Tambah ke keranjang" onclick="addList(\'' +
						row.id +
						'\', \'item\')" class="badge badge-primary"><i class="fas fa-plus"></i></a>';
					return html;
				}
			}],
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

		function reloadItemDataTable() {
			var currentUrl = '{{ url('item/datatable') }}';
			var category = $("#category_item_id").val();
			var tag = $("#tag_filter").val();
			var name = $("#item_name_filter").val();
			var newUrl = currentUrl + '?item_name_filter=' + name + '&category_id=' + category + '&tag_filter=' + tag;
			itemDataTable.ajax.url(newUrl).load(function() {
				$('[data-kt-menu]').each(function() {
					var menu = new KTMenu(this);
				});
			});
		}

		var serviceDatatable = $('#service_table').DataTable({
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
			"lengthMenu": [5],
			"pageLength": 5,
			"searching": false,
			"ordering": false,
			responsive: true,
			processing: true,
			serverSide: true,
			ajax: {
				url: '{{ url('service/datatable') }}'
			},
			columns: [{
				data: 'service_name',
				name: 'service_name',
				className: 'text-wrap',
				render: function(data, type, row, meta) {
					var name = row.service_name ? row.service_name : '-';
					var category = row.category_name ? row.category_name : '-';

					return '<p class="item-name-text" id="item_name_row">' + name + '</p>' +
						'<p class="category-text" id="category_row">' + category + '</p>';
				}
			}, {
				data: 'price',
				name: 'price',
				width: '20%',
				render: function(data, type, row, meta) {
					return idrFormat(data);
				}
			}, {
				data: null,
				width: '15%',
				render: function(data, type, row, meta) {
					var html =
						'<a href="javascript:;" data-bs-placement="bottom" title="Tambah ke keranjang" onclick="addList(\'' +
						row.id +
						'\',\'service\')" class="badge badge-primary"><i class="fas fa-plus"></i></a>';
					return html;
				}
			}],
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

		function reloadServiceDataTable() {
			var currentUrl = '{{ url('service/datatable') }}';
			var category = $("#category_service_id").val();
			var name = $("#service_name_filter").val();
			var newUrl = currentUrl + '?service_name_filter=' + name + '&category_id_filter=' + category;
			serviceDatatable.ajax.url(newUrl).load(function() {
				$('[data-kt-menu]').each(function() {
					var menu = new KTMenu(this);
				});
			});
		}

		var price_total = 0;
		var data_status = 0;
		var cartDataTable = $('#list_table').DataTable({
			"stripeClasses": [],
			"searching": false,
			"ordering": false,
			"paging": false,
			"info": false,
			processing: true,
			serverSide: true,
			responsive: true,
			ajax: {
				url: '{{ url('transaction/list-datatable/' . encryptString($transaction->id)) }}',
				"dataSrc": function(json) {
					price_total = json.data.reduce((acc, row) => {
						return acc + (Math.round((row.qty * row.selling_price) - row.discount));
					}, 0);
					$('#price_total').text(idrFormat(price_total, true));
					// countPayReturn();
					return json.data;
				}
			},
			columns: [{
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
				}, {
					data: 'qty',
					name: 'qty',
					render: function(data, type, row) {
					return data;
					}
				}, {
					data: 'selling_price',
					name: 'selling_price',
					width: '15%',
					"render": function(data, type, row) {
						return idrFormat((row.selling_price), false);
					}
				}, {
					"data": null,
					render: function(data, type, row, meta) {
						return idrFormat((row.selling_price * row.qty), false);
					}
				}, 
				// {
				// 	"orderable": false,
				// 	"searchable": false,
				// 	"data": null,
				// 	"width": "10%",
				// 	"render": function(data, type, row, meta) {
				// 		var html =
				// 			'<a href="javascript:;" data-bs-placement="bottom" title="Hapus dari keranjang" onclick="deleteList(\'' +
				// 			row.id + '\')" ><i class="fas fa-trash text-danger"></i></a>';
				// 		return html;
				// 	}
				// }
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

		function formatNumber(num) {
			if (num === null || num === undefined) return '0';
			return new Intl.NumberFormat('id-ID').format(num);
		}

		function unformatNumber(str) {
			return parseInt(str.replace(/\D/g, ''));
		}

		$(document).on('input', '.wage-input', function() {
			var value = $(this).val().replace(/\D/g, '');
			$(this).val(formatNumber(value));
		});

		$(document).on('change', '.wage-input', function() {
			var id = $(this).data('id');
			var wage = unformatNumber($(this).val());
			editUpah(id, wage);
		});


		function reloadCartDataTable() {
			cartDataTable.ajax.reload();
			$('[data-kt-menu]').each(function() {
				var menu = new KTMenu(this);
			});
		}

		function countPayReturn() {
			var pay = $("#pay").val().replace(/\D/g, '');
			var returnPay = pay - price_total;
			$("#pay_return").html(idrFormat(returnPay));
		}

		function addList(id, type) {
			BlockUI();
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				url: "{{ url('transaction/add-list/' . encryptString($transaction->id)) }}",
				data: {
					id: id,
					type: type,
					qty: 1,
				},
				success: function(response) {
					UnBlockUI();
					if (response.status == 1) {
						swal.fire({
							icon: "success",
							title: 'Berhasil',
							text: response.msg,
							showConfirmButton: true,
							timer: 900
						}).then((result) => {
							if (result.isConfirmed) {
								Swal.close();
								reloadCartDataTable();
								if (type == 'item') {
									reloadItemDataTable();
								}
							}
						});
						setTimeout(function() {
							Swal.close();
							reloadCartDataTable();
							if (type == 'item') {
								reloadItemDataTable();
							}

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

		function editQty(list_id, new_qty, old_qty) {
			BlockUI();
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				url: "{{ url('transaction/edit-list-qty') }}/" + list_id,
				data: {
					_method: 'PUT',
					new_qty: new_qty,
					old_qty: old_qty,
				},
				success: function(response) {
					UnBlockUI();
					if (response.status == "1") {
						swal.fire({
							icon: "success",
							title: 'Berhasil',
							text: response.msg,
							showConfirmButton: true,
							timer: 900
						}).then((result) => {
							if (result.isConfirmed) {
								Swal.close();
								reloadCartDataTable();
								reloadItemDataTable();
							}
						});
						setTimeout(function() {
							Swal.close();
							reloadCartDataTable();
							reloadItemDataTable();
						}, 900);
					} else {
						reloadCartDataTable();
						swal.fire("Error!", response.msg, "error");
					}
				},
				error: function(response) {
					UnBlockUI();
					errorAjaxResponse(response);
				}
			});
		}

		function editDiscount(list_id, discount) {
			discount = discount.replace(/\D/g, '');
			BlockUI();
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				url: "{{ url('transaction/edit-list-discount') }}/" + list_id,
				data: {
					_method: 'PUT',
					discount: discount,
				},
				success: function(response) {
					UnBlockUI();
					if (response.status == "1") {
						swal.fire({
							icon: "success",
							title: 'Berhasil',
							text: response.msg,
							showConfirmButton: true,
							timer: 900
						}).then((result) => {
							if (result.isConfirmed) {
								Swal.close();
								reloadCartDataTable();
							}
						});
						setTimeout(function() {
							Swal.close();
							reloadCartDataTable();
						}, 900);
					} else {
						reloadCartDataTable();
						swal.fire("Error!", response.msg, "error");
					}
				},
				error: function(response) {
					UnBlockUI();
					errorAjaxResponse(response);
				}
			});
		}



		$("#form_data").submit(function(e) {
			BlockUI();
			var formdata = new FormData(this);
			formdata.append('pay', $("#pay").val().replace(/\D/g, ''));
			formdata.append('_method', 'PUT');
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				cache: false,
				contentType: false,
				processData: false,
				method: 'POST',
				url: "{{ url('transaction/edit/' . encryptString($transaction->id)) }}",
				data: formdata,
				dataType: 'json',
				success: function(response) {
					UnBlockUI();
					if (response.status == 1) {
						swal.fire({
							icon: "success",
							title: 'Berhasil',
							text: response.msg,
							showConfirmButton: true,
							timer: 900
						}).then((result) => {
							if (result.isConfirmed) {
								Swal.close();
							}
						});
						setTimeout(function() {
							Swal.close();
						}, 900);
					} else {
						swal.fire({
							icon: "error",
							title: 'Gagal !',
							text: response.msg,
							showConfirmButton: true,
							timer: 900
						});
					}
				},
				error: function(response) {
					UnBlockUI();
					if (response.status == 422) {
						let errorResponse = JSON.parse(response.responseText);
					} else {
						errorAjaxResponse(response);
					}
				}
			});
			e.preventDefault();
		});


		function deleteList(id) {
			swal.fire({
				title: 'Apakah anda yakin??',
				text: "Data akan dihapus dari penjualan dan akan dikembalikan ke stok barang",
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
						url: "{{ url('transaction/delete-list') }}/" + id,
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
									timer: 900
								}).then((result) => {
									if (result.isConfirmed) {
										Swal.close();
										reloadCartDataTable();
										reloadItemDataTable();
									}
								});
								setTimeout(function() {
									Swal.close();
									reloadCartDataTable();
									reloadItemDataTable();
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


		function deleteTransaction(id) {
			swal.fire({
				title: 'Apakah anda yakin??',
				text: "Data akan dihapus dari penjualan dan akan dikembalikan ke stok barang",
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
						url: "{{ url('transaction/delete') }}/" + id,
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
									timer: 900
								}).then((result) => {
									if (result.isConfirmed) {
										Swal.close();
										reloadCartDataTable();
										reloadItemDataTable();
									}
								});
								setTimeout(function() {
									Swal.close();
									reloadCartDataTable();
									reloadItemDataTable();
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

		function deleteData(id) {
			swal.fire({
				title: 'Apakah anda yakin??',
				text: "Data transaksi akan dihapus",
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
						url: "{{ url('transaction/delete-detail') }}/" + id,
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
									timer: 900
								}).then((result) => {
									if (result.isConfirmed || result.dismiss === Swal.DismissReason
										.timer) {
										window.location.href = "{{ url('transaction/') }}";
									}
								});
								setTimeout(function() {
									Swal.close();
									reloadCartDataTable();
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

		function resetData() {
			swal.fire({
				title: 'Apakah anda yakin??',
				text: "Anda tidak dapat mengembalikan ini !!",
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
						url: "{{ url('cashier/reset-cart') }}",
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
										Swal.close();
										reloadCartDataTable();
										draft();
									}
								});
								setTimeout(function() {
									Swal.close();
									reloadCartDataTable();
									draft();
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
