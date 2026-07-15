<?php
$role = 'siswa';
$activePage = 'fraud';
$pageTitle = 'Deteksi Fraud - SmartBank AI';
$subPageMode = true;
$subPageTitle = 'Deteksi Fraud';
$subPageIcon = 'security';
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
                            <span class="material-symbols-outlined text-3xl">security</span>
                        </div>
                        <div>
                            <h1 class="font-headline-md text-headline-md text-ivory-text">Deteksi Fraud</h1>
                            <p class="text-on-surface-variant">Halaman analitik untuk deteksi transaksi mencurigakan, pola risiko, dan audit kepatuhan syariah.</p>
                        </div>
                    </div>
                    <div class="grid gap-4 lg:grid-cols-3">
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Pola Risiko</h2>
                            <p class="text-sm text-on-surface-variant">Analisis pola transaksi, tanda-tanda penghindaran kepatuhan, dan anomali pelanggan.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Audit Transaksi</h2>
                            <p class="text-sm text-on-surface-variant">Cek riwayat transaksi dan kegiatan yang dapat mengindikasikan money laundering atau maysir.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Tindakan Pencegahan</h2>
                            <p class="text-sm text-on-surface-variant">Beri rekomendasi tindakan mitigasi dan laporkan kasus untuk tim kepatuhan.</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="glass-card rounded-3xl p-8">
                <h2 class="font-headline-md text-headline-md text-ivory-text mb-4">Alur Deteksi Fraud</h2>
                <ul class="space-y-4 text-on-surface-variant list-disc list-inside">
                    <li>Monitoring transaksi reguler dan deteksi anomali real-time.</li>
                    <li>Pengecekan terhadap profil nasabah dan pola rekening.</li>
                    <li>Pembuatan laporan kecurigaan untuk tim kepatuhan internal.</li>
                    <li>Pengambilan tindakan keamanan berdasarkan hasil analisis.</li>
                </ul>
                <div class="mt-8 flex gap-4">
                    <a href="../Simulasi/Pilih_Role.php" class="flex-1 bg-primary text-on-primary py-4 rounded-xl font-bold text-center hover:brightness-110 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">play_arrow</span> Mulai Simulasi Fraud
                    </a>
                    <a href="Dashboard_siswa.php" class="flex-1 bg-surface-container-high text-on-surface py-4 rounded-xl font-bold text-center border border-outline-variant hover:bg-surface-variant transition-all">
                        Kembali ke Dashboard
                    </a>
                </div>
            </section>
        </div>
    </main>
<?php include '../includes/footer-common.php'; ?>
