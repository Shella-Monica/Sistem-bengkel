@extends('area._base')
@push('head')
@endpush
@section('content')
    <div class="mt-4 mb-3">
        <button class="btn btn-lg text-primary shadow-sm" style="background-color: white;" type="button" data-bs-toggle="modal" data-bs-target="#modal_add"><i class="fas fa-plus me-2"></i> Tambah Data</button>
    </div>
    <div class="card border-0 shadow-sm">
        <div class="card-body">
            <div class="row p-0 g-3">
                <div class="col-lg-3 col-sm-6">
                    <input type="text" id="search_filter" class="form-control" placeholder="Cari Jasa..." />
                </div>
                <div class="col-lg-3 col-sm-6">
                    <select id="category_id_filter" class="form-select select2" onchange="reloadDataTable()">
                        <option value=""></option>
                    </select>
                </div>
            </div>
            <table class="table" id="service_table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kategori</th>
                        <th>Nama Jasa</th>
                        <th>Harga</th>
                        <th class="no-content">Aksi</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>


    {{-- Modal add --}}
    <div class="modal fade" id="modal_add" tabindex="-1" role="dialog" aria-labelledby="modal_addLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
        <div class="modal-dialog " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_addLabel">Tambah Jasa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form id="form_add" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3 form-group">
                            <label class="form-label">Kategori</label>
                            <select id="category_id_add" name="category_id" class="form-select select2">
                                <option value=""></option>
                            </select>
                            <div id="error_category_id_add" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">Nama Jasa<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="ketik kategori Jasa" name="service_name" id="service_name_add">
                            <div id="error_service_name_add" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">Harga<span class="text-danger">*</span></label>
                            <div class="input-group mb-4 has-validation">
                                <span class="input-group-text">Rp.</span>
                                <input type="text" class="form-control" placeholder="ketik harga" id="price_add" name="price" oninput="return formatNumber(this, event)">
                                <div id="error_price_add" class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn btn-light-dark" data-bs-dismiss="modal"><i class="flaticon-cancel-12"></i> Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- modal add --}}

    {{-- Modal edit --}}
    <div class="modal fade" id="modal_edit" tabindex="-1" role="dialog" aria-labelledby="modal_editLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
     <div class="modal-dialog " role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="modal_editLabel">Edit Jasa</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close">
                        <svg aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-x">
                            <line x1="18" y1="6" x2="6" y2="18"></line>
                            <line x1="6" y1="6" x2="18" y2="18"></line>
                        </svg>
                    </button>
                </div>
                <form id="form_edit" enctype="multipart/form-data">
                    <input type="hidden" name="id" id="id_edit">
                    <div class="modal-body">
                        <div class="mb-3 form-group">
                            <label class="form-label">Kategori</label>
                            <select id="category_id_edit" name="category_id" class="form-select select2">
                                <option value=""></option>
                            </select>
                            <div id="error_category_id_edit" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">Nama Jasa<span class="text-danger">*</span></label>
                            <input type="text" class="form-control" placeholder="ketik Nama Jasa" name="service_name" id="service_name_edit">
                            <div id="error_service_name_edit" class="invalid-feedback"></div>
                        </div>
                        <div class="mb-3 form-group">
                            <label class="form-label">Harga<span class="text-danger">*</span></label>
                            <div class="input-group mb-4 has-validation">
                                <span class="input-group-text">Rp.</span>
                                <input type="text" class="form-control" placeholder="ketik harga" id="price_edit" name="price" oninput="return formatNumber(this, event)">
                                <div id="error_price_edit" class="invalid-feedback"></div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn btn-light-dark" data-bs-dismiss="modal"><i class="flaticon-cancel-12"></i> Batal</button>
                        <button type="submit" class="btn btn-primary">Simpan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    {{-- modal edit --}}
@endsection
@push('js')
    <script>
        var datatable = $('#service_table').DataTable({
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
                url: '{{ url('service/datatable') }}'
            },
            columns: [{
                "data": "DT_RowIndex",
                "name": "DT_RowIndex",
                "orderable": false,
                "searchable": false
            }, {
                data: 'category_name',
                name: 'service_categories.category_name',
                render: function(data, type, row) {
                    if (data != '' && data != null) {
                        return data;
                    } else {
                        return '-';
                    }
                },
            }, {
                data: 'service_name',
                name: 'service_name',
                className: 'text-wrap'
            }, {
                data: 'price',
                name: 'price',
                className: 'text-wrap',
                render: function(data) {
                    return idrFormat(data, true);
                }
            }, {
                "orderable": false,
					"searchable": false,
					"data": null,
					"render": function(data, type, row, meta) {
						return `
							<a href="javascript:void(0);" onclick="editData('${row.id}')" title="Edit">
								<i class="fas fa-edit text-primary me-2"></i>
							</a>
							<a href="javascript:void(0);" onclick="deleteData('${row.id}')" title="Hapus">
								<i class="fas fa-trash-alt text-danger"></i>
							</a>
						`;
					},
					className: 'text-center'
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

        $("#search_filter").on("keyup", function() {
            datatable.search($(this).val()).draw();
        });

        function reloadDataTable() {
            datatable.ajax.reload();
            $('[data-kt-menu]').each(function() {
                var menu = new KTMenu(this);
            });

            var currentUrl = '{{ url('service/datatable') }}';
            var category = $("#category_id_filter").val();
            var newUrl = currentUrl + '?category_id_filter=' + category;
            datatable.ajax.url(newUrl).load(function() {
                $('[data-kt-menu]').each(function() {
                    var menu = new KTMenu(this);
                });
            });
        }

        initializeSelect2('category_id_filter', 'Kategori Jasa', '{{ url('service-category/list') }}', 'category');
        initializeSelect2('category_id_add', 'Kategori Jasa', '{{ url('service-category/list') }}', 'category', 'modal_add');
        initializeSelect2('category_id_edit', 'Kategori Jasa', '{{ url('service-category/list') }}', 'category', 'modal_edit');

        $("#form_add").submit(function(e) {
            BlockUI();
            $("#category_id_add").removeClass('is-invalid');
            $("#service_name_add").removeClass('is-invalid');
            $("#price_add").removeClass('is-invalid');
            var formdata = new FormData(this);
            formdata.append('price', $("#price_add").val().replace(/\D/g, ''));
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                url: "{{ url('service/create') }}",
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
                                $('#modal_add').modal('hide');
                                $('#form_add')[0].reset();
                                $('#category_id_add').val('').change();
                                reloadDataTable();
                            }
                        });
                        setTimeout(function() {
                            Swal.close();
                            $('#modal_add').modal('hide');
                            $('#form_add')[0].reset();
                            $('#category_id_add').val('').change();
                            reloadDataTable();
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

                        if (errorResponse.errors && errorResponse.errors.category_id) {
                            let errors = errorResponse.errors;
                            $("#category_id_add").addClass('is-invalid');
                            $("#error_category_id_add").html(errors.category_id[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.service_name) {
                            let errors = errorResponse.errors;
                            $("#service_name_add").addClass('is-invalid');
                            $("#error_service_name_add").html(errors.service_name[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.price) {
                            let errors = errorResponse.errors;
                            $("#price_add").addClass('is-invalid');
                            $("#error_price_add").html(errors.price[0]);
                        }
                    } else {
                        errorAjaxResponse(response);
                    }
                }
            });
            e.preventDefault();
        });


        function editData(id) {
            BlockUI();
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                type: "GET",
                url: "{{ url('service/detail') }}/" + id,
                dataType: 'json',
                success: function(response) {
                    UnBlockUI();
                    if (response.status == 1) {
                        var data = response.service;
                        $("#id_edit").val(id);
                        $("#service_name_edit").val(data.service_name);
                        $("#price_edit").val(idrFormat(data.price));
                        if (data.category_id != null) {
                            var categoryOption = new Option(data.category_name, data.category_id, true, true);
                            $("#category_id_edit").append(categoryOption).trigger('change');
                        }
                        $("#modal_edit").modal("show");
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
                    errorAjaxResponse(response);
                }
            });
        }

        $("#form_edit").submit(function(e) {
            BlockUI();
            var id = $("#id_edit").val();
            $("#category_id_edit").removeClass('is-invalid');
            $("#service_name_edit").removeClass('is-invalid');
            $("#price_edit").removeClass('is-invalid');
            var formdata = new FormData(this);
            formdata.append('_method', 'PUT');
            formdata.append('price', $("#price_edit").val().replace(/\D/g, ''));
            $.ajax({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                cache: false,
                contentType: false,
                processData: false,
                method: 'POST',
                url: "{{ url('service/update') }}/" + id,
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
                            timer: 900,
                        }).then((result) => {
                            if (result.isConfirmed) {
                                Swal.close();
                                $('#modal_edit').modal('hide');
                                $('#form_edit')[0].reset();
                                reloadDataTable();
                                $('#category_id_edit').val('').change();
                            }
                        });
                        setTimeout(function() {
                            Swal.close();
                            $('#modal_edit').modal('hide');
                            $('#form_edit')[0].reset();
                            $('#category_id_edit').val('').change();
                            reloadDataTable();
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

                        if (errorResponse.errors && errorResponse.errors.category_id) {
                            let errors = errorResponse.errors;
                            $("#category_id_edit").addClass('is-invalid');
                            $("#error_category_id_edit").html(errors.category_id[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.service_name) {
                            let errors = errorResponse.errors;
                            $("#service_name_edit").addClass('is-invalid');
                            $("#error_service_name_edit").html(errors.service_name[0]);
                        }
                        if (errorResponse.errors && errorResponse.errors.price) {
                            let errors = errorResponse.errors;
                            $("#price_edit").addClass('is-invalid');
                            $("#error_price_edit").html(errors.price[0]);
                        }
                    } else {
                        errorAjaxResponse(response);
                    }
                }
            });
            e.preventDefault();
        });

        function deleteData(id) {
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
                        url: "{{ url('service/delete') }}/" + id,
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
                                        reloadDataTable();
                                    }
                                });
                                setTimeout(function() {
                                    Swal.close();
                                    reloadDataTable();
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
