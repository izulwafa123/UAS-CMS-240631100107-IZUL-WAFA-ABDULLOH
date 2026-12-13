<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model Barang
 * Semua query ke tabel `barang` ada di sini.
 * Controller tidak menulis SQL secara langsung.
 */
class Barang_model extends CI_Model
{
    const TABEL = 'barang';

    public static $kategori = array(
        'Perangkat Komputer',
        'Jaringan',
        'Elektronik',
        'Furnitur',
        'Perlengkapan Praktikum',
    );

    public static $kondisi = array('Baik', 'Rusak Ringan', 'Rusak Berat');

    /** Terapkan filter pencarian dan kategori/kondisi ke query aktif. */
    private function _filter($q, $kategori, $kondisi)
    {
        if ($q !== '' && $q !== null) {
            $this->db->group_start()
                ->like('nama_barang', $q)
                ->or_like('kode_barang', $q)
                ->group_end();
        }
        if ($kategori) {
            $this->db->where('kategori', $kategori);
        }
        if ($kondisi) {
            $this->db->where('kondisi', $kondisi);
        }
    }

    public function get_all($limit, $offset, $q = '', $kategori = '', $kondisi = '')
    {
        $this->_filter($q, $kategori, $kondisi);
        return $this->db
            ->order_by('id_barang', 'DESC')
            ->get(self::TABEL, $limit, $offset)
            ->result();
    }

    public function count_all($q = '', $kategori = '', $kondisi = '')
    {
        $this->_filter($q, $kategori, $kondisi);
        return $this->db->count_all_results(self::TABEL);
    }

    public function get_by_id($id)
    {
        return $this->db->get_where(self::TABEL, array('id_barang' => (int) $id))->row();
    }

    public function insert($data)
    {
        return $this->db->insert(self::TABEL, $data);
    }

    public function update($id, $data)
    {
        return $this->db->where('id_barang', (int) $id)->update(self::TABEL, $data);
    }

    public function delete($id)
    {
        return $this->db->delete(self::TABEL, array('id_barang' => (int) $id));
    }

    /** Cek apakah kode barang sudah dipakai barang lain. */
    public function kode_dipakai($kode, $kecuali_id = 0)
    {
        $this->db->where('kode_barang', $kode);
        if ($kecuali_id) {
            $this->db->where('id_barang !=', (int) $kecuali_id);
        }
        return $this->db->count_all_results(self::TABEL) > 0;
    }

    /** Ringkasan angka untuk halaman beranda. */
    public function ringkasan()
    {
        return $this->db->select('COUNT(*) AS jenis, COALESCE(SUM(jumlah),0) AS unit, COUNT(DISTINCT kategori) AS kategori', FALSE)
            ->get(self::TABEL)->row();
    }

    /** Jumlah unit per kondisi, selalu mengembalikan ketiga kondisi. */
    public function unit_per_kondisi()
    {
        $hasil = array_fill_keys(self::$kondisi, 0);
        $rows = $this->db->select('kondisi, SUM(jumlah) AS unit', FALSE)
            ->group_by('kondisi')->get(self::TABEL)->result();
        foreach ($rows as $r) {
            $hasil[$r->kondisi] = (int) $r->unit;
        }
        return $hasil;
    }

    public function terbaru($n = 5)
    {
        return $this->db->order_by('id_barang', 'DESC')->get(self::TABEL, $n)->result();
    }
}
