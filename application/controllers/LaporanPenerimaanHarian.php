<?php
defined('BASEPATH') or exit('No direct script access allowed');
class LaporanPenerimaanHarian extends CI_Controller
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
        $data_t_wilayah = $this->model_penetapan_samsat_induk->t_data_wilayah()->result();

        $data = [
            'data_t_wilayah' => $data_t_wilayah,
        ];
        $data_header['page_title'] = "Laporan Penerimaan Harian";
        $this->pub['config']       = $this->dzconf;
        $this->pub['pagelevel']    = 'ZenixadminController_form_pickers';
        $this->pub['header']       = $this->load->view('elements/header', $data_header, true);
        $this->pub['sidebar']      = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']       = $this->load->view('elements/footer', null, true);
        $this->pub['scriptjs']     = $this->load->view('page/laporan/js', null, true);

        $this->pub['content'] = $this->load->view('page/laporan/penerimaan_harian/index', $data, true);
        $this->load->view('layout/default', $this->pub);
    }

    public function cekdata()
    {
        $dateString = $this->input->post('tanggal');
        $jenis      = $this->input->post('jenis');
        $kd_wilayah = $this->input->post('kd_wilayah');
        // die($dateString);
        $timestamp     = strtotime($dateString);
        $formattedDate = date("Y-m-d", $timestamp);

        if ($jenis == "tunai") {
            $dataPenerimaanHarian = $this->model_samkel->getDataPenerimaanHarianUsingTunaiByDate($formattedDate, $kd_wilayah);
        } else if ($jenis == "nontunai") {
            $dataPenerimaanHarian = $this->model_samkel->getDataPenerimaanHarianUsingQrisByDate($formattedDate, $kd_wilayah);
        } else {
            $dataPenerimaanHarian = $this->model_samkel->getDataPenerimaanHarianWithOpsen($formattedDate, $kd_wilayah);
        }

        $t_lokasi  = $this->model_samkel->getDataLokasi($this->session->userdata('kd_lokasi'));
        $sumJumlah = [
            "bbn_pokok"       => 0,
            "bbn_denda"       => 0,
            "pkb_pokok"       => 0,
            "pkb_denda"       => 0,
            "swd_pokok"       => 0,
            "swd_denda"       => 0,
            "opsen_pkb_pokok" => 0,
            "opsen_pkb_denda" => 0,
        ];
        foreach ($dataPenerimaanHarian as $item) {
            $sumJumlah["bbn_pokok"] += $item->bbn_pokok;
            $sumJumlah["bbn_denda"] += $item->bbn_denda;
            $sumJumlah["pkb_pokok"] += $item->pkb_pokok;
            $sumJumlah["pkb_denda"] += $item->pkb_denda;
            $sumJumlah["swd_pokok"] += $item->swd_pokok;
            $sumJumlah["swd_denda"] += $item->swd_denda;
            $sumJumlah["opsen_pkb_pokok"] += $item->opsen_pkb_pokok;
            $sumJumlah["opsen_pkb_denda"] += $item->opsen_pkb_denda;
        }

        // echo "Formated Date :" . $formattedDate;

        $data = [
            'tanggal'         => date("d/m/Y", $timestamp),
            'jenis'           => $jenis,
            'kd_wilayah'      => $kd_wilayah,
            'data_penerimaan' => $dataPenerimaanHarian,
            't_lokasi'        => $t_lokasi,
            'total_seluruh'   => $sumJumlah,
        ];
        // echo json_encode($data);die();

        $data_header['page_title'] = "Laporan Penerimaan Harian";
        $this->pub['config']       = $this->dzconf;
        $this->pub['pagelevel']    = 'ZenixadminController_form_pickers';
        $this->pub['header']       = $this->load->view('elements/header', $data_header, true);
        $this->pub['sidebar']      = $this->load->view('elements/sidebar', null, true);
        $this->pub['footer']       = $this->load->view('elements/footer', null, true);
        $this->pub['scriptjs']     = $this->load->view('page/laporan/js', null, true);

        $this->pub['content'] = $this->load->view('page/laporan/penerimaan_harian/data', $data, true);
        $this->load->view('layout/default', $this->pub);

    }

    public function cetakLaporan()
    {
        $inputDate     = $this->input->post('tanggal');
        $jenis         = $this->input->post('jenis');
        $kd_wilayah    = $this->input->post('kd_wilayah');
        $formattedDate = date("Y-m-d", strtotime(str_replace('/', '-', $inputDate)));

        if ($jenis == "tunai") {
            $dataPenerimaanHarian = $this->model_samkel->getDataPenerimaanHarianUsingTunaiByDate($formattedDate, $kd_wilayah);
        } else if ($jenis == "nontunai") {
            $dataPenerimaanHarian = $this->model_samkel->getDataPenerimaanHarianUsingQrisByDate($formattedDate, $kd_wilayah);
        } else {
            $dataPenerimaanHarian = $this->model_samkel->getDataPenerimaanHarianWithOpsen($formattedDate, $kd_wilayah);
        }

        $sumJumlah = [
            "bbn_pokok"       => 0,
            "bbn_denda"       => 0,
            "pkb_pokok"       => 0,
            "pkb_denda"       => 0,
            "swd_pokok"       => 0,
            "swd_denda"       => 0,
            "opsen_pkb_pokok" => 0,
            "opsen_pkb_denda" => 0,
        ];
        foreach ($dataPenerimaanHarian as $item) {
            $sumJumlah["bbn_pokok"] += $item->bbn_pokok;
            $sumJumlah["bbn_denda"] += $item->bbn_denda;
            $sumJumlah["pkb_pokok"] += $item->pkb_pokok;
            $sumJumlah["pkb_denda"] += $item->pkb_denda;
            $sumJumlah["swd_pokok"] += $item->swd_pokok;
            $sumJumlah["swd_denda"] += $item->swd_denda;
            $sumJumlah["opsen_pkb_pokok"] += $item->opsen_pkb_pokok;
            $sumJumlah["opsen_pkb_denda"] += $item->opsen_pkb_denda;
        }

        $t_lokasi = $this->model_samkel->getDataLokasi($this->session->userdata('kd_lokasi'));

        $data = [
            'tanggal'         => $inputDate,
            'data_penerimaan' => $dataPenerimaanHarian,
            't_lokasi'        => $t_lokasi,
            'total_seluruh'   => $sumJumlah,
        ];

        $html     = $this->load->view('page/laporan/penerimaan_harian/template', $data, true);
        $file_pdf = 'penerimaan_harian_' . $formattedDate;
        $pdfPath  = 'laporan/' . $file_pdf . '.pdf';
        $this->makePDF($html, $pdfPath);
        $baseURL = base_url();
        $pdfURL  = $baseURL . $pdfPath;

        // $statusPrinter = $this->cekStatusPrinter("term1");
        // if (!$statusPrinter) {
        //     $this->session->set_flashdata('error', 'Printer tidak tersedia');
        //     redirect('samkel');
        // }

        // $this->model_printer->updateStatus("term1", 1, $pdfURL);

        $this->session->set_flashdata('info', 'Berhasil cetak Laporan');
        redirect('LaporanPenerimaanHarian');

    }

    public function makePDF($html, $filename)
    {
        try {
            $mpdf = new Mpdf\Mpdf();
            $mpdf->AddPage('L');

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
