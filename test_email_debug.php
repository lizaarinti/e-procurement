<?php
/**
 * Email debugging test script
 * This script will test email configuration and sending
 */

// Define BASEPATH to prevent CodeIgniter errors
define('BASEPATH', __DIR__ . '/system/');

// Load CodeIgniter framework
require_once __DIR__ . '/index.php';

// Create a simple test class
class EmailTest extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library('email');
        $this->load->model('M_vendor', 'vendor');
    }
    
    public function test_email_config()
    {
        // Test email configuration loading
        $this->config->load('email', TRUE);
        $email_config = $this->config->item('email');
        
        echo "Email Config Test:\n";
        echo "==================\n";
        
        if ($email_config) {
            echo "✓ Email config loaded successfully\n";
            echo "SMTP Host: " . $email_config['smtp_host'] . "\n";
            echo "SMTP User: " . $email_config['smtp_user'] . "\n";
            echo "SMTP Port: " . $email_config['smtp_port'] . "\n";
            echo "Protocol: " . $email_config['protocol'] . "\n";
        } else {
            echo "✗ Email config failed to load\n";
        }
        
        echo "\n";
    }
    
    public function test_vendor_email()
    {
        echo "Vendor Email Test:\n";
        echo "==================\n";
        
        // Test getting vendor data
        $vendors = $this->vendor->get_all();
        
        if (empty($vendors)) {
            echo "✗ No vendors found in database\n";
            return;
        }
        
        echo "Found " . count($vendors) . " vendors:\n";
        
        foreach ($vendors as $vendor) {
            echo "- ID: " . $vendor->id_vendor . "\n";
            echo "  Company: " . $vendor->company_name . "\n";
            echo "  Email: " . ($vendor->email ?? 'N/A') . "\n";
            echo "  User Email: " . ($vendor->user_email ?? 'N/A') . "\n";
            echo "\n";
        }
    }
    
    public function test_send_simple_email()
    {
        echo "Simple Email Send Test:\n";
        echo "=======================\n";
        
        // Load email configuration
        $this->config->load('email', TRUE);
        $email_config = $this->config->item('email');
        
        if (!$email_config) {
            $email_config = array(
                'protocol'  => 'smtp',
                'smtp_host' => 'smtp.hostinger.com',
                'smtp_user' => 'hello@baharihari.com',
                'smtp_pass' => 'Seni@ti12345',
                'smtp_port' => 587,
                'smtp_crypto' => 'tls',
                'mailtype'  => 'html',
                'charset'   => 'utf-8',
                'newline'   => "\r\n"
            );
        }
        
        $this->email->initialize($email_config);
        
        // Try to send a simple test email
        $this->email->from('hello@baharihari.com', 'E-Procurement BTM Test');
        $this->email->to('hello@baharihari.com'); // Send to self for testing
        $this->email->subject('Email Configuration Test');
        $this->email->message('This is a test email to verify email configuration is working.');
        
        if ($this->email->send()) {
            echo "✓ Test email sent successfully\n";
        } else {
            echo "✗ Test email failed to send\n";
            echo "Error: " . $this->email->print_debugger() . "\n";
        }
    }
}

// Run the tests
$test = new EmailTest();
$test->test_email_config();
$test->test_vendor_email();
$test->test_send_simple_email();