<?php
class Yurt_Model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }

    public $table_name = "form";


    public function insert($data = array())
    {
        return $this->db->insert($this->table_name, $data);
    }

    public function get_all($where = array(), $order = "id DESC")
    {
        return $this->db->where($where)->order_by($order)->get($this->table_name)->result();
    }

    public function update($id, $data = array())
    {
        /* Where koşulu: id sutunu gelen $id değişkeni içerisindeki değere eşit olanı seçer */
        $this->db->where("id", $id);

        /* Update İşlemi: İlgili veriyi günceller */
        return $this->db->update($this->table_name, $data);
    }

    // --- YENİ EKLENEN SİLME FONKSİYONU ---
    public function delete($id)
    {
        return $this->db->where('id', $id)->delete($this->table_name);
    }
}