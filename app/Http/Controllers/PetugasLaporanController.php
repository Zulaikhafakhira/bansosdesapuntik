<?php

namespace App\Http\Controllers;

use App\Models\Pengajuan;
use App\Models\Penduduk;
use App\Models\JenisBantuan;
use Illuminate\Http\Request;

class PetugasLaporanController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Halaman Laporan
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $status = $request->status;

        $query = Pengajuan::with([
            'penduduk',
            'jenisBantuan'
        ])->latest();

        if ($status && $status !== 'Semua') {
            $query->where('status', $status);
        }

        $pengajuans = $query->get();

        $jumlahPengajuan = $pengajuans->count();

        $jumlahDiajukan = $pengajuans
            ->where('status', 'Diajukan')
            ->count();

        $jumlahDiproses = $pengajuans
            ->where('status', 'Diproses')
            ->count();

        $jumlahDiterima = $pengajuans
            ->where('status', 'Diterima')
            ->count();

        $jumlahDitolak = $pengajuans
            ->where('status', 'Ditolak')
            ->count();

        return view(
            'petugas.laporan.index',
            compact(
                'pengajuans',
                'status',
                'jumlahPengajuan',
                'jumlahDiajukan',
                'jumlahDiproses',
                'jumlahDiterima',
                'jumlahDitolak'
            )
        );
    }


    /*
    |--------------------------------------------------------------------------
    | Export Excel
    |--------------------------------------------------------------------------
    */

    public function export(Request $request)
    {
        $status = $request->status;

        $query = Pengajuan::with([
            'penduduk',
            'jenisBantuan'
        ])->latest();

        if ($status && $status !== 'Semua') {
            $query->where('status', $status);
        }

        $pengajuans = $query->get();

        // baris 1 = judul kolom (style 1), sisanya data (style 2)
        $isiSheet = $this->barisExcel(1, [
            'No',
            'NIK',
            'Nama Penduduk',
            'Jenis Bantuan',
            'Tanggal Pengajuan',
            'Status',
            'Alasan',
            'Keterangan',
        ], 1);

        foreach ($pengajuans as $index => $pengajuan) {
            $isiSheet .= $this->barisExcel($index + 2, [
                $index + 1,
                // NIK disimpan sebagai teks agar 16 digitnya utuh
                (string) ($pengajuan->penduduk->nik ?? '-'),
                $pengajuan->penduduk->nama ?? '-',
                $pengajuan->jenisBantuan->nama_bantuan ?? '-',
                $pengajuan->tanggal_pengajuan
                    ? $pengajuan->tanggal_pengajuan->format('d-m-Y')
                    : '-',
                $pengajuan->status ?? '-',
                $pengajuan->alasan ?? '-',
                $pengajuan->keterangan ?? '-',
            ], 2);
        }

        // lebar kolom A sampai H
        $kolom = '';

        foreach ([6, 22, 28, 20, 20, 14, 35, 35] as $i => $lebar) {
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

        $namaFile = 'laporan-pengajuan-bantuan-' . date('Y-m-d-H-i-s') . '.xlsx';

        return response()
            ->download($lokasi, $namaFile)
            ->deleteFileAfterSend(true);
    }



    /*
    |--------------------------------------------------------------------------
    | Template Import
    |--------------------------------------------------------------------------
    */

    public function template()
    {
        $filename = 'template-import-pengajuan.csv';

        return response()->streamDownload(function () {

            $file = fopen('php://output', 'w');

            fputcsv($file, [
                'NIK',
                'Nama Penduduk',
                'Jenis Bantuan',
                'Tanggal Pengajuan',
                'Status',
                'Alasan',
                'Keterangan'
            ]);

            /*
            | Contoh data
            */

            fputcsv($file, [
                '3273010101010001',
                'Nama Penduduk',
                'BLT Dana Desa',
                date('Y-m-d'),
                'Diajukan',
                'Membutuhkan bantuan',
                'Keterangan tambahan'
            ]);

            fclose($file);

        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }


    /*
    |--------------------------------------------------------------------------
    | Import CSV
    |--------------------------------------------------------------------------
    */

    public function import(Request $request)
    {
        $request->validate([
            'file' => [
                'required',
                'file',
                'mimes:csv,txt',
                'max:5120'
            ],
        ]);

        $file = $request->file('file');

        $handle = fopen($file->getRealPath(), 'r');

        if (!$handle) {
            return back()->with('error', 'File tidak dapat dibaca.');
        }

        /*
        | Baca header
        */

        $header = fgetcsv($handle);

        if (!$header) {
            fclose($handle);

            return back()->with(
                'error',
                'File CSV kosong.'
            );
        }

        /*
        | Bersihkan BOM
        */

        $header[0] = preg_replace(
            '/^\xEF\xBB\xBF/',
            '',
            $header[0]
        );

        $header = array_map(
            fn ($item) => trim($item),
            $header
        );

        $headerYangBenar = [
            'NIK',
            'Nama Penduduk',
            'Jenis Bantuan',
            'Tanggal Pengajuan',
            'Status',
            'Alasan',
            'Keterangan'
        ];

        if ($header !== $headerYangBenar) {

            fclose($handle);

            return back()->with(
                'error',
                'Format kolom CSV tidak sesuai. Silakan gunakan template import.'
            );
        }

        $berhasil = 0;
        $gagal = 0;

        while (($row = fgetcsv($handle)) !== false) {

            if (count($row) < 7) {
                $gagal++;
                continue;
            }

            $nik = trim($row[0]);
            $nama = trim($row[1]);
            $namaBantuan = trim($row[2]);
            $tanggal = trim($row[3]);
            $status = trim($row[4]);
            $alasan = trim($row[5]);
            $keterangan = trim($row[6]);

            /*
            | Cari penduduk berdasarkan NIK
            */

            $penduduk = Penduduk::where(
                'nik',
                $nik
            )->first();

            if (!$penduduk) {
                $gagal++;
                continue;
            }

            /*
            | Cari jenis bantuan
            */

            $jenisBantuan = JenisBantuan::where(
                'nama_bantuan',
                $namaBantuan
            )->first();

            if (!$jenisBantuan) {
                $gagal++;
                continue;
            }

            /*
            | Validasi status
            */

            if (!in_array($status, [
                'Diajukan',
                'Diproses',
                'Diterima',
                'Ditolak'
            ])) {
                $status = 'Diajukan';
            }

            /*
            | Simpan pengajuan
            */

            Pengajuan::create([
                'penduduk_id' => $penduduk->id,
                'jenis_bantuan_id' => $jenisBantuan->id,
                'tanggal_pengajuan' => $tanggal,
                'status' => $status,
                'alasan' => $alasan ?: null,
                'keterangan' => $keterangan ?: null,
            ]);

            $berhasil++;
        }

        fclose($handle);

        return redirect()
            ->route('petugas.laporan.index')
            ->with(
                'success',
                "Import selesai. {$berhasil} data berhasil diimpor dan {$gagal} data dilewati."
            );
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