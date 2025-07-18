<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Vendor_negotiation extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        is_vendor();
        
        $this->load->model('M_negotiation', 'negotiation');
        $this->load->model('M_negotiation_round', 'round');
        $this->load->model('M_negotiation_response', 'response');
        $this->load->model('M_negotiation_message', 'message');
        $this->load->model('M_tender', 'tender');
        $this->load->model('M_Quotation', 'quotation');
        $this->load->model('M_vendor', 'vendor');
        $this->load->model('App');
        
        $this->load->library('upload');
        $this->load->helper(['url', 'form', 'security']);
        
        // Get vendor_id from vendor table using user_id from session
        $vendor = $this->vendor->get_by_user_id($this->session->userdata('user_id'));
        $this->data['vendor_id'] = $vendor ? $vendor->id_vendor : null;
    }

    /**
     * Vendor negotiation dashboard
     */
    public function index()
    {
        $vendor_id = $this->data['vendor_id'];
        
        $this->data['title'] = 'My Negotiations';
        $this->data['negotiations'] = $this->negotiation->get_vendor_negotiations($vendor_id);
        $this->data['recent_messages'] = $this->message->get_recent_messages('vendor', $vendor_id, 5);
        $this->data['statistics'] = $this->get_vendor_stats($vendor_id);
        // Load the view content
        $this->data['contents'] = $this->load->view('vendor/negotiation/list_negotiation', $this->data, TRUE);
        
        $this->load->view('templates/vendor_master', $this->data);
    }

    /**
     * Negotiation detail for vendor
     */
    public function detail($id_negotiation)
    {
        $vendor_id = $this->data['vendor_id'];
        
        // Check vendor participation
        if (!$this->check_vendor_participation($id_negotiation, $vendor_id)) {
            show_404();
        }

        $negotiation = $this->negotiation->get_by_id($id_negotiation);
        if (!$negotiation) {
            show_404();
        }

        $this->data['title'] = 'Negotiation - ' . $negotiation->negotiation_title;
        $this->data['negotiation'] = $negotiation;
        $this->data['participant'] = $this->get_vendor_participant($id_negotiation, $vendor_id);
        $this->data['rounds'] = $this->get_vendor_rounds($id_negotiation, $vendor_id);
        $this->data['messages'] = $this->message->get_negotiation_messages($id_negotiation, 'vendor', $vendor_id);
        $this->data['unread_count'] = $this->message->get_unread_count('vendor', $vendor_id, $id_negotiation);
        // Load the view content
        $this->data['contents'] = $this->load->view('vendor/negotiation/detail_negotiation', $this->data, TRUE);
        
        $this->load->view('templates/vendor_master', $this->data);
    }

    /**
     * Accept or decline negotiation invitation
     */
    public function respond_invitation()
    {
        $post = $this->input->post();
        $vendor_id = $this->data['vendor_id'];
        
        // Validate participation
        if (!$this->check_vendor_participation($post['id_negotiation'], $vendor_id)) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized access']);
            return;
        }

        $status = $post['response'] === 'accept' ? 'accepted' : 'declined';
        $notes = $post['notes'] ?? null;

        $this->db->where('id_negotiation', $post['id_negotiation']);
        $this->db->where('id_vendor', $vendor_id);
        
        $update_data = [
            'participation_status' => $status,
            'response_date' => date('Y-m-d H:i:s'),
            'notes' => $notes
        ];

        if ($this->db->update('negotiation_participants', $update_data)) {
            // Send notification to procurement
            $this->message->send_message([
                'id_negotiation' => $post['id_negotiation'],
                'sender_type' => 'vendor',
                'sender_id' => $vendor_id,
                'recipient_type' => 'procurement',
                'message_type' => 'participation_response',
                'subject' => 'Negotiation Invitation ' . ucfirst($status),
                'message' => 'Vendor has ' . $status . ' the negotiation invitation.' . ($notes ? "\n\nNotes: " . $notes : '')
            ]);

            echo json_encode(['status' => true, 'message' => 'Response submitted successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to submit response']);
        }
    }

    /**
     * Round detail for vendor
     */
    public function round_detail($id_round)
    {
        $vendor_id = $this->data['vendor_id'];
        
        $round = $this->round->get_by_id($id_round);
        if (!$round) {
            show_404();
        }

        // Check vendor participation
        if (!$this->check_vendor_participation($round->id_negotiation, $vendor_id)) {
            show_404();
        }

        $this->data['title'] = 'Round Detail - ' . $round->title;
        $this->data['round'] = $round;
        $this->data['participant'] = $this->get_vendor_participant($round->id_negotiation, $vendor_id);
        $this->data['vendor_response'] = $this->response->get_vendor_response_by_vendor($id_round, $vendor_id);
        $this->data['original_quotation'] = $this->get_vendor_original_quotation($round->id_negotiation, $vendor_id);
        $this->data['messages'] = $this->message->get_round_messages($id_round, 'vendor', $vendor_id);
        
        // Get tender information to determine type
        $this->load->model('M_negotiation', 'negotiation');
        $this->load->model('M_tender', 'tender');
        $negotiation = $this->negotiation->get_by_id($round->id_negotiation);
        $this->data['tender'] = $this->tender->get_by_id($negotiation->id_tender);
        // Load the view content
        $this->data['contents'] = $this->load->view('vendor/negotiation/round_detail', $this->data, TRUE);
        
        $this->load->view('templates/vendor_master', $this->data);
    }

    /**
     * Submit or update round response
     */
    public function submit_response()
    {
        $post = $this->input->post();
        $vendor_id = $this->data['vendor_id'];
        
        // Debug: Log the POST data
        log_message('debug', 'POST data received: ' . json_encode($post));
        
        if ($this->_validate_response()) {
            // Get participant ID
            $participant = $this->get_vendor_participant($post['id_negotiation'], $vendor_id);
            if (!$participant) {
                echo json_encode(['status' => false, 'message' => 'Vendor not participating in this negotiation']);
                return;
            }

            $response_data = [
                'id_round' => $post['id_round'],
                'id_participant' => $participant->id_participant,
                'response_type' => $post['response_type'] ?? 'quote_revision',
                'revised_total_price' => $post['revised_total_price'] ?? null,
                'currency' => $post['currency'] ?? 'IDR',
                'delivery_days' => $post['delivery_days'] ?? null,
                'warranty_months' => $post['warranty_months'] ?? null,
                'payment_terms' => $post['payment_terms'] ?? null,
                'technical_notes' => $post['technical_notes'] ?? null,
                'specification_changes' => $post['specification_changes'] ?? []
            ];

            // Handle file uploads
            $uploaded_files = $this->_upload_response_files();
            if ($uploaded_files) {
                $response_data = array_merge($response_data, $uploaded_files);
            }

            $response_id = $this->response->save_response($response_data);

            if ($response_id) {
                // If marked as final, submit the response
                if (isset($post['submit_final']) && $post['submit_final'] == '1') {
                    $submit_result = $this->response->submit_response($response_id);
                    log_message('debug', 'Submit result: ' . ($submit_result ? 'true' : 'false'));
                    
                    // Send notification
                    $this->message->send_message([
                        'id_negotiation' => $post['id_negotiation'],
                        'id_round' => $post['id_round'],
                        'sender_type' => 'vendor',
                        'sender_id' => $vendor_id,
                        'recipient_type' => 'procurement',
                        'message_type' => 'response_submitted',
                        'subject' => 'Negotiation Response Submitted',
                        'message' => 'Vendor has submitted their response for round ' . $this->get_round_number($post['id_round'])
                    ]);
                    
                    // Send email notification to procurement team
                    $this->_send_response_notification_email($post['id_negotiation'], $post['id_round'], $vendor_id);
                }

                echo json_encode(['status' => true, 'message' => 'Response saved successfully']);
            } else {
                log_message('error', 'Failed to save response. Response data: ' . json_encode($response_data));
                echo json_encode(['status' => false, 'message' => 'Failed to save response']);
            }
        }
    }


    /**
     * Send clarification request
     */
    public function send_clarification()
    {
        $post = $this->input->post();
        $vendor_id = $this->data['vendor_id'];
        
        // Check vendor participation
        if (!$this->check_vendor_participation($post['id_negotiation'], $vendor_id)) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized access']);
            return;
        }

        $attachments = [];
        if (!empty($_FILES['attachments']['name'][0])) {
            $attachments = $this->_upload_attachments();
        }

        $message_id = $this->message->send_clarification(
            $post['id_negotiation'],
            $post['id_round'] ?? null,
            'vendor',
            $vendor_id,
            'procurement',
            null,
            $post['subject'],
            $post['message'],
            $attachments
        );

        if ($message_id) {
            echo json_encode(['status' => true, 'message' => 'Clarification request sent successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to send clarification request']);
        }
    }

    /**
     * Get round messages (AJAX)
     */
    public function get_round_messages($id_round)
    {
        $vendor_id = $this->data['vendor_id'];
        
        try {
            $messages = $this->message->get_round_messages($id_round, 'vendor', $vendor_id);
            
            $formatted_messages = [];
            foreach ($messages as $msg) {
                $formatted_messages[] = [
                    'id' => $msg->id_message,
                    'sender_name' => $msg->sender_name ?? 'System',
                    'sender_type' => $msg->sender_type,
                    'subject' => $msg->subject,
                    'message' => $msg->message,
                    'message_type' => $msg->message_type,
                    'is_urgent' => $msg->is_urgent,
                    'created_at' => date('d/m/Y H:i', strtotime($msg->created_at)),
                    'attachments' => json_decode($msg->attachments ?? '[]', true)
                ];
            }
            
            echo json_encode(['status' => true, 'messages' => $formatted_messages]);
        } catch (Exception $e) {
            log_message('error', 'Error in vendor get_round_messages: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Error loading messages']);
        }
    }

    /**
     * Get vendor messages (AJAX)
     */
    public function get_messages($id_negotiation)
    {
        $vendor_id = $this->data['vendor_id'];
        
        // Check vendor participation
        if (!$this->check_vendor_participation($id_negotiation, $vendor_id)) {
            echo json_encode(['status' => false, 'message' => 'Unauthorized access']);
            return;
        }

        $messages = $this->message->get_negotiation_messages($id_negotiation, 'vendor', $vendor_id);
        
        $formatted_messages = [];
        foreach ($messages as $msg) {
            $formatted_messages[] = [
                'id' => $msg->id_message,
                'sender_name' => $msg->sender_name,
                'sender_type' => $msg->sender_type,
                'subject' => $msg->subject,
                'message' => $msg->message,
                'message_type' => $msg->message_type,
                'is_urgent' => $msg->is_urgent,
                'created_at' => date('d/m/Y H:i', strtotime($msg->created_at)),
                'attachments' => json_decode($msg->attachments, true) ?? []
            ];
        }

        echo json_encode(['status' => true, 'messages' => $formatted_messages]);
    }

    /**
     * Mark messages as read
     */
    public function mark_messages_read($id_negotiation)
    {
        $vendor_id = $this->data['vendor_id'];
        
        if ($this->message->mark_all_read($id_negotiation, 'vendor', $vendor_id)) {
            echo json_encode(['status' => true]);
        } else {
            echo json_encode(['status' => false]);
        }
    }

    /**
     * Get vendor response history
     */
    public function response_history($id_negotiation)
    {
        $vendor_id = $this->data['vendor_id'];
        
        // Check vendor participation
        if (!$this->check_vendor_participation($id_negotiation, $vendor_id)) {
            show_404();
        }

        $this->data['title'] = 'Response History';
        $this->data['negotiation'] = $this->negotiation->get_by_id($id_negotiation);
        $this->data['history'] = $this->response->get_vendor_history($id_negotiation, $vendor_id);
        // Load the view content
        $this->data['contents'] = $this->load->view('vendor/negotiation/response_history', $this->data, TRUE);
        
        $this->load->view('templates/vendor_master', $this->data);
    }

    /**
     * Check if vendor participates in negotiation
     */
    private function check_vendor_participation($id_negotiation, $vendor_id)
    {
        $this->db->where('id_negotiation', $id_negotiation);
        $this->db->where('id_vendor', $vendor_id);
        $participant = $this->db->get('negotiation_participants')->row();
        
        return $participant !== null;
    }

    /**
     * Get vendor participant record
     */
    private function get_vendor_participant($id_negotiation, $vendor_id)
    {
        $this->db->where('id_negotiation', $id_negotiation);
        $this->db->where('id_vendor', $vendor_id);
        return $this->db->get('negotiation_participants')->row();
    }

    /**
     * Get vendor rounds with response status
     */
    private function get_vendor_rounds($id_negotiation, $vendor_id)
    {
        // First get the participant ID for this vendor
        $this->db->select('id_participant');
        $this->db->from('negotiation_participants');
        $this->db->where('id_negotiation', $id_negotiation);
        $this->db->where('id_vendor', $vendor_id);
        $participant = $this->db->get()->row();
        
        if (!$participant) {
            return [];
        }

        // Get rounds first, then add response info separately
        $this->db->select('nr.*');
        $this->db->from('negotiation_rounds nr');
        $this->db->where('nr.id_negotiation', $id_negotiation);
        $this->db->order_by('nr.round_number', 'ASC');
        
        $rounds = $this->db->get()->result();
        
        // Add response info and creator name separately for each round
        foreach ($rounds as &$round) {
            // Get creator name if created_by is valid
            $round->created_by_name = 'System';
            if (!empty($round->created_by) && $round->created_by != '0') {
                $this->db->select('nama');
                $this->db->from('user');
                $this->db->where('user_id', $round->created_by);
                $user = $this->db->get()->row();
                if ($user) {
                    $round->created_by_name = $user->nama;
                }
            }
            
            // Get response info
            $this->db->select('id_response, status, submitted_at');
            $this->db->from('negotiation_responses');
            $this->db->where('id_round', $round->id_round);
            $this->db->where('id_participant', $participant->id_participant);
            $response = $this->db->get()->row();
            
            $round->id_response = $response ? $response->id_response : null;
            $round->response_status = $response ? $response->status : null;
            $round->response_submitted_at = $response ? $response->submitted_at : null;
        }
        
        return $rounds;
    }

    /**
     * Get vendor's original quotation
     */
    private function get_vendor_original_quotation($id_negotiation, $vendor_id)
    {
        $this->db->select('vq.*');
        $this->db->from('vendor_quotation vq');
        $this->db->join('negotiation_participants np', 'np.id_quotation = vq.id_quotation');
        $this->db->where('np.id_negotiation', $id_negotiation);
        $this->db->where('np.id_vendor', $vendor_id);
        
        return $this->db->get()->row();
    }

    /**
     * Get round number
     */
    private function get_round_number($id_round)
    {
        $this->db->select('round_number');
        $this->db->where('id_round', $id_round);
        $round = $this->db->get('negotiation_rounds')->row();
        
        return $round ? $round->round_number : 1;
    }

    /**
     * Get vendor statistics
     */
    private function get_vendor_stats($vendor_id)
    {
        $this->db->select('
            COUNT(*) as total_negotiations,
            SUM(CASE WHEN tn.status = "active" THEN 1 ELSE 0 END) as active_negotiations,
            SUM(CASE WHEN tn.status = "completed" THEN 1 ELSE 0 END) as completed_negotiations,
            SUM(CASE WHEN np.participation_status = "accepted" THEN 1 ELSE 0 END) as accepted_invitations,
            COUNT(DISTINCT nresp.id_response) as total_responses
        ');
        
        $this->db->from('negotiation_participants np');
        $this->db->join('tender_negotiations tn', 'tn.id_negotiation = np.id_negotiation');
        $this->db->join('negotiation_responses nresp', 'nresp.id_participant = np.id_participant', 'left');
        $this->db->where('np.id_vendor', $vendor_id);
        
        return $this->db->get()->row();
    }

    /**
     * Upload response files
     */
    private function _upload_response_files()
    {
        $config['upload_path'] = './uploads/negotiation/responses/';
        $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx';
        $config['max_size'] = 10240; // 10MB
        
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, true);
        }

        $uploaded_files = [];
        
        // Handle financial proposal
        if (!empty($_FILES['revised_financial_proposal']['name'])) {
            $config['file_name'] = uniqid() . '_financial_' . $_FILES['revised_financial_proposal']['name'];
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('revised_financial_proposal')) {
                $uploaded_files['revised_financial_proposal'] = $this->upload->data('file_name');
            }
        }

        // Handle technical proposal
        if (!empty($_FILES['revised_technical_proposal']['name'])) {
            $config['file_name'] = uniqid() . '_technical_' . $_FILES['revised_technical_proposal']['name'];
            $this->upload->initialize($config);
            
            if ($this->upload->do_upload('revised_technical_proposal')) {
                $uploaded_files['revised_technical_proposal'] = $this->upload->data('file_name');
            }
        }

        // Handle supporting documents
        if (!empty($_FILES['supporting_documents']['name'][0])) {
            $documents = [];
            $files = $_FILES['supporting_documents'];
            
            for ($i = 0; $i < count($files['name']); $i++) {
                if ($files['error'][$i] == 0) {
                    $_FILES['document'] = [
                        'name' => $files['name'][$i],
                        'type' => $files['type'][$i],
                        'tmp_name' => $files['tmp_name'][$i],
                        'error' => $files['error'][$i],
                        'size' => $files['size'][$i]
                    ];

                    $config['file_name'] = uniqid() . '_doc_' . $files['name'][$i];
                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('document')) {
                        $documents[] = $this->upload->data('file_name');
                    }
                }
            }
            
            if (!empty($documents)) {
                $uploaded_files['supporting_documents'] = json_encode($documents);
            }
        }

        return $uploaded_files;
    }

    /**
     * Upload message attachments
     */
    private function _upload_attachments()
    {
        $config['upload_path'] = './uploads/negotiation/attachments/';
        $config['allowed_types'] = 'pdf|doc|docx|xls|xlsx|jpg|jpeg|png';
        $config['max_size'] = 5120; // 5MB
        
        if (!is_dir($config['upload_path'])) {
            mkdir($config['upload_path'], 0755, true);
        }

        $attachments = [];
        $files = $_FILES['attachments'];
        
        for ($i = 0; $i < count($files['name']); $i++) {
            if ($files['error'][$i] == 0) {
                $_FILES['attachment'] = [
                    'name' => $files['name'][$i],
                    'type' => $files['type'][$i],
                    'tmp_name' => $files['tmp_name'][$i],
                    'error' => $files['error'][$i],
                    'size' => $files['size'][$i]
                ];

                $config['file_name'] = uniqid() . '_' . $files['name'][$i];
                $this->upload->initialize($config);

                if ($this->upload->do_upload('attachment')) {
                    $attachments[] = $this->upload->data('file_name');
                }
            }
        }

        return $attachments;
    }

    /**
     * Validation for response submission
     */
    private function _validate_response()
    {
        $this->form_validation->set_rules('id_round', 'Round', 'required');
        $this->form_validation->set_rules('id_negotiation', 'Negotiation', 'required');
        $this->form_validation->set_rules('revised_total_price', 'Revised Price', 'required|numeric');

        if ($this->form_validation->run() === FALSE) {
            $errors = validation_errors();
            log_message('error', 'Validation failed: ' . $errors);
            log_message('error', 'POST data: ' . json_encode($this->input->post()));
            echo json_encode(['status' => false, 'message' => strip_tags($errors)]);
            return false;
        }

        return true;
    }

    /**
     * Send message from vendor to procurement
     */
    public function send_message()
    {
        try {
            $post = $this->input->post();
            $vendor_id = $this->data['vendor_id'];
            
            // Debug: Log incoming data
            log_message('debug', 'Vendor send message called with data: ' . json_encode($post));
            
            // Validate required fields
            if (empty($post['subject']) || empty($post['message'])) {
                echo json_encode(['status' => false, 'message' => 'Subject and message are required']);
                return;
            }
            
            $message_data = [
                'id_negotiation' => $post['id_negotiation'],
                'id_round' => $post['id_round'] ?? null,
                'sender_type' => 'vendor',
                'sender_id' => $vendor_id,
                'recipient_type' => 'procurement',
                'message_type' => $post['message_type'] ?? 'general',
                'subject' => $post['subject'],
                'message' => $post['message'],
                'is_urgent' => $post['is_urgent'] ?? false
            ];

            // Handle file attachments
            if (!empty($_FILES['attachments']['name'][0])) {
                $attachments = $this->_upload_message_attachments();
                if ($attachments) {
                    $message_data['attachments'] = $attachments;
                }
            }

            // Load message model
            $this->load->model('M_negotiation_message', 'message');
            $message_id = $this->message->send_message($message_data);

            if ($message_id) {
                log_message('info', 'Vendor message saved successfully with ID: ' . $message_id);
                
                // Send email notification to procurement team
                $this->_send_vendor_message_notification_email($post['id_negotiation'], $vendor_id, $post['subject'], $post['message']);
                
                echo json_encode(['status' => true, 'message' => 'Message sent successfully']);
            } else {
                log_message('error', 'Failed to save vendor message');
                echo json_encode(['status' => false, 'message' => 'Failed to send message']);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in vendor send_message: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Error sending message: ' . $e->getMessage()]);
        }
    }

    /**
     * Upload message attachments for vendor
     */
    private function _upload_message_attachments()
    {
        try {
            $this->load->library('upload');
            
            $upload_path = FCPATH . 'uploads/negotiation/vendor_messages/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }

            $config = [
                'upload_path' => $upload_path,
                'allowed_types' => 'pdf|doc|docx|xls|xlsx|jpg|jpeg|png',
                'max_size' => 5120, // 5MB
                'encrypt_name' => true
            ];

            $files = [];
            $file_count = count($_FILES['attachments']['name']);

            for ($i = 0; $i < $file_count; $i++) {
                if (!empty($_FILES['attachments']['name'][$i])) {
                    $_FILES['file']['name'] = $_FILES['attachments']['name'][$i];
                    $_FILES['file']['type'] = $_FILES['attachments']['type'][$i];
                    $_FILES['file']['tmp_name'] = $_FILES['attachments']['tmp_name'][$i];
                    $_FILES['file']['error'] = $_FILES['attachments']['error'][$i];
                    $_FILES['file']['size'] = $_FILES['attachments']['size'][$i];

                    $this->upload->initialize($config);

                    if ($this->upload->do_upload('file')) {
                        $upload_data = $this->upload->data();
                        $files[] = $upload_data['file_name'];
                    } else {
                        log_message('error', 'Upload error: ' . $this->upload->display_errors());
                    }
                }
            }

            return $files;
        } catch (Exception $e) {
            log_message('error', 'Error uploading vendor message attachments: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Send email notification to procurement when vendor sends message
     */
    private function _send_vendor_message_notification_email($id_negotiation, $vendor_id, $subject, $message_content)
    {
        try {
            // Load required libraries and models
            $this->load->library('email');
            $this->load->model('M_vendor', 'vendor');
            $this->load->model('M_negotiation', 'negotiation');
            $this->load->model('M_tender', 'tender');
            
            // Load email configuration manually
            $this->config->load('email', TRUE);
            $email_config = $this->config->item('email');
            
            if (!$email_config) {
                // Fallback to manual config if email.php failed to load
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
            
            // Get data
            $vendor = $this->vendor->get_by_id($vendor_id);
            $negotiation = $this->negotiation->get_by_id($id_negotiation);
            $tender = $this->tender->get_by_id($negotiation->id_tender);
            
            // Get procurement admin emails (default fallback)
            $procurement_emails = [
                'hello@baharihari.com', // Default procurement email
                'yan.irawan1992@gmail.com' // Admin email from session data
            ];
            
            log_message('info', 'Sending vendor message notification email to procurement team');
            
            // Prepare email data
            $email_data = [
                'vendor_name' => $vendor->company_name,
                'tender_number' => $tender->tender_number,
                'tender_name' => $tender->tender_name ?? $tender->title ?? 'Tender',
                'subject' => $subject,
                'message' => $message_content,
                'negotiation_url' => base_url('tender_negotiation/detail/' . $id_negotiation),
                'company_name' => 'Bakti Timah Medika',
                'current_year' => date('Y')
            ];
            
            // Load email template
            $email_body = $this->load->view('emails/vendor_message_notification', $email_data, TRUE);
            
            // Send email to each procurement team member
            foreach ($procurement_emails as $procurement_email) {
                // Configure email
                $this->email->clear();
                $this->email->from($email_config['from_email'] ?? 'hello@baharihari.com', 
                                 $email_config['from_name'] ?? 'E-Procurement BTM System');
                $this->email->to($procurement_email);
                $this->email->reply_to($email_config['reply_to_email'] ?? 'hello@baharihari.com', 
                                     $email_config['reply_to_name'] ?? 'E-Procurement BTM');
                $this->email->subject('New Message from ' . $vendor->company_name . ' - ' . $tender->tender_number . ': ' . $subject);
                $this->email->message($email_body);
                
                // Send email
                if ($this->email->send()) {
                    log_message('info', 'Vendor message notification email sent successfully to: ' . $procurement_email);
                } else {
                    log_message('error', 'Failed to send vendor message notification email to: ' . $procurement_email);
                    log_message('error', 'Email error: ' . $this->email->print_debugger());
                }
            }
            
            return true;
            
        } catch (Exception $e) {
            log_message('error', 'Error sending vendor message notification email: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send email notification to procurement when vendor submits response
     */
    private function _send_response_notification_email($id_negotiation, $id_round, $vendor_id)
    {
        try {
            // Load required libraries and models
            $this->load->library('email');
            $this->load->model('M_vendor', 'vendor');
            $this->load->model('M_negotiation', 'negotiation');
            $this->load->model('M_negotiation_round', 'round');
            $this->load->model('M_tender', 'tender');
            
            // Load email configuration manually
            $this->config->load('email', TRUE);
            $email_config = $this->config->item('email');
            
            if (!$email_config) {
                // Fallback to manual config if email.php failed to load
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
            
            // Get data
            $vendor = $this->vendor->get_by_id($vendor_id);
            $negotiation = $this->negotiation->get_by_id($id_negotiation);
            $round = $this->round->get_by_id($id_round);
            $tender = $this->tender->get_by_id($negotiation->id_tender);
            
            // Get procurement admin emails (default fallback)
            $procurement_emails = [
                'hello@baharihari.com', // Default procurement email
                'yan.irawan1992@gmail.com' // Admin email from session data
            ];
            
            log_message('info', 'Sending response notification email to procurement team');
            
            // Prepare email data
            $email_data = [
                'vendor_name' => $vendor->company_name,
                'tender_number' => $tender->tender_number,
                'tender_name' => $tender->tender_name ?? $tender->title ?? 'Tender',
                'round_number' => $round->round_number,
                'round_title' => $round->title,
                'negotiation_url' => base_url('tender_negotiation/round_detail/' . $id_round),
                'vendor_detail_url' => base_url('tender_negotiation/detail/' . $id_negotiation),
                'company_name' => 'Bakti Timah Medika',
                'current_year' => date('Y')
            ];
            
            // Load email template
            $email_body = $this->load->view('emails/vendor_response_notification', $email_data, TRUE);
            
            // Send email to each procurement team member
            foreach ($procurement_emails as $procurement_email) {
                // Configure email
                $this->email->clear();
                $this->email->from($email_config['from_email'] ?? 'hello@baharihari.com', 
                                 $email_config['from_name'] ?? 'E-Procurement BTM System');
                $this->email->to($procurement_email);
                $this->email->reply_to($email_config['reply_to_email'] ?? 'hello@baharihari.com', 
                                     $email_config['reply_to_name'] ?? 'E-Procurement BTM');
                $this->email->subject('New Response Submitted - ' . $tender->tender_number . ' by ' . $vendor->company_name);
                $this->email->message($email_body);
                
                // Send email
                if ($this->email->send()) {
                    log_message('info', 'Response notification email sent successfully to: ' . $procurement_email);
                } else {
                    log_message('error', 'Failed to send response notification email to: ' . $procurement_email);
                    log_message('error', 'Email error: ' . $this->email->print_debugger());
                }
            }
            
            return true;
            
        } catch (Exception $e) {
            log_message('error', 'Error sending response notification email: ' . $e->getMessage());
            return false;
        }
    }
}