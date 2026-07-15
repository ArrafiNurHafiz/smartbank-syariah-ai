<?php
$role = 'siswa';
$activePage = 'umkm';
$pageTitle = 'Nasabah UMKM - SmartBank AI';
$subPageMode = true;
$subPageTitle = 'Nasabah UMKM';
$subPageIcon = 'inventory_2';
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
                            <span class="material-symbols-outlined text-3xl">inventory_2</span>
                        </div>
                        <div>
                            <h1 class="font-headline-md text-headline-md text-ivory-text">Nasabah UMKM</h1>
                            <p class="text-on-surface-variant">Sistem akses untuk pendampingan calon nasabah UMKM, analisis usaha, dan persyaratan produk syariah.</p>
                        </div>
                    </div>
                    <div class="grid gap-4 lg:grid-cols-3">
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Profil UMKM</h2>
                            <p class="text-sm text-on-surface-variant">Lengkapi data usaha, jenis kelamin pemilik, omset, dan tujuan investasi untuk validasi pembukaan rekening.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Verifikasi Usaha</h2>
                            <p class="text-sm text-on-surface-variant">Gunakan checklist kepatuhan syariah untuk memastikan produk UMKM sesuai prinsip akad dan tidak mengandung riba.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Rekomendasi Produk</h2>
                            <p class="text-sm text-on-surface-variant">Berikan rekomendasi tabungan atau pembiayaan berdasarkan tipe usaha dan kebutuhan modal.</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="glass-card rounded-3xl p-8">
                <h2 class="font-headline-md text-headline-md text-ivory-text mb-4">Langkah Akses Program UMKM</h2>
                <ol class="space-y-4 list-decimal list-inside text-on-surface-variant">
                    <li>Pilih kategori UMKM dan isi data usaha secara lengkap.</li>
                    <li>Verifikasi kepatuhan akad sesuai prinsip syariah.</li>
                    <li>Review rekomendasi produk yang sesuai dengan profil usaha.</li>
                    <li>Simpan calon nasabah dan lanjutkan ke proses onboarding.</li>
                </ol>
                <div class="mt-8 flex gap-4">
                    <a href="../Simulasi/Pilih_Role.php" class="flex-1 bg-primary text-on-primary py-4 rounded-xl font-bold text-center hover:brightness-110 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">play_arrow</span> Mulai Simulasi UMKM
                    </a>
                    <a href="Dashboard_siswa.php" class="flex-1 bg-surface-container-high text-on-surface py-4 rounded-xl font-bold text-center border border-outline-variant hover:bg-surface-variant transition-all">
                        Kembali ke Dashboard
                    </a>
                </div>
            </section>
        </div>
    </main>
<?php include '../includes/footer-common.php'; ?>
