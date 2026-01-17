<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<nav class="sidebar">
    <div class="sidebar-header">
        <h2><i class="fas fa-school"></i> Manajemen Sekolah</h2>
    </div>
    <ul class="sidebar-menu">
        <li class="<?php echo ($active_menu == 'dashboard') ? 'active' : ''; ?>">
            <a href="<?php echo $path_to_root; ?>index.php"><i class="fas fa-th-large"></i> Dashboard</a>
        </li>

        <?php if ($_SESSION['role'] == 'admin'): ?>
            <li class="has-submenu data-master-hub <?php echo in_array($active_menu, ['siswa', 'guru', 'kelas', 'mata_pelajaran', 'tahun_ajaran', 'semester', 'jam_pelajaran']) ? 'open' : ''; ?>">
                <a href="javascript:void(0)"><i class="fas fa-database"></i> Data Master</a>
                <ul class="submenu">
                    <li class="<?php echo ($active_menu == 'siswa') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/siswa/index.php">Data Peserta Didik</a></li>
                    <li class="<?php echo ($active_menu == 'guru') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/guru/index.php">Data Tenaga Pendidik</a></li>
                    <li class="<?php echo ($active_menu == 'kelas') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/kelas/index.php">Data Manajemen Kelas</a></li>
                    <li class="<?php echo ($active_menu == 'mata_pelajaran') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/mata_pelajaran/index.php">Data Mata Pelajaran</a></li>
                    <li class="<?php echo ($active_menu == 'tahun_ajaran') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/tahun_ajaran/index.php">Data Tahun Pelajaran</a></li>
                    <li class="<?php echo ($active_menu == 'semester') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/semester/index.php">Data Semester Aktif</a></li>
                    <li class="<?php echo ($active_menu == 'jam_pelajaran') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/jam_pelajaran/index.php">Data Jam Pelajaran</a></li>
                </ul>
            </li>
        <?php endif; ?>

        <?php if ($_SESSION['role'] == 'admin' || $_SESSION['role'] == 'guru'): ?>
            <li class="has-submenu <?php echo in_array($active_menu, ['jadwal_kelas', 'absensi', 'nilai']) ? 'open' : ''; ?>">
                <a href="javascript:void(0)"><i class="fas fa-graduation-cap"></i> Akademik</a>
                <ul class="submenu">
                    <li class="<?php echo ($active_menu == 'jadwal_kelas') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/jadwal_kelas/index.php">Jadwal Pelajaran</a></li>
                    <li class="<?php echo ($active_menu == 'absensi') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/absensi/index.php">Presensi Harian</a></li>
                    <li class="<?php echo ($active_menu == 'nilai') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/nilai/index.php">Capaian Nilai</a></li>
                </ul>
            </li>

            <li class="has-submenu <?php echo in_array($active_menu, ['poin', 'ekskul', 'pengumuman', 'inventaris', 'spp']) ? 'open' : ''; ?>">
                <a href="javascript:void(0)"><i class="fas fa-concierge-bell"></i> Layanan</a>
                <ul class="submenu">
                    <li class="<?php echo ($active_menu == 'poin') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/poin/index.php">Poin & Kedisiplinan</a></li>
                    <li class="<?php echo ($active_menu == 'ekskul') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/ekskul/index.php">Ekstrakurikuler</a></li>
                    <li class="<?php echo ($active_menu == 'pengumuman') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/pengumuman/index.php">Pengumuman</a></li>
                    <li class="<?php echo ($active_menu == 'inventaris') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/inventaris/index.php">Inventaris Barang</a></li>
                    <?php if ($_SESSION['role'] == 'admin'): ?>
                        <li class="<?php echo ($active_menu == 'spp') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/spp/index.php">Keuangan (SPP)</a></li>
                    <?php endif; ?>
                </ul>
            </li>
        <?php endif; ?>

        <li class="has-submenu <?php echo (strpos($active_menu, 'laporan') !== false) ? 'open' : ''; ?>">
            <a href="javascript:void(0)"><i class="fas fa-chart-line"></i> Laporan</a>
            <ul class="submenu">
                <li class="<?php echo ($active_menu == 'laporan') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/laporan/index.php">Pusat Laporan</a></li>
                <li><a href="<?php echo $path_to_root; ?>pages/laporan/absensi.php">Laporan Absensi</a></li>
                <li><a href="<?php echo $path_to_root; ?>pages/laporan/poin.php">Laporan Poin</a></li>
                <li><a href="<?php echo $path_to_root; ?>pages/laporan/ranking.php">Ranking Siswa</a></li>
            </ul>
        </li>

        <?php if ($_SESSION['role'] == 'siswa'): ?>
            <li class="has-submenu <?php echo in_array($active_menu, ['jadwal_siswa', 'nilai_siswa', 'laporanku']) ? 'open' : ''; ?>">
                <a href="javascript:void(0)"><i class="fas fa-user-graduate"></i> Menu Siswa</a>
                <ul class="submenu">
                    <li class="<?php echo ($active_menu == 'jadwal_siswa') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/laporan/jadwal.php"><i class="fas fa-calendar-alt"></i> Jadwal Saya</a></li>
                    <li class="<?php echo ($active_menu == 'nilai_siswa') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/nilai/rapor.php"><i class="fas fa-file-alt"></i> Rapor Saya</a></li>
                    <li class="<?php echo ($active_menu == 'laporanku') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/laporan/index.php"><i class="fas fa-chart-line"></i> Laporanku</a></li>
                </ul>
            </li>
        <?php endif; ?>

        <?php if ($_SESSION['role'] == 'admin'): ?>
            <li class="has-submenu <?php echo in_array($active_menu, ['activity_logs', 'settings', 'poin_kategori']) ? 'open' : ''; ?>">
                <a href="javascript:void(0)"><i class="fas fa-cogs"></i> Sistem</a>
                <ul class="submenu">
                    <li class="<?php echo ($active_menu == 'activity_logs') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/activity_logs/index.php">Log Aktivitas</a></li>
                    <li class="<?php echo ($active_menu == 'poin_kategori') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/poin_kategori/index.php">Kategori Poin</a></li>
                    <li class="<?php echo ($active_menu == 'settings') ? 'active' : ''; ?>"><a href="<?php echo $path_to_root; ?>pages/settings/index.php">Pengaturan</a></li>
                </ul>
            </li>
        <?php endif; ?>

        <li><a href="#" onclick="confirmLogout(event)" style="color: #ff7675;"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
    </ul>
</nav>

<script>
    // Submenu Toggle Script
    document.addEventListener('DOMContentLoaded', function() {
        const submenuToggles = document.querySelectorAll('.has-submenu > a');

        submenuToggles.forEach(toggle => {
            toggle.addEventListener('click', function(e) {
                e.preventDefault();
                const parentLi = this.parentElement;

                // Close other submenus for Accordion feel
                document.querySelectorAll('.has-submenu').forEach(li => {
                    if (li !== parentLi) li.classList.remove('open');
                });

                parentLi.classList.toggle('open');
            });
        });

        // Mobile Sidebar Toggle
        const topHeader = document.querySelector('.top-header');
        if (topHeader) {
            const toggleBtn = document.createElement('button');
            toggleBtn.className = 'mobile-toggle';
            toggleBtn.innerHTML = '<i class="fas fa-bars"></i>';
            topHeader.prepend(toggleBtn);

            toggleBtn.addEventListener('click', function() {
                document.querySelector('.sidebar').classList.toggle('active');
            });
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            const sidebar = document.querySelector('.sidebar');
            const toggleBtn = document.querySelector('.mobile-toggle');
            if (window.innerWidth <= 768 &&
                sidebar.classList.contains('active') &&
                !sidebar.contains(e.target) &&
                (toggleBtn && !toggleBtn.contains(e.target))) {
                sidebar.classList.remove('active');
            }
        });
    });
</script>

<!-- SweetAlert2 -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    // Global function for delete confirmation
    function confirmDelete(id, page) {
        Swal.fire({
            title: 'Apakah Anda yakin?',
            text: "Data yang dihapus tidak dapat dikembalikan!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = page + '?id=' + id;
            }
        })
    }

    // Global function for logout confirmation
    function confirmLogout(event) {
        event.preventDefault(); // Prevent default link behavior
        Swal.fire({
            title: 'Konfirmasi Logout',
            text: "Apakah Anda yakin ingin keluar?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#3085d6',
            confirmButtonText: 'Ya, Keluar!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = '<?php echo $path_to_root; ?>logout.php';
            }
        })
    }

    // Global function for Excel Export
    function exportToExcel(tableID, filename = '') {
        var downloadLink;
        var dataType = 'application/vnd.ms-excel';
        var tableSelect = document.querySelector(tableID);

        // Clone the table to remove 'no-print' elements from export
        var tableClone = tableSelect.cloneNode(true);
        var noPrintElements = tableClone.querySelectorAll('.no-print');
        noPrintElements.forEach(el => el.remove());

        var tableHTML = tableClone.outerHTML.replace(/ /g, '%20');

        // Specify file name
        filename = filename ? filename + '.xls' : 'laporan_sekolah_' + new Date().getTime() + '.xls';

        // Create download link element
        downloadLink = document.createElement("a");

        document.body.appendChild(downloadLink);

        if (navigator.msSaveOrOpenBlob) {
            var blob = new Blob(['\ufeff', tableHTML], {
                type: dataType
            });
            navigator.msSaveOrOpenBlob(blob, filename);
        } else {
            // Create a link to the file
            downloadLink.href = 'data:' + dataType + ', ' + tableHTML;

            // Setting the file name
            downloadLink.download = filename;

            //triggering the function
            downloadLink.click();
        }
    }
</script>

<?php if (isset($_SESSION['success'])): ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'Berhasil!',
            text: '<?php echo $_SESSION['success']; ?>',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    <?php unset($_SESSION['success']); ?>
<?php endif; ?>

<?php if (isset($_SESSION['error'])): ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Gagal!',
            text: '<?php echo $_SESSION['error']; ?>',
            timer: 3000,
            showConfirmButton: false
        });
    </script>
    <?php unset($_SESSION['error']); ?>
<?php endif; ?>