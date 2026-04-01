<?php
defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * @property CI_Loader $load
 * @property CI_DB $db
 * @property CI_Session $session
 */
class Login extends CI_Controller {
	function __construct(){
	 parent::__construct();
	 	//validasi jika user belum login
        $this->data['CI'] =& get_instance();
        $this->load->helper(array('form', 'url'));
        $this->load->model('M_login');
        
	 }
	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/user_guide/general/urls.html
	 */
	public function index()
	{
		$this->data['title_web'] = 'Login | Sistem Informasi Perpustakaan';
		$this->load->view('login_view',$this->data);
	}

    public function auth()
{
    // ambil input + bersihin
    $user = trim($this->input->post('user', TRUE));
    $pass = trim($this->input->post('pass', TRUE));

    // hilangkan karakter aneh (biar gak ada \ lagi)
    $pass = str_replace("\\", "", $pass);

    // gunakan query builder (AMAN)
    $this->db->where('user', $user);
    $this->db->where('pass', md5($pass));
    $proses_login = $this->db->get('tbl_login');

    if($proses_login->num_rows() > 0)
    {
        $hasil_login = $proses_login->row_array();

        // session
        $this->session->set_userdata('masuk_perpus', TRUE);
        $this->session->set_userdata('level', $hasil_login['level']);
        $this->session->set_userdata('ses_id', $hasil_login['id_login']);
        $this->session->set_userdata('anggota_id', $hasil_login['anggota_id']);

        redirect('dashboard');
    }
    else
    {
        $this->session->set_flashdata('error', 'Username atau Password salah!');
        redirect('login');
    }
}

    public function logout()
    {
        $this->session->sess_destroy();
        echo '<script>window.location="'.base_url().'";</script>';
    }
}
