<?php

namespace App\Http\Controllers;

use App\Models\Penduduk;
use App\Models\JenisBantuan;
use App\Models\PenerimaBantuan;
use App\Models\Pengajuan;

class LaporanController extends Controller
{
    public function index()
    {
        $jumlahPenduduk = Penduduk::count();

        $jumlahJenisBantuan = JenisBantuan::count();

        $jumlahPenerima = PenerimaBantuan::count();

        $jumlahPengajuan = Pengajuan::count();

        $pengajuanDiajukan = Pengajuan::where(
            'status',
            'Diajukan'
        )->count();

        $pengajuanDiproses = Pengajuan::where(
            'status',
            'Diproses'
        )->count();

        $pengajuanDiterima = Pengajuan::where(
            'status',
            'Diterima'
        )->count();

        $pengajuanDitolak = Pengajuan::where(
            'status',
            'Ditolak'
        )->count();

        $pengajuans = Pengajuan::with([
            'penduduk',
            'jenisBantuan'
        ])
        ->latest()
        ->get();

        return view(
            'laporan.index',
            compact(
                'jumlahPenduduk',
                'jumlahJenisBantuan',
                'jumlahPenerima',
                'jumlahPengajuan',
                'pengajuanDiajukan',
                'pengajuanDiproses',
                'pengajuanDiterima',
                'pengajuanDitolak',
                'pengajuans'
            )
        );
    }

    public function export()
    {
        $pengajuans = Pengajuan::with(['penduduk', 'jenisBantuan'])
            ->latest()
            ->get();

        $judul = [
            'No',
            'Nama Penduduk',
            'Jenis Bantuan',
            'Tanggal Pengajuan',
            'Status',
            'Keterangan',
        ];

        // baris 1 = judul kolom (style 1), sisanya data (style 2)
        $isiSheet = $this->barisExcel(1, $judul, 1);

        foreach ($pengajuans as $index => $pengajuan) {
            $isiSheet .= $this->barisExcel($index + 2, [
                $index + 1,
                $pengajuan->penduduk->nama ?? '-',
                $pengajuan->jenisBantuan->nama_bantuan ?? '-',
                $pengajuan->tanggal_pengajuan
                    ? $pengajuan->tanggal_pengajuan->format('d-m-Y')
                    : '-',
                $pengajuan->status,
                $pengajuan->keterangan ?? '-',
            ], 2);
        }

        // lebar kolom A sampai F
        $kolom = '';

        foreach ([6, 30, 22, 22, 14, 45] as $i => $lebar) {
            $nomor = $i + 1;
            $kolom .= "<col min=\"$nomor\" max=\"$nomor\" width=\"$lebar\" customWidth=\"1\"/>";
        }

        $xml = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>';
        $main = 'http://schemas.openxmlformats.org/spreadsheetml/2006/main';
        $rel = 'http://schemas.openxmlformats.org/officeDocument/2006/relationships';
        $paket = 'http://schemas.openxmlformats.org/package/2006';
        $tipe = 'application/vnd.openxmlformats-officedocument.spreadsheetml';

        $isiFile = [
            '[Content_Types].xml' => $xml
                . "<Types xmlns=\"$paket/content-types\">"
                . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
                . '<Default Extension="xml" ContentType="application/xml"/>'
                . "<Override PartName=\"/xl/workbook.xml\" ContentType=\"$tipe.sheet.main+xml\"/>"
                . "<Override PartName=\"/xl/worksheets/sheet1.xml\" ContentType=\"$tipe.worksheet+xml\"/>"
                . "<Override PartName=\"/xl/styles.xml\" ContentType=\"$tipe.styles+xml\"/>"
                . '</Types>',

            '_rels/.rels' => $xml
                . "<Relationships xmlns=\"$paket/relationships\">"
                . "<Relationship Id=\"rId1\" Type=\"$rel/officeDocument\" Target=\"xl/workbook.xml\"/>"
                . '</Relationships>',

            'xl/workbook.xml' => $xml
                . "<workbook xmlns=\"$main\" xmlns:r=\"$rel\">"
                . '<sheets><sheet name="Laporan Pengajuan" sheetId="1" r:id="rId1"/></sheets>'
                . '</workbook>',

            'xl/_rels/workbook.xml.rels' => $xml
                . "<Relationships xmlns=\"$paket/relationships\">"
                . "<Relationship Id=\"rId1\" Type=\"$rel/worksheet\" Target=\"worksheets/sheet1.xml\"/>"
                . "<Relationship Id=\"rId2\" Type=\"$rel/styles\" Target=\"styles.xml\"/>"
                . '</Relationships>',

            'xl/styles.xml' => $xml
                . "<styleSheet xmlns=\"$main\">"
                . '<fonts count="2">'
                . '<font><sz val="11"/><name val="Calibri"/></font>'
                . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
                . '</fonts>'
                . '<fills count="3">'
                . '<fill><patternFill patternType="none"/></fill>'
                . '<fill><patternFill patternType="gray125"/></fill>'
                . '<fill><patternFill patternType="solid"><fgColor rgb="FF087F5B"/></patternFill></fill>'
                . '</fills>'
                . '<borders count="2">'
                . '<border><left/><right/><top/><bottom/><diagonal/></border>'
                . '<border><left style="thin"/><right style="thin"/><top style="thin"/><bottom style="thin"/><diagonal/></border>'
                . '</borders>'
                . '<cellStyleXfs count="1"><xf/></cellStyleXfs>'
                . '<cellXfs count="3">'
                . '<xf/>'
                . '<xf fontId="1" fillId="2" borderId="1" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1">'
                . '<alignment horizontal="center" vertical="center"/></xf>'
                . '<xf borderId="1" applyBorder="1" applyAlignment="1">'
                . '<alignment horizontal="left" vertical="top" wrapText="1"/></xf>'
                . '</cellXfs>'
                . '</styleSheet>',

            'xl/worksheets/sheet1.xml' => $xml
                . "<worksheet xmlns=\"$main\">"
                . "<cols>$kolom</cols>"
                . "<sheetData>$isiSheet</sheetData>"
                . '</worksheet>',
        ];

        // file .xlsx pada dasarnya adalah file zip
        $lokasi = tempnam(sys_get_temp_dir(), 'xlsx');

        $zip = new \ZipArchive();
        $zip->open($lokasi, \ZipArchive::OVERWRITE);

        foreach ($isiFile as $nama => $isi) {
            $zip->addFromString($nama, $isi);
        }

        $zip->close();

        $namaFile = 'laporan-pengajuan-' . date('d-m-Y') . '.xlsx';

        return response()
            ->download($lokasi, $namaFile)
            ->deleteFileAfterSend(true);
    }

    private function barisExcel(int $nomorBaris, array $data, int $style): string
    {
        $sel = '';

        foreach (array_values($data) as $i => $nilai) {
            $alamat = chr(65 + $i) . $nomorBaris;

            if (is_int($nilai)) {
                $sel .= "<c r=\"$alamat\" s=\"$style\"><v>$nilai</v></c>";
                continue;
            }

            // buang karakter yang tidak boleh ada di XML
            $teks = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F]/', '', (string) $nilai);
            $teks = htmlspecialchars($teks, ENT_XML1 | ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

            $sel .= "<c r=\"$alamat\" s=\"$style\" t=\"inlineStr\">"
                . "<is><t xml:space=\"preserve\">$teks</t></is></c>";
        }

        return "<row r=\"$nomorBaris\">$sel</row>";
    }
}