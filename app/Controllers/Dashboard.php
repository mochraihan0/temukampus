<?php

namespace App\Controllers;

class Dashboard extends BaseController
{
    public function mahasiswa()
    {
        return view('dashboard_mahasiswa', [
            'title' => 'Dashboard Mahasiswa'
        ]);
    }

    public function admin()
    {
        return view('dashboard_admin', [
            'title' => 'Dashboard Admin'
        ]);
    }

    public function buatLaporan()
{
    return view('buat_laporan', [
        'title' => 'Buat Laporan'
    ]);
}

public function laporanSaya()
{
    return view('laporan_saya', [
        'title' => 'Laporan Saya'
    ]);
}

public function klaimSaya()
{
    return view('klaim_saya', [
        'title' => 'Klaim Saya'
    ]);
}

public function adminLaporan()
{
    return view('admin_laporan', [
        'title' => 'Verifikasi Laporan'
    ]);
}

public function adminKlaim()
{
    return view('admin_klaim', [
        'title' => 'Kelola Klaim'
    ]);
}

}
