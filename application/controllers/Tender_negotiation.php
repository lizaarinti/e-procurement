<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tender_negotiation extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        
        $this->load->model('M_negotiation', 'negotiation');
        $this->load->model('M_negotiation_round', 'round');
        $this->load->model('M_negotiation_response', 'response');
        $this->load->model('M_negotiation_message', 'message');
        $this->load->model('M_tender', 'tender');
        $this->load->model('M_Quotation', 'quotation');
        $this->load->model('M_vendor', 'vendor');
        $this->load->model('App');
        
        $this->load->library('upload');
        $this->load->library('email');
        $this->load->helper(['url', 'form', 'security']);
    }

    /**
     * Negotiation dashboard/list
     */
    public function index()
    {
        $this->data['title'] = 'Negotiation Management';
        
        // Load the view content
        $this->data['contents'] = $this->load->view('admin/negotiation/list_negotiation', $this->data, TRUE);
        
        $this->load->view('templates/master', $this->data);
    }

    /**
     * DataTables AJAX for negotiation list
     */
    public function ajax_list()
    {
        $list = $this->negotiation->get_datatables();
        $data = [];
        $no = $_POST['start'];

        foreach ($list as $item) {
            $no++;
            $row = [];

            $row[] = $no;
            
            // Actions
            $actions = '<div class="btn-group btn-group-sm">';
            $actions .= '<a href="' . base_url('tender_negotiation/detail/' . $item->id_negotiation) . '" class="btn btn-info" title="Detail"><i class="fa fa-eye"></i></a>';
            
            if ($item->status === 'initiated') {
                $actions .= '<button class="btn btn-success" onclick="startNegotiation(\'' . $item->id_negotiation . '\')" title="Start"><i class="fa fa-play"></i></button>';
            }
            
            if (in_array($item->status, ['active', 'paused'])) {
                $actions .= '<button class="btn btn-warning" onclick="pauseNegotiation(\'' . $item->id_negotiation . '\')" title="Pause"><i class="fa fa-pause"></i></button>';
                $actions .= '<button class="btn btn-success" onclick="completeNegotiation(\'' . $item->id_negotiation . '\')" title="Complete"><i class="fa fa-check"></i></button>';
            }
            
            $actions .= '</div>';
            $row[] = $actions;

            // Basic info
            $row[] = '<a href="' . base_url('tender_negotiation/detail/' . $item->id_negotiation) . '">' . $item->id_negotiation . '</a>';
            $row[] = $item->negotiation_title;
            $row[] = '<a href="' . base_url('admin_tender/detail/' . $item->id_tender) . '">' . $item->tender_number . '</a>';
            $row[] = $item->tender_title;

            // Status
            $status_class = [
                'initiated' => 'secondary',
                'active' => 'success',
                'paused' => 'warning',
                'completed' => 'info',
                'cancelled' => 'danger'
            ];
            $row[] = '<span class="badge badge-' . ($status_class[$item->status] ?? 'secondary') . '">' . ucfirst($item->status) . '</span>';

            // Progress
            $row[] = $item->current_round . '/' . $item->max_rounds;
            
            // Participants
            $row[] = $item->active_participants . '/' . $item->total_participants;

            // Dates
            $row[] = date('d/m/Y H:i', strtotime($item->start_date));
            $row[] = date('d/m/Y H:i', strtotime($item->deadline));
            
            // Initiated by
            $row[] = $item->initiated_by_name;

            $data[] = $row;
        }

        $output = [
            'draw' => $_POST['draw'],
            'recordsTotal' => $this->negotiation->count_all(),
            'recordsFiltered' => $this->negotiation->count_filtered(),
            'data' => $data
        ];

        echo json_encode($output);
    }

    /**
     * Create new negotiation
     */
    public function create($id_tender = null)
    {
        if (!$id_tender) {
            show_404();
        }

        // Check if tender can start negotiation
        $can_start = $this->negotiation->can_start_negotiation($id_tender);
        if (!$can_start['can_start']) {
            $this->session->set_flashdata('message', 
                '<div class="alert alert-danger">Cannot start negotiation: ' . $can_start['reason'] . '</div>'
            );
            redirect('admin_tender/detail/' . $id_tender);
        }

        // Get tender data
        $tender = $this->tender->get_by_id($id_tender);
        if (!$tender) {
            show_404();
        }

        // Get top vendors from evaluation
        $top_vendors = $this->get_top_vendors($id_tender);

        $this->data['title'] = 'Create Negotiation';
        $this->data['tender'] = $tender;
        $this->data['top_vendors'] = $top_vendors;
        
        // Load the view content
        $this->data['contents'] = $this->load->view('admin/negotiation/create_negotiation', $this->data, TRUE);
        
        $this->load->view('templates/master', $this->data);
    }

    /**
     * Store new negotiation
     */
    public function store()
    {
        $post = $this->input->post();
        
        if (!$this->_validate_negotiation()) {
            return; // Exit if validation fails
        }
        
        try {
            $negotiation_data = [
                'id_tender' => $post['id_tender'],
                'negotiation_title' => $post['negotiation_title'],
                'negotiation_type' => $post['negotiation_type'] ?? 'post_evaluation',
                'max_rounds' => $post['max_rounds'] ?? 2,
                'initiated_by' => $this->session->userdata('user_id') ?: 'SYSTEM',
                'start_date' => $post['start_date'],
                'deadline' => $post['deadline'],
                'description' => $post['description'] ?? '',
                'negotiation_parameters' => $post['negotiation_parameters'] ?? []
            ];

            // Add selected participants
            if (isset($post['selected_vendors']) && !empty($post['selected_vendors'])) {
                $participants = [];
                
                // Parse JSON string to array
                $selected_vendors = json_decode($post['selected_vendors'], true);
                if (is_array($selected_vendors)) {
                    foreach ($selected_vendors as $vendor_data) {
                        $participants[] = [
                            'id_vendor' => $vendor_data['id_vendor'],
                            'id_quotation' => $vendor_data['id_quotation'],
                            'rank' => $vendor_data['rank'] ?? null,
                            'score' => $vendor_data['score'] ?? null
                        ];
                    }
                }
                $negotiation_data['participants'] = $participants;
            }

            $negotiation_id = $this->negotiation->create_negotiation($negotiation_data);

            if ($negotiation_id) {
                // Update tender status
                $this->tender->update($post['id_tender'], ['status' => 'negotiation']);
                
                // Send notifications to vendors
                $this->send_negotiation_invitations($negotiation_id);

                $this->session->set_flashdata('message', 
                    '<div class="alert alert-success">Negotiation created successfully!</div>'
                );
                
                echo json_encode([
                    'status' => true, 
                    'message' => 'Negotiation created successfully!',
                    'redirect' => base_url('tender_negotiation/detail/' . $negotiation_id)
                ]);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to create negotiation']);
            }
        } catch (Exception $e) {
            log_message('error', 'Negotiation creation error: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Negotiation detail page
     */
    public function detail($id_negotiation)
    {
        $negotiation = $this->negotiation->get_by_id($id_negotiation);
        if (!$negotiation) {
            show_404();
        }

        $this->data['title'] = 'Negotiation Detail - ' . $negotiation->negotiation_title;
        $this->data['negotiation'] = $negotiation;
        $this->data['participants'] = $this->negotiation->get_participants($id_negotiation);
        $this->data['rounds'] = $this->negotiation->get_rounds($id_negotiation);
        $this->data['messages'] = $this->message->get_negotiation_messages($id_negotiation);
        $this->data['statistics'] = $this->negotiation->get_statistics($id_negotiation);
        $this->data['winner'] = $this->negotiation->get_winner($id_negotiation);
        
        // Get participants for winner selection with ranking
        $participants_for_winner = $this->negotiation->get_participants_for_winner_selection($id_negotiation);
        
        // Calculate ranking manually
        if (!empty($participants_for_winner)) {
            // Sort by evaluation score DESC, then by final price ASC
            usort($participants_for_winner, function($a, $b) {
                $score_a = isset($a->evaluation_score) ? floatval($a->evaluation_score) : 0;
                $score_b = isset($b->evaluation_score) ? floatval($b->evaluation_score) : 0;
                
                $price_a = isset($a->final_price) ? floatval($a->final_price) : 
                          (isset($a->original_price) ? floatval($a->original_price) : 0);
                $price_b = isset($b->final_price) ? floatval($b->final_price) : 
                          (isset($b->original_price) ? floatval($b->original_price) : 0);
                
                // If scores are different, sort by score DESC (higher score = better rank)
                if ($score_a != $score_b) {
                    return ($score_a > $score_b) ? -1 : 1;
                }
                
                // If scores are same, sort by price ASC (lower price = better rank)
                if ($price_a != $price_b) {
                    return ($price_a < $price_b) ? -1 : 1;
                }
                
                return 0;
            });
            
            // Assign ranking
            for ($i = 0; $i < count($participants_for_winner); $i++) {
                $participants_for_winner[$i]->rank = $i + 1;
            }
        }
        
        $this->data['participants_for_winner'] = $participants_for_winner;
        
        // Load the view content
        $this->data['contents'] = $this->load->view('admin/negotiation/detail_negotiation', $this->data, TRUE);
        
        $this->load->view('templates/master', $this->data);
    }

    /**
     * Start negotiation
     */
    public function start($id_negotiation)
    {
        $negotiation = $this->negotiation->get_by_id($id_negotiation);
        if (!$negotiation || $negotiation->status !== 'initiated') {
            echo json_encode(['status' => false, 'message' => 'Cannot start this negotiation']);
            return;
        }

        if ($this->negotiation->update_status($id_negotiation, 'active')) {
            // Create first round if doesn't exist
            $rounds = $this->negotiation->get_rounds($id_negotiation);
            if (empty($rounds)) {
                $this->create_initial_round($id_negotiation);
            }

            // Send notification to participants
            $this->message->broadcast_message(
                $id_negotiation,
                'procurement',
                $this->session->userdata('user_id'),
                'Negotiation Started',
                'The negotiation has been started. Please check the first round and submit your response.',
                'announcement',
                false
            );

            echo json_encode(['status' => true, 'message' => 'Negotiation started successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to start negotiation']);
        }
    }

    /**
     * Create new round
     */
    public function create_round()
    {
        try {
            $post = $this->input->post();
            
            // Validate round data first
            if (!$this->_validate_round()) {
                // Validation already outputs error response, so just return
                return;
            }
            
            $round_number = $this->round->get_next_round_number($post['id_negotiation']);
            
            $round_data = [
                'id_negotiation' => $post['id_negotiation'],
                'round_number' => $round_number,
                'round_type' => $post['round_type'],
                'title' => $post['title'],
                'description' => $post['description'],
                'start_date' => $post['start_date'],
                'deadline' => $post['deadline'],
                'created_by' => $this->session->userdata('user_id'),
                'parameters' => $post['parameters'] ?? []
            ];

            $round_id = $this->round->create_round($round_data);

            if ($round_id) {
                // Send notification
                $this->message->broadcast_message(
                    $post['id_negotiation'],
                    'procurement',
                    $this->session->userdata('user_id'),
                    'New Round Created: ' . $post['title'],
                    $post['description'] ?? 'A new negotiation round has been created.',
                    'announcement'
                );
                
                // Send email notification
                $round = $this->round->get_by_id($round_id);
                $this->_send_new_round_email($round);

                echo json_encode(['status' => true, 'message' => 'Round created successfully']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to create round']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Start round
     */
    public function start_round($id_round)
    {
        if ($this->round->start_round($id_round)) {
            $round = $this->round->get_by_id($id_round);
            
            // Send notification
            $this->message->broadcast_message(
                $round->id_negotiation,
                'procurement',
                $this->session->userdata('user_id'),
                'Round Started: ' . $round->title,
                'Round ' . $round->round_number . ' has been started. Please submit your response before the deadline.',
                'announcement',
                true
            );
            
            // Send email notification
            $this->_send_new_round_email($round);

            echo json_encode(['status' => true, 'message' => 'Round started successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to start round']);
        }
    }

    /**
     * Round detail page
     */
    public function round_detail($id_round)
    {
        $round = $this->round->get_by_id($id_round);
        if (!$round) {
            show_404();
        }

        $this->data['title'] = 'Round Detail - ' . $round->title;
        $this->data['round'] = $round;
        $this->data['responses'] = $this->round->get_responses($id_round);
        $this->data['comparison'] = $this->response->get_comparison_data($id_round);
        $this->data['statistics'] = $this->round->get_round_stats($id_round);
        $this->data['messages'] = $this->message->get_round_messages($id_round);
        
        // Add participants and rounds data for send message modal
        $this->data['participants'] = $this->negotiation->get_participants($round->id_negotiation);
        $this->data['rounds'] = $this->negotiation->get_rounds($round->id_negotiation);
        $this->data['negotiation'] = $this->negotiation->get_by_id($round->id_negotiation);
        
        // Get tender information to determine type
        $this->load->model('M_tender', 'tender');
        $this->data['tender'] = $this->tender->get_by_id($this->data['negotiation']->id_tender);
        // Load the view content
        $this->data['contents'] = $this->load->view('admin/negotiation/round_detail', $this->data, TRUE);
        
        $this->load->view('templates/master', $this->data);
    }

    /**
     * Complete round
     */
    public function complete_round($id_round)
    {
        try {
            $round = $this->round->get_by_id($id_round);
            if (!$round) {
                echo json_encode(['status' => false, 'message' => 'Round not found']);
                return;
            }

            if ($round->status !== 'active') {
                echo json_encode(['status' => false, 'message' => 'Cannot complete this round. Status: ' . $round->status]);
                return;
            }

            $post = $this->input->post();
            $summary = $post['summary'] ?? null;
            
            if ($this->round->complete_round($id_round, $summary)) {
                // Send notification to participants
                try {
                    $this->message->broadcast_message(
                        $round->id_negotiation,
                        'procurement',
                        $this->session->userdata('user_id'),
                        'Round Completed: ' . $round->title,
                        'Round ' . $round->round_number . ' has been completed.' . 
                        ($summary ? "\n\nSummary: " . $summary : ''),
                        'announcement'
                    );
                } catch (Exception $e) {
                    // Don't fail the whole operation if notification fails
                }

                echo json_encode(['status' => true, 'message' => 'Round completed successfully']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to complete round']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Extend round deadline
     */
    public function extend_deadline($id_round)
    {
        $round = $this->round->get_by_id($id_round);
        if (!$round || !in_array($round->status, ['active', 'draft'])) {
            echo json_encode(['status' => false, 'message' => 'Cannot extend deadline for this round']);
            return;
        }

        $post = $this->input->post();
        $new_deadline = $post['new_deadline'] ?? null;
        $reason = $post['reason'] ?? null;

        if (!$new_deadline) {
            echo json_encode(['status' => false, 'message' => 'New deadline is required']);
            return;
        }

        // Validate new deadline is in the future
        if (strtotime($new_deadline) <= time()) {
            echo json_encode(['status' => false, 'message' => 'New deadline must be in the future']);
            return;
        }

        if ($this->round->extend_deadline($id_round, $new_deadline, $reason)) {
            // Send notification to participants
            $this->message->broadcast_message(
                $round->id_negotiation,
                'procurement',
                $this->session->userdata('user_id'),
                'Deadline Extended: ' . $round->title,
                'The deadline for Round ' . $round->round_number . ' has been extended to ' . 
                date('d/m/Y H:i', strtotime($new_deadline)) . '.' .
                ($reason ? "\n\nReason: " . $reason : ''),
                'announcement'
            );

            echo json_encode(['status' => true, 'message' => 'Deadline extended successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to extend deadline']);
        }
    }

    /**
     * Send message
     */
    public function send_message()
    {
        // Log that method was called
        log_message('info', 'send_message() method called');
        log_message('info', 'Request Method: ' . $this->input->method());
        log_message('info', 'Raw Input: ' . $this->input->raw_input_stream);
        
        try {
            $post = $this->input->post();
            
            // Debug: Log incoming data
            log_message('debug', 'Send message called with POST data: ' . json_encode($post));
            log_message('debug', 'FILES data: ' . json_encode($_FILES));
            
            // Validate required fields
            if (empty($post['subject']) || empty($post['message'])) {
                log_message('error', 'Send message validation failed: missing subject or message');
                echo json_encode(['status' => false, 'message' => 'Subject and message are required']);
                return;
            }
            
            $message_data = [
                'id_negotiation' => $post['id_negotiation'],
                'id_round' => !empty($post['id_round']) ? $post['id_round'] : null,
                'sender_type' => 'procurement',
                'sender_id' => $this->session->userdata('user_id'),
                'recipient_type' => $post['recipient_type'],
                'recipient_id' => !empty($post['recipient_id']) ? $post['recipient_id'] : null,
                'message_type' => $post['message_type'] ?? 'general',
                'subject' => $post['subject'],
                'message' => $post['message'],
                'is_urgent' => isset($post['is_urgent']) && $post['is_urgent'] ? true : false
            ];

            // Handle file attachments
            if (!empty($_FILES['attachments']['name'][0])) {
                $attachments = $this->_upload_attachments();
                if ($attachments) {
                    $message_data['attachments'] = $attachments;
                }
            }

            
            // Debug: Log message data before sending
            log_message('debug', 'Attempting to save message with data: ' . json_encode($message_data));
            
            $message_id = $this->message->send_message($message_data);

            if ($message_id) {
                log_message('info', 'Message saved successfully with ID: ' . $message_id);
                
                // Send email notification
                log_message('debug', 'Checking email conditions - recipient_type: ' . $post['recipient_type'] . ', recipient_id: ' . ($post['recipient_id'] ?? 'null'));
                
                if ($post['recipient_type'] == 'vendor' && !empty($post['recipient_id'])) {
                    // Send email to specific vendor
                    log_message('info', 'Email conditions met for specific vendor, attempting to send notification email');
                    $email_result = $this->_send_message_notification_email(
                        $post['id_negotiation'],
                        $post['recipient_id'],
                        $post['subject'],
                        $post['message']
                    );
                    log_message('info', 'Email sending result: ' . ($email_result ? 'SUCCESS' : 'FAILED'));
                } elseif ($post['recipient_type'] == 'all_participants') {
                    // Send email to all participants
                    log_message('info', 'Email conditions met for all participants, attempting to send notification emails');
                    $this->_send_message_to_all_participants(
                        $post['id_negotiation'],
                        $post['subject'],
                        $post['message']
                    );
                } else {
                    log_message('info', 'Email conditions not met - recipient_type: ' . $post['recipient_type'] . ', recipient_id: ' . ($post['recipient_id'] ?? 'null'));
                }
                
                echo json_encode(['status' => true, 'message' => 'Message sent successfully']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to send message']);
            }
        } catch (Exception $e) {
            log_message('error', 'Error in send_message: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Error sending message: ' . $e->getMessage()]);
        }
    }

    /**
     * Get negotiation messages (AJAX)
     */
    public function get_messages($id_negotiation)
    {
        $messages = $this->message->get_negotiation_messages($id_negotiation);
        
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
     * Complete negotiation
     */
    public function complete($id_negotiation)
    {
        $post = $this->input->post();
        
        $additional_data = [
            'summary' => $post['summary'] ?? null
        ];

        if ($this->negotiation->update_status($id_negotiation, 'completed', $additional_data)) {
            // Update tender status
            $negotiation = $this->negotiation->get_by_id($id_negotiation);
            $this->tender->update($negotiation->id_tender, ['status' => 'negotiation_completed']);

            // Send final notification
            $this->message->broadcast_message(
                $id_negotiation,
                'procurement',
                $this->session->userdata('user_id'),
                'Negotiation Completed',
                'The negotiation has been completed. Thank you for your participation.',
                'announcement'
            );
            
            // Send email notification to all participants
            $participants = $this->negotiation->get_participants($id_negotiation);
            $negotiation = $this->negotiation->get_by_id($id_negotiation);
            $winner = $this->negotiation->get_winner($id_negotiation);
            
            foreach ($participants as $participant) {
                $is_winner = $winner && $participant->id_vendor == $winner->id_vendor;
                $this->_send_negotiation_completed_email($negotiation, $participant, $is_winner);
            }

            echo json_encode(['status' => true, 'message' => 'Negotiation completed successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to complete negotiation']);
        }
    }

    /**
     * Cancel negotiation
     */
    public function cancel($id_negotiation)
    {
        $post = $this->input->post();
        
        $additional_data = [
            'cancellation_reason' => $post['reason'] ?? null
        ];

        if ($this->negotiation->update_status($id_negotiation, 'cancelled', $additional_data)) {
            // Update tender status back to evaluation_completed
            $negotiation = $this->negotiation->get_by_id($id_negotiation);
            $this->tender->update($negotiation->id_tender, ['status' => 'evaluation_completed']);

            // Send cancellation notification
            $this->message->broadcast_message(
                $id_negotiation,
                'procurement',
                $this->session->userdata('user_id'),
                'Negotiation Cancelled',
                'The negotiation has been cancelled. Reason: ' . ($post['reason'] ?? 'No reason provided'),
                'announcement'
            );

            echo json_encode(['status' => true, 'message' => 'Negotiation cancelled successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to cancel negotiation']);
        }
    }

    /**
     * Get top vendors from evaluation
     */
    private function get_top_vendors($id_tender, $limit = 5)
    {
        // Get quotations with evaluation scores
        $this->db->select('
            vq.*,
            v.company_name,
            v.email as vendor_email,
            vq.total_score,
            vq.ranking as rank
        ');
        $this->db->from('vendor_quotation vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor');
        $this->db->where('vq.id_tender', $id_tender);
        $this->db->where('vq.submission_status', 'submitted');
        $this->db->where('vq.total_score >', 0); // Only include evaluated quotations
        $this->db->order_by('vq.total_score', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result();
    }

    /**
     * Create initial round
     */
    private function create_initial_round($id_negotiation)
    {
        $round_data = [
            'id_negotiation' => $id_negotiation,
            'round_number' => 1,
            'round_type' => 'price_negotiation',
            'title' => 'Initial Price Negotiation',
            'description' => 'Please review and submit your revised quotation.',
            'start_date' => date('Y-m-d H:i:s'),
            'deadline' => date('Y-m-d H:i:s', strtotime('+7 days')),
            'created_by' => $this->session->userdata('user_id'),
            'parameters' => ['price', 'delivery_days', 'warranty_months']
        ];

        $round_id = $this->round->create_round($round_data);
        
        if ($round_id) {
            $this->round->start_round($round_id);
        }

        return $round_id;
    }

    /**
     * Send negotiation invitations to vendors
     */
    private function send_negotiation_invitations($id_negotiation)
    {
        $participants = $this->negotiation->get_participants($id_negotiation);
        $negotiation = $this->negotiation->get_by_id($id_negotiation);
        
        foreach ($participants as $participant) {
            // Send email invitation
            $this->_send_negotiation_invitation_email($negotiation, $participant);
            
            // Send internal message as backup
            $this->message->send_message([
                'id_negotiation' => $id_negotiation,
                'sender_type' => 'procurement',
                'sender_id' => $this->session->userdata('user_id') ?: 'SYSTEM',
                'recipient_type' => 'vendor',
                'recipient_id' => $participant->id_vendor,
                'message_type' => 'general',
                'subject' => 'Invitation to Participate in Negotiation',
                'message' => 'You have been invited to participate in a negotiation session. Please login to your portal to accept or decline the invitation.'
            ]);
        }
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
     * Validation for negotiation creation
     */
    private function _validate_negotiation()
    {
        $this->form_validation->set_rules('id_tender', 'Tender', 'required|numeric');
        $this->form_validation->set_rules('negotiation_title', 'Negotiation Title', 'required|min_length[5]');
        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('deadline', 'Deadline', 'required');

        if ($this->form_validation->run() === FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return false;
        }

        return true;
    }

    /**
     * Negotiation analytics and reporting dashboard
     */
    public function analytics()
    {
        $this->data['title'] = 'Negotiation Analytics';
        $this->data['overall_stats'] = $this->negotiation->get_statistics();
        $this->data['monthly_stats'] = $this->get_monthly_negotiation_stats();
        $this->data['top_performers'] = $this->get_top_performing_vendors();
        $this->data['savings_analysis'] = $this->get_cost_savings_analysis();
        // Load the view content
        $this->data['contents'] = $this->load->view('admin/negotiation/analytics', $this->data, TRUE);
        
        $this->load->view('templates/master', $this->data);
    }

    /**
     * Export negotiation data to Excel
     */
    public function export_data()
    {
        $this->load->library('excel');
        
        $negotiations = $this->negotiation->get_export_data();
        
        $objPHPExcel = new PHPExcel();
        $objPHPExcel->setActiveSheetIndex(0);
        
        // Set headers
        $objPHPExcel->getActiveSheet()->setCellValue('A1', 'Negotiation ID');
        $objPHPExcel->getActiveSheet()->setCellValue('B1', 'Title');
        $objPHPExcel->getActiveSheet()->setCellValue('C1', 'Tender Number');
        $objPHPExcel->getActiveSheet()->setCellValue('D1', 'Status');
        $objPHPExcel->getActiveSheet()->setCellValue('E1', 'Start Date');
        $objPHPExcel->getActiveSheet()->setCellValue('F1', 'End Date');
        $objPHPExcel->getActiveSheet()->setCellValue('G1', 'Participants');
        $objPHPExcel->getActiveSheet()->setCellValue('H1', 'Responses');
        $objPHPExcel->getActiveSheet()->setCellValue('I1', 'Cost Savings');
        
        // Fill data
        $row = 2;
        foreach ($negotiations as $negotiation) {
            $objPHPExcel->getActiveSheet()->setCellValue('A' . $row, $negotiation->id_negotiation);
            $objPHPExcel->getActiveSheet()->setCellValue('B' . $row, $negotiation->negotiation_title);
            $objPHPExcel->getActiveSheet()->setCellValue('C' . $row, $negotiation->tender_number);
            $objPHPExcel->getActiveSheet()->setCellValue('D' . $row, $negotiation->status);
            $objPHPExcel->getActiveSheet()->setCellValue('E' . $row, $negotiation->start_date);
            $objPHPExcel->getActiveSheet()->setCellValue('F' . $row, $negotiation->end_date);
            $objPHPExcel->getActiveSheet()->setCellValue('G' . $row, $negotiation->total_participants);
            $objPHPExcel->getActiveSheet()->setCellValue('H' . $row, $negotiation->total_responses);
            $objPHPExcel->getActiveSheet()->setCellValue('I' . $row, $negotiation->cost_savings);
            $row++;
        }
        
        $filename = 'negotiation_data_' . date('Y-m-d') . '.xlsx';
        
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment;filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        
        $objWriter = PHPExcel_IOFactory::createWriter($objPHPExcel, 'Excel2007');
        $objWriter->save('php://output');
    }

    /**
     * Pause negotiation
     */
    public function pause($id_negotiation)
    {
        if ($this->negotiation->update_status($id_negotiation, 'paused')) {
            // Send notification
            $this->message->broadcast_message(
                $id_negotiation,
                'procurement',
                $this->session->userdata('user_id'),
                'Negotiation Paused',
                'The negotiation has been temporarily paused.',
                'announcement'
            );

            echo json_encode(['status' => true, 'message' => 'Negotiation paused successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to pause negotiation']);
        }
    }

    /**
     * Resume negotiation
     */
    public function resume($id_negotiation)
    {
        if ($this->negotiation->update_status($id_negotiation, 'active')) {
            // Send notification
            $this->message->broadcast_message(
                $id_negotiation,
                'procurement',
                $this->session->userdata('user_id'),
                'Negotiation Resumed',
                'The negotiation has been resumed and is now active.',
                'announcement'
            );

            echo json_encode(['status' => true, 'message' => 'Negotiation resumed successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to resume negotiation']);
        }
    }

    /**
     * Get negotiation performance metrics
     */
    public function performance_metrics($id_negotiation = null)
    {
        if ($id_negotiation) {
            $metrics = $this->get_single_negotiation_metrics($id_negotiation);
        } else {
            $metrics = $this->get_overall_performance_metrics();
        }
        
        echo json_encode(['status' => true, 'metrics' => $metrics]);
    }

    /**
     * Get monthly negotiation statistics
     */
    private function get_monthly_negotiation_stats()
    {
        $this->db->select("
            DATE_FORMAT(created_at, '%Y-%m') as month,
            COUNT(*) as total_negotiations,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            AVG(DATEDIFF(COALESCE(end_date, NOW()), start_date)) as avg_duration
        ");
        $this->db->from('tender_negotiations');
        $this->db->where('created_at >=', date('Y-m-d', strtotime('-12 months')));
        $this->db->group_by("DATE_FORMAT(created_at, '%Y-%m')");
        $this->db->order_by('month', 'ASC');
        
        return $this->db->get()->result();
    }

    /**
     * Get top performing vendors in negotiations
     */
    private function get_top_performing_vendors()
    {
        $this->db->select("
            v.company_name,
            COUNT(DISTINCT tn.id_negotiation) as negotiations_participated,
            COUNT(DISTINCT nr.id_response) as total_responses,
            AVG(nr.price_change_percentage) as avg_price_reduction,
            SUM(CASE WHEN nr.status = 'accepted' THEN 1 ELSE 0 END) as accepted_responses
        ");
        $this->db->from('vendor v');
        $this->db->join('negotiation_participants np', 'np.id_vendor = v.id_vendor');
        $this->db->join('tender_negotiations tn', 'tn.id_negotiation = np.id_negotiation');
        $this->db->join('negotiation_responses nr', 'nr.id_participant = np.id_participant', 'left');
        $this->db->where('tn.status', 'completed');
        $this->db->group_by('v.id_vendor');
        $this->db->order_by('negotiations_participated', 'DESC');
        $this->db->limit(10);
        
        return $this->db->get()->result();
    }

    /**
     * Get cost savings analysis
     */
    private function get_cost_savings_analysis()
    {
        $this->db->select("
            tn.id_negotiation,
            tn.negotiation_title,
            MAX(vq.total_price) as original_price,
            MIN(nr.revised_total_price) as best_price,
            (MAX(vq.total_price) - MIN(nr.revised_total_price)) as savings_amount,
            ((MAX(vq.total_price) - MIN(nr.revised_total_price)) / MAX(vq.total_price) * 100) as savings_percentage
        ");
        $this->db->from('tender_negotiations tn');
        $this->db->join('negotiation_participants np', 'np.id_negotiation = tn.id_negotiation');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation');
        $this->db->join('negotiation_responses nr', 'nr.id_participant = np.id_participant');
        $this->db->where('tn.status', 'completed');
        $this->db->where('nr.status', 'submitted');
        $this->db->group_by('tn.id_negotiation, tn.negotiation_title');
        $this->db->order_by('savings_percentage', 'DESC');
        $this->db->limit(10);
        
        return $this->db->get()->result();
    }

    /**
     * Get single negotiation metrics
     */
    private function get_single_negotiation_metrics($id_negotiation)
    {
        $metrics = [];
        
        // Basic info
        $negotiation = $this->negotiation->get_by_id($id_negotiation);
        $metrics['negotiation'] = $negotiation;
        
        // Participation metrics
        $metrics['participation'] = $this->negotiation->get_statistics($id_negotiation);
        
        // Response metrics
        $this->db->select("
            COUNT(*) as total_responses,
            AVG(revised_total_price) as avg_price,
            MIN(revised_total_price) as best_price,
            MAX(revised_total_price) as highest_price,
            AVG(price_change_percentage) as avg_price_change
        ");
        $this->db->from('negotiation_responses nr');
        $this->db->join('negotiation_participants np', 'np.id_participant = nr.id_participant');
        $this->db->where('np.id_negotiation', $id_negotiation);
        $this->db->where('nr.status', 'submitted');
        $metrics['responses'] = $this->db->get()->row();
        
        // Message metrics
        $this->db->select("
            COUNT(*) as total_messages,
            SUM(CASE WHEN sender_type = 'vendor' THEN 1 ELSE 0 END) as vendor_messages,
            SUM(CASE WHEN sender_type = 'procurement' THEN 1 ELSE 0 END) as procurement_messages,
            SUM(CASE WHEN is_urgent = 1 THEN 1 ELSE 0 END) as urgent_messages
        ");
        $this->db->from('negotiation_messages');
        $this->db->where('id_negotiation', $id_negotiation);
        $metrics['messages'] = $this->db->get()->row();
        
        return $metrics;
    }

    /**
     * Get overall performance metrics
     */
    private function get_overall_performance_metrics()
    {
        $metrics = [];
        
        // Overall statistics
        $metrics['overall'] = $this->negotiation->get_statistics();
        
        // Success rate
        $this->db->select("
            COUNT(*) as total,
            SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) as completed,
            (SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) / COUNT(*) * 100) as success_rate
        ");
        $this->db->from('tender_negotiations');
        $metrics['success_rate'] = $this->db->get()->row();
        
        // Average cost savings
        $this->db->select("
            AVG((vq.total_price - nr.revised_total_price) / vq.total_price * 100) as avg_savings_percentage,
            SUM(vq.total_price - nr.revised_total_price) as total_savings_amount
        ");
        $this->db->from('tender_negotiations tn');
        $this->db->join('negotiation_participants np', 'np.id_negotiation = tn.id_negotiation');
        $this->db->join('vendor_quotation vq', 'vq.id_quotation = np.id_quotation');
        $this->db->join('negotiation_responses nr', 'nr.id_participant = np.id_participant');
        $this->db->where('tn.status', 'completed');
        $this->db->where('nr.status', 'submitted');
        $metrics['cost_savings'] = $this->db->get()->row();
        
        return $metrics;
    }

    /**
     * Get response detail for modal
     */
    public function get_response_detail($id_response)
    {
        try {
            $response = $this->response->get_by_id($id_response);
            
            if (!$response) {
                echo json_encode(['status' => false, 'message' => 'Response not found']);
                return;
            }
            

        // Build HTML content for modal
        $html = '<div class="row">
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Vendor:</strong></td>
                                <td>' . $response->company_name . '</td>
                            </tr>
                            <tr>
                                <td><strong>Response Type:</strong></td>
                                <td>' . ucwords(str_replace('_', ' ', $response->response_type)) . '</td>
                            </tr>
                            <tr>
                                <td><strong>Status:</strong></td>
                                <td><span class="badge badge-' . ($response->status === 'submitted' ? 'success' : ($response->status === 'under_review' ? 'warning' : ($response->status === 'accepted' ? 'info' : 'secondary'))) . '">' . ucfirst($response->status) . '</span></td>
                            </tr>
                            <tr>
                                <td><strong>Submitted:</strong></td>
                                <td>' . ($response->submitted_at ? date('d/m/Y H:i', strtotime($response->submitted_at)) : 'Not submitted') . '</td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="table table-borderless">
                            <tr>
                                <td><strong>Original Price:</strong></td>
                                <td>Rp ' . number_format($response->original_price ?? 0) . '</td>
                            </tr>
                            <tr>
                                <td><strong>Revised Price:</strong></td>
                                <td><strong>Rp ' . number_format($response->revised_total_price ?? 0) . '</strong></td>
                            </tr>
                            <tr>
                                <td><strong>Price Change:</strong></td>
                                <td>';
        
        if ($response->price_change_percentage) {
            $html .= '<span class="badge badge-' . ($response->price_change_percentage < 0 ? 'success' : 'danger') . '">';
            $html .= ($response->price_change_percentage > 0 ? '+' : '') . number_format($response->price_change_percentage, 2) . '%';
            $html .= '</span>';
        } else {
            $html .= '<span class="text-muted">-</span>';
        }
        
        $html .= '</td>
                            </tr>
                            <tr>
                                <td><strong>Currency:</strong></td>
                                <td>' . ($response->currency ?? 'IDR') . '</td>
                            </tr>
                        </table>
                    </div>
                </div>

                <div class="row mt-3">
                    <div class="col-md-4">
                        <strong>Delivery Days:</strong><br>
                        ' . ($response->delivery_days ?? 0) . ' days';
        
        if ($response->original_delivery && $response->delivery_days != $response->original_delivery) {
            $html .= '<br><small class="text-muted">(was ' . $response->original_delivery . ' days)</small>';
        }
        
        $html .= '</div>
                    <div class="col-md-4">
                        <strong>Warranty:</strong><br>
                        ' . ($response->warranty_months ?? 0) . ' months';
        
        if ($response->original_warranty && $response->warranty_months != $response->original_warranty) {
            $html .= '<br><small class="text-muted">(was ' . $response->original_warranty . ' months)</small>';
        }
        
        $html .= '</div>
                    <div class="col-md-4">
                        <strong>Round:</strong><br>
                        Round ' . ($response->round_number ?? 1) . ': ' . ($response->round_title ?? 'Unknown') . '
                    </div>
                </div>';

        if ($response->payment_terms) {
            $html .= '<div class="mt-3">
                        <strong>Payment Terms:</strong>
                        <p>' . nl2br(htmlspecialchars($response->payment_terms)) . '</p>
                    </div>';
        }

        if ($response->technical_notes) {
            $html .= '<div class="mt-3">
                        <strong>Technical Notes:</strong>
                        <p>' . nl2br(htmlspecialchars($response->technical_notes)) . '</p>
                    </div>';
        }

        if ($response->specification_changes) {
            $spec_changes = json_decode($response->specification_changes, true);
            if ($spec_changes && is_array($spec_changes) && !empty($spec_changes)) {
                $html .= '<div class="mt-3">
                            <strong>Specification Changes:</strong>
                            <ul>';
                foreach ($spec_changes as $key => $value) {
                    $html .= '<li><strong>' . htmlspecialchars($key) . ':</strong> ' . htmlspecialchars($value) . '</li>';
                }
                $html .= '</ul></div>';
            }
        }

        // File attachments
        $attachments = [];
        if ($response->revised_financial_proposal) {
            $attachments[] = ['name' => 'Financial Proposal', 'file' => $response->revised_financial_proposal];
        }
        if ($response->revised_technical_proposal) {
            $attachments[] = ['name' => 'Technical Proposal', 'file' => $response->revised_technical_proposal];
        }
        if ($response->supporting_documents) {
            $docs = json_decode($response->supporting_documents, true);
            if ($docs && is_array($docs)) {
                foreach ($docs as $doc) {
                    $attachments[] = ['name' => 'Supporting Document', 'file' => $doc];
                }
            }
        }

        if (!empty($attachments)) {
            $html .= '<div class="mt-3">
                        <strong>Attachments:</strong>
                        <ul>';
            foreach ($attachments as $attachment) {
                $html .= '<li><a href="' . base_url('uploads/negotiation/responses/' . $attachment['file']) . '" target="_blank">
                            <i class="fas fa-download"></i> ' . $attachment['name'] . '
                        </a></li>';
            }
            $html .= '</ul></div>';
        }

        if ($response->review_notes) {
            $html .= '<div class="mt-3">
                        <strong>Review Notes:</strong>
                        <div class="alert alert-' . ($response->status === 'accepted' ? 'success' : 'danger') . '">
                            ' . nl2br(htmlspecialchars($response->review_notes)) . '
                            <br><small class="text-muted">Reviewed by: ' . ($response->reviewed_by_name ?? 'System') . ' on ' . ($response->reviewed_at ? date('d/m/Y H:i', strtotime($response->reviewed_at)) : 'Unknown') . '</small>
                        </div>
                    </div>';
        }

        echo json_encode(['status' => true, 'html' => $html]);
        
        } catch (Exception $e) {
            log_message('error', 'Error in get_response_detail: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Error loading response details: ' . $e->getMessage()]);
        }
    }

    /**
     * Get round messages (AJAX)
     */
    public function get_round_messages($id_round)
    {
        try {
            $messages = $this->message->get_round_messages($id_round);
            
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
            log_message('error', 'Error in get_round_messages: ' . $e->getMessage());
            echo json_encode(['status' => false, 'message' => 'Error loading messages']);
        }
    }

    /**
     * Review response (accept/reject)
     */
    public function review_response()
    {
        $post = $this->input->post();
        
        $result = $this->response->review_response(
            $post['id_response'],
            $post['status'],
            $post['review_notes'] ?? null,
            $this->session->userdata('user_id')
        );

        if ($result) {
            // Get response details for notification
            $response = $this->response->get_by_id($post['id_response']);
            
            // Send notification to vendor
            $this->message->send_message([
                'id_negotiation' => $response->id_negotiation,
                'id_round' => $response->id_round,
                'sender_type' => 'procurement',
                'sender_id' => $this->session->userdata('user_id'),
                'recipient_type' => 'vendor',
                'recipient_id' => $response->id_vendor,
                'message_type' => 'response_reviewed',
                'subject' => 'Response ' . ucfirst($post['status']),
                'message' => 'Your response for round ' . $response->round_number . ' has been ' . $post['status'] . '.' . 
                           ($post['review_notes'] ? "\n\nReview Notes: " . $post['review_notes'] : '')
            ]);
            
            // Send email notification to vendor
            $email_result = $this->_send_response_review_email(
                $post['id_response'],
                $post['status'],
                $post['review_notes'] ?? null
            );
            
            if ($email_result) {
                log_message('info', 'Response review email notification sent successfully');
            } else {
                log_message('warning', 'Response review email notification failed to send');
            }

            echo json_encode(['status' => true, 'message' => 'Response ' . $post['status'] . ' successfully']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Failed to review response']);
        }
    }

    /**
     * Set negotiation winner
     */
    public function set_winner()
    {
        try {
            $post = $this->input->post();
            
            if (empty($post['id_quotation'])) {
                echo json_encode(['status' => false, 'message' => 'Quotation ID is required']);
                return;
            }

            $negotiation = $this->negotiation->get_by_id($post['id_negotiation']);
            if (!$negotiation || $negotiation->status !== 'completed') {
                echo json_encode(['status' => false, 'message' => 'Negotiation must be completed to set winner']);
                return;
            }

            // Use existing quotation winner system
            if ($this->quotation->set_as_winner($post['id_quotation'])) {
                // Update tender status to awarded
                $this->tender->update($negotiation->id_tender, ['status' => 'awarded']);

                // Update negotiation status
                $this->negotiation->update_status($post['id_negotiation'], 'awarded');

                // Send notification to winner and participants
                $this->send_winner_notifications($post['id_negotiation'], $post['id_quotation']);

                echo json_encode(['status' => true, 'message' => 'Winner set successfully']);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to set winner']);
            }
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Get participants summary for winner selection
     */
    public function get_participants_summary($id_negotiation)
    {
        try {
            $participants = $this->negotiation->get_participants_for_winner_selection($id_negotiation);
            
            // Calculate ranking manually
            if (!empty($participants)) {
                // Sort by evaluation score DESC, then by final price ASC
                usort($participants, function($a, $b) {
                    $score_a = isset($a->evaluation_score) ? floatval($a->evaluation_score) : 0;
                    $score_b = isset($b->evaluation_score) ? floatval($b->evaluation_score) : 0;
                    
                    $price_a = isset($a->final_price) ? floatval($a->final_price) : 
                              (isset($a->original_price) ? floatval($a->original_price) : 0);
                    $price_b = isset($b->final_price) ? floatval($b->final_price) : 
                              (isset($b->original_price) ? floatval($b->original_price) : 0);
                    
                    // If scores are different, sort by score DESC (higher score = better rank)
                    if ($score_a != $score_b) {
                        return ($score_a > $score_b) ? -1 : 1;
                    }
                    
                    // If scores are same, sort by price ASC (lower price = better rank)
                    if ($price_a != $price_b) {
                        return ($price_a < $price_b) ? -1 : 1;
                    }
                    
                    return 0;
                });
                
                // Assign ranking
                for ($i = 0; $i < count($participants); $i++) {
                    $participants[$i]->rank = $i + 1;
                }
                
            }
            
            echo json_encode(['status' => true, 'participants' => $participants]);
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    /**
     * Upload and send document (PO, BAST, NPP)
     */
    public function upload_document()
    {
        try {
            $id_negotiation = $this->input->post('id_negotiation');
            $document_type = $this->input->post('document_type'); // PO, BAST, NPP
            $document_number = $this->input->post('document_number');
            $subject = $this->input->post('subject');
            $message = $this->input->post('message');
            
            // Validate input
            if (!$id_negotiation || !$document_type || !$document_number) {
                echo json_encode(['status' => false, 'message' => 'Required fields missing']);
                return;
            }
            
            // Check if negotiation exists and has winner
            $negotiation = $this->negotiation->get_by_id($id_negotiation);
            if (!$negotiation) {
                echo json_encode(['status' => false, 'message' => 'Negotiation not found']);
                return;
            }
            
            $winner = $this->negotiation->get_winner($id_negotiation);
            if (!$winner) {
                echo json_encode(['status' => false, 'message' => 'No winner selected yet']);
                return;
            }
            
            // Check for duplicate document number in the same negotiation
            $this->db->where('id_negotiation', $id_negotiation);
            $this->db->where('document_number', $document_number);
            $this->db->where('message_type', $document_type);
            $existing_doc = $this->db->get('negotiation_messages')->row();
            
            if ($existing_doc) {
                echo json_encode(['status' => false, 'message' => 'Document with this number already exists']);
                return;
            }
            
            // Handle file upload
            $upload_result = $this->handle_document_upload($document_type);
            if (!$upload_result['success']) {
                echo json_encode(['status' => false, 'message' => $upload_result['error']]);
                return;
            }
            
            // Save document message
            $user_id = $this->session->userdata('user_id');
            
            $message_data = [
                'id_negotiation' => $id_negotiation,
                'sender_type' => 'procurement',
                'sender_id' => $user_id,
                'recipient_type' => 'vendor', 
                'recipient_id' => $winner->id_vendor,
                'message_type' => $document_type,
                'document_number' => $document_number,
                'document_status' => 'sent',
                'subject' => $subject ?: ($document_type . ' - ' . $document_number),
                'message' => $message ?: ('Please find attached ' . $document_type . ' document.'),
                'attachments' => [$upload_result['file_data']],
                'is_urgent' => true
            ];
            
            
            $message_id = $this->message->send_message($message_data);
            
            if ($message_id) {
                // Send notification to vendor (could be email, SMS, etc.)
                $this->send_document_notification($winner, $document_type, $document_number);
                
                echo json_encode([
                    'status' => true, 
                    'message' => $document_type . ' document sent successfully',
                    'message_id' => $message_id
                ]);
            } else {
                echo json_encode(['status' => false, 'message' => 'Failed to send document']);
            }
            
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Handle document file upload
     */
    private function handle_document_upload($document_type)
    {
        // Use the same pattern as existing uploads in the application
        $upload_path = './uploads/negotiation/documents/' . $document_type . '/';
        
        // Create directory if not exists
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }
        
        // Configure upload
        $upload_config = array(
            'upload_path' => $upload_path,
            'allowed_types' => 'pdf|doc|docx',
            'max_size' => 10240, // 10MB
            'file_name' => 'document_' . time() . '_' . uniqid(),
            'encrypt_name' => TRUE
        );
        
        $this->upload->initialize($upload_config);
        
        if (!$this->upload->do_upload('document_file')) {
            $error_msg = $this->upload->display_errors('', '');
            log_message('error', 'Upload failed. Path: ' . $upload_path . ' Error: ' . $error_msg);
            return [
                'success' => false,
                'error' => $error_msg
            ];
        }
        
        $upload_data = $this->upload->data();
        
        return [
            'success' => true,
            'file_data' => [
                'original_name' => $upload_data['orig_name'],
                'file_name' => $upload_data['file_name'],
                'file_path' => $upload_data['full_path'],
                'file_size' => $upload_data['file_size'],
                'file_type' => $upload_data['file_type'],
                'upload_date' => date('Y-m-d H:i:s')
            ]
        ];
    }
    
    /**
     * Send document notification to vendor
     */
    private function send_document_notification($winner, $document_type, $document_number)
    {
        // This could be extended to send email notifications
        // For now, just log the notification
        log_message('info', "Document {$document_type} #{$document_number} sent to vendor {$winner->company_name}");
        
    }
    
    /**
     * Get documents for negotiation
     */
    public function get_documents($id_negotiation)
    {
        try {
            $documents = $this->message->get_documents($id_negotiation);
            echo json_encode(['status' => true, 'documents' => $documents]);
        } catch (Exception $e) {
            echo json_encode(['status' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
    
    /**
     * Download document
     */
    public function download_document($message_id)
    {
        try {
            $message = $this->message->get_simple_by_id($message_id);
            if (!$message || !in_array($message->message_type, ['PO', 'BAST', 'NPP'])) {
                show_404();
                return;
            }
            
            $attachments = json_decode($message->attachments, true);
            if (empty($attachments)) {
                show_404();
                return;
            }
            
            $file_data = $attachments[0];
            $file_path = $file_data['file_path'];
            
            if (!file_exists($file_path)) {
                show_404();
                return;
            }
            
            // Force download
            $this->load->helper('download');
            force_download($file_data['original_name'], file_get_contents($file_path));
            
        } catch (Exception $e) {
            show_404();
        }
    }

    /**
     * Send winner notifications
     */
    private function send_winner_notifications($id_negotiation, $winner_quotation_id)
    {
        try {
            $participants = $this->negotiation->get_participants($id_negotiation);
            $winner_quotation = $this->quotation->get_by_id($winner_quotation_id);
            
            foreach ($participants as $participant) {
                if ($participant->id_quotation == $winner_quotation_id) {
                    // Send winner notification
                    $this->message->send_message([
                        'id_negotiation' => $id_negotiation,
                        'sender_type' => 'procurement',
                        'sender_id' => $this->session->userdata('user_id'),
                        'recipient_type' => 'vendor',
                        'recipient_id' => $participant->id_vendor,
                        'message_type' => 'award_notification',
                        'subject' => 'Congratulations! You Won the Negotiation',
                        'message' => 'Congratulations! Your quotation has been selected as the winner of the negotiation. Please await further instructions for contract signing.'
                    ]);
                } else {
                    // Send notification to non-winners
                    $this->message->send_message([
                        'id_negotiation' => $id_negotiation,
                        'sender_type' => 'procurement',
                        'sender_id' => $this->session->userdata('user_id'),
                        'recipient_type' => 'vendor',
                        'recipient_id' => $participant->id_vendor,
                        'message_type' => 'award_notification',
                        'subject' => 'Negotiation Results',
                        'message' => 'Thank you for participating in the negotiation. Unfortunately, your proposal was not selected this time. We appreciate your participation and look forward to future opportunities.'
                    ]);
                }
            }
        } catch (Exception $e) {
            log_message('error', 'Failed to send winner notifications: ' . $e->getMessage());
        }
    }

    /**
     * Validation for round creation
     */
    private function _validate_round()
    {
        $this->form_validation->set_rules('id_negotiation', 'Negotiation', 'required');
        $this->form_validation->set_rules('title', 'Round Title', 'required|min_length[3]');
        $this->form_validation->set_rules('start_date', 'Start Date', 'required');
        $this->form_validation->set_rules('deadline', 'Deadline', 'required');

        if ($this->form_validation->run() === FALSE) {
            echo json_encode(['status' => false, 'message' => validation_errors()]);
            return false;
        }

        return true;
    }

    /**
     * Send negotiation invitation email
     */
    private function _send_negotiation_invitation_email($negotiation, $participant)
    {
        try {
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
            
            // Get vendor details
            $vendor = $this->vendor->get_by_id($participant->id_vendor);
            
            // Debug: Log vendor data
            log_message('debug', 'Vendor data: ' . json_encode($vendor));
            
            // Check multiple email fields (vendor.email or user.email)
            $vendor_email = null;
            if ($vendor) {
                if (!empty($vendor->email)) {
                    $vendor_email = $vendor->email;
                } elseif (!empty($vendor->user_email)) {
                    $vendor_email = $vendor->user_email;
                }
            }
            
            if (!$vendor || empty($vendor_email)) {
                log_message('error', 'Vendor email not found for participant: ' . $participant->id_vendor . 
                           ' - Vendor data: ' . json_encode($vendor));
                return false;
            }
            
            log_message('info', 'Sending email to vendor: ' . $vendor_email);
            
            // Get tender details
            $tender = $this->tender->get_by_id($negotiation->id_tender);
            
            // Prepare email data
            $email_data = [
                'vendor_name' => $vendor->company_name,
                'tender_number' => $tender->tender_number,
                'tender_title' => $tender->title,
                'tender_type' => $tender->jenis_pengadaan,
                'negotiation_number' => $negotiation->id_negotiation,
                'start_date' => $negotiation->start_date,
                'end_date' => $negotiation->deadline,
                'procurement_officer' => $this->session->userdata('name') ?: 'Procurement Officer',
                'procurement_email' => $this->config->item('reply_to_email') ?: 'procurement@btm.com',
                'procurement_phone' => $this->config->item('company_phone') ?: '(022) 2789-0000',
                'negotiation_url' => base_url('vendor_negotiation/detail/' . $negotiation->id_negotiation)
            ];
            
            // Load email template
            $email_body = $this->load->view('emails/negotiation_invitation', $email_data, TRUE);
            
            // Configure email
            $this->email->from($this->config->item('from_email') ?: 'hello@baharihari.com', 
                             $this->config->item('from_name') ?: 'E-Procurement BTM');
            $this->email->to($vendor_email);
            $this->email->reply_to($this->config->item('reply_to_email') ?: 'hello@baharihari.com', 
                                 $this->config->item('reply_to_name') ?: 'Procurement BTM');
            $this->email->subject('Undangan Negosiasi - ' . $tender->tender_number);
            $this->email->message($email_body);
            
            // Debug: Log email configuration being used
            log_message('debug', 'Email config: ' . json_encode($email_config));
            log_message('debug', 'Sending email from: ' . ($this->config->item('from_email') ?: 'hello@baharihari.com'));
            log_message('debug', 'Sending email to: ' . $vendor_email);
            
            // Send email
            if ($this->email->send()) {
                log_message('info', 'Negotiation invitation email sent successfully to: ' . $vendor_email);
                return true;
            } else {
                log_message('error', 'Failed to send negotiation invitation email to: ' . $vendor_email);
                log_message('error', 'Email error: ' . $this->email->print_debugger());
                return false;
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error sending negotiation invitation email: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Test email configuration (Admin only)
     */
    public function test_email()
    {
        // Only allow admin to test email
        if ($this->session->userdata('role_id') != 1) {
            show_404();
            return;
        }
        
        header('Content-Type: application/json');
        
        try {
            // Load email configuration manually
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
            
            // Send test email
            $test_email = $this->input->post('email') ?: 'test@example.com';
            
            $this->email->from($this->config->item('from_email') ?: 'hello@baharihari.com', 
                             $this->config->item('from_name') ?: 'E-Procurement BTM');
            $this->email->to($test_email);
            $this->email->subject('Test Email - E-Procurement BTM');
            $this->email->message('<h2>Test Email</h2><p>Email configuration is working correctly!</p><p>Sent at: ' . date('Y-m-d H:i:s') . '</p>');
            
            if ($this->email->send()) {
                echo json_encode([
                    'status' => 'success',
                    'message' => 'Test email sent successfully to: ' . $test_email,
                    'config' => $email_config
                ]);
            } else {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Failed to send test email',
                    'debug' => $this->email->print_debugger(),
                    'config' => $email_config
                ]);
            }
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Email test failed: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Debug vendor email (Admin only)
     */
    public function debug_vendor_email($id_vendor = null)
    {
        // Only allow admin to debug
        if ($this->session->userdata('role_id') != 1) {
            show_404();
            return;
        }
        
        header('Content-Type: application/json');
        
        if (!$id_vendor) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Vendor ID required'
            ]);
            return;
        }
        
        try {
            $vendor = $this->vendor->get_by_id($id_vendor);
            
            echo json_encode([
                'status' => 'success',
                'vendor_data' => $vendor,
                'has_email' => !empty($vendor->email),
                'has_user_email' => !empty($vendor->user_email),
                'email_value' => $vendor->email ?? 'NULL',
                'user_email_value' => $vendor->user_email ?? 'NULL'
            ]);
        } catch (Exception $e) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Error getting vendor data: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Send new round notification email
     */
    private function _send_new_round_email($round)
    {
        try {
            log_message('debug', 'Starting _send_new_round_email for round: ' . $round->id_round);
            
            // Load email library
            $this->load->library('email');
            log_message('debug', 'Email library loaded successfully');
            
            // Load email configuration manually
            $this->config->load('email', TRUE);
            $email_config = $this->config->item('email');
            log_message('debug', 'Email config loaded: ' . json_encode($email_config));
            
            if (!$email_config) {
                log_message('warning', 'Email config not found, using fallback configuration');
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
            log_message('debug', 'Email initialized with config');
            
            // Get negotiation and participants
            $negotiation = $this->negotiation->get_by_id($round->id_negotiation);
            if (!$negotiation) {
                log_message('error', 'Negotiation not found for round: ' . $round->id_negotiation);
                return;
            }
            
            $participants = $this->negotiation->get_participants($round->id_negotiation);
            log_message('info', 'Found ' . count($participants) . ' participants for new round notification');
            
            $tender = $this->tender->get_by_id($negotiation->id_tender);
            if (!$tender) {
                log_message('error', 'Tender not found for negotiation: ' . $negotiation->id_tender);
                return;
            }
            
            $success_count = 0;
            $fail_count = 0;
            
            foreach ($participants as $participant) {
                // Skip non-active participants
                if ($participant->participation_status !== 'accepted') {
                    log_message('info', 'Skipping participant ' . $participant->id_vendor . ' - status: ' . $participant->participation_status);
                    continue;
                }
                
                // Get vendor details
                $vendor = $this->vendor->get_by_id($participant->id_vendor);
                
                // Debug: Log vendor data
                log_message('debug', 'Vendor data for new round notification: ' . json_encode($vendor));
                
                // Check multiple email fields (vendor.email or user.email)
                $vendor_email = null;
                if ($vendor) {
                    if (!empty($vendor->email)) {
                        $vendor_email = $vendor->email;
                    } elseif (!empty($vendor->user_email)) {
                        $vendor_email = $vendor->user_email;
                    }
                }
                
                if (!$vendor || empty($vendor_email)) {
                    log_message('error', 'Vendor email not found for new round notification: ' . $participant->id_vendor . 
                               ' - Vendor data: ' . json_encode($vendor));
                    $fail_count++;
                    continue;
                }
                
                log_message('info', 'Sending new round notification to vendor: ' . $vendor_email);
                
                // Prepare email data
                $email_data = [
                    'vendor_name' => $vendor->company_name,
                    'tender_number' => $tender->tender_number,
                    'tender_name' => $tender->tender_name ?? $tender->title ?? 'Tender',
                    'tender_title' => $tender->title,
                    'round_number' => $round->round_number,
                    'round_title' => $round->title,
                    'round_type' => ucwords(str_replace('_', ' ', $round->round_type)),
                    'round_start_date' => $round->start_date,
                    'round_end_date' => $round->deadline,
                    'round_description' => $round->description,
                    'current_position' => $participant->current_rank ?? 'N/A',
                    'last_price' => $participant->last_price ?? 0,
                    'requirements' => isset($round->requirements) ? json_decode($round->requirements, true) : [],
                    'parameters' => isset($round->parameters) ? json_decode($round->parameters, true) : [],
                    'round_url' => base_url('vendor_negotiation/round_detail/' . $round->id_round),
                    'negotiation_url' => base_url('vendor_negotiation/detail/' . $round->id_negotiation),
                    'company_name' => $this->config->item('company_name') ?: 'Bakti Timah Medika',
                    'current_year' => date('Y')
                ];
                
                log_message('debug', 'Email data prepared: ' . json_encode($email_data));
                
                // Load email template
                $email_body = $this->load->view('emails/negotiation_new_round', $email_data, TRUE);
                log_message('debug', 'Email template loaded successfully');
                
                // Configure email
                $this->email->clear();
                
                $from_email = $this->config->item('from_email') ?: 'hello@baharihari.com';
                $from_name = $this->config->item('from_name') ?: 'E-Procurement BTM';
                $reply_to_email = $this->config->item('reply_to_email') ?: 'hello@baharihari.com';
                $reply_to_name = $this->config->item('reply_to_name') ?: 'Procurement BTM';
                $email_subject = 'Round ' . $round->round_number . ' Dimulai - ' . $tender->tender_number;
                
                log_message('debug', 'Configuring email - From: ' . $from_email . ', To: ' . $vendor_email . ', Subject: ' . $email_subject);
                
                $this->email->from($from_email, $from_name);
                $this->email->to($vendor_email);
                $this->email->reply_to($reply_to_email, $reply_to_name);
                $this->email->subject($email_subject);
                $this->email->message($email_body);
                
                // Send email
                log_message('debug', 'Attempting to send new round email...');
                if ($this->email->send()) {
                    log_message('info', 'New round email sent successfully to: ' . $vendor_email);
                    $success_count++;
                } else {
                    log_message('error', 'Failed to send new round email to: ' . $vendor_email);
                    log_message('error', 'Email error: ' . $this->email->print_debugger());
                    $fail_count++;
                }
            }
            
            log_message('info', 'New round email notification completed. Success: ' . $success_count . ', Failed: ' . $fail_count);
            
        } catch (Exception $e) {
            log_message('error', 'Error sending new round emails: ' . $e->getMessage());
            log_message('error', 'Exception trace: ' . $e->getTraceAsString());
        }
    }
    
    /**
     * Send negotiation completed email
     */
    private function _send_negotiation_completed_email($negotiation, $participant, $is_winner = false)
    {
        try {
            // Load email configuration manually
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
            
            // Get vendor details
            $vendor = $this->vendor->get_by_id($participant->id_vendor);
            if (!$vendor || empty($vendor->email)) {
                return false;
            }
            
            // Get tender details
            $tender = $this->tender->get_by_id($negotiation->id_tender);
            
            // Get final results
            $final_results = $this->negotiation->get_final_results($negotiation->id_negotiation);
            
            // Prepare email data
            $email_data = [
                'vendor_name' => $vendor->company_name,
                'tender_number' => $tender->tender_number,
                'tender_title' => $tender->title,
                'negotiation_number' => $negotiation->id_negotiation,
                'total_rounds' => $negotiation->current_round,
                'completion_date' => $negotiation->end_date ?? date('Y-m-d H:i:s'),
                'is_winner' => $is_winner,
                'final_price' => $participant->final_price ?? 0,
                'final_results' => $final_results,
                'your_final_rank' => $participant->final_rank ?? 'N/A',
                'your_initial_price' => $participant->initial_price ?? 0,
                'your_final_price' => $participant->final_price ?? 0,
                'your_price_reduction' => ($participant->initial_price ?? 0) - ($participant->final_price ?? 0),
                'your_reduction_percentage' => $participant->reduction_percentage ?? 0,
                'your_total_responses' => $participant->total_responses ?? 0,
                'procurement_officer' => $this->session->userdata('name') ?: 'Procurement Officer',
                'procurement_email' => $this->config->item('reply_to_email') ?: 'procurement@btm.com',
                'procurement_phone' => $this->config->item('company_phone') ?: '(022) 2789-0000',
                'negotiation_detail_url' => base_url('vendor_negotiation/detail/' . $negotiation->id_negotiation),
                'evaluation_notes' => $negotiation->evaluation_notes ?? ''
            ];
            
            // Load email template
            $email_body = $this->load->view('emails/negotiation_completed', $email_data, TRUE);
            
            // Configure email
            $this->email->clear();
            $this->email->from($this->config->item('from_email'), $this->config->item('from_name'));
            $this->email->to($vendor->email);
            $this->email->reply_to($this->config->item('reply_to_email'), $this->config->item('reply_to_name'));
            $this->email->subject(($is_winner ? 'Selamat! Anda Pemenang' : 'Hasil Negosiasi') . ' - ' . $tender->tender_number);
            $this->email->message($email_body);
            
            // Send email
            if ($this->email->send()) {
                log_message('info', 'Negotiation completed email sent to: ' . $vendor->email);
                return true;
            } else {
                log_message('error', 'Failed to send negotiation completed email to: ' . $vendor->email);
                return false;
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error sending negotiation completed email: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Send message notification email to vendor
     */
    private function _send_message_notification_email($id_negotiation, $vendor_id, $subject, $message_content)
    {
        try {
            log_message('debug', 'Starting _send_message_notification_email for vendor_id: ' . $vendor_id);
            
            // Load email library
            $this->load->library('email');
            log_message('debug', 'Email library loaded successfully');
            
            // Load email configuration manually
            $this->config->load('email', TRUE);
            $email_config = $this->config->item('email');
            log_message('debug', 'Email config loaded: ' . json_encode($email_config));
            
            if (!$email_config) {
                log_message('warning', 'Email config not found, using fallback configuration');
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
            log_message('debug', 'Email initialized with config');
            
            // Get vendor details
            $this->load->model('M_vendor', 'vendor');
            $vendor = $this->vendor->get_by_id($vendor_id);
            
            // Debug: Log vendor data
            log_message('debug', 'Vendor data for message notification: ' . json_encode($vendor));
            
            // Check multiple email fields (vendor.email or user.email)
            $vendor_email = null;
            if ($vendor) {
                if (!empty($vendor->email)) {
                    $vendor_email = $vendor->email;
                } elseif (!empty($vendor->user_email)) {
                    $vendor_email = $vendor->user_email;
                }
            }
            
            if (!$vendor || empty($vendor_email)) {
                log_message('error', 'Vendor email not found for message notification: ' . $vendor_id . 
                           ' - Vendor data: ' . json_encode($vendor));
                return false;
            }
            
            log_message('info', 'Sending message notification email to vendor: ' . $vendor_email);
            
            // Get negotiation details
            log_message('debug', 'Loading negotiation details for ID: ' . $id_negotiation);
            $negotiation = $this->negotiation->get_by_id($id_negotiation);
            if (!$negotiation) {
                log_message('error', 'Negotiation not found for ID: ' . $id_negotiation);
                return false;
            }
            
            log_message('debug', 'Loading tender details for ID: ' . $negotiation->id_tender);
            $tender = $this->tender->get_by_id($negotiation->id_tender);
            if (!$tender) {
                log_message('error', 'Tender not found for ID: ' . $negotiation->id_tender);
                return false;
            }
            
            log_message('debug', 'Negotiation and tender loaded successfully');
            
            // Prepare email body
            $email_data = [
                'vendor_name' => $vendor->company_name,
                'tender_number' => $tender->tender_number,
                'tender_name' => $tender->tender_name ?? $tender->title ?? 'Tender',
                'subject' => $subject,
                'message' => $message_content,
                'negotiation_url' => base_url('vendor_negotiation/detail/' . $id_negotiation),
                'company_name' => $this->config->item('company_name') ?: 'Bakti Timah Medika',
                'current_year' => date('Y')
            ];
            
            // Load email template
            log_message('debug', 'Loading email template with data: ' . json_encode($email_data));
            $email_body = $this->load->view('emails/message_notification', $email_data, TRUE);
            log_message('debug', 'Email template loaded successfully');
            
            // Configure email
            $from_email = $this->config->item('from_email') ?: 'hello@baharihari.com';
            $from_name = $this->config->item('from_name') ?: 'E-Procurement BTM';
            $reply_to_email = $this->config->item('reply_to_email') ?: 'hello@baharihari.com';
            $reply_to_name = $this->config->item('reply_to_name') ?: 'Procurement BTM';
            $email_subject = 'Pesan Baru - ' . $tender->tender_number . ': ' . $subject;
            
            log_message('debug', 'Configuring email - From: ' . $from_email . ', To: ' . $vendor_email . ', Subject: ' . $email_subject);
            
            $this->email->from($from_email, $from_name);
            $this->email->to($vendor_email);
            $this->email->reply_to($reply_to_email, $reply_to_name);
            $this->email->subject($email_subject);
            $this->email->message($email_body);
            
            log_message('debug', 'Email configured successfully');
            
            // Debug: Log email configuration being used
            log_message('debug', 'Email config for message notification: ' . json_encode($email_config));
            log_message('debug', 'Sending message notification email from: ' . ($this->config->item('from_email') ?: 'hello@baharihari.com'));
            log_message('debug', 'Sending message notification email to: ' . $vendor_email);
            
            // Send email
            log_message('debug', 'Attempting to send email...');
            if ($this->email->send()) {
                log_message('info', 'Message notification email sent successfully to: ' . $vendor_email);
                return true;
            } else {
                log_message('error', 'Failed to send message notification email to: ' . $vendor_email);
                log_message('error', 'Email error: ' . $this->email->print_debugger());
                return false;
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error sending message notification email: ' . $e->getMessage());
            log_message('error', 'Exception trace: ' . $e->getTraceAsString());
            return false;
        }
    }
    
    /**
     * Send message notification to all participants
     */
    private function _send_message_to_all_participants($id_negotiation, $subject, $message_content)
    {
        try {
            log_message('info', 'Sending message to all participants in negotiation: ' . $id_negotiation);
            
            // Get all participants for this negotiation
            $participants = $this->negotiation->get_participants($id_negotiation);
            
            if (empty($participants)) {
                log_message('warning', 'No participants found for negotiation: ' . $id_negotiation);
                return false;
            }
            
            log_message('info', 'Found ' . count($participants) . ' participants to notify');
            
            $success_count = 0;
            $total_count = count($participants);
            
            foreach ($participants as $participant) {
                log_message('debug', 'Sending email to participant: ' . $participant->id_vendor . ' - ' . $participant->company_name);
                
                $result = $this->_send_message_notification_email(
                    $id_negotiation,
                    $participant->id_vendor,
                    $subject,
                    $message_content
                );
                
                if ($result) {
                    $success_count++;
                    log_message('info', 'Email sent successfully to: ' . $participant->company_name);
                } else {
                    log_message('error', 'Failed to send email to: ' . $participant->company_name);
                }
            }
            
            log_message('info', 'Email sending completed: ' . $success_count . '/' . $total_count . ' emails sent successfully');
            
            return $success_count > 0;
            
        } catch (Exception $e) {
            log_message('error', 'Error sending message to all participants: ' . $e->getMessage());
            log_message('error', 'Exception trace: ' . $e->getTraceAsString());
            return false;
        }
    }

    /**
     * Test email functionality
     */
    public function test_message_email()
    {
        try {
            log_message('info', 'Test message email endpoint called');
            
            // Test data
            $test_data = [
                'id_negotiation' => 'NEG0001',
                'vendor_id' => 12,
                'subject' => 'Test Email Subject',
                'message' => 'This is a test email message.'
            ];
            
            // Send test email
            $result = $this->_send_message_notification_email(
                $test_data['id_negotiation'],
                $test_data['vendor_id'],
                $test_data['subject'],
                $test_data['message']
            );
            
            // Return result
            echo json_encode([
                'status' => $result,
                'message' => $result ? 'Test email sent successfully' : 'Test email failed',
                'data' => $test_data
            ]);
            
        } catch (Exception $e) {
            log_message('error', 'Error in test_message_email: ' . $e->getMessage());
            echo json_encode([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Send response review notification email to vendor
     */
    private function _send_response_review_email($id_response, $review_status, $review_notes = null)
    {
        try {
            log_message('debug', 'Starting _send_response_review_email for response_id: ' . $id_response);
            
            // Load email library
            $this->load->library('email');
            log_message('debug', 'Email library loaded successfully');
            
            // Load email configuration manually
            $this->config->load('email', TRUE);
            $email_config = $this->config->item('email');
            log_message('debug', 'Email config loaded: ' . json_encode($email_config));
            
            if (!$email_config) {
                log_message('warning', 'Email config not found, using fallback configuration');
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
            log_message('debug', 'Email initialized with config');
            
            // Get response details
            $response = $this->response->get_by_id($id_response);
            if (!$response) {
                log_message('error', 'Response not found for ID: ' . $id_response);
                return false;
            }
            
            // Get vendor details
            $this->load->model('M_vendor', 'vendor');
            $vendor = $this->vendor->get_by_id($response->id_vendor);
            
            // Debug: Log vendor data
            log_message('debug', 'Vendor data for response review notification: ' . json_encode($vendor));
            
            // Check multiple email fields (vendor.email or user.email)
            $vendor_email = null;
            if ($vendor) {
                if (!empty($vendor->email)) {
                    $vendor_email = $vendor->email;
                } elseif (!empty($vendor->user_email)) {
                    $vendor_email = $vendor->user_email;
                }
            }
            
            if (!$vendor || empty($vendor_email)) {
                log_message('error', 'Vendor email not found for response review notification: ' . $response->id_vendor . 
                           ' - Vendor data: ' . json_encode($vendor));
                return false;
            }
            
            log_message('info', 'Sending response review notification email to vendor: ' . $vendor_email);
            
            // Get negotiation details
            log_message('debug', 'Loading negotiation details for ID: ' . $response->id_negotiation);
            $negotiation = $this->negotiation->get_by_id($response->id_negotiation);
            if (!$negotiation) {
                log_message('error', 'Negotiation not found for ID: ' . $response->id_negotiation);
                return false;
            }
            
            // Get round details
            log_message('debug', 'Loading round details for ID: ' . $response->id_round);
            $round = $this->round->get_by_id($response->id_round);
            if (!$round) {
                log_message('error', 'Round not found for ID: ' . $response->id_round);
                return false;
            }
            
            log_message('debug', 'Loading tender details for ID: ' . $negotiation->id_tender);
            $tender = $this->tender->get_by_id($negotiation->id_tender);
            if (!$tender) {
                log_message('error', 'Tender not found for ID: ' . $negotiation->id_tender);
                return false;
            }
            
            log_message('debug', 'All details loaded successfully');
            
            // Prepare email body
            $email_data = [
                'vendor_name' => $vendor->company_name,
                'tender_number' => $tender->tender_number,
                'tender_name' => $tender->tender_name ?? $tender->title ?? 'Tender',
                'round_number' => $round->round_number,
                'round_title' => $round->title,
                'review_status' => $review_status,
                'review_notes' => $review_notes,
                'negotiation_url' => base_url('vendor_negotiation/detail/' . $response->id_negotiation),
                'company_name' => $this->config->item('company_name') ?: 'Bakti Timah Medika',
                'current_year' => date('Y')
            ];
            
            // Load email template
            log_message('debug', 'Loading email template with data: ' . json_encode($email_data));
            $email_body = $this->load->view('emails/response_review_notification', $email_data, TRUE);
            log_message('debug', 'Email template loaded successfully');
            
            // Configure email
            $from_email = $this->config->item('from_email') ?: 'hello@baharihari.com';
            $from_name = $this->config->item('from_name') ?: 'E-Procurement BTM';
            $reply_to_email = $this->config->item('reply_to_email') ?: 'hello@baharihari.com';
            $reply_to_name = $this->config->item('reply_to_name') ?: 'Procurement BTM';
            
            $status_text = $review_status === 'accepted' ? 'Diterima' : 'Perlu Revisi';
            $email_subject = 'Hasil Review Response ' . $status_text . ' - ' . $tender->tender_number;
            
            log_message('debug', 'Configuring email - From: ' . $from_email . ', To: ' . $vendor_email . ', Subject: ' . $email_subject);
            
            $this->email->from($from_email, $from_name);
            $this->email->to($vendor_email);
            $this->email->reply_to($reply_to_email, $reply_to_name);
            $this->email->subject($email_subject);
            $this->email->message($email_body);
            
            log_message('debug', 'Email configured successfully');
            
            // Debug: Log email configuration being used
            log_message('debug', 'Email config for response review notification: ' . json_encode($email_config));
            log_message('debug', 'Sending response review notification email from: ' . $from_email);
            log_message('debug', 'Sending response review notification email to: ' . $vendor_email);
            
            // Send email
            log_message('debug', 'Attempting to send email...');
            if ($this->email->send()) {
                log_message('info', 'Response review notification email sent successfully to: ' . $vendor_email);
                return true;
            } else {
                log_message('error', 'Failed to send response review notification email to: ' . $vendor_email);
                log_message('error', 'Email error: ' . $this->email->print_debugger());
                return false;
            }
            
        } catch (Exception $e) {
            log_message('error', 'Error sending response review notification email: ' . $e->getMessage());
            log_message('error', 'Exception trace: ' . $e->getTraceAsString());
            return false;
        }
    }
}