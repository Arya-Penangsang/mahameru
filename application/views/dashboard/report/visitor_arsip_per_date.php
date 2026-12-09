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
                              <li class="breadcrumb-item active" aria-current="page">Laporan</li>
                              <li class="breadcrumb-item active" aria-current="page">Kunjungan/Unduhan Arsip</li>
                            </ol>
                          </nav>
                        <h1 class="mb-0 fw-bold">Kunjungan/Unduhan Arsip</h1> 
                    </div>
                </div>
            </div>
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <ul class="nav nav-pills mb-4 bg-light">
                            <li class="nav-item">
                                <a class="nav-link <?= (!$page || $page == 'visit') ? 'active' : '' ?>" aria-current="page" href="?page=visit&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&rentang=<?= $rentang ?>">Kunjungan Arsip</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link <?= ($page == 'download') ? 'active' : '' ?>" aria-current="page" href="?page=download&start_date=<?= $start_date ?>&end_date=<?= $end_date ?>&rentang=<?= $rentang ?>">Unduhan Arsip</a>
                            </li>
                        </ul>
                    </div>

                    <div class="col-12">
                        <hr>
                        <h4 class="fw-bold">Filter</h4>
                        <form action="" class="d-flex mb-4">
                            <div class="me-2">
                                <label for="">Tanggal Mulai</label>
                                <input type="date" class="form-control" name="start_date" value="<?= $start_date ?>">
                            </div>
                            <div class="me-2">
                                <label for="">Tanggal Selesai</label>
                                <input type="date" class="form-control" name="end_date" value="<?= $end_date ?>">
                            </div>
                            <div class="me-2">
                                <label for="">Rentang</label>
                                <select name="rentang" id="" class="form-control">
                                    <option value="harian" <?= $rentang == 'harian' ? 'selected' : '' ?>>Harian</option>
                                    <option value="mingguan" <?= $rentang == 'mingguan' ? 'selected' : '' ?>>Mingguan</option>
                                    <option value="bulanan" <?= $rentang == 'bulanan' ? 'selected' : '' ?>>Bulanan</option>
                                    <option value="tahunan" <?= $rentang == 'tahunan' ? 'selected' : '' ?>>Tahunan</option>
                                </select>
                            </div>
                            <div class="me-2">
                                <label for="">&nbsp;</label> <br>
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </div>
                            <div class="">
                                <label for="">&nbsp;</label> <br>
                                <?php if(!$page || $page == 'visit') { ?>
                                    <button type="button" onclick="exportTableToExcel('export-table', 'filename')" class="btn btn-success"><i class="bi bi-file-earmark-excel-fill"></i> Export Excel</button>
                                <?php } else { ?>
                                    <button type="button" onclick="exportTableToExcel('export-table2', 'filename')" class="btn btn-success"><i class="bi bi-file-earmark-excel-fill"></i> Export Excel</button>
                                <?php } ?>
                            </div>
                        </form>
                    </div>
                    <!-- column -->
                    <div class="col-12">
                        <div class="card border-0">
                            <div class="card-body">
                                <div class="table-responsive" style="min-height: 30rem">
                                    <?php if(!$page || $page == 'visit') { ?>
                                        <table id="export-table" class="table mb-0 table-hover align-middle text-nowrap">
                                            <thead>
                                                <tr>
                                                    <th class="border-top-0" style="width: 5px">Nomor</th>
                                                    <th class="border-top-0">Tanggal</th>
                                                    <th class="border-top-0">Pengunjung</th>
                                                    <th class="border-top-0">Arsip Dikunjungi</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($visits as $key => $visit) { ?>
                                                    <tr>
                                                        <td><?= $key+1 ?></td>
                                                        <td><?= $visit['date'] ?></td>
                                                        <td><?= $visit['nama'] ?></td>
                                                        <td>Arsip #<?= $visit['nomor_arsip'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php } else { ?>
                                        <table id="export-table2" class="table mb-0 table-hover align-middle text-nowrap">
                                            <thead>
                                                <tr>
                                                    <th class="border-top-0" style="width: 5px">Nomor</th>
                                                    <th class="border-top-0">Tanggal</th>
                                                    <th class="border-top-0">Pengunjung</th>
                                                    <th class="border-top-0">Arsip Diunduh</th>
                                                </tr>
                                            </thead>
                                            <tbody>
                                                <?php foreach($downloads as $key => $download) { ?>
                                                    <tr>
                                                        <td><?= $key+1 ?></td>
                                                        <td><?= $download['date'] ?></td>
                                                        <td><?= $download['nama'] ?></td>
                                                        <td>Arsip #<?= $download['nomor_arsip'] ?></td>
                                                    </tr>
                                                <?php } ?>
                                            </tbody>
                                        </table>
                                    <?php } ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <div class="text-center mb-4"> &copy; 2024 | Dinas Arpusda Wonosobo | versi <?= APP_VERSION ?> </div>

    <?php include_once(__DIR__.DIRECTORY_SEPARATOR.'..'.DIRECTORY_SEPARATOR.'components'.DIRECTORY_SEPARATOR.'base_js.php'); ?>

    <script>
        function exportTableToExcel(tableID, filename = '') {
            var downloadLink;
            var dataType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet;charset=UTF-8';
            var tableSelect = document.getElementById(tableID);
            var tableHTML = tableSelect.outerHTML.replace(/ /g, '%20');

            var ws = XLSX.utils.table_to_sheet(tableSelect);
            var wb = XLSX.utils.book_new();
            XLSX.utils.book_append_sheet(wb, ws, "Sheet1");

            var excelBuffer = XLSX.write(wb, {bookType: 'xlsx', type: 'array'});

            var blob = new Blob([excelBuffer], { type: dataType });

            downloadLink = document.createElement("a");
            downloadLink.href = URL.createObjectURL(blob);
            downloadLink.download = filename ? filename + '.xlsx' : 'excel_data.xlsx';

            document.body.appendChild(downloadLink);
            downloadLink.click();
            document.body.removeChild(downloadLink);
        }
    </script>
</body>

</html>