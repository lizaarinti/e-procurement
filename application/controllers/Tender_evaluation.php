<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Controller untuk evaluasi tender
 */
class Tender_evaluation extends CI_Controller
{
    private $data = [];

    public function __construct()
    {
        parent::__construct();
        
        // Check authentication
        is_logged_in();
        
        // Load required models
        $this->load->model(['M_evaluation', 'M_Quotation', 'M_tender', 'M_vendor', 'App']);
        $this->load->library(['form_validation', 'session']);
        $this->load->helper(['url', 'form', 'text']);
    }

    /**
     * Halaman utama evaluasi tender
     */
    public function index()
    {
        // Get tender list yang sudah ada quotation submitted
        $this->db->select('t.*, COUNT(q.id_quotation) as total_quotations');
        $this->db->from('tender t');
        $this->db->join('vendor_quotation q', 't.id_tender = q.id_tender', 'left');
        $this->db->where('q.submission_status', 'submitted');
        $this->db->group_start();
        $this->db->where_in('t.status', ['active', 'published', 'submission_open', 'evaluation']);
        $this->db->or_where('t.status IS NULL');
        $this->db->or_where('t.status', '');
        $this->db->group_end();
        $this->db->group_by('t.id_tender');
        $this->db->having('total_quotations >', 0);
        $this->db->order_by('t.submission_deadline', 'DESC');
        
        $tenders = $this->db->get()->result();

        $this->data['title'] = 'Evaluasi Tender';
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Tender';
        $this->data['ml'] = 'Evaluasi';
        $this->data['tenders'] = $tenders;

        $this->template->load('templates/master', 'admin/tender/evaluation_index', $this->data);
    }

    /**
     * Dashboard evaluasi untuk tender specific
     */
    public function dashboard($id_tender)
    {
        // Get tender info
        $tender = $this->M_tender->get_by_id($id_tender);
        if (!$tender) {
            show_404();
        }

        // Generate evaluation report
        $evaluation_report = $this->M_evaluation->generate_evaluation_report($id_tender);
        
        // Get evaluation criteria based on tender type
        $criteria = $this->M_evaluation->get_evaluation_criteria($tender->jenis_pengadaan);

        $this->data['title'] = 'Dashboard Evaluasi - ' . $tender->tender_number;
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Tender';
        $this->data['ml'] = 'Evaluasi Dashboard';
        $this->data['tender'] = $tender;
        $this->data['evaluation_report'] = $evaluation_report;
        $this->data['criteria'] = $criteria;

        $this->template->load('templates/master', 'admin/tender/evaluation_dashboard', $this->data);
    }

    /**
     * Detail evaluasi per quotation
     */
    public function detail($id_quotation)
    {
        // Get quotation with complete info
        $quotation = $this->M_Quotation->get_quotation_with_items_for_evaluation($id_quotation);
        if (!$quotation) {
            show_404();
        }

        // Get tender info to determine type
        $tender = $this->M_tender->get_by_id($quotation->id_tender);
        if (!$tender) {
            show_404();
        }

        // Get all quotations for comparison
        $all_quotations = $this->M_Quotation->get_quotations_for_evaluation($quotation->id_tender);

        // Calculate detailed scores
        $technical_score = $this->M_evaluation->calculate_technical_score($quotation);
        $financial_score = $this->M_evaluation->calculate_financial_score($quotation, $all_quotations);
        $vendor_score = $this->M_evaluation->calculate_vendor_score($quotation);
        $total_score = $this->M_evaluation->calculate_total_score($quotation, $all_quotations);

        // Get criteria breakdown based on tender type
        $criteria = $this->M_evaluation->get_evaluation_criteria($tender->jenis_pengadaan);

        // Auto-check and update tender evaluation status
        $this->M_evaluation->check_and_update_tender_evaluation_status($quotation->id_tender);

        $this->data['title'] = 'Detail Evaluasi Quotation';
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Tender';
        $this->data['ml'] = 'Detail Evaluasi';
        $this->data['quotation'] = $quotation;
        $this->data['tender'] = $tender;
        $this->data['technical_score'] = $technical_score;
        $this->data['financial_score'] = $financial_score;
        $this->data['vendor_score'] = $vendor_score;
        $this->data['total_score'] = $total_score;
        $this->data['criteria'] = $criteria;
        
        // For consultation quotations, get phase data
        if ($tender->jenis_pengadaan === 'jasa_konsultasi') {
            $this->db->where('id_quotation', $id_quotation);
            $this->db->order_by('phase_order', 'ASC');
            $phases = $this->db->get('vendor_quotation_services')->result();
            $this->data['consultation_phases'] = $phases;
        }

        $this->template->load('templates/master', 'admin/tender/evaluation_detail', $this->data);
    }

    /**
     * Comparison matrix antar quotations
     */
    public function comparison($id_tender)
    {
        // Get tender info
        $tender = $this->M_tender->get_by_id($id_tender);
        if (!$tender) {
            show_404();
        }

        // Get all quotations for evaluation
        $quotations = $this->M_Quotation->get_quotations_for_evaluation($id_tender);
        
        // Prepare comparison matrix
        $comparison_matrix = [];
        foreach ($quotations as $quotation) {
            $technical_score = $this->M_evaluation->calculate_technical_score($quotation);
            $financial_score = $this->M_evaluation->calculate_financial_score($quotation, $quotations);
            $vendor_score = $this->M_evaluation->calculate_vendor_score($quotation);
            $total_score = $this->M_evaluation->calculate_total_score($quotation, $quotations);

            $comparison_matrix[] = [
                'quotation' => $quotation,
                'scores' => [
                    'technical' => $technical_score,
                    'financial' => $financial_score,
                    'vendor' => $vendor_score,
                    'total' => $total_score
                ]
            ];
        }

        // Sort by total score
        usort($comparison_matrix, function($a, $b) {
            return $b['scores']['total'] <=> $a['scores']['total'];
        });

        $this->data['title'] = 'Comparison Matrix - ' . $tender->tender_number;
        $this->data['app'] = $this->App->aplikasi();
        $this->data['m'] = 'Tender';
        $this->data['ml'] = 'Comparison Matrix';
        $this->data['tender'] = $tender;
        $this->data['comparison_matrix'] = $comparison_matrix;
        $this->data['criteria'] = $this->M_evaluation->get_evaluation_criteria();

        $this->template->load('templates/master', 'admin/tender/evaluation_comparison', $this->data);
    }

    /**
     * AJAX: Recalculate evaluation scores
     */
    public function ajax_recalculate($id_tender)
    {
        try {
            $evaluation_report = $this->M_evaluation->generate_evaluation_report($id_tender);
            
            echo json_encode([
                'status' => true,
                'message' => 'Evaluasi berhasil diperbarui',
                'data' => $evaluation_report
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Export evaluation report to Excel
     */
    public function export_excel($id_tender)
    {
        // Load PHPSpreadsheet if available, otherwise use simple CSV
        $tender = $this->M_tender->get_by_id($id_tender);
        $evaluation_report = $this->M_evaluation->generate_evaluation_report($id_tender);

        // Set headers for CSV download
        $filename = 'evaluasi_tender_' . ($tender->tender_number ?? $id_tender) . '_' . date('Ymd_His') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        
        $output = fopen('php://output', 'w');
        
        // CSV Headers
        fputcsv($output, [
            'Ranking',
            'Vendor',
            'Company',
            'Total Price',
            'Technical Score',
            'Financial Score',
            'Vendor Score',
            'Total Score',
            'Recommendation'
        ]);
        
        // CSV Data
        foreach ($evaluation_report as $item) {
            fputcsv($output, [
                $item['ranking'],
                $item['vendor_name'],
                $item['company_name'],
                'Rp ' . number_format($item['total_price'], 0, ',', '.'),
                $item['technical_score'],
                $item['financial_score'],
                $item['vendor_score'],
                $item['total_score'],
                $item['recommendation']
            ]);
        }
        
        fclose($output);
    }

}