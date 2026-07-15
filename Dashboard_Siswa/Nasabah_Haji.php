<?php
$role = 'siswa';
$activePage = 'haji';
$pageTitle = 'Nasabah Haji - SmartBank AI';
$subPageMode = true;
$subPageTitle = 'Nasabah Haji';
$subPageIcon = 'flight_takeoff';
$backButton = true;
$backUrl = 'Dashboard_siswa.php';
?>
<!DOCTYPE html>
<html lang="id">
<script>(function(){var t=localStorage.getItem('appTheme');document.documentElement.classList.toggle('dark',t!=='light')})()</script>
<head>
<?php include '../includes/config.php'; ?>
</head>
<body class="bg-background text-on-surface font-body-md min-h-screen overflow-x-hidden">
<?php include '../includes/header.php'; ?>
<?php include '../includes/sidebar.php'; ?>
    <main class="pt-28 pb-16 px-6 md:pl-[calc(280px+24px)]">
        <div class="max-w-6xl mx-auto space-y-8">
            <section class="glass-card rounded-3xl p-8">
                <div class="flex flex-col gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-3xl bg-primary/10 text-primary flex items-center justify-center">
                            <span class="material-symbols-outlined text-3xl">flight_takeoff</span>
                        </div>
                        <div>
                            <h1 class="font-headline-md text-headline-md text-ivory-text">Nasabah Haji</h1>
                            <p class="text-on-surface-variant">Portal layanan nasabah Haji yang mencakup pendaftaran, verifikasi syariah, dan pengelolaan dana haji.</p>
                        </div>
                    </div>
                    <div class="grid gap-4 lg:grid-cols-3">
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Pendaftaran Calon</h2>
                            <p class="text-sm text-on-surface-variant">Input data pendaftar Haji, jadwal keberangkatan, dan kebutuhan tabungan sesuai ketentuan lembaga.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Verifikasi Akad</h2>
                            <p class="text-sm text-on-surface-variant">Pastikan akad simpanan Haji sesuai syariah dan bebas riba sebelum nasabah melanjutkan persyaratan.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Kesiapan Keuangan</h2>
                            <p class="text-sm text-on-surface-variant">Pantau plafon setoran dan saldo calon nasabah untuk kelancaran pembayaran setoran awal haji.</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="glass-card rounded-3xl p-8">
                <h2 class="font-headline-md text-headline-md text-ivory-text mb-4">Komponen Program Haji</h2>
                <ul class="space-y-4 text-on-surface-variant list-disc list-inside">
                    <li>Input data calon nasabah Haji dan kelengkapan dokumen pendaftaran.</li>
                    <li>Validasi kepatuhan syariah pada sumber dana dan akad layanan.</li>
                    <li>Penerbitan rekomendasi pembiayaan ibadah Haji secara digital.</li>
                    <li>Monitoring status nasabah dan proses pemberangkatan.</li>
                </ul>
                <div class="mt-8 flex gap-4">
                    <a href="../Simulasi/Pilih_Role.php" class="flex-1 bg-primary text-on-primary py-4 rounded-xl font-bold text-center hover:brightness-110 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">play_arrow</span> Mulai Simulasi Haji
                    </a>
                    <a href="Dashboard_siswa.php" class="flex-1 bg-surface-container-high text-on-surface py-4 rounded-xl font-bold text-center border border-outline-variant hover:bg-surface-variant transition-all">
                        Kembali ke Dashboard
                    </a>
                </div>
            </section>
        </div>
    </main>
<?php include '../includes/footer-common.php'; ?>
