<?php
defined('BASEPATH') or exit('No direct script access allowed');

class M_PurchaseOrder extends CI_Model
{
    private $table = 'purchase_orders';
    private $table_items = 'purchase_order_items';
    private $table_approvals = 'purchase_order_approvals';
    private $table_deliveries = 'purchase_order_delivery';
    private $table_documents = 'purchase_order_documents';
    private $table_history = 'purchase_order_history';

    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Generate PO Number
     */
    public function generate_po_number()
    {
        $year = date('Y');
        $month = date('m');
        
        // Get last PO number for this month
        $this->db->select('po_number');
        $this->db->from($this->table);
        $this->db->like('po_number', 'PO/' . $year . '/' . $month . '/', 'after');
        $this->db->order_by('id_po', 'DESC');
        $this->db->limit(1);
        $query = $this->db->get();
        
        if ($query->num_rows() > 0) {
            $last_po = $query->row()->po_number;
            $last_number = (int) substr($last_po, -4);
            $new_number = $last_number + 1;
        } else {
            $new_number = 1;
        }
        
        return 'PO/' . $year . '/' . $month . '/' . str_pad($new_number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Create PO from winning quotation
     */
    public function create_from_quotation($id_quotation, $created_by)
    {
        // Get quotation data with vendor and tender info
        $this->db->select('vq.*, v.*, t.title as tender_title, COALESCE(pr.delivery_date, t.submission_deadline) as tender_delivery_date');
        $this->db->from('vendor_quotation vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor');
        $this->db->join('tender t', 't.id_tender = vq.id_tender');
        $this->db->join('pengajuan_pembelian_non_investasi pr', 'pr.id_pengajuan_pembelian_non_investasi = t.id_pengajuan_pembelian_non_investasi', 'left');
        $this->db->where('vq.id_quotation', $id_quotation);
        $quotation = $this->db->get()->row();
        
        if (!$quotation) {
            return false;
        }

        $this->db->trans_start();

        // Calculate tax amount (10% of total price if not specified)
        $tax_rate = 0.10; // 10% tax
        $tax_amount = isset($quotation->tax_amount) && $quotation->tax_amount > 0 
            ? $quotation->tax_amount 
            : ($quotation->total_price * $tax_rate);
        
        // Calculate grand total (total price + tax)
        $grand_total = isset($quotation->grand_total) && $quotation->grand_total > 0
            ? $quotation->grand_total
            : ($quotation->total_price + $tax_amount);
        
        // Set delivery terms fallback
        $delivery_terms = isset($quotation->delivery_terms) && !empty($quotation->delivery_terms)
            ? $quotation->delivery_terms
            : $quotation->delivery_days . ' days from PO date';
        
        // Generate quotation number reference
        $quotation_ref = isset($quotation->quotation_number) && !empty($quotation->quotation_number)
            ? $quotation->quotation_number
            : 'Q-' . $id_quotation;

        // Create PO
        $po_data = [
            'po_number' => $this->generate_po_number(),
            'id_tender' => $quotation->id_tender,
            'id_quotation' => $id_quotation,
            'id_vendor' => $quotation->id_vendor,
            'po_date' => date('Y-m-d'),
            'delivery_date' => $quotation->tender_delivery_date,
            'status' => 'draft',
            'total_amount' => $quotation->total_price,
            'tax_amount' => $tax_amount,
            'grand_total' => $grand_total,
            'payment_terms' => $quotation->payment_terms ?: 'Net 30 days',
            'delivery_terms' => $delivery_terms,
            'notes' => 'PO generated from winning quotation #' . $quotation_ref,
            'created_by' => $created_by
        ];

        $this->db->insert($this->table, $po_data);
        $id_po = $this->db->insert_id();

        // Create a single PO item from quotation data
        // Since vendor_quotation_items table doesn't exist, we'll create a single line item
        $po_item_data = [
            'id_po' => $id_po,
            'item_name' => $quotation->tender_title,
            'item_description' => 'Services/Products as per quotation #' . $quotation_ref,
            'quantity' => 1,
            'unit' => 'Lot',
            'unit_price' => $quotation->total_price,
            'total_price' => $quotation->total_price
        ];
        
        $this->db->insert($this->table_items, $po_item_data);

        // Skip approval workflow for direct send to vendor workflow
        // $this->create_approval_workflow($id_po, $grand_total);

        // Create delivery record
        $delivery_address = isset($quotation->delivery_address) && !empty($quotation->delivery_address)
            ? $quotation->delivery_address
            : (isset($quotation->address) && !empty($quotation->address)
                ? $quotation->address
                : 'To be confirmed');
        
        $delivery_data = [
            'id_po' => $id_po,
            'delivery_status' => 'preparing',
            'delivery_address' => $delivery_address
        ];
        $this->db->insert($this->table_deliveries, $delivery_data);

        // Log status history
        $this->log_status_change($id_po, null, 'draft', $created_by);

        $this->db->trans_complete();

        if ($this->db->trans_status() === FALSE) {
            return false;
        }

        return [
            'id_po' => $id_po,
            'po_number' => $po_data['po_number']
        ];
    }

    /**
     * Create approval workflow - DISABLED for direct send workflow
     */
    public function create_approval_workflow($id_po, $amount)
    {
        // Approval workflow disabled - direct send to vendor
        return true;
    }

    /**
     * Get PO with related data
     */
    public function get_po_with_details($id_po)
    {
        // Get PO main data
        $this->db->select('po.*, v.company_name, v.contact_person, v.phone, v.email as vendor_email, v.address as vendor_address');
        $this->db->select('t.title as tender_title, t.tender_number, creator.nama as created_by_name');
        $this->db->from($this->table . ' po');
        $this->db->join('vendor v', 'v.id_vendor = po.id_vendor');
        $this->db->join('tender t', 't.id_tender = po.id_tender');
        $this->db->join('user creator', 'creator.user_id = po.created_by', 'left');
        $this->db->where('po.id_po', $id_po);
        $po = $this->db->get()->row();

        if (!$po) {
            return null;
        }

        // Get PO items
        $this->db->select('*');
        $this->db->from($this->table_items);
        $this->db->where('id_po', $id_po);
        $this->db->order_by('id_po_item', 'ASC');
        $po->items = $this->db->get()->result();

        // Get approvals with approver names
        $this->db->select('pa.*, u.nama as approver_name');
        $this->db->from($this->table_approvals . ' pa');
        $this->db->join('user u', 'u.user_id = pa.approver_id', 'left');
        $this->db->where('pa.id_po', $id_po);
        $this->db->order_by('pa.approval_level', 'ASC');
        $po->approvals = $this->db->get()->result();

        // Get delivery info
        $this->db->select('*');
        $this->db->from($this->table_deliveries);
        $this->db->where('id_po', $id_po);
        $po->delivery = $this->db->get()->row();

        // Get documents
        $this->db->select('*');
        $this->db->from($this->table_documents);
        $this->db->where('id_po', $id_po);
        $this->db->order_by('uploaded_at', 'DESC');
        $po->documents = $this->db->get()->result();

        return $po;
    }

    /**
     * Get PO list with pagination for admin
     */
    public function get_po_list($filters = [])
    {
        $this->db->select('po.*, v.company_name, t.title as tender_title, creator.nama as created_by_name');
        $this->db->from($this->table . ' po');
        $this->db->join('vendor v', 'v.id_vendor = po.id_vendor');
        $this->db->join('tender t', 't.id_tender = po.id_tender');
        $this->db->join('user creator', 'creator.user_id = po.created_by', 'left');

        // Apply filters
        if (!empty($filters['status'])) {
            $this->db->where('po.status', $filters['status']);
        }

        if (!empty($filters['vendor_id'])) {
            $this->db->where('po.id_vendor', $filters['vendor_id']);
        }

        if (!empty($filters['date_from'])) {
            $this->db->where('po.po_date >=', $filters['date_from']);
        }

        if (!empty($filters['date_to'])) {
            $this->db->where('po.po_date <=', $filters['date_to']);
        }

        $this->db->order_by('po.created_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Update PO status - modified for direct send workflow
     */
    public function update_status($id_po, $new_status, $user_id, $notes = '')
    {
        // Get current status
        $this->db->select('status');
        $this->db->from($this->table);
        $this->db->where('id_po', $id_po);
        $current = $this->db->get()->row();
        
        if (!$current) {
            return false;
        }

        $old_status = $current->status;

        $this->db->trans_start();

        // Update PO status
        $update_data = ['status' => $new_status];
        
        // Skip approval workflow - direct transitions
        if ($new_status == 'sent_to_vendor') {
            $update_data['sent_date'] = date('Y-m-d H:i:s');
            // Auto-approve when sending to vendor
            $update_data['approved_by'] = $user_id;
            $update_data['approved_date'] = date('Y-m-d H:i:s');
        } elseif ($new_status == 'acknowledged') {
            $update_data['acknowledged_date'] = date('Y-m-d H:i:s');
        }

        $this->db->where('id_po', $id_po);
        $this->db->update($this->table, $update_data);

        // Log status change
        $this->log_status_change($id_po, $old_status, $new_status, $user_id, $notes);

        $this->db->trans_complete();

        return $this->db->trans_status() !== FALSE;
    }

    /**
     * Log status change
     */
    public function log_status_change($id_po, $old_status, $new_status, $user_id, $notes = '')
    {
        $history_data = [
            'id_po' => $id_po,
            'action_type' => 'status_change',
            'action_by' => $user_id,
            'old_status' => $old_status,
            'new_status' => $new_status,
            'notes' => $notes
        ];

        return $this->db->insert($this->table_history, $history_data);
    }

    /**
     * Process approval - simplified for admin-only approval
     */
    public function process_approval($id_po, $user_id, $approval_status, $notes = '')
    {
        // Check if user is admin (roles 1, 2, 3)
        $this->db->select('role_id');
        $this->db->from('user');
        $this->db->where('user_id', $user_id);
        $user = $this->db->get()->row();
        
        if (!$user || !in_array($user->role_id, [1, 2, 3])) {
            return false; // Only admins can approve
        }

        // Check if PO exists and is in pending_approval status
        $this->db->select('status');
        $this->db->from($this->table);
        $this->db->where('id_po', $id_po);
        $po = $this->db->get()->row();
        
        if (!$po || $po->status !== 'pending_approval') {
            return false; // PO must be in pending_approval status
        }

        $this->db->trans_start();

        // Update all pending approval records for this PO
        $this->db->where('id_po', $id_po);
        $this->db->where('approval_status', 'pending');
        $this->db->update($this->table_approvals, [
            'approval_status' => $approval_status,
            'approval_date' => date('Y-m-d H:i:s'),
            'approver_id' => $user_id, // Update to actual approver
            'notes' => $notes
        ]);

        // Update PO status based on approval decision
        if ($approval_status == 'approved') {
            $this->update_status($id_po, 'approved', $user_id, 'Approved by admin: ' . $notes);
        } else {
            $this->update_status($id_po, 'draft', $user_id, 'Approval rejected: ' . $notes);
        }

        $this->db->trans_complete();
        return $this->db->trans_status() !== FALSE;
    }

    /**
     * Update delivery info (for vendor)
     */
    public function update_delivery($id_po, $delivery_data)
    {
        $this->db->where('id_po', $id_po);
        return $this->db->update($this->table_deliveries, $delivery_data);
    }

    /**
     * Get PO for vendor
     */
    public function get_po_for_vendor($vendor_id, $filters = [])
    {
        $this->db->select('po.*, t.title as tender_title, d.tracking_number, d.delivery_status');
        $this->db->from($this->table . ' po');
        $this->db->join('tender t', 't.id_tender = po.id_tender');
        $this->db->join($this->table_deliveries . ' d', 'd.id_po = po.id_po', 'left');
        $this->db->where('po.id_vendor', $vendor_id);

        if (!empty($filters['status'])) {
            $this->db->where('po.status', $filters['status']);
        }

        $this->db->order_by('po.created_at', 'DESC');
        return $this->db->get()->result();
    }

    /**
     * Save document
     */
    public function save_document($id_po, $document_type, $document_name, $file_path, $uploaded_by)
    {
        $document_data = [
            'id_po' => $id_po,
            'document_type' => $document_type,
            'document_name' => $document_name,
            'file_path' => $file_path,
            'file_size' => file_exists($file_path) ? filesize($file_path) : 0,
            'uploaded_by' => $uploaded_by
        ];

        return $this->db->insert($this->table_documents, $document_data);
    }
}
?>