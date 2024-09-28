<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use App\Models\formpsb; // Perhatikan penamaan model harus sesuai dengan konvensi

class ExportPsb implements FromCollection, WithHeadings, WithMapping
{
    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return FormPsb::select('*')->get(); // Pastikan model ini sesuai
    }

    public function headings(): array // Ubah ke 'headings'
    {
        return [
            'id',
            'status',
            'tanggal_pendaftaran',
            'nama_lengkap',
            'nik',
            'nisn',
            'tempat_lahir',
            'tanggal_lahir',
            'alamat',
            'provinsi',
            'kabupaten_kota',
            'kecamatan',
            'desa_kelurahan',
            'asal_sekolah',
            'provinsi_sekolah_asal',
            'kabupaten_kota_sekolah_asal',
            'kecamatan_sekolah_asal',
            'tahun_lulus',
            'upload_ijazah',
            'nama_ayah',
            'pendidikan_ayah',
            'pekerjaan_ayah',
            'penghasilan_ayah',
            'no_hp_ayah',
            'nama_ibu',
            'pendidikan_ibu',
            'pekerjaan_ibu',
            'penghasilan_ibu',
            'no_hp_ibu',
            'upload_rapor_kelas_5',
            'rangking_kls_5',
            'prestasi_lain',
            'jumlah_hafalan',
            'prestasi_alquran',
            'prodi_dipilih',
            'penandatangan',
            'foto_3x4',
            'upload_kk',
            'upload_akte',
            'email',
            'tahap1',
            'tahap2',
        ];
    }

    public function map($formpsb): array // Ubah ke 'map' dan tambahkan parameter
    {
        return [
            $formpsb->id,
            $formpsb->status,
            $formpsb->tanggal_pendaftaran,
            $formpsb->nama_lengkap,
            $formpsb->nik,
            $formpsb->nisn,
            $formpsb->tempat_lahir,
            $formpsb->tanggal_lahir,
            $formpsb->alamat,
            $formpsb->provinsi,
            $formpsb->kabupaten_kota,
            $formpsb->kecamatan,
            $formpsb->desa_kelurahan,
            $formpsb->asal_sekolah,
            $formpsb->provinsi_sekolah_asal,
            $formpsb->kabupaten_kota_sekolah_asal,
            $formpsb->kecamatan_sekolah_asal,
            $formpsb->tahun_lulus,
            $formpsb->upload_ijazah,
            $formpsb->nama_ayah,
            $formpsb->pendidikan_ayah,
            $formpsb->pekerjaan_ayah,
            $formpsb->penghasilan_ayah,
            $formpsb->no_hp_ayah,
            $formpsb->nama_ibu,
            $formpsb->pendidikan_ibu,
            $formpsb->pekerjaan_ibu,
            $formpsb->penghasilan_ibu,
            $formpsb->no_hp_ibu,
            $formpsb->upload_rapor_kelas_5,
            $formpsb->rangking_kls_5,
            $formpsb->prestasi_lain,
            $formpsb->jumlah_hafalan,
            $formpsb->prestasi_alquran,
            $formpsb->prodi_dipilih,
            $formpsb->penandatangan,
            $formpsb->foto_3x4,
            $formpsb->upload_kk,
            $formpsb->upload_akte,
            $formpsb->email,
            $formpsb->tahap1,
            $formpsb->tahap2,
        ];
    }
}
