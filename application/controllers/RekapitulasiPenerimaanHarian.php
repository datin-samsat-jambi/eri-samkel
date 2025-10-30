<?php
defined('BASEPATH') or exit('No direct script access allowed');
class RekapitulasiPenerimaanHarian extends CI_Controller
{
    private $dzconf;
    private $pub;
    public function __construct()
    {
        parent::__construct();
        if (! $this->session->userdata('login')) {
            redirect('login');
        }
        $this->load->model('model_penetapan');
        $this->load->model('model_samkel');
        $this->load->model('model_printer');
        $this->load->model("model_penetapan_samsat_induk");
        $this->load->helper('dzconf');
        $this->dzconf = getConfDz();

    }
    public function index()
    {
        $data_header['page_title'] = "Rekapitulasi Penerimaan Harian";
        $this->pub['config']       = $this->dzconf;
        $this->pub['pagelevel']    = 'ZenixadminController_form_pickers';
        $this->pub['header']       = $this->load->view('elements/header', $data_header, true);
        $this->pub['sidebar']      = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']       = $this->load->view('elements/footer', null, true);
        $this->pub['scriptjs']     = $this->load->view('page/laporan/js', null, true);

        $this->pub['content'] = $this->load->view('page/laporan/rekapitulasi_harian/index', null, true);
        $this->load->view('layout/default', $this->pub);
    }

    public function cekdata()
    {
        $dateString    = $this->input->post('tanggal');
        $timestamp     = strtotime($dateString);
        $formattedDate = date("Y-m-d", $timestamp);

        // $data_rekap = $this->model_samkel->getDataRekapitulasiHarian($formattedDate);
        $data_rekap            = $this->model_samkel->getDataRekapWithOpsen($formattedDate, $this->session->userdata('kd_lokasi'));
        $data_penerimaan_opsen = $this->model_samkel->getDataPenerimaanOpsenHarian($formattedDate);
        // echo json_encode($data_rekap['pkb_pok']);die();
        $t_lokasi = $this->model_samkel->getNamaLokasi($this->session->userdata('kd_lokasi'));

        $total_pkb = $data_rekap['pkb_pok'] + $data_rekap['pkb_den'];

        $total_swd = $data_rekap['swd_pok'] + $data_rekap['swd_den'];

        $total_opsen_pkb = $data_rekap['opsen_pkb_pok'] + $data_rekap['opsen_pkb_den'] + $data_rekap['tgk_opsen_pkb_pok'] + $data_rekap['tgk_opsen_pkb_den'];

        $total_seluruh = $total_pkb + $total_swd + $total_opsen_pkb;

        $data = [
            'tanggal'               => date("d/m/Y", $timestamp),
            'data_rekap'            => $data_rekap,
            'data_penerimaan_opsen' => $data_penerimaan_opsen,
            't_lokasi'              => $t_lokasi,
            'total_pkb'             => $total_pkb,
            'total_swd'             => $total_swd,
            'total_opsen_pkb'       => $total_opsen_pkb,
            'total_seluruh'         => $total_seluruh,
        ];

        $data_header['page_title'] = "Rekapitulasi Penerimaan Harian";
        $this->pub['config']       = $this->dzconf;
        $this->pub['pagelevel']    = 'ZenixadminController_form_pickers';
        $this->pub['header']       = $this->load->view('elements/header', $data_header, true);
        $this->pub['sidebar']      = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']       = $this->load->view('elements/footer', null, true);
        $this->pub['scriptjs']     = $this->load->view('page/laporan/js', null, true);

        $this->pub['content'] = $this->load->view('page/laporan/rekapitulasi_harian/data', $data, true);
        $this->load->view('layout/default', $this->pub);

    }

    public function cetakLaporan()
    {
        $inputDate     = $this->input->post('tanggal');
        $formattedDate = date("Y-m-d", strtotime(str_replace('/', '-', $inputDate)));

        $data_rekap            = $this->model_samkel->getDataRekapWithOpsen($formattedDate, $this->session->userdata('kd_lokasi'));
        $data_penerimaan_opsen = $this->model_samkel->getDataPenerimaanOpsenHarian($formattedDate);
        // $data_rekap = $this->model_samkel->getDataRekapitulasiHarian($formattedDate);
        $t_lokasi = $this->model_samkel->getDataLokasi($this->session->userdata('kd_lokasi'));

        $total_pkb = $data_rekap['pkb_pok'] + $data_rekap['pkb_den'];

        $total_swd = $data_rekap['swd_pok'] + $data_rekap['swd_den'];

        $total_opsen_pkb = $data_rekap['opsen_pkb_pok'] + $data_rekap['opsen_pkb_den'] + $data_rekap['tgk_opsen_pkb_pok'] + $data_rekap['tgk_opsen_pkb_den'];

        $total_seluruh = $total_pkb + $total_swd + $total_opsen_pkb;

        $data = [
            'tanggal'               => $inputDate,
            'data_rekap'            => $data_rekap,
            'data_penerimaan_opsen' => $data_penerimaan_opsen,
            't_lokasi'              => $t_lokasi,
            'total_pkb'             => $total_pkb,
            'total_swd'             => $total_swd,
            'total_opsen_pkb'       => $total_opsen_pkb,
            'total_seluruh'         => $total_seluruh,
        ];

        $html     = $this->load->view('page/laporan/rekapitulasi_harian/template', $data, true);
        $file_pdf = 'rekapitulasi_harian_' . $formattedDate;
        $pdfPath  = 'laporan/' . $file_pdf . '.pdf';
        $this->makePDF($html, $pdfPath);
        // $baseURL = base_url();
        // $pdfURL = $baseURL . $pdfPath;

        // $this->session->set_flashdata('info', 'Berhasil cetak Laporan');
        // redirect('LaporanPenerimaanHarian');

    }

    public function makePDF($html, $filename)
    {
        try {
            $mpdf = new Mpdf\Mpdf();
            // $mpdf->AddPage('P', [$width, $height]);
            $mpdf->SetDisplayMode('fullpage');
            $mpdf->SetWatermarkImage('http://samkel-eri.jambisamsat.net/images/pemprov-jambi.png', 0.15, [120, 120], "P");
            $mpdf->showWatermarkImage = true;
            $mpdf->WriteHTML($html);
            // Tampil dilayar
            $mpdf->Output($filename, 'I');

            // Simpan di file
            // $mpdf->Output($filename, 'F');
        } catch (\Exception $e) {
            echo 'Caught exception: ', $e->getMessage(), "\n";
        }
    }
    public function cekStatusPrinter($terminalName)
    {
        $status = $this->model_printer->cekStatus($terminalName);
        return $status;
    }
}
