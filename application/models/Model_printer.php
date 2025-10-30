<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_Printer extends CI_Model
{
    protected $db_conn;
    public function __construct()
    {
        parent::__construct();
        date_default_timezone_set('Asia/Jakarta');
        $this->set_database_connection();
        $this->db_samsat = $this->load->database('samsatinduk', true);
    }

    protected function set_database_connection()
    {
        $kd_wilayah = $this->session->userdata('kd_wilayah');

        switch ($kd_wilayah) {
            case '001':
                $this->db_conn = $this->load->database('KOTA', true);
                break;
            case '002':
                $this->db_conn = $this->load->database('BATANGHARI', true);
                break;
            case '003':
                $this->db_conn = $this->load->database('TANJABBARAT', true);
                break;
            case '004':
                $this->db_conn = $this->load->database('MERANGIN', true);
                break;
            case '005':
                $this->db_conn = $this->load->database('BUNGO', true);
                break;
            case '006':
                $this->db_conn = $this->load->database('KERINCI', true);
                break;
            case '007':
                $this->db_conn = $this->load->database('TANJABTIMUR', true);
                break;
            case '008':
                $this->db_conn = $this->load->database('MUARO', true);
                break;
            case '009':
                $this->db_conn = $this->load->database('SAROLANGUN', true);
                break;
            case '010':
                $this->db_conn = $this->load->database('TEBO', true);
                break;
            case '011':
                $this->db_conn = $this->load->database('SUNGAIPENUH', true);
                break;
            default:
                $this->db_conn = $this->load->database('default', true);
                break;
        }
    }

    public function get_db_conn()
    {
        return $this->db_conn;
    }

    public function simpan_printer($data)
    {

        try {
            // Use the Query Builder's insert method for safer and more readable syntax
            $this->db_samsat->insert('cweb_t_printer', $data);

            // Check the number of affected rows to determine if the insertion was successful
            $affectedRows = $this->db_samsat->affected_rows();
            // var_dump($affectedRows);die();

            // Return true if at least one row is affected, indicating a successful insertion
            return $affectedRows > 0;
        } catch (\Exception $e) {

            // Handle any exceptions that might occur during the insertion process
            // Log the error, return false, or rethrow the exception based on your needs
            // Example: log_message('error', $e->getMessage());
            return false;
        }
    }

    public function update_printer($id, $data)
    {

        try {
            // Use the Query Builder's insert method for safer and more readable syntax
            $this->db_samsat->where('term_id', $id);
            $this->db_samsat->update('cweb_t_printer', $data);

            // Check the number of affected rows to determine if the insertion was successful
            $affectedRows = $this->db_samsat->affected_rows();
            // var_dump($affectedRows);die();

            // Return true if at least one row is affected, indicating a successful insertion
            return $affectedRows > 0;
        } catch (\Exception $e) {

            // Handle any exceptions that might occur during the insertion process
            // Log the error, return false, or rethrow the exception based on your needs
            // Example: log_message('error', $e->getMessage());
            return false;
        }
    }

    public function get_printer_detail($id)
    {
        $this->db_samsat->select('*');
        $this->db_samsat->from('cweb_t_printer');
        $this->db_samsat->where('term_id', $id);
        $query = $this->db_samsat->get();

        // Return the user details as an object
        return $query->row();
    }

    public function deletePrinter($id)
    {
        $this->db_samsat->where('term_id', $id);
        $this->db_samsat->delete('cweb_t_printer');
    }

    public function cekStatus($terminal)
    {
        $this->db_samsat->select('act,pdf_path');
        $this->db_samsat->from('cweb_t_printer');
        $this->db_samsat->where('printer_terminal', $terminal);
        $query = $this->db_samsat->get();
        return $query->row();
    }

    public function updateStatus($terminal, $status, $path)
    {
        $this->db_samsat->set('act', $status);
        $this->db_samsat->set('pdf_path', $path);
        $this->db_samsat->where('printer_terminal', $terminal);
        $this->db_samsat->update('cweb_t_printer');
    }

    public function get_all_printer()
    {
        return $this->db_samsat
            ->query("SELECT
		*
		FROM
			cweb_t_printer
			");
    }

}
