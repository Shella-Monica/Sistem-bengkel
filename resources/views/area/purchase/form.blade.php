@extends('area._base')
@push('head')
    <link rel="stylesheet" type="text/css" href="{{ asset('asset/cork/src/assets/css/light/elements/alert.css') }}">
    <style>
        .item-name-text {
            font-size: 14px;
            margin: 0px;
        }

        .category-text {
            font-size: 12px;
            margin: 0px;
            color: grey;
        }

        .brand-text {
            font-size: 10px;
            margin: 0px;
            color: grey;
            font-weight: bold;
        }

        .tags-row {
            font-size: 10px;
            padding: 3px;
            margin-bottom: 1px;
            margin-right: 1px;
        }

        .image-item {
            height: 60px;
            width: 60px;
            border-radius: 4px;
        }
    </style>
@endpush
@section('content')
    <div class="mt-4 mb-3 d-flex justify-content-between">
        <a href="{{ url('purchase') }}" class="btn btn-warning shadow-sm btn-lg"><i class="fas fa-arrow-left me-2"></i> Kembali</a>
  </div>
    <div class="row">
        <div class="col-lg-5">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="m-0">List Barang</h5>
                </div>
                <div class="card-body">
                    <div class="row p-0 g-3">

                        <div class="col-lg-6">
                            <select id="category_id_filter" class="form-select select2" onchange="reloadItemDataTable()">
                                <option value=""></option>
                            </select>
                        </div>
                        <div class="col-12">
                            <input type="text" id="item_name_filter" class="form-control" placeholder="Nama barang..." oninput="reloadItemDataTable()" />
                        </div>
                    </div>
                    <table class="table" id="item_table">
                        <thead>
                            <tr>
                                <th>Barang</th>
                                <th class="no-content">Aksi</th>
                            </tr>
                        </thead>
                    </table>

                </div>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white">
                    <h5 class="m-0">Data Pembelian</h5>
                </div>
                <div class="card-body">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body">

                            <form id="form_draft">
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="mb-3 form-group">
                                            <label class="form-label">Tanggal Nota<span class="text-danger">*</span></label>
                                            <input type="date" class="form-control" placeholder="tanggal nota" name="date" id="date">
                                            <div id="error_date" class="invalid-feedback"></div>
                                        </div>
                                    </div>
                            </form>
                        </div>
                    </div>
                    <div class="card">
                        <table class="table" id="cart_table">
                            <thead>
                                <tr>
                                    <th>Barang</th>
                                    <th>Qty</th>
                                    <th>Harga</th>
                                    <th>Sub Total</th>
                                    <th class="no-content">Aksi</th>
                                </tr>
                            </thead>
                        </table>
                        <div class="text-end mx-4 mt-3">
                            <h5 id="price_total"></h5>
                        </div>
                    </div>
                    <div class="text-end mt-4">
                        <button type="button" onclick="submitData()" class="btn btn-primary shadow-none">Submit Pembelian</button>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('js')
    <script>
        initializeSelect2('category_id_filter', 'Kategori Barang', '{{ url('item-category/list') }}', 'category');
    </script>
    <script>
        draft();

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
            "lengthMenu": [10, 20, 50],
            "pageLength": 10,
            "searching": true,
            "order": [],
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
                    var itemName = row.item_name ? row.item_name : 'Nama Barang';
                    var sellingPrice = row.selling_price ? idrFormat(row.selling_price, false) : '-';
                    var category = row.category_name ? row.category_name : '-';

                    var html = '<div class="d-flex">' +
                        '<a href="javascript:;" onclick="modalImage(\'' + imageUrl + '\')">' +
                        '<img class="image-item" src="' + imageUrl + '" alt="">' +
                        '</a>' +
                        '<div class="ms-2">' +
                        '<p class="brand-text" id="brand_row">' + brand + '</p>' +
                        '<p class="item-name-text" id="item_name_row">' + itemName + '</p>' +
                        '<p class="selling-price-text" id="selling_price_row">' + sellingPrice + '</p>' +
                        '<p class="category-text" id="category_row">' + category + '</p>' +
                        '</div>' +
                        '</div>';
                    return html;
                }
            },  {
                "orderable": false,
                "searchable": false,
                "data": null,
                "render": function(data, type, row, meta) {
                    var html = '<a href="javascript:;" data-bs-placement="bottom" title="Tambah ke keranjang" onclick="addCart(\'' + row.id + '\')" class="btn btn-primary shadow-sm btn-sm"><i class="fas fa-plus"></i></a>';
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
            var category = $("#category_id_filter").val();
            var name = $("#item_name_filter").val();
            var newUrl = currentUrl + '?item_name_filter=' + name + '&category_id_filter=' + category ;
            itemDataTable.ajax.url(newUrl).load(function() {
                $('[data-kt-menu]').each(function() {
                    var menu = new KTMenu(this);
                });
            });
        }

        var price_total = 0;
        var data_status = 0;
        var cartDataTable = $('#cart_table').DataTable({

            "stripeClasses": [],
            "searching": false,
            "ordering": false,
            "paging": false,
            "info": false,
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: {
                url: '{{ url('purchase/cart-datatable') }}',
                "dataSrc": function(json) {
                    price_total = json.data.reduce((acc, row) => {
                        return acc + (Math.round(row.qty * row.price));
                    }, 0);
                    $('#price_total').text("Total : " + idrFormat(price_total, true));
                    return json.data;
                }
            },
            columns: [{
                "orderable": false,
                "searchable": false,
                "data": null,
                className: 'text-wrap',
                "render": function(data, type, row, meta) {
                    var imageUrl = "{{ asset('') }}" + row.image;
                    var brand = row.brand ? row.brand : '-';
                    var itemName = row.item_name ? row.item_name : 'Nama Barang';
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
                data: 'qty',
                name: 'qty',
                "render": function(data, type, row) {
                    return '<input type="number" style="width:80px" class="form-control form-control-sm" value="' + data + '" onchange="editQty(\'' + row.id + '\', this.value)">';
                }
            }, {
                data: 'price',
                name: 'price',
               "render": function(data, type, row) {
						var price = data ? data : 0;
						return idrFormat(price, false);
					}
            }, {
                "data": null,
                "width": "17%",
                render: function(data, type, row, meta) {
                    return idrFormat((row.price * row.qty), false);
                }
            }, {
                "orderable": false,
                "searchable": false,
                "data": null,
                "width": "10%",
                "render": function(data, type, row, meta) {
                    var html = '<a href="javascript:;" data-bs-placement="bottom" title="Hapus dari keranjang" onclick="deleteCart(\'' + row.id + '\')" ><i class="fas fa-trash text-danger"></i></a>';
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

        function reloadCartDataTable() {
            cartDataTable.ajax.reload();
            $('[data-kt-menu]').each(function() {
                var menu = new KTMenu(this);
            });
        }

        function draft() {
            BlockUI();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "GET",
                url: "{{ url('purchase/draft') }}",
                success: function(response) {
                    UnBlockUI();
                    if (response.status == 1) {
                        var data = response.draft;
                        $("#date").val(data.date);
                        $("#nota").val(data.nota);


                      
                    }
                },
                error: function(response) {
                    UnBlockUI();
                    errorAjaxResponse(response);
                }
            });
        }


        function addCart(item_id) {
            BlockUI();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: "{{ url('purchase/add-cart') }}",
                data: {
                    item_id: item_id
				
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

        function editQty(cart_id, qty) {
            BlockUI();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: "{{ url('purchase/edit-cart-qty') }}/" + cart_id,
                data: {
                    _method: 'PUT',
                    qty: qty,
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

        function editPrice(cart_id, price) {
            BlockUI();
            price = price.replace(/\D/g, '');
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "POST",
                url: "{{ url('purchase/edit-cart-price') }}/" + cart_id,
                data: {
                    _method: 'PUT',
                    price: price,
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

        $("#form_draft").submit(function(e) {
            BlockUI();
            $("#date").removeClass('is-invalid');
            $("#nota").removeClass('is-invalid');
            var formdata = new FormData(this);
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                url: "{{ url('purchase/save-draft') }}",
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

                        if (errorResponse.errors && errorResponse.errors.nota) {
                            let errors = errorResponse.errors;
                            $("#nota").addClass('is-invalid');
                            $("#error_nota").html(errors.nota[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.date) {
                            let errors = errorResponse.errors;
                            $("#date").addClass('is-invalid');
                            $("#error_date").html(errors.date[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.vendor_id) {
                            let errors = errorResponse.errors;
                            $("#vendor_id").addClass('is-invalid');
                            $("#error_vendor_id").html(errors.vendor_id[0]);
                        }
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
                        url: "{{ url('purchase/delete-cart') }}/" + id,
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
                    $("#date").removeClass('is-invalid');
                    $("#nota").removeClass('is-invalid');
                    $("#vendor_id").removeClass('is-invalid');

                    var formdata = new FormData();
                    formdata.append('date', $("#date").val());
                    formdata.append('nota', $("#nota").val());
                    formdata.append('vendor_id', $("#vendor_id").val());
                    formdata.append('description', $("#description").val());
                    $.ajax({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        type: "POST",
                        url: "{{ url('purchase/submit-purchase') }}",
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
                                        window.location.href = "{{ url('purchase') }}";
                                    }
                                });
                                setTimeout(function() {
                                    window.location.href = "{{ url('purchase') }}";
                                }, 900);
                            } else {
                                swal.fire("Error!", response.msg, "error");
                            }
                        },
                        error: function(response) {
                            UnBlockUI();
                            if (response.status == 422) {
                                let errorResponse = JSON.parse(response.responseText);

                                if (errorResponse.errors && errorResponse.errors.nota) {
                                    let errors = errorResponse.errors;
                                    $("#nota").addClass('is-invalid');
                                    $("#error_nota").html(errors.nota[0]);
                                }
                                if (errorResponse.errors && errorResponse.errors.date) {
                                    let errors = errorResponse.errors;
                                    $("#date").addClass('is-invalid');
                                    $("#error_date").html(errors.date[0]);
                                }
                                if (errorResponse.errors && errorResponse.errors.vendor_id) {
                                    let errors = errorResponse.errors;
                                    $("#vendor_id").addClass('is-invalid');
                                    $("#error_vendor_id").html(errors.vendor_id[0]);
                                }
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
