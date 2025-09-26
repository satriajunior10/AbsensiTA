<?php

namespace App\Exports;

use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DaftarHadirExport implements FromView, ShouldAutoSize, WithStyles
{
    protected $dataKehadiran;
    protected $bulan;
    protected $tahun;
    protected $bulanList;
    protected $hariLiburNasional;
    protected $jumlahHariMinggu;
    protected $totalHariLibur;

    public function __construct($data)
    {
        $this->dataKehadiran = $data['dataKehadiran'];
        $this->bulan = $data['bulan'];
        $this->tahun = $data['tahun'];
        $this->bulanList = $data['bulanList'];
        $this->hariLiburNasional = $data['hariLiburNasional'];
        $this->jumlahHariMinggu = $data['jumlahHariMinggu'];
        $this->totalHariLibur = $data['totalHariLibur'];
    }

    public function view(): View
    {
        return view('exports.daftar-hadir', [
            'dataKehadiran' => $this->dataKehadiran,
            'bulan' => $this->bulan,
            'tahun' => $this->tahun,
            'bulanList' => $this->bulanList,
            'hariLiburNasional' => $this->hariLiburNasional,
            'jumlahHariMinggu' => $this->jumlahHariMinggu,
            'totalHariLibur' => $this->totalHariLibur,
        ]);
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Gaya untuk header
            1 => ['font' => ['bold' => true, 'size' => 14]],
            2 => ['font' => ['bold' => true, 'size' => 12]],
            // Gaya untuk baris header tabel
            3 => ['font' => ['bold' => true], 'fill' => ['fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID, 'startColor' => ['rgb' => '333333']], 'font' => ['color' => ['rgb' => 'FFFFFF']]],
        ];
    }
}