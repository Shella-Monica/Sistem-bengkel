@extends('area._base')
@push('head')
@endpush
@section('content')
	<div class="card border-0 shadow-sm">
		<div class="card-body">
			<div class="row g-3 align-items-center p-0">
				<div class="col-lg-2 col-sm-6">
					<input class="form-control" id="search_mechanic" type="text" placeholder="Cari Mekanik" oninput="searchMechanic()">
				</div>
				<div class="col-lg-3 col-sm-6">
					<input class="form-control" id="start_date" type="date" placeholder="Dari Tanggal"
						onchange="reloadDataTable()" />
				</div>
				<div class="col-lg-3 col-sm-6">
					<input class="form-control" id="end_date" type="date" placeholder="Sampai Tanggal"
						onchange="reloadDataTable()" />
				</div>
				<div class="col-lg-4 col-sm-12 text-end">
					<h3>Total Bonus:</h3>
				</div>
			</div>
			<table class="table" id="bonus_table">
				<thead>
					<tr>
						<th>Tanggal</th>
						<th>Mekanik</th>
						<th>Barang/jasa</th>
						<th>Bonus Mekanik</th>
					</tr>
				</thead>
			</table>
		</div>
	</div>
@endsection
@push('js')
	<script>
		var datatable = $('#bonus_table').DataTable({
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
				url: '{{ url('bonus/datatable') }}',
				type: 'GET',
				data: function(d) {
					d.search_mechanic = $('#search_mechanic').val();
					d.start_date = $('#start_date').val();
					d.end_date = $('#end_date').val();
				},
				error: function(xhr, error, thrown) {
					console.log('Ajax error:', error);
					console.log('Response:', xhr.responseText);
				}
			},
			columns: [{
				"orderable": false,
				"searchable": false,
				data: 'created_at',
				name: 'transactions.created_at',
			}, {
				"orderable": true,
				"searchable": true,
				data: 'mechanic',
				name: 'mechanic',
			}, {
				"orderable": true,
				"searchable": true,
				data: "item_service_name",
			}, {
				data: 'bonus',
				name: 'bonus',
				render: function(data, type, row, meta) {
					return data ? idrFormat(data, true) : '-';
				}
			}],
			"initComplete": function(settings, json) {
				$('[data-kt-menu]').each(function() {
					var menu = new KTMenu(this);
				});
			},
			"drawCallback": function(settings) {
				var totalBonus = settings.json.totalBonus;
				$('.col-lg-4.col-sm-12.text-end').html('<h3>Total Upah: ' + idrFormat(totalBonus, true) + '</h3>');

				// Periksa apakah ada data yang ditampilkan
				if (settings.json.data.length === 0) {
					$('#bonus_table tbody').html(
						'<tr><td colspan="4" class="text-center">Tidak ada data yang ditemukan</td></tr>');
				}
			},
			"language": {
				"emptyTable": "Tidak ada data yang ditemukan",
				"zeroRecords": "Tidak ada data yang ditemukan"
			},
			columnDefs: [{
				responsivePriority: 1,
				targets: [0, -1]
			}],
		});

		function applyFilters() {
			var mechanicName = $('#search_mechanic').val();
			var startDate = $('#start_date').val();
			var endDate = $('#end_date').val();

			console.log("Applying filters - Mechanic: " + mechanicName + ", Start Date: " + startDate + ", End Date: " +
				endDate);

			datatable.ajax.reload(null, false);
		}


		function formatDate(date) {
			var d = new Date(date);
			var month = '' + (d.getMonth() + 1);
			var day = '' + d.getDate();
			var year = d.getFullYear();

			if (month.length < 2)
				month = '0' + month;
			if (day.length < 2)
				day = '0' + day;

			return [year, month, day].join('-');
		}

		$('#search_mechanic').on('input', debounce(applyFilters, 300));
		$('#start_date, #end_date').on('change', applyFilters);

		// Fungsi debounce
		function debounce(func, wait) {
			var timeout;
			return function() {
				var context = this,
					args = arguments;
				clearTimeout(timeout);
				timeout = setTimeout(function() {
					func.apply(context, args);
				}, wait);
			};
		}
	</script>
@endpush
