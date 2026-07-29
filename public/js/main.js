$('.basic-datatable').DataTable({
    "dom": "<'dt--top-section'<'row'<'col-12 col-sm-6 d-flex justify-content-sm-start justify-content-center'l><'col-12 col-sm-6 d-flex justify-content-sm-end justify-content-center mt-sm-0 mt-3'f>>>" +
        "<'table-responsive'tr>" +
        "<'dt--bottom-section d-sm-flex justify-content-sm-between text-center'<'dt--pages-count  mb-sm-0 mb-3'i><'dt--pagination'p>>",
    "oLanguage": {
        "oPaginate": {
            "sPrevious": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-left"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>',
            "sNext": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-arrow-right"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>'
        },
        "sInfo": "Showing page _PAGE_ of _PAGES_",
        "sSearch": '<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-search"><circle cx="11" cy="11" r="8"></circle><line x1="21" y1="21" x2="16.65" y2="16.65"></line></svg>',
        "sSearchPlaceholder": "Search...",
        "sLengthMenu": "Results :  _MENU_",
    },
    "stripeClasses": [],
    "lengthMenu": [7, 10, 20, 50],
    "pageLength": 10,
    responsive: true,
});

$('.plain-datatable').DataTable({
    "stripeClasses": [],
    searching: false,
    ordering: false,
    paging: false,
    info: false,
    lengthChange: false
});


function BlockUI() {
    document.getElementById('blocking-ui').style.display = 'block';
}

function UnBlockUI() {
    document.getElementById('blocking-ui').style.display = 'none';
}

function errorAjaxResponse(response) {
    if (response.status == 500) {
        swal.fire({
            icon: "error",
            title: 'Gagal !',
            text: 'Terjadi kesalahan !',
            showConfirmButton: true,
            timer: 1000
        });
    } else if (response.status == 401) {
        swal.fire({
            icon: "error",
            title: 'Gagal !',
            text: 'Anda harus login kembali',
            showConfirmButton: true,
            timer: 1000
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '{{ url('/') }}';
            }
        });
    } else if (response.status == 419) {
        swal.fire({
            icon: "error",
            title: 'Gagal !',
            text: 'Halaman kadaluarsa, silahkan reload halaman!',
            showConfirmButton: true,
            timer: 1000
        }).then((result) => {
            if (result.isConfirmed) {
                location.reload();
            }
        });
    } else {
        swal.fire({
            icon: "error",
            title: 'Gagal !',
            text: 'Sepertinya ada yang tidak beres...',
            showConfirmButton: true,
            timer: 1000
        });
    }
}

function separationNumber(b) {
    var _minus = false;
    if (b < 0) _minus = true;
    b = b.toString();
    b = b.replace(",", "");
    b = b.replace("-", "");
    c = "";
    panjang = b.length;
    j = 0;
    for (i = panjang; i > 0; i--) {
        j = j + 1;
        if (((j % 3) == 1) && (j != 1)) {
            c = b.substr(i - 1, 1) + "," + c;
        } else {
            c = b.substr(i - 1, 1) + c;
        }
    }
    if (_minus) c = "-" + c;
    return c;
}

function numbersonly(ini, e) {
    if (e.keyCode >= 49) {
        if (e.keyCode <= 57) {
            a = ini.value.toString().replace(".", "");
            b = a.replace(/[^\d]/g, "");
            b = (b == "0") ? String.fromCharCode(e.keyCode) : b + String.fromCharCode(e.keyCode);
            ini.value = separationNumber(b);
            return false;
        } else if (e.keyCode <= 105) {
            if (e.keyCode >= 96) {
                //e.keycode = e.keycode - 47;
                a = ini.value.toString().replace(".", "");
                b = a.replace(/[^\d]/g, "");
                b = (b == "0") ? String.fromCharCode(e.keyCode - 48) : b + String.fromCharCode(e.keyCode - 48);
                ini.value = separationNumber(b);
                //alert(e.keycode);
                return false;
            } else {
                return false;
            }
        } else {
            return false;
        }
    } else if (e.keyCode == 48) {
        a = ini.value.replace(".", "") + String.fromCharCode(e.keyCode);
        b = a.replace(/[^\d]/g, "");
        if (parseFloat(b) != 0) {
            ini.value = separationNumber(b);
            return false;
        } else {
            return false;
        }
    } else if (e.keyCode == 95) {
        a = ini.value.replace(".", "") + String.fromCharCode(e.keyCode - 48);
        b = a.replace(/[^\d]/g, "");
        if (parseFloat(b) != 0) {
            ini.value = separationNumber(b);
            return false;
        } else {
            return false;
        }
    } else if (e.keyCode == 8 || e.keycode == 46) {
        a = ini.value.replace(".", "");
        b = a.replace(/[^\d]/g, "");
        b = b.substr(0, b.length - 1);
        if (separationNumber(b) != "") {
            ini.value = separationNumber(b);
        } else {
            ini.value = "";
        }

        return false;
    } else if (e.keyCode == 9) {
        return true;
    } else if (e.keyCode == 17) {
        return true;
    } else {
        //alert (e.keyCode);
        return false;
    }
}

function idrFormat(angka, format = false) {
    var numberString = angka.toString();
    var negative = false;

    // Check if the number is negative
    if (numberString.charAt(0) === '-') {
        negative = true;
        numberString = numberString.substr(1); // Remove the negative sign for formatting
    }

    var sisa = numberString.length % 3;
    var rupiah = numberString.substr(0, sisa);
    var ribuan = numberString.substr(sisa).match(/\d{3}/g);

    if (ribuan) {
        var separator = sisa ? ',' : '';
        rupiah += separator + ribuan.join(',');
    }

    // Add the negative sign back if the number was negative
    if (negative) {
        rupiah = '-' + rupiah;
    }

    if (format == true) {
        rupiah = 'Rp. ' + rupiah;
    }

    return rupiah;
}

function formatNumber(input) {
    let value = input.value.replace(/\./g, '');
    value = value.replace(/\D/g, '');
    value = new Intl.NumberFormat('en-US').format(value);
    input.value = value;
}

function generateDropdown(list) {
    var html = '<a class="dropdown-toggle" href="#" role="button" id="elementDrodpown"  data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="true" ><svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-more-horizontal"><circle cx="12" cy="12" r="1"></circle><circle cx="19" cy="12" r="1"></circle><circle cx="5" cy="12" r="1"></circle></svg></a><div class="dropdown-menu right" aria-labelledby="elementDrodpown" style="will-change: transform; position: absolute; transform: translate3d(105px, 0, 0px); top: 0px; left: 0px;">';
    html += list;
    html += '</div>';

    return html;
}

function initializeSelect2(elementId, placeholder, url, categoryField, modalId = null) {
    let select2Config = {
        width: '100%',
        theme: 'bootstrap-5',
        placeholder: placeholder,
        allowClear: true,
        multiple : false,
        ajax: {
            url: url,
            dataType: 'json',
            data: function(params) {
                return {
                    term: params.term,
                    page: params.page
                };
            },
            processResults: function(data, params) {
                params.page = params.page || 1;
                return {
                    results: data[categoryField],
                    pagination: {
                        more: (params.page * 30) < data.total_count
                    }
                };
            },
            cache: true
        },
    };
    if (modalId) {
        select2Config.dropdownParent = $('#' + modalId);
    }

    $('#' + elementId).select2(select2Config);
}

function modalImage(imgUrl) {
    $('#image_modal_image').attr('src', imgUrl);
    $("#modal_image").modal("show");
    console.log(imgUrl);
}

