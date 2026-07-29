@extends('area._base')
@push('head')
@endpush
@section('content')
<style>
	td.item-list {
    white-space: normal !important;
    word-wrap: break-word;
    max-width: 250px; /* bisa disesuaikan */
}
.item-list {
    padding-left: 18px;
    margin: 0;
}
.item-list li {
    margin-bottom: 2px;
}


</style>
	<div class="mb-3 mt-4">
		<a class="btn text-primary btn-lg shadow-sm" href="{{ url('purchase/form') }}" style="background-color: white;"><i class="fas fa-plus me-2"></i> Tambah
			Data</a>
	</div>
	<div class="card border-0 shadow-sm">
		<div class="card-body">
			<div class="row g-3 p-0">
				{{--  <div class="col-lg-3 col-sm-6">
					<input class="form-control" id="search_filter" type="text" placeholder="Cari Pembelian Barang" />
				</div>--}}
				<div class="col-lg-2 col-sm-6">
					<input class="form-control" id="date_filter" type="date" placeholder="Tanggal..." onchange="reloadDataTable()" />
				</div>
			</div>
			<table class="table" id="purchase_table">
				<thead>
					<tr>
						<th>#</th>
						<th>Tanggal Pembelian</th>
						<th >Nama Barang</th>
						<th >Harga</th>
						<th >Kuantitas</th>
						<th >Total Harga</th>
						<th class="no-content">Aksi</th>
					</tr>
				</thead>
			</table>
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
			// localStorage.removeItem('searchFilterValue');
		});
		
		var datatable = $('#purchase_table').DataTable({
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
				url: '{{ url('purchase/datatable') }}'
			},
			columns: [{
				"data": "DT_RowIndex",
				"name": "DT_RowIndex",
				"orderable": false,
				"searchable": false
			}, 
			{
				data: 'date',
				name: 'date',
				"searchable": false,
				className: 'text-wrap'
			},
			
//{
//				data: 'item_list',
//				name: 'item_list',
//				render: function(data) {
//					if (!data) return '';
//					let items = data.split(', ');
//					return '<ul class="item-list">' +
//							items.map(i => `<li>${i}</li>`).join('') +
//							'</ul>';
//				}

{
					data: 'item_name',
					name: 'item_name',
				},
				{
					data: 'price',
					name: 'price',
					render: function(data, type, row, meta) {
						return 'Rp ' + idrFormat(data);
					}
				},
				{
					data: 'qty',
					name: 'qty',
				},
				
				{
				"data": null,
				"name": null,
					render: function(data, type, row) {
					let total = row.qty * row.price;
							return  'Rp ' + idrFormat(total);
									
					}
				},
			{
				"orderable": false,
				"searchable": false,
				"data": null,
				"render": function(data, type, row, meta) {
					var url = `{{ url('purchase/edit') }}/${row.id}`;
					 var html = `<a class="btn btn-lg edit p-2 btn-primary shadow-sm" href="${url}">Edit</a>`;
   
					return html;
				},
				className: 'text-center'
			}],
			"initComplete": function(settings, json) {
				var savedPage = localStorage.getItem('purchasePage');
				if (savedPage !== null) {
					setTimeout(function() {
						datatable.page(parseInt(savedPage)).draw(false);
					}, 100);
				}
				localStorage.removeItem('purchasePage');
			},
			columnDefs: [{
				responsivePriority: 1,
				targets: [0, -1]
			}],
		});
		
		$('#purchase_table').on('click', 'td', function(e) {
			var colIndex = $(this).index();
			if (colIndex != 7) {
				e.preventDefault();
				var currentPage = datatable.page.info().page;
				localStorage.setItem('purchasePage', currentPage);
			}
		});
		
		$('#purchase_table').on('click', '.edit', function(e) {
			e.preventDefault();
			var currentPage = datatable.page.info().page;
			localStorage.setItem('purchasePage', currentPage);
			window.location.href = $(this).attr('href');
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
				window.location.href = `{{ url('purchase/edit') }}/${rowData.id}`;
				console.log(rowData);   
			}
		})

		$("#search_filter").on("keyup", function() {
			datatable.search($(this).val()).draw();
		});

	    function reloadDataTable() {
			var currentUrl = '{{ url('purchase/datatable') }}';
			var date = $("#date_filter").val();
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
