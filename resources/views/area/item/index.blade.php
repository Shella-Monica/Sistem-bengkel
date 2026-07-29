@extends('area._base')
@push('head')
	<link href="{{ asset('asset/tagify/tagify.min.css') }}" rel="stylesheet">
@endpush
@section('content')
	<div class="row">
		{{-- <div class="col-sm-6 col-lg-3">
			<div class="card bg-info">
				<div class="card-body">
					<h5 class="card-title"><svg width="30" height="30" viewBox="0 0 30 30" fill="none"
							xmlns="http://www.w3.org/2000/svg">
							<path fill-rule="evenodd" clip-rule="evenodd"
								d="M1.52391 15.2271H4.90213L4.90277 19.8987C4.90276 19.9823 4.92584 20.0642 4.96948 20.1355C5.01312 20.2068 5.07561 20.2646 5.15006 20.3026C5.2245 20.3406 5.308 20.3573 5.39133 20.3508C5.47466 20.3443 5.55457 20.3149 5.62225 20.2659L7.50738 18.8965L9.3726 20.2516C9.43923 20.3057 9.51981 20.3397 9.605 20.3499C9.69019 20.36 9.77651 20.3458 9.85395 20.3089C9.9314 20.2719 9.9968 20.2138 10.0426 20.1413C10.0884 20.0687 10.1127 19.9847 10.1126 19.8989V15.2271H13.4909C13.7704 15.2279 14.0384 15.3393 14.2361 15.537C14.4338 15.7347 14.5452 16.0026 14.546 16.2822V28.2492C14.5452 28.5288 14.4338 28.7967 14.2361 28.9944C14.0384 29.1921 13.7705 29.3035 13.4909 29.3043H1.52391C1.24431 29.3035 0.976392 29.1921 0.778686 28.9944C0.58098 28.7967 0.469554 28.5288 0.46875 28.2492V16.2822C0.469554 16.0026 0.580982 15.7347 0.77869 15.537C0.976398 15.3393 1.24431 15.2279 1.52391 15.2271ZM9.01652 0.695859H12.3947L12.3954 5.36754C12.3954 5.45112 12.4185 5.53306 12.4622 5.60433C12.5058 5.6756 12.5683 5.73343 12.6427 5.77141C12.7172 5.8094 12.8007 5.82607 12.884 5.81959C12.9673 5.81311 13.0472 5.78373 13.1149 5.73469L15 4.36529L16.8652 5.72045C16.9319 5.77446 17.0124 5.8085 17.0976 5.81861C17.1828 5.82873 17.2691 5.8145 17.3465 5.7776C17.424 5.74069 17.4894 5.6826 17.5352 5.61006C17.5809 5.53752 17.6052 5.4535 17.6053 5.36771V0.695801H20.9835C21.2631 0.696605 21.531 0.808039 21.7287 1.00576C21.9264 1.20348 22.0378 1.47141 22.0386 1.75102V13.7179C22.0378 13.9975 21.9264 14.2654 21.7287 14.4631C21.531 14.6608 21.2631 14.7723 20.9835 14.7731H9.01652C8.73693 14.7723 8.46902 14.6608 8.27132 14.4631C8.07363 14.2654 7.96221 13.9975 7.96143 13.7179V1.75102C7.96221 1.47142 8.07363 1.2035 8.27132 1.00578C8.46902 0.808061 8.73693 0.69662 9.01652 0.695801V0.695859ZM10.1597 12.9616H13.6604C13.7808 12.9616 13.8963 12.9137 13.9815 12.8286C14.0666 12.7434 14.1145 12.6279 14.1145 12.5075C14.1145 12.387 14.0666 12.2715 13.9815 12.1864C13.8963 12.1012 13.7808 12.0534 13.6604 12.0534H10.1597C10.0393 12.0534 9.92381 12.1012 9.83865 12.1864C9.75349 12.2715 9.70564 12.387 9.70564 12.5075C9.70564 12.6279 9.75349 12.7434 9.83865 12.8286C9.92381 12.9137 10.0393 12.9616 10.1597 12.9616ZM10.1597 11.8663H11.8993C12.0198 11.8663 12.1353 11.8184 12.2204 11.7333C12.3056 11.6481 12.3534 11.5326 12.3534 11.4122C12.3534 11.2918 12.3056 11.1763 12.2204 11.0911C12.1353 11.0059 12.0198 10.9581 11.8993 10.9581H10.1597C10.0393 10.9581 9.92381 11.0059 9.83865 11.0911C9.75349 11.1763 9.70564 11.2918 9.70564 11.4122C9.70564 11.5326 9.75349 11.6481 9.83865 11.7333C9.92381 11.8184 10.0393 11.8663 10.1597 11.8663ZM13.3029 0.695801V4.47709L14.726 3.44314C14.8035 3.3844 14.8978 3.35213 14.9951 3.35107C15.0923 3.35002 15.1873 3.38024 15.2661 3.43728L16.6971 4.47697V0.695801H13.3029ZM16.5091 15.2271H19.8874L19.8881 19.8986C19.8881 19.9822 19.9111 20.0641 19.9548 20.1354C19.9984 20.2067 20.0609 20.2645 20.1353 20.3025C20.2097 20.3405 20.2932 20.3572 20.3765 20.3507C20.4598 20.3443 20.5397 20.3149 20.6074 20.2659L22.4927 18.8965L24.3579 20.2516C24.4245 20.3057 24.5051 20.3397 24.5903 20.3498C24.6755 20.3599 24.7618 20.3457 24.8392 20.3088C24.9166 20.2719 24.982 20.2138 25.0278 20.1413C25.0736 20.0687 25.0979 19.9847 25.0979 19.8989V15.2271H28.4761C28.7557 15.2279 29.0236 15.3393 29.2213 15.537C29.419 15.7347 29.5304 16.0026 29.5312 16.2822V28.2492C29.5304 28.5288 29.419 28.7967 29.2213 28.9944C29.0236 29.1921 28.7557 29.3035 28.4761 29.3043H16.5091C16.2295 29.3035 15.9616 29.1921 15.7639 28.9944C15.5662 28.7967 15.4548 28.5288 15.454 28.2492V16.2822C15.4548 16.0026 15.5662 15.7347 15.7639 15.537C15.9616 15.3393 16.2296 15.2279 16.5091 15.2271V15.2271ZM17.6524 27.4927H21.153C21.2735 27.4927 21.389 27.4449 21.4741 27.3597C21.5593 27.2746 21.6071 27.159 21.6071 27.0386C21.6071 26.9182 21.5593 26.8027 21.4741 26.7175C21.389 26.6324 21.2735 26.5845 21.153 26.5845H17.6524C17.5319 26.5845 17.4164 26.6324 17.3313 26.7175C17.2461 26.8027 17.1983 26.9182 17.1983 27.0386C17.1983 27.159 17.2461 27.2746 17.3313 27.3597C17.4164 27.4449 17.5319 27.4927 17.6524 27.4927ZM17.6524 26.3974H19.392C19.5124 26.3974 19.6279 26.3496 19.7131 26.2644C19.7983 26.1793 19.8461 26.0638 19.8461 25.9433C19.8461 25.8229 19.7983 25.7074 19.7131 25.6222C19.6279 25.5371 19.5124 25.4892 19.392 25.4892H17.6524C17.5319 25.4892 17.4164 25.5371 17.3313 25.6222C17.2461 25.7074 17.1983 25.8229 17.1983 25.9433C17.1983 26.0638 17.2461 26.1793 17.3313 26.2644C17.4164 26.3496 17.5319 26.3974 17.6524 26.3974ZM20.7956 15.2271V19.0083L22.2188 17.9744C22.2962 17.9157 22.3906 17.8834 22.4878 17.8823C22.585 17.8813 22.68 17.9115 22.7587 17.9685L24.1898 19.0082V15.2271L20.7956 15.2271ZM2.66707 27.4928H6.16775C6.28819 27.4928 6.40369 27.4449 6.48885 27.3598C6.57401 27.2746 6.62186 27.1591 6.62186 27.0387C6.62186 26.9182 6.57401 26.8027 6.48885 26.7176C6.40369 26.6324 6.28819 26.5846 6.16775 26.5846H2.66707C2.54664 26.5846 2.43113 26.6324 2.34597 26.7176C2.26081 26.8027 2.21297 26.9182 2.21297 27.0387C2.21297 27.1591 2.26081 27.2746 2.34597 27.3598C2.43113 27.4449 2.54664 27.4928 2.66707 27.4928ZM2.66707 26.3975H4.40672C4.52715 26.3975 4.64266 26.3496 4.72782 26.2645C4.81298 26.1793 4.86082 26.0638 4.86082 25.9434C4.86082 25.8229 4.81298 25.7074 4.72782 25.6223C4.64266 25.5371 4.52715 25.4893 4.40672 25.4893H2.66707C2.54664 25.4893 2.43113 25.5371 2.34597 25.6223C2.26081 25.7074 2.21297 25.8229 2.21297 25.9434C2.21297 26.0638 2.26081 26.1793 2.34597 26.2645C2.43113 26.3496 2.54664 26.3975 2.66707 26.3975ZM5.81027 15.2271V19.0083L7.2334 17.9744C7.3109 17.9157 7.40522 17.8834 7.50246 17.8823C7.5997 17.8813 7.6947 17.9115 7.77346 17.9685L9.20438 19.0082V15.2271H5.81027Z"
								fill="white" />
						</svg>
						<span id="total_stat"></span>
					</h5>
					<p class="mb-0">Total Jenis Barang</p>
				</div>
			</div>
		</div>
		<div class="col-sm-6 col-lg-3">
			<div class="card bg-danger">
				<div class="card-body">
					<h5 class="card-title"><svg width="30" height="30" viewBox="0 0 30 30" fill="none"
							xmlns="http://www.w3.org/2000/svg">
							<path
								d="M25.7812 3.28125V5.15625C25.7808 5.52908 25.6326 5.88653 25.3689 6.15017C25.1053 6.4138 24.7478 6.56209 24.375 6.5625H18.2812V1.875H24.375C24.7478 1.87541 25.1053 2.0237 25.3689 2.28733C25.6326 2.55097 25.7808 2.90841 25.7812 3.28125ZM9.84375 1.875V6.5625H17.3438V1.875H9.84375ZM8.90625 1.875H2.8125C2.43966 1.87541 2.08222 2.0237 1.81858 2.28733C1.55495 2.55097 1.40666 2.90841 1.40625 3.28125V5.15625C1.40666 5.52908 1.55495 5.88653 1.81858 6.15017C2.08222 6.4138 2.43966 6.56209 2.8125 6.5625H8.90625V1.875ZM11.4306 14.025L13.4131 13.1974C13.4704 13.1735 13.5318 13.1612 13.5938 13.1612C13.6557 13.1612 13.7171 13.1735 13.7744 13.1974L15.7569 14.025C15.8281 14.0542 15.9055 14.0654 15.9821 14.0578C16.0587 14.0501 16.1322 14.0238 16.1963 13.9812C16.2604 13.9385 16.3131 13.8808 16.3497 13.813C16.3862 13.7453 16.4057 13.6696 16.4062 13.5926V7.5H10.7812V13.5926C10.7818 13.6696 10.8012 13.7453 10.8378 13.813C10.8744 13.8808 10.9271 13.9385 10.9912 13.9812C11.0552 14.0239 11.1288 14.0502 11.2054 14.0578C11.282 14.0654 11.3594 14.0542 11.4306 14.025ZM28.5938 21.5625C28.5938 22.8604 28.2089 24.1292 27.4878 25.2084C26.7667 26.2876 25.7417 27.1288 24.5426 27.6255C23.3435 28.1222 22.024 28.2521 20.751 27.9989C19.478 27.7457 18.3086 27.1207 17.3909 26.2029C16.4731 25.2851 15.8481 24.1158 15.5948 22.8428C15.3416 21.5698 15.4716 20.2503 15.9683 19.0511C16.465 17.852 17.3061 16.8271 18.3853 16.106C19.4645 15.3849 20.7333 15 22.0312 15C23.7711 15.002 25.4392 15.694 26.6695 16.9243C27.8998 18.1546 28.5918 19.8226 28.5938 21.5625ZM24.02 21.5625L25.3457 20.2368C25.5213 20.0609 25.62 19.8224 25.62 19.5738C25.62 19.3251 25.5213 19.0866 25.3457 18.9107L24.6828 18.2478C24.5068 18.0724 24.2685 17.9739 24.02 17.9739C23.7715 17.9739 23.5331 18.0724 23.3572 18.2478L22.0312 19.574L20.7053 18.2478C20.5294 18.0724 20.291 17.9739 20.0425 17.9739C19.794 17.9739 19.5557 18.0724 19.3797 18.2478L18.7168 18.9107C18.5412 19.0866 18.4425 19.3251 18.4425 19.5738C18.4425 19.8224 18.5412 20.0609 18.7168 20.2368L20.0425 21.5625L18.7168 22.8882C18.5412 23.0641 18.4425 23.3026 18.4425 23.5512C18.4425 23.7999 18.5412 24.0384 18.7168 24.2143L19.3797 24.8772C19.5557 25.0526 19.794 25.1511 20.0425 25.1511C20.291 25.1511 20.5294 25.0526 20.7053 24.8772L22.0312 23.551L23.3572 24.8772C23.5331 25.0527 23.7715 25.1513 24.02 25.1513C24.2685 25.1513 24.5069 25.0527 24.6828 24.8772L25.3457 24.2143C25.5213 24.0384 25.62 23.7999 25.62 23.5512C25.62 23.3026 25.5213 23.0641 25.3457 22.8882L24.02 21.5625ZM16.1867 26.25H3.75C3.37704 26.25 3.01935 26.1018 2.75563 25.8381C2.49191 25.5744 2.34375 25.2167 2.34375 24.8438V7.5H9.84375V13.5691C9.84213 13.8019 9.89795 14.0314 10.0063 14.2375C10.1146 14.4435 10.272 14.6197 10.4647 14.7503C10.6573 14.8809 10.8792 14.962 11.1107 14.9864C11.3422 15.0108 11.5761 14.9777 11.7918 14.8901L13.5938 14.1378L15.3957 14.8901C15.6134 14.9779 15.8494 15.0103 16.0827 14.9844C16.316 14.9584 16.5392 14.875 16.7322 14.7416C16.9253 14.6082 17.0823 14.4289 17.189 14.2199C17.2957 14.0108 17.3489 13.7786 17.3438 13.5439V7.5H24.8438V14.6187C23.3068 13.9937 21.6059 13.8968 20.0079 14.3431C18.4099 14.7894 17.0053 15.7537 16.0147 17.0847C15.0241 18.4156 14.5035 20.0379 14.5346 21.6967C14.5657 23.3556 15.1468 24.9571 16.1867 26.25ZM14.0625 20.625C14.0621 20.2522 13.9138 19.8947 13.6502 19.6311C13.3865 19.3674 13.0291 19.2192 12.6562 19.2188H5.625C5.25217 19.2192 4.89472 19.3674 4.63108 19.6311C4.36745 19.8947 4.21916 20.2522 4.21875 20.625V21.5625C4.21916 21.9353 4.36745 22.2928 4.63108 22.5564C4.89472 22.8201 5.25217 22.9683 5.625 22.9688H12.6562C13.0291 22.9683 13.3865 22.8201 13.6502 22.5564C13.9138 22.2928 14.0621 21.9353 14.0625 21.5625V20.625Z"
								fill="white" />
						</svg>
						<span id="empty_stat"></span>
					</h5>
					<p class="mb-0">Stok Habis</p>
				</div>
			</div>
		</div>--}}
		
	<div class="mb-3 mt-4">
		<button class="btn btn-lg text-primary shadow-sm" data-bs-toggle="modal" data-bs-target="#modal_add" type="button" style="background-color: white"><i
				class="fas fa-plus me-2"></i> Tambah Data</button>
	</div>
	<div class="card border-0 shadow-sm">
		<div class="card-body">
			<div class="row g-3 p-0">
				<div class="col-lg-3 col-sm-6">
					<input class="form-control" id="search_filter" type="text" placeholder="Cari Barang..." />
				</div>
				<div class="col-lg-3 col-sm-6">
					<select class="form-select select2" id="category_id_filter" onchange="reloadDataTable()">
						<option value=""></option>
					</select>
				</div>{{--
				<div class="col-lg-3 col-sm-6">
					<select class="form-select" id="stock_filter" onchange="reloadDataTable()">
						<option value="all">Seluruh Data</option>
						<option value="empty">Stok Habis</option>
						<option value="low">Stok Sedikit</option>
						<option value="lots">Stok Banyak</option>
					</select>
				</div>--}}
			</div>
			<div class="table-responsive">
				<table class="table w-full" id="category_table">
					<thead>
						<tr>
							<th>#</th>
							<th>Nama Barang</th>
							<th>Merek</th>
							<th>Kategori</th>
							<th>Stok</th>
							<th>Harga Modal</th>
							<th>Harga Barang</th>
							<th class="no-content">Aksi</th>
						</tr>
					</thead>
				</table>
			</div>
		</div>
	</div>

	{{-- modal detail --}}
	<div class="modal fade modal-xl" id="modalDetailBarang" aria-labelledby="exampleModalLabel" aria-hidden="true"
		tabindex="-1">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<div class="modal-body">
					<div class="d-flex">
						<div class="w-75">
							<div class="mb-5">
								<h4 class="fw-bold mb-3"><span id="itemName"></span></h4>
								<div class="d-flex mt-2">
									<div class="gy-5 me-5">
										<p class="fs-5 fw-medium">Merk</p>
										<p class="fs-5 fw-medium">Kategori</p>
										
									</div>
									<div class="gy-5 fw-bold">
										<p class="fs-5">: <span id="merk"></span></p>
										<p class="fs-5">: <span id="category"></span></p>
									</div>
								</div>
							</div>
							<div class="mb-5">
								<h4 class="fw-bold">Harga Barang</h4>
							</div>
							<div class="mb-5">
								<h4 class="fw-bold">Deskripsi</h4>
								<div class="d-flex mt-2">
									<p class="fs-5 fw-medium" id="deskripsi"></p>
								</div>
							</div>
						</div>
						<div class="w-25 d-flex flex-column align-items-center">
							<div>
								<div class="d-flex justify-content-center mb-3">
									<img class="img-fluid object-fit-cover border-danger-subtle rounded-4 d-block mx-auto border-2"
										id="imageDetailBarang" src="" alt="gambar barang" style="width: 12rem; height: 12rem;">
								</div>
								<p class="btn btn-lg btn-primary w-100 text-center" id="stock"></p>
							</div>
							<div class="d-flex justify-content-end mt-3 flex-wrap gap-3" id="badgeContainer" style="width: 14rem;">
								{{-- badge tags --}}
							</div>
						</div>
					</div>
					<div class="text-end">
						<button class="btn btn-lg btn-danger" data-bs-dismiss="modal" type="button">Tutup</button>
					</div>
				</div>
			</div>
		</div>
	</div>

	{{-- Modal add --}}
	<div class="modal fade" id="modal_add" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog"
		aria-labelledby="modal_addLabel" aria-hidden="true" tabindex="-1">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal_addLabel">Tambah Barang</h5>
					<button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
						<svg class="feather feather-x" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
							height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
							stroke-linecap="round" stroke-linejoin="round">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</button>
				</div>
				<form id="form_add" enctype="multipart/form-data">
					<div class="modal-body">
						<div class="row">
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Kategori</label>
									<select class="form-select select2" id="category_id_add" name="category_id">
										<option value=""></option>
									</select>
									<div class="invalid-feedback" id="error_category_id_add"></div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Nama Barang<span class="text-danger">*</span></label>
									<input class="form-control" id="item_name_add" name="item_name" type="text"
										placeholder="ketik nama barang">
									<div class="invalid-feedback" id="error_item_name_add"></div>
								</div>
							</div>
							
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Merek<span class="text-danger">*</span></label>
									<input class="form-control" id="brand_add" name="brand" type="text" placeholder="ketik merek">
									<div class="invalid-feedback" id="error_brand_add"></div>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Stok<span class="text-danger">*</span></label>
									<input class="form-control" id="stock_add" name="stock" type="number" placeholder="ketik stok" value="0" readonly>
									<div class="invalid-feedback" id="error_stock_add"></div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Harga Modal<span class="text-danger">*</span></label>
									<div class="input-group has-validation mb-4">
										<span class="input-group-text">Rp.</span>
										<input class="form-control" id="capital_price_add" name="capital_price" type="text"
											placeholder="ketik harga modal" oninput="return formatNumber(this, event)">
										<div class="invalid-feedback" id="error_capital_price_add"></div>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<label class="form-label">Harga Jual<span class="text-danger">*</span></label>
									<div class="row d-flex gx-2">
										<div class="col-12">
											<div class="input-group has-validation mb-4">
												<span class="input-group-text">Rp.</span>
												<input class="form-control" id="selling_price_add" name="selling_price" type="text"
													placeholder="ketik harga barang" oninput="formatNumber(this, event)">
												<div class="invalid-feedback" id="error_selling_price_add"></div>
											</div>
										</div>
									</div>
								</div>
							</div>

							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Gambar</label>
									<input class="form-control" id="image_add" name="image" type="file" accept=".jpg, .jpeg, .png">
									<div class="invalid-feedback" id="error_image_add"></div>
								</div>
							</div>

						</div>
					</div>
					<div class="modal-footer">
						<button class="btn btn btn-light-dark" data-bs-dismiss="modal" type="button"><i
								class="flaticon-cancel-12"></i> Batal</button>
						<button class="btn btn-primary" type="submit">Simpan</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	{{-- modal add --}}

	{{-- Modal edit --}}
	<div class="modal fade" id="modal_edit" data-bs-backdrop="static" data-bs-keyboard="false" role="dialog"
		aria-labelledby="modal_editLabel" aria-hidden="true" tabindex="-1">
		<div class="modal-dialog modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modal_editLabel">Edit Barang</h5>
					<button class="btn-close" data-bs-dismiss="modal" type="button" aria-label="Close">
						<svg class="feather feather-x" aria-hidden="true" xmlns="http://www.w3.org/2000/svg" width="24"
							height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
							stroke-linecap="round" stroke-linejoin="round">
							<line x1="18" y1="6" x2="6" y2="18"></line>
							<line x1="6" y1="6" x2="18" y2="18"></line>
						</svg>
					</button>
				</div>
				<form id="form_edit" enctype="multipart/form-data">
					<input id="id_edit" name="id" type="hidden">
					<div class="modal-body">
						<div class="row">
								<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Kategori</label>
									<select class="form-select select2" id="category_id_edit" name="category_id">
										<option value=""></option>
									</select>
									<div class="invalid-feedback" id="error_category_id_edit"></div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Nama Barang<span class="text-danger">*</span></label>
									<input class="form-control" id="item_name_edit" name="item_name" type="text"
										placeholder="ketik nama berang">
									<div class="invalid-feedback" id="error_item_name_edit"></div>
								</div>
							</div>
						
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Merek<span class="text-danger">*</span></label>
									<input class="form-control" id="brand_edit" name="brand" type="text" placeholder="ketik merek">
									<div class="invalid-feedback" id="error_brand_edit"></div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Stok<span class="text-danger">*</span></label>
									<input class="form-control" id="stock_edit" name="stock" type="number" placeholder="ketik stok" readonly>
									<div class="invalid-feedback" id="error_stock_edit"></div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Harga Modal<span class="text-danger">*</span></label>
									<div class="input-group has-validation mb-4">
										<span class="input-group-text">Rp.</span>
										<input class="form-control" id="capital_price_edit" name="capital_price" type="text"
											placeholder="ketik harga modal" oninput="return formatNumber(this, event)">
										<div class="invalid-feedback" id="error_capital_price_edit"></div>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group">
									<label class="form-label">Harga Jual<span class="text-danger">*</span></label>
									<div class="row d-flex gx-2">
										<div class="col-12">
											<div class="input-group has-validation mb-4">
												<span class="input-group-text">Rp.</span>
												<input class="form-control" id="selling_price_edit" name="selling_price" type="text"
													placeholder="ketik harga sama pasang" oninput="return formatNumber(this, event)">
												<div class="invalid-feedback" id="error_selling_price_edit"></div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="form-group mb-3">
									<label class="form-label">Gambar</label>
									<input class="form-control" id="image_edit" name="image" type="file" accept=".jpg, .jpeg, .png">
									<div class="invalid-feedback" id="error_image_edit"></div>
								</div>
							</div>
						<div class="modal-footer">
							<button class="btn btn btn-light-dark" data-bs-dismiss="modal" type="button"><i
									class="flaticon-cancel-12"></i> Batal</button>
							<button class="btn btn-primary" type="submit">Simpan</button>
						</div>
					</div>
				</form>
			</div>
		</div>
	</div>
	{{-- modal edit --}}
@endsection
@push('js')
	<script src="{{ asset('asset/tagify/tagify.min.js') }}"></script>
	<script>


		var datatable = $('#category_table').DataTable({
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
			responsive: false,
			processing: true,
			serverSide: true,
			ajax: {
				url: '{{ url('item/datatable') }}',
			},
			columns: [{
					"data": "DT_RowIndex",
					"name": "DT_RowIndex",
					"orderable": false,
					"searchable": false
				}, {
					data: 'item_name',
					name: 'item_name',
					className: 'text-wrap'
				}, {
					data: 'brand',
					name: 'brand',
					className: 'text-wrap'
				}, {
					data: 'category_name',
					name: 'item_categories.category_name',
					className: 'text-wrap',
					render: function(data, type, row) {
						if (data != '' && data != null) {
							return data;
						} else {
							return '-';
						}
					},
				}, {
					data: 'stock',
					name: 'stock',
				}, {
					data: 'capital_price',
					name: 'capital_price',
					render: function(data, type, row) {
						if (data != '' && data != null) {
							return idrFormat(data, true);
						} else {
							return '-'
						}
					}
				},
				{
					data: 'selling_price',
					name: 'selling_price',
					render: function(data, type, row) {
						if (data != '' && data != null) {
							return idrFormat(data, true);
						} else {
							return '-'
						}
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
		});


		$('#category_table tbody').on('mouseenter', 'tr', function() {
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

		$('#category_table').on('click', 'tbody td', function() {
			var columnIndex = $(this).index();
			if (columnIndex !== 12) {
				var table = $('#category_table').DataTable();
				var rowData = table.row(this).data();
				var name = rowData.brand ? rowData.brand : '-';
				var itemName = rowData.item_name ? rowData.item_name : '-';
				var category = rowData.category_name ? rowData.category_name : '-';
				var hargaBarang = "Rp " + idrFormat(rowData.selling_price ? rowData.selling_price : '0');
				var image = rowData.image ? '/' + rowData.image : '';
				var stock = rowData.stock;
			

				$('#itemName').text(itemName);
				$('#merk').text(name);
				$('#category').text(category);
				$('#hargaBarang').text(hargaBarang);
				$('#imageDetailBarang').attr('src', image);

				if (Number(stock) <= 0) {
					$('#stock').text('Stock ' + stock).removeClass('bg-warning bg-primary').addClass('bg-danger');
				} else if (Number(stock) <= Number(minStock)) {
					$('#stock').text('Stock ' + stock).removeClass('bg-danger bg-primary').addClass('bg-warning');
				} else {
					$('#stock').text('Stock ' + stock).removeClass('bg-danger bg-warning').addClass('bg-primary');
				}

				var tagsWithArray = tags.split(', ');
				var container = $('#badgeContainer');
				container.empty()
				$.each(tagsWithArray, function(index, tags) {
					var $badge = $('<span></span>').addClass('badge text-bg-primary rounded-pill fs-6').text(
						tags);
					container.append($badge);
				})
				console.log(rowData);
				$('#modalDetailBarang').modal('show');
			}
		})


		$("#search_filter").on("keyup", function() {
			datatable.search($(this).val()).draw();
		});

		 function reloadDataTable() {
            datatable.ajax.reload();
            $('[data-kt-menu]').each(function() {
                var menu = new KTMenu(this);
            });

            var currentUrl = '{{ url('item/datatable') }}';
            var category = $("#category_id_filter").val();
            var newUrl = currentUrl + '?category_id_filter=' + category;
            datatable.ajax.url(newUrl).load(function() {
                $('[data-kt-menu]').each(function() {
                    var menu = new KTMenu(this);
                });
            });
        }

		function getStatistics() {
			BlockUI();
			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				type: "GET",
				url: "{{ url('item/statistics') }}",
				dataType: 'json',
				success: function(response) {
					UnBlockUI();
					$('#total_stat').html(response.all);
					$('#empty_stat').html(response.empty_stock);
					$('#low_stat').html(response.low_stock);

				},
				error: function(response) {
					UnBlockUI();
					errorAjaxResponse(response);
				}
			});
		}
		getStatistics();

		initializeSelect2('category_id_filter', 'Kategori Barang', '{{ url('item-category/list') }}', 'category');
		initializeSelect2('category_id_add', 'Kategori Barang', '{{ url('item-category/list') }}', 'category', 'modal_add');
		initializeSelect2('category_id_edit', 'Kategori Barang', '{{ url('item-category/list') }}', 'category', 'modal_edit');

		$("#form_add").submit(function(e) {
			BlockUI();
			$("#category_id_add").removeClass('is-invalid');
			$("#item_name_add").removeClass('is-invalid');
			$("#brand_add").removeClass('is-invalid');
			$("#stock_add").removeClass('is-invalid');
			$("#capital_price_add").removeClass('is-invalid');
			$("#selling_price_add").removeClass('is-invalid');
			$("#image_add").removeClass('is-invalid');
			


			var formdata = new FormData(this);
			formdata.append('capital_price', $("#capital_price_add").val().replace(/\D/g, ''));
			formdata.append('selling_price', $("#selling_price_add").val().replace(/\D/g, ''));

			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				cache: false,
				contentType: false,
				processData: false,
				method: 'POST',
				url: "{{ url('item/create') }}",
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
								getStatistics();
							}
						});
						setTimeout(function() {
							Swal.close();
							$('#modal_add').modal('hide');
							$('#form_add')[0].reset();
							$('#category_id_add').val('').change();
							reloadDataTable();
							getStatistics();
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
						if (errorResponse.errors && errorResponse.errors.brand) {
							let errors = errorResponse.errors;
							$("#brand_add").addClass('is-invalid');
							$("#error_brand_add").html(errors.brand[0]);
						}
						if (errorResponse.errors && errorResponse.errors.item_name) {
							let errors = errorResponse.errors;
							$("#item_name_add").addClass('is-invalid');
							$("#error_item_name_add").html(errors.item_name[0]);
						}
						if (errorResponse.errors && errorResponse.errors.capital_price) {
							let errors = errorResponse.errors;
							$("#capital_price_add").addClass('is-invalid');
							$("#error_capital_price_add").html(errors.capital_price[0]);
						}
						if (errorResponse.errors && errorResponse.errors.stock) {
							let errors = errorResponse.errors;
							$("#stock_add").addClass('is-invalid');
							$("#error_stock_add").html(errors.stock[0]);
						}
						if (errorResponse.errors && errorResponse.errors.selling_price) {
							let errors = errorResponse.errors;
							$("#selling_price_add").addClass('is-invalid');
							$("#error_selling_price_add").html(errors.selling_price[0]);
						}
						
						if (errorResponse.errors && errorResponse.errors.image) {
							let errors = errorResponse.errors;
							$("#image_add").addClass('is-invalid');
							$("#error_image_add").html(errors.image[0]);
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
				url: "{{ url('item/detail') }}/" + id,
				dataType: 'json',
				success: function(response) {
					UnBlockUI();
					if (response.status == 1) {
						var data = response.item;
						$("#id_edit").val(id);
						$("#item_name_edit").val(data.item_name);
						$("#brand_edit").val(data.brand);
						if (data.category_id != null) {
							var categoryOption = new Option(data.category_name, data.category_id, true, true);
							$("#category_id_edit").append(categoryOption).trigger('change');
						}
						$("#stock_edit").val(data.stock);
						$("#capital_price_edit").val(idrFormat(data.capital_price));
						$("#selling_price_edit").val(idrFormat(data.selling_price));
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
			$("#item_name_edit").removeClass('is-invalid');
			$("#brand_edit").removeClass('is-invalid');
			$("#stock_edit").removeClass('is-invalid');
			$("#capital_price_edit").removeClass('is-invalid');
			$("#selling_price_edit").removeClass('is-invalid');
			$("#image_edit").removeClass('is-invalid');
			var formdata = new FormData(this);
			formdata.append('_method', 'PUT');
			formdata.append('capital_price', $("#capital_price_edit").val().replace(/\D/g, ''));
			formdata.append('selling_price', $("#selling_price_edit").val().replace(/\D/g, ''));

			$.ajax({
				headers: {
					'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
				},
				cache: false,
				contentType: false,
				processData: false,
				method: 'POST',
				url: "{{ url('item/update') }}/" + id,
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
								$('#category_id_edit').val('').change();
								reloadDataTable();
								getStatistics();
							}
						});
						setTimeout(function() {
							Swal.close();
							$('#modal_edit').modal('hide');
							$('#form_edit')[0].reset();
							$('#category_id_edit').val('').change();
							reloadDataTable();
							getStatistics();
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
						if (errorResponse.errors && errorResponse.errors.brand) {
							let errors = errorResponse.errors;
							$("#brand_edit").addClass('is-invalid');
							$("#error_brand_edit").html(errors.brand[0]);
						}
						if (errorResponse.errors && errorResponse.errors.item_name) {
							let errors = errorResponse.errors;
							$("#item_name_edit").addClass('is-invalid');
							$("#error_item_name_edit").html(errors.item_name[0]);
						}
						if (errorResponse.errors && errorResponse.errors.capital_price) {
							let errors = errorResponse.errors;
							$("#capital_price_edit").addClass('is-invalid');
							$("#error_capital_price_edit").html(errors.capital_price[0]);
						}
						if (errorResponse.errors && errorResponse.errors.stock) {
							let errors = errorResponse.errors;
							$("#stock_edit").addClass('is-invalid');
							$("#error_stock_edit").html(errors.stock[0]);
						}
						if (errorResponse.errors && errorResponse.errors.selling_price) {
							let errors = errorResponse.errors;
							$("#selling_price_edit").addClass('is-invalid');
							$("#error_selling_price_edit").html(errors.selling_price[0]);
						}
						
						if (errorResponse.errors && errorResponse.errors.image) {
							let errors = errorResponse.errors;
							$("#image_edit").addClass('is-invalid');
							$("#error_image_edit").html(errors.image[0]);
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
						url: "{{ url('item/delete') }}/" + id,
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
