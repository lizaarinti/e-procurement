<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Model untuk mengelola Vendor Quotation dengan Multiple Items
 * Mendukung database schema yang sudah dibuat dengan vendor_quotation_items
 */
class M_Vendor_Quotation_Items extends CI_Model {

    protected $quotation_table = 'vendor_quotation';
    protected $items_table = 'vendor_quotation_items';
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Create new quotation with multiple items
     */
    public function create_quotation_with_items($quotation_data, $items_data) {
        $this->db->trans_start();
        
        try {
            // Insert main quotation
            $quotation_insert_data = [
                'id_tender' => $quotation_data['id_tender'],
                'id_vendor' => $quotation_data['id_vendor'],
                'currency' => $quotation_data['currency'] ?? 'IDR',
                'delivery_days' => $quotation_data['delivery_days'],
                'warranty_months' => $quotation_data['warranty_months'] ?? 12,
                'payment_terms' => $quotation_data['payment_terms'],
                'technical_notes' => $quotation_data['technical_notes'],
                'quotation_type' => $quotation_data['quotation_type'] ?? 'rental',
                'submission_status' => $quotation_data['submission_status'] ?? 'draft',
                'technical_proposal' => $quotation_data['technical_proposal'] ?? null,
                'financial_proposal' => $quotation_data['financial_proposal'] ?? null,
                'company_profile' => $quotation_data['company_profile'] ?? null,
                'supporting_docs' => $quotation_data['supporting_docs'] ?? null,
                'submitted_at' => $quotation_data['submission_status'] === 'submitted' ? date('Y-m-d H:i:s') : null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            $this->db->insert($this->quotation_table, $quotation_insert_data);
            $quotation_id = $this->db->insert_id();
            
            if (!$quotation_id) {
                throw new Exception('Failed to create quotation');
            }
            
            // Insert items
            if (!empty($items_data)) {
                $this->insert_quotation_items($quotation_id, $items_data);
                // Recalculate totals after inserting items
                $this->recalculate_quotation_totals($quotation_id);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed');
            }
            
            return $quotation_id;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error creating quotation: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Update existing quotation with items
     */
    public function update_quotation_with_items($quotation_id, $quotation_data, $items_data) {
        $this->db->trans_start();
        
        try {
            // Update main quotation
            $quotation_update_data = [
                'delivery_days' => $quotation_data['delivery_days'],
                'warranty_months' => $quotation_data['warranty_months'] ?? 12,
                'payment_terms' => $quotation_data['payment_terms'],
                'technical_notes' => $quotation_data['technical_notes'],
                'quotation_type' => $quotation_data['quotation_type'] ?? 'rental',
                'submission_status' => $quotation_data['submission_status'] ?? 'draft',
                'updated_at' => date('Y-m-d H:i:s')
            ];
            
            // Add file fields if provided
            if (isset($quotation_data['technical_proposal'])) {
                $quotation_update_data['technical_proposal'] = $quotation_data['technical_proposal'];
            }
            if (isset($quotation_data['financial_proposal'])) {
                $quotation_update_data['financial_proposal'] = $quotation_data['financial_proposal'];
            }
            if (isset($quotation_data['company_profile'])) {
                $quotation_update_data['company_profile'] = $quotation_data['company_profile'];
            }
            if (isset($quotation_data['supporting_docs'])) {
                $quotation_update_data['supporting_docs'] = $quotation_data['supporting_docs'];
            }
            
            // Set submitted_at if status changed to submitted
            if ($quotation_data['submission_status'] === 'submitted') {
                $quotation_update_data['submitted_at'] = date('Y-m-d H:i:s');
            }
            
            $this->db->where('id_quotation', $quotation_id);
            $this->db->update($this->quotation_table, $quotation_update_data);
            
            // Delete existing items and insert new ones
            $this->db->where('id_quotation', $quotation_id);
            $this->db->delete($this->items_table);
            
            // Insert updated items
            if (!empty($items_data)) {
                $this->insert_quotation_items($quotation_id, $items_data);
                // Recalculate totals after updating items
                $this->recalculate_quotation_totals($quotation_id);
            }
            
            $this->db->trans_complete();
            
            if ($this->db->trans_status() === FALSE) {
                throw new Exception('Transaction failed');
            }
            
            return true;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error updating quotation: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Insert multiple items for a quotation
     */
    private function insert_quotation_items($quotation_id, $items_data) {
        $insert_batch = [];
        
        foreach ($items_data as $index => $item) {
            $insert_batch[] = [
                'id_quotation' => $quotation_id,
                'device_type' => $item['device_type'],
                'device_brand' => $item['device_brand'] ?? null,
                'device_model' => $item['device_model'] ?? null,
                'device_specification' => $item['device_specification'] ?? null,
                'quantity' => (int)$item['quantity'],
                'monthly_rental_price' => (float)$item['monthly_rental_price'],
                'rental_period_months' => (int)($item['rental_period_months'] ?? 12),
                'unit_condition' => $item['unit_condition'] ?? 'new',
                'warranty_months' => (int)($item['warranty_months'] ?? 12),
                'maintenance_included' => isset($item['maintenance_included']) ? (bool)$item['maintenance_included'] : true,
                'installation_required' => isset($item['installation_required']) ? (bool)$item['installation_required'] : false,
                'notes' => $item['notes'] ?? null,
                'item_order' => $index + 1,
                'is_active' => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s')
            ];
        }
        
        if (!empty($insert_batch)) {
            return $this->db->insert_batch($this->items_table, $insert_batch);
        }
        
        return true;
    }
    
    /**
     * Get quotation with all items
     */
    public function get_quotation_with_items($quotation_id) {
        // Get quotation data
        $this->db->select('vq.*, v.company_name, v.contact_person, v.email as vendor_email, 
                          t.tender_number, t.title as tender_title, t.jenis_pengadaan');
        $this->db->from($this->quotation_table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_quotation', $quotation_id);
        
        $quotation = $this->db->get()->row();
        
        if (!$quotation) {
            return null;
        }
        
        // Get items
        $items = $this->get_quotation_items($quotation_id);
        
        return [
            'quotation' => $quotation,
            'items' => $items
        ];
    }
    
    /**
     * Get items for a specific quotation
     */
    public function get_quotation_items($quotation_id) {
        $this->db->select('*');
        $this->db->from($this->items_table);
        $this->db->where('id_quotation', $quotation_id);
        $this->db->where('is_active', true);
        $this->db->order_by('item_order', 'ASC');
        
        return $this->db->get()->result();
    }
    
    /**
     * Get quotation by vendor and tender
     */
    public function get_quotation_by_vendor_tender($id_vendor, $id_tender) {
        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('id_tender', $id_tender);
        $quotation = $this->db->get($this->quotation_table)->row();
        
        if ($quotation) {
            return $this->get_quotation_with_items($quotation->id_quotation);
        }
        
        return null;
    }
    
    /**
     * Get quotations for a vendor with summary
     */
    public function get_vendor_quotations($id_vendor, $limit = null, $offset = null) {
        $this->db->select('vq.*, t.tender_number, t.title as tender_title, t.jenis_pengadaan, 
                          t.submission_deadline, t.status as tender_status');
        $this->db->from($this->quotation_table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);
        $this->db->order_by('vq.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result();
    }
    
    /**
     * Get quotation items summary by device type
     */
    public function get_items_summary_by_device_type($filters = []) {
        $this->db->select('vqi.device_type, vqi.device_brand, 
                          COUNT(*) as total_quotations,
                          SUM(vqi.quantity) as total_quantity,
                          AVG(vqi.monthly_rental_price) as avg_monthly_price,
                          SUM(vqi.total_rental_cost) as total_rental_value');
        $this->db->from($this->items_table . ' vqi');
        $this->db->join($this->quotation_table . ' vq', 'vq.id_quotation = vqi.id_quotation', 'inner');
        $this->db->where('vqi.is_active', true);
        
        // Apply filters
        if (!empty($filters['submission_status'])) {
            $this->db->where('vq.submission_status', $filters['submission_status']);
        }
        
        if (!empty($filters['quotation_type'])) {
            $this->db->where('vq.quotation_type', $filters['quotation_type']);
        }
        
        if (!empty($filters['device_type'])) {
            $this->db->like('vqi.device_type', $filters['device_type']);
        }
        
        $this->db->group_by('vqi.device_type, vqi.device_brand');
        $this->db->order_by('total_rental_value', 'DESC');
        
        return $this->db->get()->result();
    }
    
    /**
     * Get top performing vendors by quotation value
     */
    public function get_top_vendors_by_value($limit = 10) {
        $this->db->select('v.id_vendor, v.company_name, v.contact_person,
                          COUNT(vq.id_quotation) as total_quotations,
                          SUM(vq.total_price) as total_value,
                          AVG(vq.total_price) as avg_quotation_value,
                          COUNT(CASE WHEN vq.is_winner = 1 THEN 1 END) as won_quotations');
        $this->db->from('vendor v');
        $this->db->join($this->quotation_table . ' vq', 'vq.id_vendor = v.id_vendor', 'inner');
        $this->db->where('vq.submission_status', 'submitted');
        $this->db->group_by('v.id_vendor, v.company_name, v.contact_person');
        $this->db->order_by('total_value', 'DESC');
        $this->db->limit($limit);
        
        return $this->db->get()->result();
    }
    
    /**
     * Validate quotation data before insert/update
     */
    public function validate_quotation_data($quotation_data, $items_data) {
        $errors = [];
        
        // Validate quotation data
        if (empty($quotation_data['delivery_days']) || $quotation_data['delivery_days'] <= 0) {
            $errors[] = 'Delivery days must be greater than 0';
        }
        
        if (empty($quotation_data['quotation_type']) || 
            !in_array($quotation_data['quotation_type'], ['purchase', 'rental', 'mixed'])) {
            $errors[] = 'Invalid quotation type';
        }
        
        // Validate items data
        if (empty($items_data)) {
            $errors[] = 'At least one item is required';
        } else {
            foreach ($items_data as $index => $item) {
                $item_errors = [];
                
                if (empty($item['device_type'])) {
                    $item_errors[] = 'Device type is required';
                }
                
                if (empty($item['quantity']) || $item['quantity'] <= 0) {
                    $item_errors[] = 'Quantity must be greater than 0';
                }
                
                if (empty($item['monthly_rental_price']) || $item['monthly_rental_price'] <= 0) {
                    $item_errors[] = 'Monthly rental price must be greater than 0';
                }
                
                if (!empty($item['rental_period_months']) && 
                    ($item['rental_period_months'] <= 0 || $item['rental_period_months'] > 60)) {
                    $item_errors[] = 'Rental period must be between 1-60 months';
                }
                
                if (!empty($item_errors)) {
                    $errors[] = 'Item ' . ($index + 1) . ': ' . implode(', ', $item_errors);
                }
            }
        }
        
        return $errors;
    }
    
    /**
     * Get quotation for evaluation (admin/procurement view)
     */
    public function get_quotation_for_evaluation($quotation_id) {
        $data = $this->get_quotation_with_items($quotation_id);
        
        if ($data) {
            // Add evaluation data if exists
            $this->db->select('*');
            $this->db->where('id_quotation', $quotation_id);
            $evaluations = $this->db->get('quotation_evaluation')->result();
            
            $data['evaluations'] = $evaluations;
        }
        
        return $data;
    }
    
    /**
     * Update quotation totals manually (if auto-calculation fails)
     */
    public function recalculate_quotation_totals($quotation_id) {
        try {
            // Calculate total from items
            $this->db->select('SUM(quantity * monthly_rental_price * rental_period_months) as total_price');
            $this->db->select('COUNT(*) as total_items_count');
            $this->db->select('SUM(quantity) as total_quantity');
            $this->db->from($this->items_table);
            $this->db->where('id_quotation', $quotation_id);
            $this->db->where('is_active', true);
            
            $result = $this->db->get()->row();
            
            if ($result) {
                // Update quotation table with calculated totals
                $update_data = [
                    'total_price' => $result->total_price ?? 0,
                    'total_items_count' => $result->total_items_count ?? 0,
                    'total_quantity' => $result->total_quantity ?? 0,
                    'updated_at' => date('Y-m-d H:i:s')
                ];
                
                $this->db->where('id_quotation', $quotation_id);
                $this->db->update($this->quotation_table, $update_data);
                
                return true;
            }
            
            return false;
        } catch (Exception $e) {
            log_message('error', 'Error recalculating totals: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Get quotations for tender comparison
     */
    public function get_tender_quotations_comparison($id_tender) {
        $this->db->select('vq.*, v.company_name, v.contact_person, v.email as vendor_email');
        $this->db->from($this->quotation_table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->where('vq.id_tender', $id_tender);
        $this->db->where('vq.submission_status', 'submitted');
        $this->db->order_by('vq.total_price', 'ASC');
        
        $quotations = $this->db->get()->result();
        
        // Get items for each quotation
        foreach ($quotations as &$quotation) {
            $quotation->items = $this->get_quotation_items($quotation->id_quotation);
        }
        
        return $quotations;
    }
    
    /**
     * Export quotation data to array (for reporting)
     */
    public function export_quotation_data($quotation_id) {
        $data = $this->get_quotation_with_items($quotation_id);
        
        if (!$data) {
            return null;
        }
        
        $export_data = [
            'quotation_info' => [
                'id_quotation' => $data['quotation']->id_quotation,
                'tender_number' => $data['quotation']->tender_number,
                'vendor_name' => $data['quotation']->company_name,
                'quotation_type' => $data['quotation']->quotation_type,
                'total_price' => $data['quotation']->total_price,
                'total_items' => $data['quotation']->total_items_count,
                'total_quantity' => $data['quotation']->total_quantity,
                'submission_status' => $data['quotation']->submission_status,
                'submitted_at' => $data['quotation']->submitted_at,
                'created_at' => $data['quotation']->created_at
            ],
            'items' => []
        ];
        
        foreach ($data['items'] as $item) {
            $export_data['items'][] = [
                'device_type' => $item->device_type,
                'device_brand' => $item->device_brand,
                'device_model' => $item->device_model,
                'specification' => $item->device_specification,
                'quantity' => $item->quantity,
                'monthly_price' => $item->monthly_rental_price,
                'rental_period' => $item->rental_period_months,
                'total_cost' => $item->total_rental_cost,
                'condition' => $item->unit_condition,
                'warranty' => $item->warranty_months,
                'maintenance' => $item->maintenance_included ? 'Yes' : 'No',
                'installation' => $item->installation_required ? 'Yes' : 'No'
            ];
        }
        
        return $export_data;
    }
    
    /**
     * Get quotation status history (if status tracking is implemented)
     */
    public function get_quotation_status_history($quotation_id) {
        // This would require additional status_history table
        // For now, return basic info
        $this->db->select('submission_status, created_at, submitted_at, evaluated_at, updated_at');
        $this->db->where('id_quotation', $quotation_id);
        $quotation = $this->db->get($this->quotation_table)->row();
        
        $history = [];
        if ($quotation) {
            $history[] = [
                'status' => 'created',
                'date' => $quotation->created_at,
                'description' => 'Quotation created as draft'
            ];
            
            if ($quotation->submitted_at) {
                $history[] = [
                    'status' => 'submitted',
                    'date' => $quotation->submitted_at,
                    'description' => 'Quotation submitted for evaluation'
                ];
            }
            
            if ($quotation->evaluated_at) {
                $history[] = [
                    'status' => 'evaluated',
                    'date' => $quotation->evaluated_at,
                    'description' => 'Quotation has been evaluated'
                ];
            }
        }
        
        return $history;
    }
    
    /**
     * Check for duplicate quotation (same vendor-tender combination)
     */
    public function check_duplicate_quotation($id_vendor, $id_tender, $exclude_quotation_id = null) {
        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('id_tender', $id_tender);
        
        if ($exclude_quotation_id) {
            $this->db->where('id_quotation !=', $exclude_quotation_id);
        }
        
        return $this->db->count_all_results($this->quotation_table) > 0;
    }
    
    /**
     * Get detailed quotation report with all calculations
     */
    public function get_detailed_quotation_report($quotation_id) {
        $data = $this->get_quotation_with_items($quotation_id);
        
        if (!$data) {
            return null;
        }
        
        // Calculate additional metrics
        $report = [
            'quotation' => $data['quotation'],
            'items' => $data['items'],
            'summary' => [
                'total_items_count' => count($data['items']),
                'total_quantity' => array_sum(array_column($data['items'], 'quantity')),
                'total_monthly_cost' => array_sum(array_column($data['items'], 'total_monthly_rental')),
                'total_rental_cost' => array_sum(array_column($data['items'], 'total_rental_cost')),
                'average_monthly_per_item' => 0,
                'device_categories' => array_unique(array_column($data['items'], 'device_type')),
                'brands_involved' => array_filter(array_unique(array_column($data['items'], 'device_brand'))),
                'items_with_maintenance' => 0,
                'items_need_installation' => 0
            ]
        ];
        
        // Calculate averages and counts
        if (!empty($data['items'])) {
            $monthly_costs = array_column($data['items'], 'total_monthly_rental');
            $report['summary']['average_monthly_per_item'] = array_sum($monthly_costs) / count($monthly_costs);
            
            $report['summary']['items_with_maintenance'] = count(array_filter($data['items'], function($item) {
                return $item->maintenance_included;
            }));
            
            $report['summary']['items_need_installation'] = count(array_filter($data['items'], function($item) {
                return $item->installation_required;
            }));
        }
        
        return $report;
    }
    
    /**
     * DataTables server-side processing for vendor quotations
     */
    public function get_datatables_vendor_quotations($id_vendor) {
        $this->_get_datatables_query_vendor_quotations($id_vendor);
        if (isset($_POST['length']) && $_POST['length'] != -1) {
            $this->db->limit($_POST['length'], $_POST['start']);
        }
        $query = $this->db->get();
        return $query->result();
    }

    public function count_filtered_vendor_quotations($id_vendor) {
        $this->_get_datatables_query_vendor_quotations($id_vendor);
        $query = $this->db->get();
        return $query->num_rows();
    }

    public function count_all_vendor_quotations($id_vendor) {
        $this->db->from($this->quotation_table);
        $this->db->where('id_vendor', $id_vendor);
        return $this->db->count_all_results();
    }

    private function _get_datatables_query_vendor_quotations($id_vendor) {
        $column_order = [
            'vq.id_quotation',
            't.tender_number',
            'vq.quotation_type',
            'vq.total_price',
            'vq.total_items_count',
            'vq.submission_status',
            'vq.submitted_at'
        ];
        
        $column_search = [
            't.tender_number',
            't.title',
            'vq.quotation_type',
            'vq.submission_status'
        ];

        $this->db->select('vq.*, t.tender_number, t.title as tender_title, 
                          t.jenis_pengadaan, t.submission_deadline, t.status as tender_status');
        $this->db->from($this->quotation_table . ' vq');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        $this->db->where('vq.id_vendor', $id_vendor);

        // Search functionality
        $i = 0;
        if (isset($_POST['search']['value']) && $_POST['search']['value']) {
            $this->db->group_start();
            foreach ($column_search as $item) {
                if ($_POST['search']['value']) {
                    if ($i === 0) {
                        $this->db->like($item, $_POST['search']['value']);
                    } else {
                        $this->db->or_like($item, $_POST['search']['value']);
                    }
                }
                $i++;
            }
            $this->db->group_end();
        }

        // Order functionality
        if (isset($_POST['order'])) {
            $order_column = $column_order[$_POST['order']['0']['column']];
            $order_dir = $_POST['order']['0']['dir'];
            $this->db->order_by($order_column, $order_dir);
        } else {
            $this->db->order_by('vq.created_at', 'DESC');
        }
    }
    
    /**
     * Get quotation items with detailed calculations
     */
    public function get_quotation_items_detailed($quotation_id) {
        $this->db->select('vqi.*, 
                          (vqi.quantity * vqi.monthly_rental_price) as calculated_monthly_total,
                          (vqi.quantity * vqi.monthly_rental_price * vqi.rental_period_months) as calculated_total_cost,
                          CASE 
                              WHEN vqi.quantity > 0 THEN (vqi.total_rental_cost / vqi.quantity)
                              ELSE 0 
                          END as cost_per_unit');
        $this->db->from($this->items_table . ' vqi');
        $this->db->where('vqi.id_quotation', $quotation_id);
        $this->db->where('vqi.is_active', true);
        $this->db->order_by('vqi.item_order', 'ASC');
        
        return $this->db->get()->result();
    }
    
    /**
     * Update single quotation item
     */
    public function update_quotation_item($item_id, $item_data) {
        $update_data = [
            'device_type' => $item_data['device_type'],
            'device_brand' => $item_data['device_brand'] ?? null,
            'device_model' => $item_data['device_model'] ?? null,
            'device_specification' => $item_data['device_specification'] ?? null,
            'quantity' => (int)$item_data['quantity'],
            'monthly_rental_price' => (float)$item_data['monthly_rental_price'],
            'rental_period_months' => (int)($item_data['rental_period_months'] ?? 12),
            'unit_condition' => $item_data['unit_condition'] ?? 'new',
            'warranty_months' => (int)($item_data['warranty_months'] ?? 12),
            'maintenance_included' => isset($item_data['maintenance_included']) ? (bool)$item_data['maintenance_included'] : true,
            'installation_required' => isset($item_data['installation_required']) ? (bool)$item_data['installation_required'] : false,
            'notes' => $item_data['notes'] ?? null,
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->where('id_quotation_item', $item_id);
        return $this->db->update($this->items_table, $update_data);
    }
    
    /**
     * Delete single quotation item
     */
    public function delete_quotation_item($item_id) {
        // Get quotation_id first for recalculation
        $this->db->select('id_quotation');
        $this->db->where('id_quotation_item', $item_id);
        $item = $this->db->get($this->items_table)->row();
        
        if (!$item) {
            return false;
        }
        
        // Soft delete - set is_active to false
        $this->db->where('id_quotation_item', $item_id);
        $result = $this->db->update($this->items_table, ['is_active' => false, 'updated_at' => date('Y-m-d H:i:s')]);
        
        if ($result) {
            // Recalculate totals
            $this->recalculate_quotation_totals($item->id_quotation);
        }
        
        return $result;
    }
    
    /**
     * Reorder quotation items
     */
    public function reorder_quotation_items($quotation_id, $item_orders) {
        $this->db->trans_start();
        
        foreach ($item_orders as $item_id => $order) {
            $this->db->where('id_quotation_item', $item_id);
            $this->db->where('id_quotation', $quotation_id);
            $this->db->update($this->items_table, [
                'item_order' => (int)$order,
                'updated_at' => date('Y-m-d H:i:s')
            ]);
        }
        
        $this->db->trans_complete();
        return $this->db->trans_status() !== FALSE;
    }
    
    /**
     * Get quotation comparison data for multiple quotations
     */
    public function get_quotations_comparison($quotation_ids) {
        if (empty($quotation_ids)) {
            return [];
        }
        
        $comparison_data = [];
        
        foreach ($quotation_ids as $quotation_id) {
            $data = $this->get_quotation_with_items($quotation_id);
            if ($data) {
                $comparison_data[] = $data;
            }
        }
        
        return $comparison_data;
    }
    
    /**
     * Get item categories summary across all quotations
     */
    public function get_item_categories_summary($filters = []) {
        $this->db->select('vqi.device_type, 
                          COUNT(DISTINCT vq.id_quotation) as quotation_count,
                          COUNT(vqi.id_quotation_item) as item_count,
                          SUM(vqi.quantity) as total_quantity,
                          AVG(vqi.monthly_rental_price) as avg_monthly_price,
                          MIN(vqi.monthly_rental_price) as min_monthly_price,
                          MAX(vqi.monthly_rental_price) as max_monthly_price,
                          SUM(vqi.total_rental_cost) as total_value');
        $this->db->from($this->items_table . ' vqi');
        $this->db->join($this->quotation_table . ' vq', 'vq.id_quotation = vqi.id_quotation', 'inner');
        $this->db->where('vqi.is_active', true);
        
        // Apply filters
        if (!empty($filters['submission_status'])) {
            $this->db->where('vq.submission_status', $filters['submission_status']);
        }
        
        if (!empty($filters['quotation_type'])) {
            $this->db->where('vq.quotation_type', $filters['quotation_type']);
        }
        
        if (!empty($filters['id_vendor'])) {
            $this->db->where('vq.id_vendor', $filters['id_vendor']);
        }
        
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(vq.created_at) >=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(vq.created_at) <=', $filters['date_to']);
        }
        
        $this->db->group_by('vqi.device_type');
        $this->db->order_by('total_value', 'DESC');
        
        return $this->db->get()->result();
    }
    
    /**
     * Get brand performance analysis
     */
    public function get_brand_performance_analysis($device_type = null) {
        $this->db->select('vqi.device_brand, vqi.device_type,
                          COUNT(DISTINCT vq.id_quotation) as quotation_count,
                          COUNT(vqi.id_quotation_item) as item_count,
                          SUM(vqi.quantity) as total_quantity,
                          AVG(vqi.monthly_rental_price) as avg_price,
                          SUM(vqi.total_rental_cost) as total_value,
                          COUNT(CASE WHEN vq.is_winner = 1 THEN 1 END) as winning_quotations');
        $this->db->from($this->items_table . ' vqi');
        $this->db->join($this->quotation_table . ' vq', 'vq.id_quotation = vqi.id_quotation', 'inner');
        $this->db->where('vqi.is_active', true);
        $this->db->where('vq.submission_status', 'submitted');
        $this->db->where('vqi.device_brand IS NOT NULL');
        $this->db->where('vqi.device_brand !=', '');
        
        if ($device_type) {
            $this->db->where('vqi.device_type', $device_type);
        }
        
        $this->db->group_by('vqi.device_brand, vqi.device_type');
        $this->db->order_by('total_value', 'DESC');
        
        return $this->db->get()->result();
    }
    
    /**
     * Get quotation timeline/history
     */
    public function get_quotation_timeline($quotation_id) {
        $timeline = [];
        
        // Get quotation data
        $this->db->select('submission_status, created_at, submitted_at, evaluated_at, updated_at');
        $this->db->where('id_quotation', $quotation_id);
        $quotation = $this->db->get($this->quotation_table)->row();
        
        if ($quotation) {
            $timeline[] = [
                'event' => 'created',
                'timestamp' => $quotation->created_at,
                'description' => 'Quotation created as draft',
                'icon' => 'fa-plus-circle',
                'color' => 'primary'
            ];
            
            if ($quotation->submitted_at) {
                $timeline[] = [
                    'event' => 'submitted',
                    'timestamp' => $quotation->submitted_at,
                    'description' => 'Quotation submitted for evaluation',
                    'icon' => 'fa-paper-plane',
                    'color' => 'success'
                ];
            }
            
            if ($quotation->evaluated_at) {
                $timeline[] = [
                    'event' => 'evaluated',
                    'timestamp' => $quotation->evaluated_at,
                    'description' => 'Quotation has been evaluated',
                    'icon' => 'fa-check-circle',
                    'color' => 'info'
                ];
            }
            
            if ($quotation->updated_at != $quotation->created_at) {
                $timeline[] = [
                    'event' => 'updated',
                    'timestamp' => $quotation->updated_at,
                    'description' => 'Quotation was last updated',
                    'icon' => 'fa-edit',
                    'color' => 'warning'
                ];
            }
        }
        
        // Sort by timestamp
        usort($timeline, function($a, $b) {
            return strtotime($a['timestamp']) - strtotime($b['timestamp']);
        });
        
        return $timeline;
    }
    
    /**
     * Archive old quotations (for cleanup)
     */
    public function archive_old_quotations($days_old = 365) {
        $cutoff_date = date('Y-m-d H:i:s', strtotime("-{$days_old} days"));
        
        $this->db->trans_start();
        
        // Get quotations to archive
        $this->db->select('id_quotation');
        $this->db->where('created_at <', $cutoff_date);
        $this->db->where('submission_status', 'draft');
        $old_quotations = $this->db->get($this->quotation_table)->result();
        
        $archived_count = 0;
        
        foreach ($old_quotations as $quotation) {
            // Mark items as archived
            $this->db->where('id_quotation', $quotation->id_quotation);
            $this->db->update($this->items_table, ['is_active' => false]);
            
            // You could move to archive table or delete
            // For now, we'll just delete old drafts
            $this->db->where('id_quotation', $quotation->id_quotation);
            $this->db->delete($this->quotation_table);
            
            $archived_count++;
        }
        
        $this->db->trans_complete();
        
        if ($this->db->trans_status() !== FALSE) {
            return $archived_count;
        }
        
        return false;
    }
    
    /**
     * Get quotation approval workflow status
     */
    public function get_approval_workflow_status($quotation_id) {
        // This would integrate with approval workflow if implemented
        $workflow_steps = [
            'technical_review' => false,
            'financial_review' => false,
            'management_approval' => false,
            'final_approval' => false
        ];
        
        // Check if evaluations exist
        $this->db->where('id_quotation', $quotation_id);
        $evaluation_count = $this->db->count_all_results('quotation_evaluation');
        
        if ($evaluation_count > 0) {
            $workflow_steps['technical_review'] = true;
            $workflow_steps['financial_review'] = true;
        }
        
        // Check if quotation is winner
        $this->db->select('is_winner');
        $this->db->where('id_quotation', $quotation_id);
        $quotation = $this->db->get($this->quotation_table)->row();
        
        if ($quotation && $quotation->is_winner) {
            $workflow_steps['management_approval'] = true;
            $workflow_steps['final_approval'] = true;
        }
        
        return $workflow_steps;
    }
    
    /**
     * Generate quotation analytics data
     */
    public function get_quotation_analytics($date_range = '30 days') {
        $start_date = date('Y-m-d', strtotime("-{$date_range}"));
        
        $analytics = [
            'total_quotations' => 0,
            'total_value' => 0,
            'avg_quotation_value' => 0,
            'submission_trend' => [],
            'device_type_distribution' => [],
            'vendor_performance' => []
        ];
        
        // Total quotations and value
        $this->db->select('COUNT(*) as total_count, SUM(total_price) as total_value, AVG(total_price) as avg_value');
        $this->db->where('created_at >=', $start_date);
        $this->db->where('submission_status', 'submitted');
        $totals = $this->db->get($this->quotation_table)->row();
        
        $analytics['total_quotations'] = $totals->total_count;
        $analytics['total_value'] = $totals->total_value;
        $analytics['avg_quotation_value'] = $totals->avg_value;
        
        // Submission trend by day
        $this->db->select('DATE(submitted_at) as date, COUNT(*) as count');
        $this->db->where('submitted_at >=', $start_date);
        $this->db->where('submission_status', 'submitted');
        $this->db->group_by('DATE(submitted_at)');
        $this->db->order_by('date', 'ASC');
        $analytics['submission_trend'] = $this->db->get($this->quotation_table)->result();
        
        // Device type distribution
        $this->db->select('vqi.device_type, COUNT(*) as count, SUM(vqi.total_rental_cost) as total_value');
        $this->db->from($this->items_table . ' vqi');
        $this->db->join($this->quotation_table . ' vq', 'vq.id_quotation = vqi.id_quotation');
        $this->db->where('vq.created_at >=', $start_date);
        $this->db->where('vqi.is_active', true);
        $this->db->group_by('vqi.device_type');
        $this->db->order_by('total_value', 'DESC');
        $analytics['device_type_distribution'] = $this->db->get()->result();
        
        return $analytics;
    }
    
    /**
     * Delete quotation and all its items
     */
    public function delete_quotation($quotation_id) {
        $this->db->trans_start();
        
        try {
            // Delete items first (due to foreign key)
            $this->db->where('id_quotation', $quotation_id);
            $this->db->delete($this->items_table);
            
            // Delete quotation
            $this->db->where('id_quotation', $quotation_id);
            $this->db->delete($this->quotation_table);
            
            $this->db->trans_complete();
            
            return $this->db->trans_status() !== FALSE;
            
        } catch (Exception $e) {
            $this->db->trans_rollback();
            log_message('error', 'Error deleting quotation: ' . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Check if vendor can modify quotation
     */
    public function can_modify_quotation($quotation_id, $id_vendor) {
        $this->db->select('submission_status, id_vendor');
        $this->db->where('id_quotation', $quotation_id);
        $quotation = $this->db->get($this->quotation_table)->row();
        
        if (!$quotation) {
            return false;
        }
        
        // Check ownership and status
        return ($quotation->id_vendor == $id_vendor && $quotation->submission_status === 'draft');
    }
    
    /**
     * Submit quotation (change status to submitted)
     */
    public function submit_quotation($quotation_id) {
        $update_data = [
            'submission_status' => 'submitted',
            'submitted_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s')
        ];
        
        $this->db->where('id_quotation', $quotation_id);
        return $this->db->update($this->quotation_table, $update_data);
    }
    
    /**
     * Get quotation statistics for vendor
     */
    public function get_vendor_quotation_stats($id_vendor) {
        $stats = [];
        
        // Total quotations
        $this->db->where('id_vendor', $id_vendor);
        $stats['total'] = $this->db->count_all_results($this->quotation_table);
        
        // Draft quotations
        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('submission_status', 'draft');
        $stats['draft'] = $this->db->count_all_results($this->quotation_table);
        
        // Submitted quotations
        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('submission_status', 'submitted');
        $stats['submitted'] = $this->db->count_all_results($this->quotation_table);
        
        // Won quotations
        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('is_winner', true);
        $stats['won'] = $this->db->count_all_results($this->quotation_table);
        
        // Total value
        $this->db->select('SUM(total_price) as total_value');
        $this->db->where('id_vendor', $id_vendor);
        $this->db->where('submission_status', 'submitted');
        $result = $this->db->get($this->quotation_table)->row();
        $stats['total_value'] = $result ? $result->total_value : 0;
        
        return $stats;
    }
    
    /**
     * Search quotations with filters
     */
    public function search_quotations($filters = [], $limit = null, $offset = null) {
        $this->db->select('vq.*, v.company_name, t.tender_number, t.title as tender_title');
        $this->db->from($this->quotation_table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        
        // Apply filters
        if (!empty($filters['id_vendor'])) {
            $this->db->where('vq.id_vendor', $filters['id_vendor']);
        }
        
        if (!empty($filters['submission_status'])) {
            $this->db->where('vq.submission_status', $filters['submission_status']);
        }
        
        if (!empty($filters['quotation_type'])) {
            $this->db->where('vq.quotation_type', $filters['quotation_type']);
        }
        
        if (!empty($filters['device_type'])) {
            $this->db->join($this->items_table . ' vqi', 'vqi.id_quotation = vq.id_quotation', 'inner');
            $this->db->like('vqi.device_type', $filters['device_type']);
            $this->db->group_by('vq.id_quotation');
        }
        
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(vq.created_at) >=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(vq.created_at) <=', $filters['date_to']);
        }
        
        $this->db->order_by('vq.created_at', 'DESC');
        
        if ($limit) {
            $this->db->limit($limit, $offset);
        }
        
        return $this->db->get()->result();
    }
    
    /**
     * Count search results for pagination
     */
    public function count_search_quotations($filters = []) {
        $this->db->select('COUNT(DISTINCT vq.id_quotation) as total');
        $this->db->from($this->quotation_table . ' vq');
        $this->db->join('vendor v', 'v.id_vendor = vq.id_vendor', 'left');
        $this->db->join('tender t', 't.id_tender = vq.id_tender', 'left');
        
        // Apply same filters as search_quotations
        if (!empty($filters['id_vendor'])) {
            $this->db->where('vq.id_vendor', $filters['id_vendor']);
        }
        
        if (!empty($filters['submission_status'])) {
            $this->db->where('vq.submission_status', $filters['submission_status']);
        }
        
        if (!empty($filters['quotation_type'])) {
            $this->db->where('vq.quotation_type', $filters['quotation_type']);
        }
        
        if (!empty($filters['device_type'])) {
            $this->db->join($this->items_table . ' vqi', 'vqi.id_quotation = vq.id_quotation', 'inner');
            $this->db->like('vqi.device_type', $filters['device_type']);
        }
        
        if (!empty($filters['date_from'])) {
            $this->db->where('DATE(vq.created_at) >=', $filters['date_from']);
        }
        
        if (!empty($filters['date_to'])) {
            $this->db->where('DATE(vq.created_at) <=', $filters['date_to']);
        }
        
        $result = $this->db->get()->row();
        return $result ? $result->total : 0;
    }
}