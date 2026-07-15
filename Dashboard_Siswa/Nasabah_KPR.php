<?php
$role = 'siswa';
$activePage = 'kpr';
$pageTitle = 'Nasabah KPR - SmartBank AI';
$subPageMode = true;
$subPageTitle = 'Nasabah KPR';
$subPageIcon = 'home_work';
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
                            <span class="material-symbols-outlined text-3xl">home_work</span>
                        </div>
                        <div>
                            <h1 class="font-headline-md text-headline-md text-ivory-text">Nasabah KPR</h1>
                            <p class="text-on-surface-variant">Modul manajemen nasabah KPR untuk evaluasi kredit, akad syariah, dan simulasi angsuran.</p>
                        </div>
                    </div>
                    <div class="grid gap-4 lg:grid-cols-3">
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Analisis Kredit</h2>
                            <p class="text-sm text-on-surface-variant">Nilai kelayakan pelanggan dengan indikator pendapatan, jaminan, dan komitmen cicilan.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Akad Syariah</h2>
                            <p class="text-sm text-on-surface-variant">Terapkan akad musyarakah atau murabahah yang sesuai untuk pembiayaan perumahan.</p>
                        </div>
                        <div class="p-6 rounded-3xl bg-surface-container-high shadow-sm border border-outline-variant">
                            <h2 class="font-semibold text-ivory-text mb-2">Simulasi Angsuran</h2>
                            <p class="text-sm text-on-surface-variant">Tampilkan ilustrasi angsuran dan tenor untuk membantu nasabah membuat keputusan yang tepat.</p>
                        </div>
                    </div>
                </div>
            </section>
            <section class="glass-card rounded-3xl p-8">
                <h2 class="font-headline-md text-headline-md text-ivory-text mb-4">Langkah Akses Program KPR</h2>
                <ul class="space-y-4 text-on-surface-variant list-disc list-inside">
                    <li>Masukkan data calon debitur dan properti yang akan dibiayai.</li>
                    <li>Review kelayakan sesuai prinsip syariah dan risiko kredit.</li>
                    <li>Berikan rekomendasi tenor dan margin sesuai standar bank syariah.</li>
                    <li>Generate dokumen simulasi angsuran untuk persetujuan nasabah.</li>
                </ul>
                <div class="mt-8 flex gap-4">
                    <a href="../Simulasi/Pilih_Role.php" class="flex-1 bg-primary text-on-primary py-4 rounded-xl font-bold text-center hover:brightness-110 transition-all flex items-center justify-center gap-2">
                        <span class="material-symbols-outlined">play_arrow</span> Mulai Simulasi KPR
                    </a>
                    <a href="Dashboard_siswa.php" class="flex-1 bg-surface-container-high text-on-surface py-4 rounded-xl font-bold text-center border border-outline-variant hover:bg-surface-variant transition-all">
                        Kembali ke Dashboard
                    </a>
                </div>
            </section>
        </div>
    </main>
<?php include '../includes/footer-common.php'; ?>
