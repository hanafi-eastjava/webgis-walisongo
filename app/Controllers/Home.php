<?php

namespace App\Controllers;

class Home extends BaseController
{
    protected $ModelTilas;
    protected $ModelLokasi;

    public function __construct()
    {
        $this->ModelTilas = model('ModelTilas');
        $this->ModelLokasi = model('ModelLokasi');
    }

    public function index()
    {
        $data = [
            'judul' => 'Beranda',
            'page' => 'yeye',
            'tilas' => $this->ModelTilas->getAllData(),
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunangresik()
    {
        $data = [
            'judul' => 'Sunan Gresik',
            'page' => 'v_rute_s_gresik',
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunanampel()
    {
        $data = [
            'judul' => 'Sunan Ampel',
            'page' => 'v_rute_s_ampel',
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunanbonang()
    {
        $data = [
            'judul' => 'Sunan Bonang',
            'page' => 'v_rute_s_bonang',
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunangiri()
    {
        $data = [
            'judul' => 'Sunan Giri',
            'page' => 'v_rute_s_giri',
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunandrajat()
    {
        $data = [
            'judul' => 'Sunan Drajat',
            'page' => 'v_rute_s_drajat',
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunankalijaga()
    {
        $data = [
            'judul' => 'Sunan Kalijaga',
            'page' => 'v_rute_s_kalijaga',
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunankudus()
    {
        $data = [
            'judul' => 'Sunan Kudus',
            'page' => 'v_rute_s_kudus',
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunanmuria()
    {
        $data = [
            'judul' => 'Sunan Muria',
            'page' => 'v_rute_s_muria',
        ];
        return view('v_template_frontend', $data);
    }

    public function ruteSunangunungjati()
    {
        $data = [
            'judul' => 'Sunan Gunung Jati',
            'page' => 'v_rute_s_gunungjati',
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanGresik()
    {
        $data = [
            'judul' => 'Area Sunan Gresik',
            'page' => 'v_s_gresik',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanAmpel()
    {
        $data = [
            'judul' => 'Area Sunan Ampel',
            'page' => 'v_s_ampel',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanBonang()
    {
        $data = [
            'judul' => 'Area Sunan Bonang',
            'page' => 'v_s_bonang',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanGiri()
    {
        $data = [
            'judul' => 'Area Sunan Giri',
            'page' => 'v_s_giri',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanDrajat()
    {
        $data = [
            'judul' => 'Area Sunan Drajat',
            'page' => 'v_s_drajat',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanKalijaga()
    {
        $data = [
            'judul' => 'Area Sunan Kalijaga',
            'page' => 'v_s_kalijaga',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanKudus()
    {
        $data = [
            'judul' => 'Area Sunan Kudus',
            'page' => 'v_s_kudus',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanMuria()
    {
        $data = [
            'judul' => 'Area Sunan Muria',
            'page' => 'v_s_muria',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

    public function sunanGunungjati()
    {
        $data = [
            'judul' => 'Area Sunan Gunung Jati',
            'page' => 'v_s_gunungjati',
            'lokasi' => $this->ModelLokasi->getAllData(),
        ];
        return view('v_template_frontend', $data);
    }

}
