@extends('area._base')
@push('head')
	<link type="text/css" href="{{ asset('asset/cork/src/assets/css/light/elements/alert.css') }}" rel="stylesheet">
	<style>
		.item-name-text {
			font-size: 12px !important;
			margin: 0px;
		}

		.category-text {
			font-size: 12px;
			margin: 0px;
			color: grey;
		}

		.brand-text {
			font-size: 11px !important;
			margin: 0px;
			color: grey;
			font-weight: bold;
		}


		.image-item {
			height: 60px;
			width: 60px;
			border-radius: 4px;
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

		ul.nav.nav-tabs {
			display: flex;
			gap: 1em;
		}

		.nav-tabs .nav-link.active {
			color: white;
			background-color: #4361EE;
			border-color: #4361EE;
			border-top-left-radius: 7px !important;
			border-top-right-radius: 7px !important;
		}

		.nav-tabs .nav-link {
			margin-bottom: calc(-1* var(--bs-nav-tabs-border-width));
			border: var(--bs-nav-tabs-border-width) solid transparent;
			color: #ACACAC;
			background-color: #EEEDF0;
			border-bottom-color: #4361EE;
			border-top-left-radius: 7px !important;
			border-top-right-radius: 7px !important;
			font-size: 1rem !important;
			outline: none;
			width: 6rem !important;
		}

		.nav-tabs .nav-link:hover {
			border-color: transparent;
			border-bottom-color: #4361EE;
		}

		.nav-tabs {
			border-bottom: 4px solid #4361EE;
		}
	</style>
@endpush
@section('content')
	<div class="row g-2">
		<div class="col-lg-7">
			<div class="card shadow-sm">
				<div class="card-body tab-content">
					<ul class="nav nav-tabs mb-4">
						<li class="nav-item">
							<a class="nav-link active text-center" id="barang-tab" data-bs-toggle="tab" href="#barang-content"
								aria-current="page" aria-controls="barang-content" aria-selected="true">Barang</a>
						</li>
						<li class="nav-item">
							<a class="nav-link text-center" id="jasa-tab" data-bs-toggle="tab" href="#jasa-content"
								aria-controls="jasa-content" aria-selected="false">Jasa</a>
						</li>
					</ul>
					<div class="tab-pane fade" id="jasa-content" role="tabpanel" aria-labelledby="jasa-tab">
						<div class="row">
							<div class="table-responsive">
								<div class="row">
									<div class="col-6">
										<div class="position-relative">
											<input class="form-control rounded-pill" id="service_name_filter" type="text" placeholder="Cari jasa..."
												oninput="reloadServiceDataTable()" />
											<i class="fa-solid fa-magnifying-glass position-absolute pe-3"
												style="top: 50%; right: 10px; transform: translateY(-50%);"></i>
										</div>
									</div>
									<div class="col-6">
										<select class="form-select select2" id="category_service_id" onchange="reloadServiceDataTable()">
											<option value=""></option>
										</select>
									</div>
								</div>
								<table class="table" id="service_table">
									<thead>
										<tr>
											<th>Jasa</th>
											<th>Tarif</th>
											<th class="no-content">Aksi</th>
										</tr>
									</thead>
								</table>
							</div>
						</div>
					</div>
					<div class="tab-pane container-fluid fade show active" id="barang-content" role="tabpanel"
						aria-labelledby="barang-tab">
						<div class="row mb-4">
							<div class="col-4">
								<div class="position-relative">
									<input class="form-control rounded-pill" id="item_name_filter" type="text" oninput="reloadItemDataTable()"
										placeholder="Cari Barang..." />
									<i class="fa-solid fa-magnifying-glass position-absolute pe-3"
										style="top: 50%; right: 10px; transform: translateY(-50%);"></i>
								</div>
							</div>
							<div class="col-4">
								<select class="form-select select2" id="category_item_id" onchange="reloadItemDataTable()">
									<option value=""></option>
								</select>
							</div>
						</div>
						<div class="row" id="item-cards">
							<!-- Cards akan dimuat di sini melalui Ajax -->
						</div>
					</div>
				</div>
			</div>
			<div class="d-flex justify-content-end w-100 mt-4 text-white">
				<button class="btn text-primary prev-next-buttons me-3" style="width: 8rem; background-color: white;" onclick="prevPage()"><i
						class="fas fa-arrow-left pe-2"></i>Previous </button>
				<input class="form-control w-25 text-center text-primary" id="page" type="number" value="1"
					oninput="reloadItemDataTable()" />
				<button class="btn text-primary prev-next-buttons ms-3" style="width: 8rem; background-color: white;" onclick="nextPage()">Next<i
						class="fas fa-arrow-right ps-2"></i></button>
			</div>
		</div>
		<div class="col-lg-5">
			<div class="card shadow-sm">
				<div class="card-body">
					<form id="form_data">
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Plat Motor</label>
									<input class="form-control" id="plate_number_edit" name="plate_number" type="text"
										placeholder="Nomor Plat Motor">
									<div class="invalid-feedback" id="error_plate_number"></div>
								</div>
							</div>
						{{--  	<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Status Pengerjaan</label>
									<select class="form-select" id="status_edit" name="status">
										<option value="Belum Dikerjakan">Belum Dikerjakan
										</option>
										<option value="Sedang Dikerjakan">Sedang Dikerjakan
										</option>
										<option value="Selesai">Selesai</option>
									</select>
									<div class="invalid-feedback" id="error_status"></div>
								</div>
							</div>
						</div>--}}
						
						{{--   <div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Mekanik</label>
									<select class="form-select select mechanic_id" id="mechanic_id_edit" name="mechanic_id"disabled>
										<option value=""></option>
									</select>
									<div class="invalid-feedback" id="error_mechanic"></div>
								</div>
						</div>--}}
						<div class="row my-4">
							<div class="table-responsive">
								<table class="table" id="cart_table">
									<thead class="">
										<tr>
											<th>Barang/Jasa</th>
											<th>Qty</th>
											<th>Harga</th>
											<th>Jumlah</th>
											<th class="no-content">Aksi</th>
										</tr>
									</thead>
								</table>
							</div>
							<div class="w-75 mx-4 ms-auto mt-4" style="font-size: 10em;">
								<div class="d-flex justify-content-between mb-2">
									<h6 class="text-start">Total</h6>
									<h6 class="text-end" id="price_total"></h6>
								</div>
								<div class="d-flex align-items-center justify-content-between mb-2">
									<h6 class="text-start">Bayar</h6>
									<input class="form-control w-50 p-1" id="pay" name="pay" type="text" value="Rp.0"
										placeholder="ketik jumlah bayar" onchange="countPayReturn()" oninput="return formatNumber(this, event)">
								</div>
								<div class="d-flex justify-content-between mb-2">
									<h6 class="text-start">Kembalian</h6>
									<h6 class="text-end" id="pay_return"></h6>
								</div>
							</div>
							<div class="col-lg-12 d-flex">
								<div class="my-3 ms-auto">
									
									<button class="btn btn-primary shadow-none" type="submit"><i class="fas fa-save me-2"></i>  Cetak Struck</button>
								</div>
							</div>
					</form>
				</div>
			</div>
		</div>
		<input id="page" value="1" style="display: none" />

	</div>
	</div>
@endsection
@push('js')
	<script>
		initializeSelect2('category_item_id', 'Kategori Barang', '{{ url('item-category/list') }}', 'category');
		initializeSelect2('category_service_id', 'Kategori Service', '{{ url('service-category/list') }}', 'category');
		initializeSelect2('mechanic_id', 'Mekanik', '{{ url('mechanic/list') }}', 'mechanic');
	</script>

	<script>
		$(document).ready(function() {
			const prevNextButtons = document.querySelectorAll('.prev-next-buttons');
			document.querySelectorAll('.nav-link').forEach(tab => {
				tab.addEventListener('click', function() {
					const isBarangTab = this.getAttribute('href') === '#barang-content';
					prevNextButtons.forEach(button => button.style.display = isBarangTab ?
						'inline-block' : 'none');
				});
			});
			const isBarangTab = document.querySelector('.nav-link.active').getAttribute('href') === '#barang-content';
			prevNextButtons.forEach(button => button.style.display = isBarangTab ? 'inline-block' : 'none');

			$.ajax({
				url: '{{ url('transaction/edit-transaction/' . encryptString($transaction->id)) }}',
				method: 'GET',
				success: function(response) {
					$('#plate_number_edit').val(response.plate_number);
					$('#mechanic_id_edit').val(response.mechanic_id);
							  if (response.mechanic_id && response.mechanic_name) {
								const newOption = new Option(response.mechanic_name, response.mechanic_id, true, true);
								$('#mechanic_id_edit').append(newOption).trigger('change');
							}

					$('#pay').val("Rp." + idrFormat(response.pay));
					// countTotal();
				},
				error: function(xhr, status, error) {
					alert('Error: ' + error);
				}
			});
		});

		draft();
		reloadItemDataTable();

		function reloadItemDataTable() {
			var currentUrl = '{{ url('item/datatablePaginateCashier') }}';
			var category = $("#category_item_id").val();
			var name = $("#item_name_filter").val();
			var page = $("#page").val();
			var newUrl = currentUrl + '?item_name_filter=' + name + '&category_id_filter=' + category +
				'&page=' + page;
			var page =
				$.ajax({
					url: newUrl,
					type: 'GET',
					success: function(response) {
						var items = response.data;
						var cardHtml = '';

						items.forEach(function(item) {
							var imageUrl = "{{ asset('') }}" + item.image;
							var sellingPrice = item.selling_price ? idrFormat(item.selling_price, false) : '-';
							var truncateName = item.item_name.length > 20 ? item.item_name.substring(0, 20) +
								'...' : item.item_name;
							var truncateBrand = item.brand.length > 20 ? item.brand.substring(0, 20) + '...' :
								item.brand;

							var card = `
											<div class="col-md-3 mb-4" style="display: flex; justify-content: center;">
												<div class="card item-list-card" style="display: flex; flex-direction: column; height: 100%; width: 100%;">
													<img src="${imageUrl}" alt="${item.item_name}" style="object-fit: cover; width: 100%; height: 200px;">
													<div class="card-body" style="flex: 1; padding: 1rem;">
														<h5 class="card-title" style="font-size: 1rem; margin-bottom: 0.5rem;">${truncateName ? truncateName : '-'}</h5>
														<h5 class="card-title" style="font-size: 1rem; margin-bottom: 0.5rem;">Rp${sellingPrice ? sellingPrice : '-'}</h5>
														<p class="card-text" style="font-size: 0.875rem; margin-bottom: 0.5rem; text-overflow: ellipsis; overflow: hidden; white-space: nowrap;">${truncateBrand ? truncateBrand : '-'}</p>
													</div>
													<div class="card-footer" style="display: flex; justify-content: center; gap: 0.5rem; padding: 0.5rem;">
														<a href="javascript:;" data-bs-toggle="tooltip" data-bs-placement="top" 
														onclick="addList('${item.id}', 'item')" class="btn btn-primary rounded-circle d-flex align-items-center justify-content-center" style="font-size: 1.5rem; padding: 0.5rem 1rem;">+</a>
														</div>
												</div>
											</div>`;
							cardHtml += card;
						});

						$('#item-cards').html(cardHtml);

						var tooltipTriggerList = [].slice.call(document.querySelectorAll(
							'[data-bs-toggle="tooltip"]'));
						var tooltipList = tooltipTriggerList.map(function(tooltipTriggerEl) {
							return new bootstrap.Tooltip(tooltipTriggerEl);
						});
						$(document).on('click', function(e) {
							var target = $(e.target);
							if (!target.closest('[data-bs-toggle="tooltip"]').length) {
								tooltipList.forEach(function(tooltip) {
									tooltip.hide();
								});
							}
						});
						$('[data-bs-toggle="tooltip"]').on('click', function(e) {
							e
								.stopPropagation();
							var tooltip = bootstrap.Tooltip.getInstance(this);
							if (tooltip) {
								tooltip.hide();
							}
						});
					},
					error: function() {
						$('#item-cards').html('<p>Failed to load items. Please try again later.</p>');
					}
				});
		}

		function prevPage() {
			var page = parseInt($("#page").val());
			if (page > 1) {
				$("#page").val(page - 1);
			}
			reloadItemDataTable();
		}

		function nextPage() {
			$("#page").val(parseInt($("#page").val()) + 1);
			reloadItemDataTable();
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
			"lengthMenu": [5, 10, 15],
			"pageLength": 5,
			"searching": false,
			"order": [],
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
						'\',\'service\')" class="badge badge-primary"><i class="fas fa-plus text-white"></i></a>';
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
			var name = $("#service_name_filter").val();
			var service = $("#category_service_id").val();
			var newUrl = currentUrl + '?service_filter=' + name + '&category_id_filter=' + service;
			serviceDatatable.ajax.url(newUrl).load(function() {
				$('[data-kt-menu]').each(function() {
					var menu = new KTMenu(this);
				});
			});
		}

		var data_status = 0;
		
		var cartDataTable = $('#cart_table').DataTable({
			"stripeClasses": [],
			"searching": false,
			"ordering": false,
			"paging": false,
			"info": false,
			processing: true,
			serverSide: true,
			ajax: {
				url: '{{ url('transaction/editCart/' . encryptString($transaction->id)) }}',
				"dataSrc": function(json) {
					var totalPrice = 0;
					json.data.forEach(row => {
						const qty = parseFloat(row.qty) || 0;
						const price = parseFloat(row.selling_price) || 0;
						const pay = parseFloat(row.pay) || 0;
						const totalRow = qty * price;
						totalPrice = totalPrice + totalRow;
						cleanTotalPrice = pay - totalPrice;
						
					});
					$('#price_total').text(idrFormat(totalPrice, true));
					$('#pay_return').text(idrFormat(cleanTotalPrice, true));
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
					"render": function(data, type, row) {
						return '<input type="number" style="width:50px" class="form-control form-control-sm" value="' +
							data + '" onchange="editQty(\'' + row.id + '\', this.value, \'' + row.qty +
							'\')">';
					}
				}, {
					data: 'selling_price',
					name: 'selling_price',
					width: '15%',
					"render": function(data, type, row) {
						var price = data ? data : 0;
						return idrFormat(price, false);
					}
				}, {
					"data": null,
					"name": 'subtotal',
					"render": function(data, type, row) {
						var subTotal = row.qty * row.selling_price;
						return idrFormat(subTotal);
					}
				},
				
				{
					"orderable": false,
					"searchable": false,
					"data": null,
					"width": "10%",
					"render": function(data, type, row, meta) {
						var html =
							'<a href="javascript:;" data-bs-placement="bottom" title="Hapus dari keranjang" onclick="deleteList(\'' +
							row.id + '\')" ><i class="fas fa-trash text-danger"></i></a>';
						return html;
					}
				}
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
			"drawCallback": function(settings) {
				$('.mechanic-select').on('change', function() {
					var cartId = $(this).data('cart-id');
					var mechanicId = $(this).val();

					$.ajax({
						url: '{{ url('cashier/update-mechanic') }}',
						method: 'POST',
						data: {
							cart_id: cartId,
							mechanic_id: mechanicId,
							_token: '{{ csrf_token() }}'
						},
						success: function(response) {
							if (response.success) {
								cartDataTable.ajax.reload(null, false);
							} else {
								alert('Gagal memperbarui mekanik: ' + response.message);
							}
						},
						error: function(xhr, status, error) {
							alert('Terjadi kesalahan: ' + error);
						}
					});
				});
			}
		});

		function reloadCartDataTable() {
			cartDataTable.ajax.reload();
			$('[data-kt-menu]').each(function() {
				var menu = new KTMenu(this);
			});
		}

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

		var total = 0;
		function countPayReturn() {
			var pay = $("#pay").val().replace(/\D/g, '');
			var price_total = $("#price_total").text().replace(/\D/g, '');
			var returnPay = pay - price_total;
			$("#pay_return").html(idrFormat(returnPay));
		}

		function draft() {
			BlockUI();
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "GET",
				url: "{{ url('cashier/draft') }}",
				success: function(response) {
					UnBlockUI();
					if (response.status == 1) {
						var data = response.draft;
						$("#status").val(data.status).change();
						$("#plate_number").val(data.plate_number);
						$("#pay").val(idrFormat(data.pay));
						// Kosongkan dropdown sebelum mengisi ulang dengan data terbaru
						$('.mechanic_id').empty();
						if (data.mechanic_id) {
							var option = new Option(value.mechanic_name, value.mechanic_id, false,
									true);
								$('.mechanic_id').append(option).trigger('change');
							
						}
					} else {
					
					}
				},
				error: function(response) {
					UnBlockUI();
					errorAjaxResponse(response);
				}
			});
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


		function addCart(id, type) {
			BlockUI();
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				url: "{{ url('cashier/add-cart') }}",
				data: {
					id: id,
					type: type,
					qty: 1,
				},
				success: function(response) {
					UnBlockUI();
					if (response.status == 1) {
						reloadCartDataTable();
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

		function updateMechanic(list_id, mechanic_id) {
			BlockUI();
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "POST",
				url: "{{ url('transaction/update-mechanic') }}/" + list_id,
				data: {
					_method: 'PUT',
					mechanic_id: mechanic_id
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
						reloadCartDataTable();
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
		//simpan data edit
		$("#form_data").submit(function(e) {
			BlockUI();
			var formdata = new FormData(this);
			formdata.append('pay', $("#pay").val().replace(/\D/g, ''));
			formdata.append('price_total', $("#price_total").val().replace(/\D/g, ''));
			formdata.append('_method', 'PUT');
			 // cek kalau field mechanic_id ada di form
			if ($("#mechanic_id").length > 0) {
				formdata.append('mechanic_id', $("#mechanic_id").val());
			}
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
							window.location.href = response.url;
							}
						});
						setTimeout(function() {
						window.location.href = response.url;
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

		$("#form_draft").submit(function(e) {
			BlockUI();
			var formdata = new FormData(this);
			formdata.append('pay', $("#pay").val().replace(/\D/g, ''));
			formdata.append('discount', $("#discount").val().replace(/\D/g, ''));
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				cache: false,
				contentType: false,
				processData: false,
				method: 'POST',
				url: "{{ url('cashier/save-draft') }}",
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
								draft();
							}
						});
						setTimeout(function() {
							Swal.close();
							draft();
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

		function deleteCart(id) {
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
						url: "{{ url('cashier/delete-cart') }}/" + id,
						data: {
							_method: 'DELETE'
						},
						success: function(response) {
							UnBlockUI();
							if (response.status == "1") {
								reloadCartDataTable();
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
		
		function submitData() {
			swal.fire({
				title: 'Konfirmasi',
				text: "Apakah data sudah benar?",
				icon: "warning",
				showCancelButton: true,
				confirmButtonText: 'Ya',
				cancelButtonText: 'Batal',
				confirmButtonClass: 'btn btn-primary me-3',
				cancelButtonClass: 'btn btn-secondary',
				buttonsStyling: false
			}).then(function(result) {
				if (result.value) {
					BlockUI();
					var formdata = new FormData();
					formdata.append('status', $("#status").val());
					formdata.append('plate_number', $("#plate_number").val());
					var mechanics = [];
					$('.mechanic-select').each(function() {
						var mechanicId = $(this).val();
						console.log('Mechanic ID:', mechanicId); // Debug nilai mechanicId
       
						if (mechanicId) {
							mechanics.push(mechanicId);
						}
					})
					formdata.append('mechanic_id', $('#mechanic_id').val());
					formdata.append('price_total', $("#price_total").val());
					formdata.append('pay', $("#pay").val().replace(/\D/g, ''));
					$.ajax({
						headers: {
							'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
						},
						type: "POST",
						url: "{{ url('cashier/submit-transaction') }}",
						data: formdata,
						processData: false,
						contentType: false,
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
										window.location.href = response.url;
									}
								});
								setTimeout(function() {
									window.location.href = response.url;
								}, 900);
							} else {
								swal.fire("Error!", response.msg, "error");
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
				}
			});
		}
	</script>
@endpush
