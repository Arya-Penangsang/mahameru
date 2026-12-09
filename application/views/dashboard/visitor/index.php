<!DOCTYPE html>
<html dir="ltr" lang="en">

<?php include_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'components'.DIRECTORY_SEPARATOR.'html_head.php'); ?>

<body>
    <?php include_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'components'.DIRECTORY_SEPARATOR.'preloader.php'); ?>
    <div 
        id="main-wrapper" 
        data-layout="vertical" 
        data-navbarbg="skin5" 
        data-sidebartype="full"
        data-sidebar-position="absolute" 
        data-header-position="absolute" 
        data-boxed-layout="full"
    >
        <?php include_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'components'.DIRECTORY_SEPARATOR.'top_bar.php'); ?>
        <?php include_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'components'.DIRECTORY_SEPARATOR.'left_sidebar.php'); ?>
        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row align-items-center">
                    <div class="col-12">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 d-flex align-items-center">
                              <li class="breadcrumb-item"><a href="<?= base_url('/admin/dashboard') ?>" class="link"><i class="mdi mdi-home-outline fs-4"></i></a></li>
                              <li class="breadcrumb-item active" aria-current="page">Pengunjung</li>
                            </ol>
                          </nav>
                        <h1 class="mb-0 fw-bold">Pengunjung</h1> 
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    
                    <!-- column -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <?php if(false) { ?>
                                <form id="filter-klasifikasi-form" action="<?= base_url('dashboard/kode-klasifikasi') ?>" class="row mb-4">
                                    <input id="input-halaman" type="hidden" name="page" value="<?= $current_page ?>">
                                    <div class="col-12 col-md-3">
                                        <label for="search-table">Cari</label>
                                        <input type="text" name="search" value="" id="search-table" class="form-control" placeholder="Cari">
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label for="search-table">Urutkan</label>
                                        <?php if(false) { ?>
                                        <select name="sort" id="sort-table" class="form-control">
                                            <option value="kode" <?= !$sort OR $sort == 'kode' ? 'selected' : '' ?>>Kode</option>
                                            <option value="nama" <?= $sort == 'nama' ? 'selected' : '' ?>>Nama</option>
                                            <option value="arsip-terbanyak" <?= $sort == 'arsip-terbanyak' ? 'selected' : '' ?>>Arsip Terbanyak</option>
                                            <option value="arsip-tersedikit" <?= $sort == 'arsip-tersedikit' ? 'selected' : '' ?>>Arsip Tersedikit</option>
                                        </select>
                                        <?php } ?>
                                    </div>
                                    <div class="col-12 col-md-3">
                                        <label for="search-table">&nbsp;</label>
                                        <div>
                                            <button class="btn btn-primary"><i class="bi bi-search"></i> Cari</button>
                                        </div>
                                    </div>
                                </form>
                                <?php } ?>
                                <div class="table-responsive" style="min-height: 30rem">
                                    <table id="klasifikasi-table" class="table mb-0 table-hover align-middle text-nowrap">
                                        <thead>
                                            <tr>
                                                <th class="border-top-0">Nama</th>
                                                <th class="border-top-0">Usia</th>
                                                <th class="border-top-0">Alamat</th>
                                                <th class="border-top-0">Pekerjaan</th>
                                                <th class="border-top-0">Total Kunjungan</th>
                                                <th class="border-top-0">Terakhir Berkunjung</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($visitors as $key => $visitor) { ?>
                                                <tr>
                                                    <td>
                                                        <span class="fw-bold"><?= $visitor['nama'] ?></span> <br>
                                                        <a href="mailto:<?= $visitor['email'] ?>" style="color: #666"><?= $visitor['email'] ?></a>
                                                    </td>
                                                    <td><?= $visitor['usia'] ?></td>
                                                    <td><?= $visitor['alamat'] ?></td>
                                                    <td><?= $visitor['pekerjaan'] ?></td>
                                                    <td><?= $visitor['total_kunjungan'] ?></td>
                                                    <td><?= date('d M Y', strtotime($visitor['last_visit'])) ?></td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                                <div class="d-flex justify-content-end mt-4">
                                	<a href="<?= $current_page <= 1 ? '#' : base_url('dashboard/pengunjung?page='.($current_page-1)) ?>" class="btn btn-primary"
                                		style="border-radius: 10px 0 0 10px">
                                        <span class="d-none d-md-block">Sebelumnya</span>
                                        <span class="d-md-none"><<</span>
                                    </a>
                                	<div class="input-group" style="width: auto">
                                		<span class="input-group-text d-none d-md-block" style="border-radius: 0!important">Halaman</span>
                                		<input type="text" id="current-page" disabled value="<?= $current_page ?>"
                                			style="max-width: 3rem; padding: 0 10px; border-radius: 0!important">
                                		<span class="input-group-text" id="total-page"
                                			style="border-radius: 0px!important">dari <?= $total_page ?></span>
                                	</div>
                                	<a href="<?= $current_page >= $total_page ? '#' : base_url('dashboard/pengunjung?page='.($current_page+1)) ?>" class="btn btn-primary"
                                		style="border-radius: 0 10px 10px 0">
                                        <span class="d-none d-md-block">Selanjutnya</span>
                                        <span class="d-md-none">>></span>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="kodeBaruModal" data-bs-backdrop="static" data-bs-keyboard="false"  tabindex="-1" aria-labelledby="kodeBaruModalLabel" aria-hidden="true">
    	<div class="modal-dialog modal-dialog-centered">
    		<div class="modal-content">
                <div class="modal-header">
    				<h5 class="modal-title" id="kodeBaruModalLabel">Kode Klasifikasi Baru</h5>
    				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
    			</div>
    			<div class="modal-body">
                    <div class="mb-3">
                        <label for="">Kode<span class="text-danger">*</span></label>
                        <input id="kodeInput" required type="text" class="form-control" placeholder="Kode">
                        <div id="kodeError" class="error-text"></div>
                    </div>
                    <div class="mb-3">
                        <label for="">Nama<span class="text-danger">*</span></label>
                        <input id="namaInput" required type="text" class="form-control" placeholder="Nama">
                        <div id="namaError" class="error-text"></div>
                    </div>
    				<div class="mb-3">
                        <label for="">Keterangan</label>
                        <textarea id="deskripsiTextarea" class="form-control" rows="3" placeholder="Keterangan (optional)"></textarea>
                        <div id="deskripsiError" class="error-text"></div>
                    </div>
                    <div class="d-flex justify-content-end">
                        <button type="button" class="btn btn-light me-2" data-bs-dismiss="modal">Batal</button>
                        <button id="submitKodeBtn" type="button" class="btn btn-primary">Simpan</button>
                    </div>
    			</div>
    		</div>
    	</div>
    </div>
    <div class="text-center mb-4"> &copy; 2024 | Dinas Arpusda Wonosobo | versi <?= APP_VERSION ?> </div>

    <?php include_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'components'.DIRECTORY_SEPARATOR.'base_js.php'); ?>
</body>

</html>