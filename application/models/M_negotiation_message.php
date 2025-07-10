<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_negotiation_message extends CI_Model
{
    public $table = 'negotiation_messages';
    public $id = 'id_message';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Generate unique message ID
     */
    private function generate_message_id()
    {
        $query = "SELECT MAX(CAST(SUBSTRING(id_message, 4) AS UNSIGNED)) as max_id FROM {$this->table}";
        $result = $this->db->query($query)->row();
        $next_id = ($result->max_id ?? 0) + 1;
        return 'MSG' . str_pad($next_id, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Send message
     */
    public function send_message($data)
    {
        log_message('debug', 'M_negotiation_message::send_message called with data: ' . json_encode($data));
        
        $message_id = $this->generate_message_id();
        log_message('debug', 'Generated message ID: ' . $message_id);
        
        $message_data = [
            'id_message' => $message_id,
            'id_negotiation' => $data['id_negotiation'],
            'id_round' => $data['id_round'] ?? null,
            'sender_type' => $data['sender_type'],
            'sender_id' => $data['sender_id'],
            'recipient_type' => $data['recipient_type'],
            'recipient_id' => $data['recipient_id'] ?? null,
            'message_type' => $data['message_type'] ?? 'general',
            'document_number' => $data['document_number'] ?? null,
            'document_status' => $data['document_status'] ?? 'draft',
            'subject' => $data['subject'],
            'message' => $data['message'],
            'attachments' => json_encode($data['attachments'] ?? []),
            'is_urgent' => isset($data['is_urgent']) ? ($data['is_urgent'] ? 1 : 0) : 0
        ];
        
        log_message('debug', 'Attempting to insert message data: ' . json_encode($message_data));

        if ($this->db->insert($this->table, $message_data)) {
            log_message('info', 'Message inserted successfully with ID: ' . $message_id);
            return $message_id;
        }
        
        $db_error = $this->db->error();
        log_message('error', 'Failed to insert message. DB Error: ' . json_encode($db_error));
        log_message('error', 'Last Query: ' . $this->db->last_query());
        return false;
    }

    /**
     * Get documents for negotiation
     */
    public function get_documents($id_negotiation)
    {
        $this->db->select('m.*, u.nama as sender_name, v.company_name as recipient_name');
        $this->db->from($this->table . ' m');
        $this->db->join('user u', 'u.user_id = m.sender_id AND m.sender_id > 0', 'left');
        $this->db->join('vendor v', 'v.id_vendor = m.recipient_id AND m.recipient_id > 0', 'left');
        $this->db->where('m.id_negotiation', $id_negotiation);
        $this->db->where_in('m.message_type', ['PO', 'BAST', 'NPP']);
        $this->db->order_by('m.created_at', 'DESC');
        
        return $this->db->get()->result();
    }

    /**
     * Get simple message by ID
     */
    public function get_simple_by_id($message_id)
    {
        $this->db->where('id_message', $message_id);
        return $this->db->get($this->table)->row();
    }

    /**
     * Update document status
     */
    public function update_document_status($message_id, $status)
    {
        $this->db->where('id_message', $message_id);
        return $this->db->update($this->table, [
            'document_status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ]);
    }

    /**
     * Get messages for negotiation
     */
    public function get_negotiation_messages($id_negotiation, $user_type = null, $user_id = null)
    {
        $this->db->select('nm.*, u.nama as procurement_name, v.company_name as vendor_name');
        
        $this->db->from($this->table . ' nm');
        $this->db->join('user u', 'u.user_id = nm.sender_id AND nm.sender_type = "procurement" AND nm.sender_id != 0', 'left');
        $this->db->join('vendor v', 'v.id_vendor = nm.sender_id AND nm.sender_type = "vendor" AND nm.sender_id != 0', 'left');
        $this->db->where('nm.id_negotiation', $id_negotiation);

        // Filter based on user access
        if ($user_type && $user_id) {
            $this->db->group_start();
            // Messages sent by this user (exclude participation_response messages for vendors)
            if ($user_type === 'vendor') {
                $this->db->or_where('(nm.sender_type = "' . $user_type . '" AND nm.sender_id = ' . $user_id . ' AND nm.message_type != "participation_response")');
            } else {
                $this->db->or_where('(nm.sender_type = "' . $user_type . '" AND nm.sender_id = ' . $user_id . ')');
            }
            // Messages sent to this user
            $this->db->or_where('(nm.recipient_type = "' . $user_type . '" AND nm.recipient_id = ' . $user_id . ')');
            // Broadcast messages - but only if user is a participant in this negotiation
            if ($user_type === 'vendor') {
                $this->db->or_where('(nm.recipient_type = "all_participants" AND EXISTS (
                    SELECT 1 FROM negotiation_participants np 
                    WHERE np.id_negotiation = nm.id_negotiation 
                    AND np.id_vendor = ' . $user_id . ' 
                    AND np.participation_status = "accepted"
                ))');
            } else {
                $this->db->or_where('nm.recipient_type', 'all_participants');
            }
            $this->db->group_end();
        }

        $this->db->order_by('nm.created_at', 'ASC');
        
        $results = $this->db->get()->result();
        
        // Process sender_name in PHP
        foreach ($results as $result) {
            $result->sender_name = $this->get_sender_name($result);
        }
        
        return $results;
    }

    /**
     * Get round messages
     */
    public function get_round_messages($id_round, $user_type = null, $user_id = null)
    {
        $this->db->select('nm.*, 
                          COALESCE(u.nama, v.company_name, "System") as sender_name,
                          u.nama as procurement_name, 
                          v.company_name as vendor_name');
        
        $this->db->from($this->table . ' nm');
        $this->db->join('user u', 'u.user_id = nm.sender_id AND nm.sender_type = "procurement" AND nm.sender_id != 0', 'left');
        $this->db->join('vendor v', 'v.id_vendor = nm.sender_id AND nm.sender_type = "vendor" AND nm.sender_id != 0', 'left');
        $this->db->where('nm.id_round', $id_round);

        // Filter based on user access  
        if ($user_type && $user_id) {
            $this->db->group_start();
            $this->db->or_where('(nm.sender_type = "' . $user_type . '" AND nm.sender_id = ' . $user_id . ')');
            $this->db->or_where('(nm.recipient_type = "' . $user_type . '" AND nm.recipient_id = ' . $user_id . ')');
            // Broadcast messages - but only if user is a participant in this negotiation
            if ($user_type === 'vendor') {
                $this->db->or_where('(nm.recipient_type = "all_participants" AND EXISTS (
                    SELECT 1 FROM negotiation_participants np 
                    WHERE np.id_negotiation = nm.id_negotiation 
                    AND np.id_vendor = ' . $user_id . ' 
                    AND np.participation_status = "accepted"
                ))');
            } else {
                $this->db->or_where('nm.recipient_type', 'all_participants');
            }
            $this->db->group_end();
        }

        $this->db->order_by('nm.created_at', 'ASC');
        
        $results = $this->db->get()->result();
        
        // Process sender_name in PHP
        foreach ($results as $result) {
            $result->sender_name = $this->get_sender_name($result);
        }
        
        return $results;
    }

    /**
     * Get unread messages count
     */
    public function get_unread_count($user_type, $user_id, $id_negotiation = null)
    {
        $this->db->select('COUNT(*) as unread_count');
        $this->db->from($this->table);
        $this->db->where('is_read', false);
        
        // Messages for this user
        $this->db->group_start();
        $this->db->where('(recipient_type = "' . $user_type . '" AND recipient_id = ' . $user_id . ')');
        $this->db->or_where('recipient_type', 'all_participants');
        $this->db->group_end();
        
        // Exclude messages sent by this user
        $this->db->where('NOT (sender_type = "' . $user_type . '" AND sender_id = ' . $user_id . ')');

        if ($id_negotiation) {
            $this->db->where('id_negotiation', $id_negotiation);
        }

        return $this->db->get()->row()->unread_count;
    }

    /**
     * Mark message as read
     */
    public function mark_as_read($id_message, $user_type = null, $user_id = null)
    {
        $update_data = [
            'is_read' => true,
            'read_at' => date('Y-m-d H:i:s')
        ];

        $this->db->where('id_message', $id_message);
        
        // Only mark as read if user is the recipient
        if ($user_type && $user_id) {
            $this->db->group_start();
            $this->db->where('(recipient_type = "' . $user_type . '" AND recipient_id = ' . $user_id . ')');
            $this->db->or_where('recipient_type', 'all_participants');
            $this->db->group_end();
        }

        return $this->db->update($this->table, $update_data);
    }

    /**
     * Mark all messages as read for user in negotiation
     */
    public function mark_all_read($id_negotiation, $user_type, $user_id)
    {
        $update_data = [
            'is_read' => true,
            'read_at' => date('Y-m-d H:i:s')
        ];

        $this->db->where('id_negotiation', $id_negotiation);
        $this->db->where('is_read', false);
        
        // Messages for this user
        $this->db->group_start();
        $this->db->where('(recipient_type = "' . $user_type . '" AND recipient_id = ' . $user_id . ')');
        $this->db->or_where('recipient_type', 'all_participants');
        $this->db->group_end();
        
        // Exclude messages sent by this user
        $this->db->where('NOT (sender_type = "' . $user_type . '" AND sender_id = ' . $user_id . ')');

        return $this->db->update($this->table, $update_data);
    }

    /**
     * Get message by ID
     */
    public function get_by_id($id_message)
    {
        $this->db->select('nm.*, u.nama as procurement_sender, v.company_name as vendor_sender');
        $this->db->select('ru.nama as procurement_recipient, rv.company_name as vendor_recipient');
        
        $this->db->from($this->table . ' nm');
        $this->db->join('user u', 'u.user_id = nm.sender_id AND nm.sender_type = "procurement"', 'left');
        $this->db->join('vendor v', 'v.id_vendor = nm.sender_id AND nm.sender_type = "vendor"', 'left');
        $this->db->join('user ru', 'ru.user_id = nm.recipient_id AND nm.recipient_type = "procurement"', 'left');
        $this->db->join('vendor rv', 'rv.id_vendor = nm.recipient_id AND nm.recipient_type = "vendor"', 'left');
        $this->db->where('nm.id_message', $id_message);
        
        $result = $this->db->get()->row();
        
        if ($result) {
            // Process sender and recipient names
            $result->sender_name = $this->get_sender_name($result);
            if ($result->recipient_type === 'procurement') {
                $result->recipient_name = $result->procurement_recipient ?? 'Unknown';
            } elseif ($result->recipient_type === 'vendor') {
                $result->recipient_name = $result->vendor_recipient ?? 'Unknown';
            } else {
                $result->recipient_name = 'All Participants';
            }
        }
        
        return $result;
    }

    /**
     * Send broadcast message to all participants
     */
    public function broadcast_message($id_negotiation, $sender_type, $sender_id, $subject, $message, $message_type = 'announcement', $is_urgent = false, $attachments = [])
    {
        // Send single message with recipient_type = 'all_participants'
        return $this->send_message([
            'id_negotiation' => $id_negotiation,
            'sender_type' => $sender_type,
            'sender_id' => $sender_id,
            'recipient_type' => 'all_participants',
            'recipient_id' => null,
            'message_type' => $message_type,
            'subject' => $subject,
            'message' => $message,
            'is_urgent' => $is_urgent,
            'attachments' => $attachments
        ]);
    }

    /**
     * Send clarification request
     */
    public function send_clarification($id_negotiation, $id_round, $sender_type, $sender_id, $recipient_type, $recipient_id, $subject, $message, $attachments = [])
    {
        return $this->send_message([
            'id_negotiation' => $id_negotiation,
            'id_round' => $id_round,
            'sender_type' => $sender_type,
            'sender_id' => $sender_id,
            'recipient_type' => $recipient_type,
            'recipient_id' => $recipient_id,
            'message_type' => 'clarification',
            'subject' => $subject,
            'message' => $message,
            'attachments' => $attachments
        ]);
    }

    /**
     * Get conversation thread between two parties
     */
    public function get_conversation($id_negotiation, $party1_type, $party1_id, $party2_type, $party2_id)
    {
        $this->db->select('nm.*, u.nama as procurement_name, v.company_name as vendor_name');
        
        $this->db->from($this->table . ' nm');
        $this->db->join('user u', 'u.user_id = nm.sender_id AND nm.sender_type = "procurement"', 'left');
        $this->db->join('vendor v', 'v.id_vendor = nm.sender_id AND nm.sender_type = "vendor"', 'left');
        $this->db->where('nm.id_negotiation', $id_negotiation);
        
        // Messages between the two parties
        $this->db->group_start();
        $this->db->where('(nm.sender_type = "' . $party1_type . '" AND nm.sender_id = ' . $party1_id . ' AND nm.recipient_type = "' . $party2_type . '" AND nm.recipient_id = ' . $party2_id . ')');
        $this->db->or_where('(nm.sender_type = "' . $party2_type . '" AND nm.sender_id = ' . $party2_id . ' AND nm.recipient_type = "' . $party1_type . '" AND nm.recipient_id = ' . $party1_id . ')');
        $this->db->group_end();
        
        $this->db->order_by('nm.created_at', 'ASC');
        
        $results = $this->db->get()->result();
        
        // Process sender_name in PHP
        foreach ($results as $result) {
            $result->sender_name = $this->get_sender_name($result);
        }
        
        return $results;
    }

    /**
     * Get recent messages
     */
    public function get_recent_messages($user_type, $user_id, $limit = 10)
    {
        // Validate parameters
        if (empty($user_type) || empty($user_id)) {
            return [];
        }
        
        $this->db->select('nm.*, tn.negotiation_title, u.nama as procurement_name, v.company_name as vendor_name');
        
        $this->db->from($this->table . ' nm');
        $this->db->join('tender_negotiations tn', 'tn.id_negotiation = nm.id_negotiation');
        $this->db->join('user u', 'u.user_id = nm.sender_id AND nm.sender_type = "procurement" AND nm.sender_id != 0', 'left');
        $this->db->join('vendor v', 'v.id_vendor = nm.sender_id AND nm.sender_type = "vendor" AND nm.sender_id != 0', 'left');
        
        // Messages for this user
        $this->db->group_start();
        $this->db->where('(nm.recipient_type = "' . $user_type . '" AND nm.recipient_id = ' . $user_id . ')');
        // Broadcast messages - but only if user is a participant in this negotiation
        if ($user_type === 'vendor') {
            $this->db->or_where('(nm.recipient_type = "all_participants" AND EXISTS (
                SELECT 1 FROM negotiation_participants np 
                WHERE np.id_negotiation = nm.id_negotiation 
                AND np.id_vendor = ' . $user_id . ' 
                AND np.participation_status = "accepted"
            ))');
        } else {
            $this->db->or_where('nm.recipient_type', 'all_participants');
        }
        $this->db->group_end();
        
        // Exclude messages sent by this user
        $this->db->where('NOT (nm.sender_type = "' . $user_type . '" AND nm.sender_id = ' . $user_id . ')');
        
        $this->db->order_by('nm.created_at', 'DESC');
        $this->db->limit($limit);
        
        $results = $this->db->get()->result();
        
        // Process sender_name in PHP
        foreach ($results as $result) {
            $result->sender_name = $this->get_sender_name($result);
        }
        
        return $results;
    }

    /**
     * Helper method to get sender name
     */
    private function get_sender_name($message)
    {
        // Handle system messages (sender_id = 0)
        if ($message->sender_id == 0) {
            return 'System';
        }
        
        if ($message->sender_type === 'procurement') {
            return $message->procurement_name ?? 'Unknown';
        } elseif ($message->sender_type === 'vendor') {
            return $message->vendor_name ?? 'Unknown';
        }
        return 'Unknown';
    }

    /**
     * Insert method
     */
    public function insert($data)
    {
        return $this->db->insert($this->table, $data);
    }

    /**
     * Update method
     */
    public function update($id, $data)
    {
        $this->db->where($this->id, $id);
        return $this->db->update($this->table, $data);
    }

    /**
     * Delete method
     */
    public function delete($id)
    {
        $this->db->where($this->id, $id);
        return $this->db->delete($this->table);
    }
}