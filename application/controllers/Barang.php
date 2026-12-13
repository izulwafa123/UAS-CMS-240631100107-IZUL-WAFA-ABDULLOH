<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Barang: CRUD data inventaris.
 *
 * index  -> daftar barang (Read) + pencarian, filter, pagination
 * tambah -> form dan simpan barang baru (Create)
 * ubah   -> form dan simpan perubahan (Update)
 * hapus  -> hapus barang (Delete), hanya lewat POST
 */
class Barang extends CI_Controller
{
    const PER_HALAMAN = 8;

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
    }

    /* ---------- READ ---------- */
    public function index()
    {
        $q        = trim((string) $this->input->get('q', TRUE));
        $kategori = (string) $this->input->get('kategori', TRUE);
        $kondisi  = (string) $this->input->get('kondisi', TRUE);
        $offset   = max(0, (int) $this->input->get('per_page'));

        $total = $this->Barang_model->count_all($q, $kategori, $kondisi);
        $this->_atur_pagination($total);

        $data['title']      = 'Inventaris';
        $data['menu']       = 'inventaris';
        $data['barang']     = $this->Barang_model->get_all(self::PER_HALAMAN, $offset, $q, $kategori, $kondisi);
        $data['total']      = $total;
        $data['offset']     = $offset;
        $data['q']          = $q;
        $data['kategori']   = $kategori;
        $data['kondisi']    = $kondisi;
        $data['daftar_kategori'] = Barang_model::$kategori;
        $data['daftar_kondisi']  = Barang_model::$kondisi;
        $data['ada_filter'] = ($q !== '' || $kategori !== '' || $kondisi !== '');

        $this->load->view('templates/header', $data);
        $this->load->view('barang/index', $data);
        $this->load->view('templates/footer');
    }

    /* ---------- CREATE ---------- */
    public function tambah()
    {
        $this->_aturan_validasi(0);

        if ($this->form_validation->run() === FALSE) {
            $this->_tampilkan_form('Tambah barang', NULL);
            return;
        }

        $this->Barang_model->insert($this->_ambil_input());
        $this->session->set_flashdata('sukses', 'Barang berhasil ditambahkan.');
        redirect('barang');
    }

    /* ---------- UPDATE ---------- */
    public function ubah($id = 0)
    {
        $barang = $this->Barang_model->get_by_id($id);
        if ( ! $barang) {
            show_404();
        }

        $this->_aturan_validasi($barang->id_barang);

        if ($this->form_validation->run() === FALSE) {
            $this->_tampilkan_form('Ubah barang', $barang);
            return;
        }

        $this->Barang_model->update($barang->id_barang, $this->_ambil_input());
        $this->session->set_flashdata('sukses', 'Data barang berhasil diubah.');
        redirect('barang');
    }

    /* ---------- DELETE ---------- */
    public function hapus($id = 0)
    {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $barang = $this->Barang_model->get_by_id($id);
        if ( ! $barang) {
            $this->session->set_flashdata('gagal', 'Barang tidak ditemukan atau sudah dihapus.');
            redirect('barang');
        }

        $this->Barang_model->delete($barang->id_barang);
        $this->session->set_flashdata('sukses', 'Barang "' . $barang->nama_barang . '" berhasil dihapus.');
        redirect('barang');
    }

    /* ---------- Bagian pendukung ---------- */

    private function _tampilkan_form($judul, $barang)
    {
        $data['title']           = $judul;
        $data['menu']            = 'inventaris';
        $data['barang']          = $barang;
        $data['daftar_kategori'] = Barang_model::$kategori;
        $data['daftar_kondisi']  = Barang_model::$kondisi;

        $this->load->view('templates/header', $data);
        $this->load->view('barang/form', $data);
        $this->load->view('templates/footer');
    }

    private function _aturan_validasi($id)
    {
        $this->form_validation->set_rules('kode_barang', 'Kode barang',
            'trim|required|max_length[20]|callback_kode_unik[' . (int) $id . ']');
        $this->form_validation->set_rules('nama_barang', 'Nama barang', 'trim|required|min_length[3]|max_length[100]');
        $this->form_validation->set_rules('kategori', 'Kategori',
            'required|in_list[' . implode(',', Barang_model::$kategori) . ']');
        $this->form_validation->set_rules('jumlah', 'Jumlah', 'trim|required|is_natural');
        $this->form_validation->set_rules('kondisi', 'Kondisi',
            'required|in_list[' . implode(',', Barang_model::$kondisi) . ']');
        $this->form_validation->set_rules('keterangan', 'Keterangan', 'trim|max_length[255]');

        $this->form_validation->set_message('required', '{field} wajib diisi.');
        $this->form_validation->set_message('min_length', '{field} minimal {param} karakter.');
        $this->form_validation->set_message('max_length', '{field} maksimal {param} karakter.');
        $this->form_validation->set_message('is_natural', '{field} harus berupa angka bulat 0 atau lebih.');
        $this->form_validation->set_message('in_list', 'Pilihan {field} tidak valid.');
        $this->form_validation->set_message('kode_unik', 'Kode barang sudah dipakai barang lain.');
    }

    /** Callback validasi: kode barang tidak boleh kembar. */
    public function kode_unik($kode, $id)
    {
        return ! $this->Barang_model->kode_dipakai($kode, (int) $id);
    }

    private function _ambil_input()
    {
        $keterangan = trim((string) $this->input->post('keterangan', TRUE));
        return array(
            'kode_barang' => strtoupper(trim($this->input->post('kode_barang', TRUE))),
            'nama_barang' => trim($this->input->post('nama_barang', TRUE)),
            'kategori'    => $this->input->post('kategori', TRUE),
            'jumlah'      => (int) $this->input->post('jumlah'),
            'kondisi'     => $this->input->post('kondisi', TRUE),
            'keterangan'  => ($keterangan === '') ? NULL : $keterangan,
        );
    }

    private function _atur_pagination($total)
    {
        $config = array(
            'base_url'             => site_url('barang'),
            'total_rows'           => $total,
            'per_page'             => self::PER_HALAMAN,
            'page_query_string'    => TRUE,
            'reuse_query_string'   => TRUE,
            'num_links'            => 1,
            'full_tag_open'        => '<nav aria-label="Halaman"><ul class="pagination pagination-sm mb-0">',
            'full_tag_close'       => '</ul></nav>',
            'first_link'           => '&laquo;',
            'last_link'            => '&raquo;',
            'next_link'            => '&rsaquo;',
            'prev_link'            => '&lsaquo;',
            'first_tag_open'       => '<li class="page-item">',
            'first_tag_close'      => '</li>',
            'last_tag_open'        => '<li class="page-item">',
            'last_tag_close'       => '</li>',
            'next_tag_open'        => '<li class="page-item">',
            'next_tag_close'       => '</li>',
            'prev_tag_open'        => '<li class="page-item">',
            'prev_tag_close'       => '</li>',
            'cur_tag_open'         => '<li class="page-item active" aria-current="page"><span class="page-link">',
            'cur_tag_close'        => '</span></li>',
            'num_tag_open'         => '<li class="page-item">',
            'num_tag_close'        => '</li>',
            'attributes'           => array('class' => 'page-link'),
        );
        $this->pagination->initialize($config);
    }
}
