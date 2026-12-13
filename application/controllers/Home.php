<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Controller Home: halaman utama aplikasi.
 */
class Home extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
    }

    public function index()
    {
        $data['title']     = 'Beranda';
        $data['menu']      = 'beranda';
        $data['ringkasan'] = $this->Barang_model->ringkasan();
        $data['kondisi']   = $this->Barang_model->unit_per_kondisi();
        $data['terbaru']   = $this->Barang_model->terbaru(5);

        $this->load->view('templates/header', $data);
        $this->load->view('home', $data);
        $this->load->view('templates/footer');
    }
}
