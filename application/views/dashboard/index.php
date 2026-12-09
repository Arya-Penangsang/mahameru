<!DOCTYPE html>
<html dir="ltr" lang="en">

<?php include_once(__DIR__.'/components/html_head.php'); ?>

<body>
    <?php include_once(__DIR__.'/components/preloader.php'); ?>
    <div 
        id="main-wrapper" 
        data-layout="vertical" 
        data-navbarbg="skin5" 
        data-sidebartype="full"
        data-sidebar-position="absolute" 
        data-header-position="absolute" 
        data-boxed-layout="full">
        <?php include_once(__DIR__.'/components/top_bar.php'); ?>
        <?php include_once(__DIR__.'/components/left_sidebar.php'); ?>
        <div class="page-wrapper">
            <div class="page-breadcrumb">
                <div class="row align-items-center">
                    <div class="col-6">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb mb-0 d-flex align-items-center">
                              <li class="breadcrumb-item"><a href="index.html" class="link"><i class="mdi mdi-home-outline fs-4"></i></a></li>
                              <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                          </nav>
                        <h1 class="mb-0 fw-bold">Dashboard</h1> 
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12 col-lg-8">
                        
                    </div>
                    <div class="col-12 col-lg-4">
                        
                    </div>
                </div>
                
                <div class="row">
                    <div class="col-lg-8">
                        <div class="card">
                            <div class="card-body">
                                <form class="row" method="GET">
                                    <div class="col-12">
                                        <h4 class="card-title">Filter statistik</h4>
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label for="">Tanggal awal</label>
                                        <input type="date" name="start" id="start-date-input" value="<?= $this->input->get('start', true) ?>" class="form-control">
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label for="">Tanggal akhir</label>
                                        <input type="date" name="end" id="end-date-input" value="<?= $this->input->get('end', true) ?>" class="form-control">
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label for="">Rentang</label>
                                        <select class="form-select" name="rentang" aria-label="Default select example">
                                            <option value="1" <?= $this->input->get('rentang', true) == 1 || !$this->input->get('rentang', true) ? 'selected' : '' ?>>Harian</option>
                                            <option value="2" <?= $this->input->get('rentang', true) == 2 ? 'selected' : '' ?>>Mingguan</option>
                                            <option value="3" <?= $this->input->get('rentang', true) == 3 ? 'selected' : '' ?>>Bulanan</option>
                                            <option value="4" <?= $this->input->get('rentang', true) == 4 ? 'selected' : '' ?>>Tahunan</option>
                                        </select>
                                    </div>
                                    <div class="col-12 col-lg-3">
                                        <label for="" class="d-none d-lg-block">&nbsp;</label>
                                        <button type="submit" class="btn btn-primary"><i class="bi bi-funnel-fill"></i> Filter</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="d-md-flex align-items-center">
                                    <div>
                                        <h4 class="card-title">Grafik Trafik Kunjungan Arsip</h4>
                                    </div>
                                    <div class="ms-auto d-flex no-block align-items-center">
                                        <ul class="list-inline dl d-flex align-items-center m-r-15 m-b-0">
                                            <li class="list-inline-item d-flex align-items-center text-info">
                                                <i class="fa fa-circle font-10 me-1"></i> Kunjungan
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="arsip-dilihat-chart mt-4" style="height: 400px;"></div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="d-md-flex align-items-center">
                                    <div>
                                        <h4 class="card-title">Grafik Pengunjung Unik</h4>
                                    </div>
                                    <div class="ms-auto d-flex no-block align-items-center">
                                        <ul class="list-inline dl d-flex align-items-center m-r-15 m-b-0">
                                            <li class="list-inline-item d-flex align-items-center text-info">
                                                <i class="fa fa-circle font-10 me-1"></i> Pengunjung
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="pengunjung-unik-chart mt-4" style="height: 400px;"></div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <div class="d-md-flex align-items-center">
                                    <div>
                                        <h4 class="card-title">Grafik Publikasi Arsip</h4>
                                        <!-- <h6 class="card-subtitle">Jumlah arsip dipublikasi 2 minggu terakhir</h6> -->
                                    </div>
                                    <div class="ms-auto d-flex no-block align-items-center">
                                        <ul class="list-inline dl d-flex align-items-center m-r-15 m-b-0">
                                            <li class="list-inline-item d-flex align-items-center text-info">
                                                <i class="fa fa-circle font-10 me-1"></i> Arsip
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="amp-pxl mt-4" style="height: 400px;"></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Trafik Kunjungan</h4>
                                <h1 class="mb-0"><?= number_format($total_viewers, 0, ',', '.') ?></h1>
                                <small class="text-secondary">kali dikunjungi</small>
                                <hr>
                                <div class="row">
                                    <div class="col-12 col-lg-4">
                                        <h6>Hari ini</h6>
                                        <h4 class="fw-bold"><?= number_format($today_viewers, 0, ',', '.') ?></h4>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <h6>Minggu ini</h6>
                                        <h4 class="fw-bold"><?= number_format($this_week_viewers, 0, ',', '.') ?></h4>
                                    </div>
                                    <div class="col-12 col-lg-4">
                                        <h6>Bulan ini</h6>
                                        <h4 class="fw-bold"><?= number_format($this_month_viewers, 0, ',', '.') ?></h4>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Pengunjung Terdaftar</h4>
                                <h1 class="mb-0"><?= number_format($total_visitor, 0, ',', '.') ?></h1>
                                <small class="text-secondary">akun</small>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Top Arsip</h4>
                                <h6 class="card-subtitle">Arsip dengan Kunjungan Terbanyak</h6>
                                <div id="arsip-top5" class="">
                                    <?php foreach($top_arsip as $arsip) { ?>
                                        <div class="pb-3">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <a href="/dashboard/arsip/detail/<?= $arsip['id'] ?>">
                                                        <h5 class="mb-0 fw-bold">#<?= $arsip['nomor'] ?></h5>
                                                        <small class="text-muted"><?= strlen($arsip['informasi']) > 50 ? substr($arsip['informasi'], 0, 50).'..' : $arsip['informasi'] ?></small>
                                                    </a>
                                                </div>
                                                <div class="ms-auto">
                                                    <span class="badge bg-light text-muted">dilihat <?= number_format($arsip['viewers'], 0, ',', '.') ?> kali</span>
                                                </div>
                                            </div>
                                            <small class="text-dark">Oleh: <?= $arsip['pencipta'] ?></small>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Top Pengunjung</h4>
                                <h6 class="card-subtitle">Pengunjung dengan Kunjungan Terbanyak</h6>
                                <div id="arsip-top5" class="">
                                    <?php foreach($top_visitor as $visitor) { ?>
                                        <div class="pb-3">
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <h5 class="mb-0 fw-bold"><?= @ucwords($visitor['nama']) ?></h5>
                                                    <small class="text-muted"><?= @strtolower($visitor['email']) ?></small> <br>
                                                    <small class="text-muted"><?= @ucwords(strtolower($visitor['alamat'])) ?></small>
                                                </div>
                                                <div class="ms-auto">
                                                    <span class="badge bg-light text-muted">dilihat <?= number_format($visitor['total'], 0, ',', '.') ?> kali</span>
                                                </div>
                                            </div>  
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Klasifikasi Terbanyak</h4>
                                <h6 class="card-subtitle">Klasifikasi dengan Arsip Dipublikasi Terbanyak</h6>
                                <div id="klasifikasi-top5" class="">
                                    <?php foreach($top_klasifikasi as $klasifikasi) { ?>
                                        <div class="py-3 d-flex align-items-center">
                                            <div>
                                                <a href="/dashboard/kode-klasifikasi/detail/${item.id}">
                                                    <h5 class="mb-0 fw-bold"><?= $klasifikasi['kode'] ?></h5>
                                                    <small class="text-muted"><?= strlen($klasifikasi['nama']) > 50 ? substr($klasifikasi['nama'], 0, 50).'..' : $klasifikasi['nama'] ?></small>
                                                </a>
                                            </div>
                                            <div class="ms-auto">
                                                <span class="badge bg-light text-muted"><?= $klasifikasi['arsip_count'] ?> arsip</span>
                                            </div>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <!-- column -->
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                <!-- title -->
                                <div class="d-md-flex">
                                    <div>
                                        <h4 class="card-title">Arsip Terakhir Ditambahkan</h4>
                                        <h5 class="card-subtitle">5 Arsip Terakhir Ditambahkan</h5>
                                    </div>
                                </div>
                                <!-- title -->
                                <div class="table-responsive">
                                    <table id="arsip-table" class="table mb-0 table-hover align-middle text-nowrap">
                                        <thead>
                                            <tr>
                                                <th class="border-top-0">No</th>
                                                <th class="border-top-0">Uraian Informasi</th>
                                                <th class="border-top-0">Lampiran</th>
                                                <th class="border-top-0">Pencipta</th>
                                                <th class="border-top-0">Status</th>
                                                <th class="border-top-0">Level</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach($last_arsips as $arsip) { ?>
                                                <tr role="button" data-id="<?= $arsip['id'] ?>">
                                                    <td><?= @$arsip['nomor'] ?></td>
                                                    <td class="">
                                                        <small class="fw-bold"><?= @$arsip['pencipta'] ?></small>
                                                        <br/>
                                                        <span class="fw-bold">
                                                            <?php if($arsip['klasifikasi_id']){  ?>
                                                                <?= $arsip['klasifikasi']['nama'] ?>. <?= strlen($arsip['klasifikasi']['nama']) > 20 ? substr($arsip['klasifikasi']['nama'], 0, 20).'..' : $arsip['klasifikasi']['nama']  ?>
                                                            <?php } ?>
                                                        </span>
                                                        <br/>
                                                        <small class="d-inline-block"><?= @$arsip['tanggal_formatted'] ?> - <?= strlen($arsip['informasi']) > 100 ? substr($arsip['informasi'], 0, 100) : $arsip['informasi'] ?></small>
                                                    </td>
                                                    <td>
                                                        <ul class="avatars">
                                                            <?= lampiranParser($arsip['lampirans']) ?>
                                                        </ul>
                                                    </td>
                                                    <td>
                                                        <a class="text-primary" href="/dashboard/pengelola/detail/<?= $arsip['admin_id'] ?>">
                                                            <img src="/assets/images/user.png" alt="" style="max-height: 40px" data-tippy-content="<?= $arsip['admin']['name'] ?>">
                                                        </a>
                                                    </td>
                                                    
                                                    <td><?= statusParser($arsip['status']) ?></td>
                                                    <td>
                                                        <?php if($arsip['level'] == 2) { ?>    
                                                            <span class="badge bg-success">Publik</span>
                                                        <?php } else { ?>
                                                            <span class="badge bg-danger">Rahasia</span>
                                                        <?php } ?>
                                                    </td>
                                                </tr>
                                            <?php } ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <?php if(false) { ?>
                <div class="row">
                    <!-- column -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Catatan Terbaru</h4>
                            </div>
                            <div class="comment-widgets scrollable">
                                <!-- Comment Row -->
                                <div class="d-flex flex-row comment-row m-t-0">
                                    <div class="p-2"><img src="<?= assets_url() ?>images/users/1.jpg" alt="user" width="50"
                                            class="rounded-circle"></div>
                                    <div class="comment-text w-100">
                                        <h6 class="font-medium">Hani Kusmawati</h6>
                                        <span class="m-b-15 d-block">Lorem Ipsum is simply dummy text of the printing
                                            and type setting industry. </span>
                                        <div class="comment-footer">
                                            <span class="text-muted float-end">April 14, 2021</span> 
                                            <span
                                                class="action-icons">
                                                <a href="javascript:void(0)"><i class="ti-pencil-alt"></i> Edit</a>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <!-- Comment Row -->
                                <div class="d-flex flex-row comment-row">
                                    <div class="p-2"><img src="<?= assets_url() ?>images/users/4.jpg" alt="user" width="50"
                                            class="rounded-circle"></div>
                                    <div class="comment-text active w-100">
                                        <h6 class="font-medium">Julia Rahimah</h6>
                                        <span class="m-b-15 d-block">Lorem Ipsum is simply dummy text of the printing
                                            and type setting industry. </span>
                                        <div class="comment-footer ">
                                            <span class="text-muted float-end">April 14, 2021</span>
                                            
                                            <span class="action-icons">
                                                <a href="javascript:void(0)"><i class="ti-pencil-alt"></i> Edit</a>
                                            
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <!-- Comment Row -->
                                <div class="d-flex flex-row comment-row">
                                    <div class="p-2"><img src="<?= assets_url() ?>images/users/5.jpg" alt="user" width="50"
                                            class="rounded-circle"></div>
                                    <div class="comment-text w-100">
                                        <h6 class="font-medium">Harja Budiman</h6>
                                        <span class="m-b-15 d-block">Lorem Ipsum is simply dummy text of the printing
                                            and type setting industry. </span>
                                        <div class="comment-footer">
                                            <span class="text-muted float-end">April 14, 2021</span>
                                            <span class="action-icons">
                                                <a href="javascript:void(0)"><i class="ti-pencil-alt"></i> Edit</a>
                                            
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- column -->
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h4 class="card-title">Aktivitas Terbaru</h4>
                                <ul class="list-group list-group-flush">
                                    <li class="list-group-item">
                                        <div class="d-flex flex-row comment-row m-t-0">
                                            <div class="p-2">
                                                <img src="http://mahameru.test/assets/images/users/1.jpg" alt="user" width="50" class="rounded-circle">
                                            </div>
                                            <div class="comment-text w-100 d-flex justify-content-between align-items-start">
                                                <div class="ms-2 me-auto">
                                                    <div class="fw-bold">Harja Budiman</div>
                                                    <span class="badge bg-warning">Mengubah</span> arsip #366
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="d-flex flex-row comment-row m-t-0">
                                            <div class="p-2">
                                                <img src="http://mahameru.test/assets/images/users/1.jpg" alt="user" width="50" class="rounded-circle">
                                            </div>
                                            <div class="comment-text w-100 d-flex justify-content-between align-items-start">
                                                <div class="ms-2 me-auto">
                                                    <div class="fw-bold">Rusman Marbun</div>
                                                    <span class="badge bg-info">Mengunggah</span> lampiran arsip #444
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="d-flex flex-row comment-row m-t-0">
                                            <div class="p-2">
                                                <img src="http://mahameru.test/assets/images/users/1.jpg" alt="user" width="50" class="rounded-circle">
                                            </div>
                                            <div class="comment-text w-100 d-flex justify-content-between align-items-start">
                                                <div class="ms-2 me-auto">
                                                    <div class="fw-bold">Lalita Uyainah</div>
                                                    <span class="badge bg-success">Menambah</span> arsip #123
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li class="list-group-item">
                                        <div class="d-flex flex-row comment-row m-t-0">
                                            <div class="p-2">
                                                <img src="http://mahameru.test/assets/images/users/1.jpg" alt="user" width="50" class="rounded-circle">
                                            </div>
                                            <div class="comment-text w-100 d-flex justify-content-between align-items-start">
                                                <div class="ms-2 me-auto">
                                                    <div class="fw-bold">Lalita Uyainah</div>
                                                    <span class="badge bg-danger">Menghapus</span> arsip #543
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
                <?php } ?>
        </div>
    </div>
    <div class="text-center mb-4"> &copy; 2024 | Dinas Arpusda Wonosobo | versi <?= APP_VERSION ?> </div>

    <?php include_once(__DIR__.'/components/base_js.php'); ?>
    <script src="<?= assets_url() ?>js/pages/dashboards/index.js?v=<?= time() ?>"></script>
    <script>
        $('#arsip-table tr').on('click', function() {
            window.location.href = '/arsip/detail'
        });

        $(document).ready(function() {
            tippy('[data-tippy-content]');
        })
    </script>
</body>

</html>