<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_user extends CI_Model
{
    protected $db_conn;
    public function __construct()
    {
        parent::__construct();
        $this->db_samsat = $this->load->database('samsatinduk', true);
        date_default_timezone_set('Asia/Jakarta');
        $this->set_database_connection();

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

    public function t_user()
    {
        return $this->db_samsat->query("select * from t_user order by user_id desc");
    }

    public function get_all_user()
    {
        return $this->db_samsat
            ->query("SELECT
		cweb_t_user.*,
		CONCAT ( t_wilayah.kd_wilayah, ' - ', t_wilayah.nm_wilayah ) AS wilayah_info,
		CONCAT ( t_nm_lokasi.kd_lokasi, ' - ', t_nm_lokasi.nm_lokasi ) AS lokasi_info
		FROM
			cweb_t_user
			LEFT JOIN t_wilayah ON cweb_t_user.kd_wilayah = t_wilayah.kd_wilayah
			LEFT JOIN t_nm_lokasi ON cweb_t_user.kd_lokasi = t_nm_lokasi.kd_lokasi
			ORDER BY ID ASC
			");
    }

    public function get_all_users_by_kd_lokasi($kd_lokasi)
    {
        return $this->db_samsat
            ->query("SELECT
		cweb_t_user.*,
		CONCAT ( t_wilayah.kd_wilayah, ' - ', t_wilayah.nm_wilayah ) AS wilayah_info,
		CONCAT ( t_nm_lokasi.kd_lokasi, ' - ', t_nm_lokasi.nm_lokasi ) AS lokasi_info
		FROM
			cweb_t_user
			LEFT JOIN t_wilayah ON cweb_t_user.kd_wilayah = t_wilayah.kd_wilayah
			LEFT JOIN t_nm_lokasi ON cweb_t_user.kd_lokasi = t_nm_lokasi.kd_lokasi
			WHERE cweb_t_user.kd_lokasi = '$kd_lokasi'
			ORDER BY ID ASC
			");
    }
    public function get_nm_lokasi($kd_lokasi)
    {
        return $this->db_samsat
            ->query("SELECT
		CONCAT ( t_nm_lokasi.kd_lokasi, ' - ', t_nm_lokasi.nm_lokasi ) AS lokasi_info
		FROM
			t_nm_lokasi
			WHERE t_nm_lokasi.kd_lokasi = '$kd_lokasi'
			");
    }

    public function get_user_details($id)
    {
        // Assuming you have a database table named "cweb_t_user"
        $this->db_samsat->select('nama_lengkap,username,kd_wilayah,kd_lokasi,kd_user,printer_term');
        $this->db_samsat->from('cweb_t_user');
        $this->db_samsat->where('id', $id);
        $query = $this->db_samsat->get();

        // Return the user details as an object
        return $query->row();
    }

    public function simpan_user($data)
    {

        try {
            // Use the Query Builder's insert method for safer and more readable syntax
            $this->db_samsat->insert('cweb_t_user', $data);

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

    public function update_user($id, $data)
    {

        try {
            // Use the Query Builder's insert method for safer and more readable syntax
            $this->db_samsat->where('id', $id);
            $this->db_samsat->update('cweb_t_user', $data);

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

    public function get_kd_lokasi_by_kd_wilayah($kd_wilayah)
    {
        $kd_wilayah = substr($kd_wilayah, -2);

        // Use CodeIgniter's Query Builder
        $this->db_samsat->select('*');
        $this->db_samsat->from('t_nm_lokasi');
        $this->db_samsat->like('kd_lokasi', $kd_wilayah, 'after');
        $this->db_samsat->order_by('kd_lokasi ASC');

        $query = $this->db_samsat->get();

        return $query->result_array();

    }

    public function getJamAwalSamkel()
    {
        // Use CodeIgniter's Query Builder
        $this->db_samsat->select('*');
        $this->db_samsat->from('t_param');
        $this->db_samsat->where('kd_data', 'JAM-AWAL-SAMKEL');
        $this->db_samsat->limit(1);

        $query = $this->db_samsat->get();

        return $query->row(); // Return a single row
    }

    public function deleteUser($id)
    {
        $this->db_samsat->where('id', $id);
        $this->db_samsat->delete('cweb_t_user');
    }

    public function check_login($username, $password)
    {
        // Query your database to get user data based on the provided username
        $query = $this->db_samsat->get_where('cweb_t_user', array('username' => $username));
        $user = $query->row();

        // Check if the user exists
        if ($user) {
            // Verify the entered password against the stored hashed password
            if ($this->verify_password($password, $user->password)) {
                // Passwords match, return user data
                return $user;
            }
        }

        // User does not exist or password is incorrect
        return false;
    }

    private function verify_password($entered_password, $stored_hashed_password)
    {
        // Verify the entered password against the stored hashed password
        return password_verify($entered_password, $stored_hashed_password);
    }

    public function enum_t_wilayah()
    {
        $query = $this->db_samsat->query("
        	SELECT
        		kd_wilayah As id, CONCAT(kd_wilayah, ' - ', nm_wilayah) As text
        	FROM t_wilayah ORDER BY kd_wilayah ASC
        ");
        $result = $query->result_array();
        return $result;
    }

    public function enum_printer()
    {
        $query = $this->db_samsat->query("
        	SELECT
        		*
        	FROM cweb_t_printer
        ");
        $result = $query->result_array();
        return $result;
    }

}
