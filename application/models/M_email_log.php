<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_email_log extends CI_Model
{
    private $table = 'negotiation_email_logs';
    private $queue_table = 'email_queue';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Log email activity for negotiation
     */
    public function log_email($data)
    {
        $log_data = [
            'id_email_log' => $this->generate_email_log_id(),
            'id_negotiation' => $data['id_negotiation'] ?? null,
            'id_round' => $data['id_round'] ?? null,
            'email_type' => $data['email_type'],
            'recipient_type' => $data['recipient_type'] ?? 'vendor',
            'recipient_id' => $data['recipient_id'],
            'recipient_email' => $data['recipient_email'],
            'subject' => $data['subject'],
            'email_status' => $data['email_status'] ?? 'pending',
            'sent_at' => $data['sent_at'] ?? null,
            'failed_reason' => $data['failed_reason'] ?? null,
            'retry_count' => $data['retry_count'] ?? 0,
            'email_data' => is_array($data['email_data'] ?? null) ? json_encode($data['email_data']) : ($data['email_data'] ?? null),
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        return $this->db->insert($this->table, $log_data);
    }

    /**
     * Update email log status
     */
    public function update_email_status($id_email_log, $status, $additional_data = [])
    {
        $update_data = [
            'email_status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        // Add specific fields based on status
        if ($status === 'sent') {
            $update_data['sent_at'] = date('Y-m-d H:i:s');
        } elseif ($status === 'failed') {
            $update_data['failed_reason'] = $additional_data['failed_reason'] ?? 'Unknown error';
            $update_data['retry_count'] = ($additional_data['retry_count'] ?? 0) + 1;
        }

        // Merge any additional data
        if (!empty($additional_data)) {
            $update_data = array_merge($update_data, $additional_data);
        }

        return $this->db->where('id_email_log', $id_email_log)
                       ->update($this->table, $update_data);
    }

    /**
     * Get email logs for negotiation
     */
    public function get_negotiation_email_logs($id_negotiation, $limit = null, $offset = null)
    {
        $this->db->select('*')
                 ->from($this->table)
                 ->where('id_negotiation', $id_negotiation)
                 ->order_by('created_at', 'DESC');

        if ($limit) {
            $this->db->limit($limit, $offset);
        }

        return $this->db->get()->result();
    }

    /**
     * Get email logs by type
     */
    public function get_logs_by_type($email_type, $limit = 50, $offset = 0)
    {
        return $this->db->select('*')
                       ->from($this->table)
                       ->where('email_type', $email_type)
                       ->order_by('created_at', 'DESC')
                       ->limit($limit, $offset)
                       ->get()
                       ->result();
    }

    /**
     * Get failed email logs for retry
     */
    public function get_failed_emails($max_retries = 3)
    {
        return $this->db->select('*')
                       ->from($this->table)
                       ->where('email_status', 'failed')
                       ->where('retry_count <', $max_retries)
                       ->order_by('created_at', 'ASC')
                       ->get()
                       ->result();
    }

    /**
     * Get email statistics
     */
    public function get_email_statistics($date_from = null, $date_to = null)
    {
        if ($date_from && $date_to) {
            $this->db->where('created_at >=', $date_from)
                     ->where('created_at <=', $date_to);
        }

        return $this->db->select('
                            email_type,
                            COUNT(*) as total_emails,
                            SUM(CASE WHEN email_status = "sent" THEN 1 ELSE 0 END) as sent_count,
                            SUM(CASE WHEN email_status = "failed" THEN 1 ELSE 0 END) as failed_count,
                            SUM(CASE WHEN email_status = "pending" THEN 1 ELSE 0 END) as pending_count,
                            ROUND((SUM(CASE WHEN email_status = "sent" THEN 1 ELSE 0 END) / COUNT(*)) * 100, 2) as success_rate
                        ')
                       ->from($this->table)
                       ->group_by('email_type')
                       ->get()
                       ->result();
    }

    /**
     * Add email to queue
     */
    public function add_to_queue($data)
    {
        $queue_data = [
            'id_queue' => $this->generate_queue_id(),
            'email_type' => $data['email_type'],
            'priority' => $data['priority'] ?? 'normal',
            'recipient_email' => $data['recipient_email'],
            'subject' => $data['subject'],
            'email_body' => $data['email_body'],
            'email_data' => is_array($data['email_data'] ?? null) ? json_encode($data['email_data']) : ($data['email_data'] ?? null),
            'status' => 'pending',
            'scheduled_at' => $data['scheduled_at'] ?? date('Y-m-d H:i:s'),
            'max_retries' => $data['max_retries'] ?? 3,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];

        return $this->db->insert($this->queue_table, $queue_data);
    }

    /**
     * Get pending emails from queue
     */
    public function get_pending_queue($limit = 10)
    {
        return $this->db->select('*')
                       ->from($this->queue_table)
                       ->where('status', 'pending')
                       ->where('scheduled_at <=', date('Y-m-d H:i:s'))
                       ->order_by('priority DESC, created_at ASC')
                       ->limit($limit)
                       ->get()
                       ->result();
    }

    /**
     * Update queue status
     */
    public function update_queue_status($id_queue, $status, $additional_data = [])
    {
        $update_data = [
            'status' => $status,
            'updated_at' => date('Y-m-d H:i:s')
        ];

        if ($status === 'sent') {
            $update_data['sent_at'] = date('Y-m-d H:i:s');
        } elseif ($status === 'failed') {
            $update_data['failed_reason'] = $additional_data['failed_reason'] ?? 'Unknown error';
            $update_data['retry_count'] = ($additional_data['retry_count'] ?? 0) + 1;
        }

        return $this->db->where('id_queue', $id_queue)
                       ->update($this->queue_table, $update_data);
    }

    /**
     * Clean up old email logs
     */
    public function cleanup_old_logs($days = 90)
    {
        $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days} days"));
        
        // Delete old email logs
        $this->db->where('created_at <', $cutoff_date)
                 ->delete($this->table);
        
        $deleted_logs = $this->db->affected_rows();

        // Delete old queue entries that are completed
        $this->db->where('created_at <', $cutoff_date)
                 ->where_in('status', ['sent', 'failed', 'cancelled'])
                 ->delete($this->queue_table);
        
        $deleted_queue = $this->db->affected_rows();

        return [
            'deleted_logs' => $deleted_logs,
            'deleted_queue' => $deleted_queue
        ];
    }

    /**
     * Generate unique email log ID
     */
    private function generate_email_log_id()
    {
        do {
            $id = 'EML_' . strtoupper(uniqid());
            $exists = $this->db->where('id_email_log', $id)->count_all_results($this->table);
        } while ($exists > 0);

        return $id;
    }

    /**
     * Generate unique queue ID
     */
    private function generate_queue_id()
    {
        do {
            $id = 'QUE_' . strtoupper(uniqid());
            $exists = $this->db->where('id_queue', $id)->count_all_results($this->queue_table);
        } while ($exists > 0);

        return $id;
    }

    /**
     * Get email log by ID
     */
    public function get_by_id($id_email_log)
    {
        return $this->db->where('id_email_log', $id_email_log)
                       ->get($this->table)
                       ->row();
    }

    /**
     * Get queue item by ID
     */
    public function get_queue_by_id($id_queue)
    {
        return $this->db->where('id_queue', $id_queue)
                       ->get($this->queue_table)
                       ->row();
    }

    /**
     * Check if email was already sent to avoid duplicates
     */
    public function check_duplicate_email($id_negotiation, $email_type, $recipient_email, $hours = 1)
    {
        $time_limit = date('Y-m-d H:i:s', strtotime("-{$hours} hours"));
        
        return $this->db->where('id_negotiation', $id_negotiation)
                       ->where('email_type', $email_type)
                       ->where('recipient_email', $recipient_email)
                       ->where('email_status', 'sent')
                       ->where('sent_at >', $time_limit)
                       ->count_all_results($this->table) > 0;
    }

    /**
     * Get email delivery report
     */
    public function get_delivery_report($id_negotiation = null)
    {
        if ($id_negotiation) {
            $this->db->where('id_negotiation', $id_negotiation);
        }

        return $this->db->select('
                            DATE(created_at) as date,
                            email_type,
                            COUNT(*) as total,
                            SUM(CASE WHEN email_status = "sent" THEN 1 ELSE 0 END) as delivered,
                            SUM(CASE WHEN email_status = "failed" THEN 1 ELSE 0 END) as failed,
                            SUM(CASE WHEN email_status = "pending" THEN 1 ELSE 0 END) as pending
                        ')
                       ->from($this->table)
                       ->group_by('DATE(created_at), email_type')
                       ->order_by('date DESC, email_type')
                       ->get()
                       ->result();
    }
}