<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * VS Code'un tanıması için eklenen sanal özellikler:
 * @property CI_Session $session
 * @property CI_Input $input
 * @property CI_Loader $load
 * @property Yurt_model $yurt_model
 */
class Yurt extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Model ve kütüphaneleri yüklüyoruz
        $this->load->model("yurt_model");
        $this->load->helper(array('url', 'form')); 
        $this->load->library('session'); 
    }

    public function index()
    {
        $this->load->view('yurt-izin-basvuru');
    }

    public function kaydet()
    {
        // 1. Verileri Hazırla
        $data = array(
            "ogrenci_adi"         => $this->input->post("ogrenci_adi"),
            "ogrenci_soyadi"      => $this->input->post("ogrenci_soyadi"),
            "izin_baslangic_tarihi" => $this->input->post("izin_baslangic_tarihi"),
            "izin_suresi"         => $this->input->post("izin_suresi"),
            "adres"               => $this->input->post("adres"),
            "yonetici_onay"       => 0 
        );

        // 2. Veritabanına Ekle
        $insert = $this->yurt_model->insert($data);

        // 3. Sonuca Göre Yönlendir
        if ($insert) {
            $this->session->set_flashdata('mesaj', 'İzin talebi başarıyla oluşturuldu.');
            $this->session->set_flashdata('tip', 'success'); 
            redirect(base_url('yurt/listele'));
        } else {
            $this->session->set_flashdata('mesaj', 'Bir hata oluştu, kayıt yapılamadı.');
            $this->session->set_flashdata('tip', 'danger'); 
            redirect(base_url());
        }
    }

    public function listele()
    {
        $items = $this->yurt_model->get_all();

        $viewData["rows"] = $items;
        $this->load->view("yurt_listesi_view", $viewData);
    }

    public function onayla($id)
    {
        $data = array("yonetici_onay" => 1);
        $result = $this->yurt_model->update($id, $data);

        if ($result) {
            $this->session->set_flashdata('mesaj', 'İzin onaylandı!');
            $this->session->set_flashdata('tip', 'success');
        } else {
            $this->session->set_flashdata('mesaj', 'Onay işlemi başarısız.');
            $this->session->set_flashdata('tip', 'danger');
        }
        
        redirect(base_url("yurt/listele"));
    }

    // --- YENİ EKLENEN SİLME FONKSİYONU ---
    public function sil($id)
    {
        // 1. Modeldeki silme fonksiyonunu çağır
        $delete = $this->yurt_model->delete($id);

        // 2. İşlem sonucuna göre mesaj hazırla
        if ($delete) {
            $this->session->set_flashdata('mesaj', 'Kayıt başarıyla silindi.');
            $this->session->set_flashdata('tip', 'success');
        } else {
            $this->session->set_flashdata('mesaj', 'Silme işlemi sırasında hata oluştu.');
            $this->session->set_flashdata('tip', 'danger');
        }

        // 3. Listeye geri dön
        redirect(base_url("yurt/listele"));
    }
}