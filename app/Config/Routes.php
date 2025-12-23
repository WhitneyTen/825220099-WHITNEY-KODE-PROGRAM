<?php

use CodeIgniter\Router\RouteCollection;

// Auth routes FIRST - Shield provides login/logout
service('auth')->routes($routes);

//rute ke halaman utama pakai controller home fungsi index() --> nanti di cek lagi apakah emang diperlukan
$routes->get('/', 'Home::index');

// Ganti Password (harus login), get itu untuk tampilin form, kalau post untuk proses perubahan password
$routes->get('change-password', 'ChangePassword::index');
$routes->post('change-password', 'ChangePassword::update');

// Public - Submit kandidat (no authentication required)
$routes->post('kandidat/store', 'Kandidat::store');

// Public - Halaman lowongan untuk publik (no authentication required)
$routes->get('lowongan/posting', 'Lowongan::posting');

//Untuk Posisi
$routes->group('posisi', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Posisi::index');              // /posisi
    $routes->get('create', 'Posisi::create');        // /posisi/create
    $routes->post('store', 'Posisi::store');         // /posisi/store
    $routes->get('show/(:num)', 'Posisi::show/$1');  // /posisi/show/1
    $routes->get('edit/(:num)', 'Posisi::edit/$1');  // /posisi/edit/1
    $routes->post('update/(:num)', 'Posisi::update/$1'); // /posisi/update/1
    $routes->post('delete/(:num)', 'Posisi::delete/$1'); // /posisi/delete/1
});

//Untuk Lowongan
$routes->group('lowongan', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Lowongan::index');                      // /lowongan
    $routes->get('create', 'Lowongan::create');                // /lowongan/create
    $routes->post('store', 'Lowongan::store');                 // /lowongan/store
    $routes->get('show/(:num)', 'Lowongan::show/$1');          // /lowongan/show/1
    $routes->get('edit/(:num)', 'Lowongan::edit/$1');          // /lowongan/edit/1
    $routes->post('update/(:num)', 'Lowongan::update/$1');     // /lowongan/update/1
    $routes->post('delete/(:num)', 'Lowongan::delete/$1');     // /lowongan/delete/1
});

//Untuk Dashboard
$routes->get('dashboard/switch-mode/(:segment)', 'Dashboard::switchMode/$1', ['filter' => 'group:hrd']);
$routes->get('dashboard', 'Dashboard::index', ['filter' => 'group:hrd,employee']);
$routes->get('dashboard/employee', 'Dashboard::employeeDashboard', ['filter' => 'group:hrd,employee']);

//Untuk Kandidat
$routes->group('kandidat', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Kandidat::index');                    // /kandidat (list kandidat)
    $routes->get('create', 'Kandidat::create');              // /kandidat/create
    $routes->get('show/(:num)', 'Kandidat::show/$1');        // /kandidat/show/1
    $routes->get('download-cv/(:segment)', 'Kandidat::downloadCv/$1');     // /kandidat/download-cv/filename.pdf
    $routes->get('edit/(:num)', 'Kandidat::edit/$1');        // /kandidat/edit/1
    $routes->post('update/(:num)', 'Kandidat::update/$1');   // /kandidat/update/1
    $routes->post('delete/(:num)', 'Kandidat::delete/$1');   // /kandidat/delete/1
});

//Untuk Lamaran
$routes->group('lamaran', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Lamaran::index');                     // /lamaran (list lamaran)
    $routes->get('show/(:num)', 'Lamaran::show/$1');         // /lamaran/show/1
    $routes->post('delete/(:num)', 'Lamaran::delete/$1');    // /lamaran/delete/1
    $routes->post('process-screening/(:num)', 'Lamaran::processScreening/$1');    // /lamaran/process-screening/1
    $routes->post('process-wawancara/(:num)', 'Lamaran::processWawancara/$1');    // /lamaran/process-wawancara/1
    $routes->post('process-percobaan/(:num)', 'Lamaran::processPercobaan/$1');   // /lamaran/process-percobaan/1
    $routes->post('process-finalisasi/(:num)', 'Lamaran::processFinalisasi/$1');   // /lamaran/process-finalisasi/1
});

//Untuk Karyawan
$routes->group('karyawan', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Karyawan::index');                    // /karyawan (list karyawan)
    $routes->get('create', 'Karyawan::create');               // /karyawan/create
    $routes->post('store', 'Karyawan::store');              // /karyawan/store
    $routes->get('show/(:num)', 'Karyawan::show/$1');        // /karyawan/show/1
    $routes->get('edit/(:num)', 'Karyawan::edit/$1');        // /karyawan/edit/1
    $routes->post('update/(:num)', 'Karyawan::update/$1');   // /karyawan/update/1
    $routes->post('delete/(:num)', 'Karyawan::delete/$1');   // /karyawan/delete/1
    $routes->get('download-dokumen/(:num)/(:alpha)', 'Karyawan::downloadDokumen/$1/$2');  // /karyawan/download-dokumen/1/KTP
    $routes->get('kandidat-detail/(:num)', 'Karyawan::getKandidatDetail/$1'); // AJAX get kandidat detail
    $routes->post('reset-password/(:num)', 'Karyawan::resetPassword/$1');
});

//Untuk Presensi
$routes->group('presensi', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Presensi::index');                           // /presensi
    $routes->get('create', 'Presensi::create');                     // /presensi/create
    $routes->post('upload', 'Presensi::upload');                    // /presensi/upload
});

//Untuk Izin
$routes->group('izin', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Izin::index');                      // /izin (list semua izin)
    $routes->get('show/(:num)', 'Izin::show/$1');          // /izin/show/1 (detail + approval)
    $routes->post('approve/(:num)', 'Izin::approve/$1');   // /izin/approve/1 (terima izin)
    $routes->post('reject/(:num)', 'Izin::reject/$1');     // /izin/reject/1 (tolak izin)
    $routes->get('download-bukti/(:num)', 'Izin::downloadBukti/$1');
});

//Untuk Cuti
$routes->group('cuti', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Cuti::index');                      // /cuti (list semua cuti)
    $routes->get('show/(:num)', 'Cuti::show/$1');          // /izin/show/1 (cuti + approval)
    $routes->post('approve/(:num)', 'Cuti::approve/$1');   // /izin/approve/1 (terima cuti)
    $routes->post('reject/(:num)', 'Cuti::reject/$1');     // /izin/reject/1 (tolak cuti)
});

//Untuk Laporan
$routes->group('laporan', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Laporan::index');                       // /laporan
    $routes->post('download-presensi', 'Laporan::downloadPresensi');   // Download laporan presensi
    $routes->post('download-izin', 'Laporan::downloadIzin');         // Download laporan izin
    $routes->post('download-lamaran', 'Laporan::downloadLamaran'); // Download laporan lamaran
    $routes->post('download-rekap-karyawan', 'Laporan::downloadRekapKaryawan'); // Download rekap karyawan
});

//Untuk Keluar (Offboarding)
$routes->group('keluar', ['filter' => 'group:hrd'], static function ($routes) {
    $routes->get('/', 'Keluar::index');                        // daftar offboarding
    $routes->get('create/(:num)', 'Keluar::create/$1');       // form untuk karyawan tertentu
    $routes->post('store/(:num)', 'Keluar::store/$1');        // simpan proses keluar
    $routes->get('show/(:num)', 'Keluar::show/$1');           // detail arsip
    $routes->get('download-surat/(:num)', 'Keluar::downloadSurat/$1'); // download surat keluar
});


//Untuk Employee - Izin, Cuti,  Presensi sendiri
// Ubah filter menjadi group:hrd,employee agar HRD juga bisa akses saat mode employee
$routes->group('', ['filter' => 'group:hrd,employee'], static function ($routes) {
    // Izin Employee
    $routes->get('izin/saya', 'Izin::myIzin');              // /izin/saya - lihat izin sendiri
    $routes->get('izin/create', 'Izin::create');            // /izin/create - ajukan izin
    $routes->post('izin/store', 'Izin::store');             // /izin/store - simpan izin
    $routes->get('izin/download-bukti/(:num)', 'Izin::downloadBukti/$1');

    // Cuti Employee
    $routes->get('cuti/saya', 'Cuti::myCuti');              // /cuti/saya - lihat cuti sendiri
    $routes->get('cuti/create', 'Cuti::create');            // /izin/create - ajukan izin
    $routes->post('cuti/store', 'Cuti::store');             // /izin/store - simpan izin

    // Presensi Employee
    $routes->get('presensi/saya', 'Presensi::myPresensi');     // /presensi/saya - lihat presensi sendiri

    // Profile Employee
    $routes->get('profile', 'Profile::index');              // /profile - lihat & edit profile
    $routes->post('profile/update', 'Profile::update');     // /profile/update - update profile
});