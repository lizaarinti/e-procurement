<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Email_test extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        
        $this->load->library('email');
        $this->load->model('M_vendor', 'vendor');
        $this->load->model('M_negotiation', 'negotiation');
        $this->load->model('M_tender', 'tender');
        $this->load->model('M_email_log', 'email_log');
    }

    /**
     * Test email configuration
     */
    public function index()
    {
        $data['title'] = 'Email Configuration Test';
        $data['contents'] = $this->load->view('admin/email_test/index', $data, TRUE);
        $this->load->view('templates/master', $data);
    }

    /**
     * Test basic email sending
     */
    public function test_basic()
    {
        try {
            // Initialize email with config
            $this->email->initialize();
            
            // Test email
            $test_email = $this->input->post('test_email') ?: 'test@example.com';
            
            $this->email->from($this->config->item('from_email'), $this->config->item('from_name'));
            $this->email->to($test_email);
            $this->email->subject('Test Email - E-Procurement BTM');
            $this->email->message($this->_get_test_email_content());
            
            if ($this->email->send()) {
                $response = [
                    'status' => true,
                    'message' => 'Test email sent successfully to: ' . $test_email,
                    'debug' => $this->email->print_debugger()
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Failed to send test email',
                    'debug' => $this->email->print_debugger()
                ];
            }
            
        } catch (Exception $e) {
            $response = [
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
        
        echo json_encode($response);
    }

    /**
     * Test negotiation invitation email
     */
    public function test_negotiation_invitation()
    {
        try {
            $test_email = $this->input->post('test_email') ?: 'test@example.com';
            
            // Sample data for testing
            $email_data = [
                'vendor_name' => 'PT Test Vendor',
                'tender_number' => 'TND_TEST_001',
                'tender_title' => 'Pengadaan Barang Test',
                'negotiation_number' => 'NEG_TEST_001',
                'start_date' => date('Y-m-d H:i:s'),
                'end_date' => date('Y-m-d H:i:s', strtotime('+7 days')),
                'procurement_officer' => 'Test Officer',
                'procurement_email' => 'procurement@btm.com',
                'procurement_phone' => '(022) 2789-0000',
                'negotiation_url' => base_url('vendor_negotiation/detail/NEG_TEST_001')
            ];
            
            // Load email template
            $email_body = $this->load->view('emails/negotiation_invitation', $email_data, TRUE);
            
            // Send email
            $this->email->clear();
            $this->email->from($this->config->item('from_email'), $this->config->item('from_name'));
            $this->email->to($test_email);
            $this->email->reply_to($this->config->item('reply_to_email'), $this->config->item('reply_to_name'));
            $this->email->subject('Test - Undangan Negosiasi - TND_TEST_001');
            $this->email->message($email_body);
            
            if ($this->email->send()) {
                $response = [
                    'status' => true,
                    'message' => 'Negotiation invitation test email sent successfully',
                    'debug' => $this->email->print_debugger()
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Failed to send negotiation invitation test email',
                    'debug' => $this->email->print_debugger()
                ];
            }
            
        } catch (Exception $e) {
            $response = [
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
        
        echo json_encode($response);
    }

    /**
     * Test new round email
     */
    public function test_new_round()
    {
        try {
            $test_email = $this->input->post('test_email') ?: 'test@example.com';
            
            // Sample data for testing
            $email_data = [
                'vendor_name' => 'PT Test Vendor',
                'tender_number' => 'TND_TEST_001',
                'tender_title' => 'Pengadaan Barang Test',
                'round_number' => 2,
                'round_type' => 'price_negotiation',
                'round_start_date' => date('Y-m-d H:i:s'),
                'round_end_date' => date('Y-m-d H:i:s', strtotime('+3 days')),
                'round_description' => 'Round kedua untuk negosiasi harga. Mohon berikan penawaran terbaik Anda.',
                'current_position' => 2,
                'last_price' => 1500000000,
                'requirements' => [
                    'Penurunan harga minimal 5%',
                    'Jaminan pelaksanaan 10%',
                    'Waktu pengiriman maksimal 30 hari'
                ],
                'round_url' => base_url('vendor_negotiation/round/RND_TEST_002')
            ];
            
            // Load email template
            $email_body = $this->load->view('emails/negotiation_new_round', $email_data, TRUE);
            
            // Send email
            $this->email->clear();
            $this->email->from($this->config->item('from_email'), $this->config->item('from_name'));
            $this->email->to($test_email);
            $this->email->reply_to($this->config->item('reply_to_email'), $this->config->item('reply_to_name'));
            $this->email->subject('Test - Round Negosiasi Baru - TND_TEST_001');
            $this->email->message($email_body);
            
            if ($this->email->send()) {
                $response = [
                    'status' => true,
                    'message' => 'New round test email sent successfully',
                    'debug' => $this->email->print_debugger()
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Failed to send new round test email',
                    'debug' => $this->email->print_debugger()
                ];
            }
            
        } catch (Exception $e) {
            $response = [
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
        
        echo json_encode($response);
    }

    /**
     * Test negotiation completed email
     */
    public function test_completed()
    {
        try {
            $test_email = $this->input->post('test_email') ?: 'test@example.com';
            $is_winner = $this->input->post('is_winner') === 'true';
            
            // Sample data for testing
            $email_data = [
                'vendor_name' => 'PT Test Vendor',
                'tender_number' => 'TND_TEST_001',
                'tender_title' => 'Pengadaan Barang Test',
                'negotiation_number' => 'NEG_TEST_001',
                'total_rounds' => 3,
                'completion_date' => date('Y-m-d H:i:s'),
                'is_winner' => $is_winner,
                'final_price' => 1400000000,
                'final_results' => [
                    ['vendor_name' => 'PT Test Vendor', 'final_price' => 1400000000, 'status' => 'Winner'],
                    ['vendor_name' => 'PT Vendor Lain 1', 'final_price' => 1450000000, 'status' => 'Runner Up'],
                    ['vendor_name' => 'PT Vendor Lain 2', 'final_price' => 1500000000, 'status' => 'Participant']
                ],
                'your_final_rank' => $is_winner ? 1 : 2,
                'your_initial_price' => 1600000000,
                'your_final_price' => $is_winner ? 1400000000 : 1450000000,
                'your_price_reduction' => $is_winner ? 200000000 : 150000000,
                'your_reduction_percentage' => $is_winner ? 12.5 : 9.4,
                'your_total_responses' => 3,
                'procurement_officer' => 'Test Officer',
                'procurement_email' => 'procurement@btm.com',
                'procurement_phone' => '(022) 2789-0000',
                'negotiation_detail_url' => base_url('vendor_negotiation/detail/NEG_TEST_001'),
                'evaluation_notes' => 'Negosiasi berjalan dengan baik. Terima kasih atas partisipasi semua vendor.'
            ];
            
            // Load email template
            $email_body = $this->load->view('emails/negotiation_completed', $email_data, TRUE);
            
            // Send email
            $this->email->clear();
            $this->email->from($this->config->item('from_email'), $this->config->item('from_name'));
            $this->email->to($test_email);
            $this->email->reply_to($this->config->item('reply_to_email'), $this->config->item('reply_to_name'));
            $this->email->subject('Test - ' . ($is_winner ? 'Selamat! Anda Pemenang' : 'Hasil Negosiasi') . ' - TND_TEST_001');
            $this->email->message($email_body);
            
            if ($this->email->send()) {
                $response = [
                    'status' => true,
                    'message' => 'Negotiation completed test email sent successfully',
                    'debug' => $this->email->print_debugger()
                ];
            } else {
                $response = [
                    'status' => false,
                    'message' => 'Failed to send negotiation completed test email',
                    'debug' => $this->email->print_debugger()
                ];
            }
            
        } catch (Exception $e) {
            $response = [
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
        
        echo json_encode($response);
    }

    /**
     * Test email configuration
     */
    public function test_config()
    {
        $config_items = [
            'protocol' => $this->config->item('protocol'),
            'smtp_host' => $this->config->item('smtp_host'),
            'smtp_user' => $this->config->item('smtp_user'),
            'smtp_port' => $this->config->item('smtp_port'),
            'smtp_crypto' => $this->config->item('smtp_crypto'),
            'mailtype' => $this->config->item('mailtype'),
            'charset' => $this->config->item('charset'),
            'from_email' => $this->config->item('from_email'),
            'from_name' => $this->config->item('from_name'),
            'reply_to_email' => $this->config->item('reply_to_email'),
            'reply_to_name' => $this->config->item('reply_to_name')
        ];
        
        echo json_encode([
            'status' => true,
            'config' => $config_items,
            'message' => 'Email configuration loaded successfully'
        ]);
    }

    /**
     * Get test email content
     */
    private function _get_test_email_content()
    {
        return '
        <!DOCTYPE html>
        <html>
        <head>
            <title>Test Email</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 0; padding: 20px; }
                .container { max-width: 600px; margin: 0 auto; }
                .header { background-color: #1e3a8a; color: white; padding: 20px; text-align: center; }
                .content { padding: 20px; background-color: #f9f9f9; }
                .footer { padding: 10px; text-align: center; font-size: 12px; color: #666; }
            </style>
        </head>
        <body>
            <div class="container">
                <div class="header">
                    <h1>Test Email</h1>
                    <p>E-Procurement System BTM</p>
                </div>
                <div class="content">
                    <h2>Email Configuration Test</h2>
                    <p>This is a test email to verify that the email configuration is working correctly.</p>
                    <p><strong>Date:</strong> ' . date('d F Y H:i:s') . ' WIB</p>
                    <p><strong>System:</strong> E-Procurement BTM</p>
                    <p>If you receive this email, the email configuration is working properly.</p>
                </div>
                <div class="footer">
                    <p>Bank Tabungan Mandiri - E-Procurement System</p>
                </div>
            </div>
        </body>
        </html>';
    }
}