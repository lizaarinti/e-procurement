<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Model untuk sistem evaluasi tender
 */
class M_evaluation extends CI_Model
{
    private $table_evaluation = 'tender_evaluation';
    private $table_criteria = 'evaluation_criteria';
    private $table_scores = 'evaluation_scores';

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    /**
     * Konfigurasi kriteria evaluasi default
     */
    public function get_evaluation_criteria()
    {
        return [
            'technical' => [
                'weight' => 45,
                'criteria' => [
                    'compliance_spec' => [
                        'name' => 'Kesesuaian Spesifikasi',
                        'weight' => 30,
                        'description' => 'Tingkat kesesuaian dengan spesifikasi teknis yang diminta'
                    ],
                    'quality_brand' => [
                        'name' => 'Kualitas Brand/Merek',
                        'weight' => 25,
                        'description' => 'Kualitas dan reputasi merek device yang ditawarkan'
                    ],
                    'warranty_support' => [
                        'name' => 'Garansi & Dukungan',
                        'weight' => 20,
                        'description' => 'Masa garansi dan kualitas dukungan teknis'
                    ],
                    'delivery_time' => [
                        'name' => 'Waktu Pengiriman',
                        'weight' => 15,
                        'description' => 'Kecepatan dan ketepatan waktu pengiriman'
                    ],
                    'certification' => [
                        'name' => 'Sertifikasi',
                        'weight' => 10,
                        'description' => 'Kelengkapan sertifikasi produk dan standar'
                    ]
                ]
            ],
            'financial' => [
                'weight' => 35,
                'criteria' => [
                    'price_competitiveness' => [
                        'name' => 'Daya Saing Harga',
                        'weight' => 60,
                        'description' => 'Kompetitif tidaknya harga yang ditawarkan'
                    ],
                    'payment_terms' => [
                        'name' => 'Syarat Pembayaran',
                        'weight' => 25,
                        'description' => 'Fleksibilitas dan kemudahan syarat pembayaran'
                    ],
                    'total_cost_ownership' => [
                        'name' => 'Total Cost of Ownership',
                        'weight' => 15,
                        'description' => 'Total biaya kepemilikan selama periode sewa'
                    ]
                ]
            ],
            'vendor' => [
                'weight' => 20,
                'criteria' => [
                    'company_profile' => [
                        'name' => 'Profil Perusahaan',
                        'weight' => 30,
                        'description' => 'Kredibilitas dan kapabilitas perusahaan'
                    ],
                    'past_performance' => [
                        'name' => 'Kinerja Masa Lalu',
                        'weight' => 25,
                        'description' => 'Track record kinerja proyek sebelumnya'
                    ],
                    'technical_capability' => [
                        'name' => 'Kemampuan Teknis',
                        'weight' => 25,
                        'description' => 'Kapabilitas teknis tim dan organisasi'
                    ],
                    'document_compliance' => [
                        'name' => 'Kelengkapan Dokumen',
                        'weight' => 20,
                        'description' => 'Kelengkapan dan kualitas dokumen penawaran'
                    ]
                ]
            ]
        ];
    }

    /**
     * Hitung skor teknis
     */
    public function calculate_technical_score($quotation)
    {
        $scores = [];
        
        // 1. Compliance Score (30%)
        $compliance_score = $this->evaluate_compliance($quotation);
        $scores['compliance'] = $compliance_score * 0.30;
        
        // 2. Quality Score (25%)
        $quality_score = $this->evaluate_brand_quality($quotation);
        $scores['quality'] = $quality_score * 0.25;
        
        // 3. Warranty Score (20%)
        $warranty_months = $quotation->warranty_months ?? 12;
        $warranty_score = min(100, ($warranty_months / 12) * 100);
        $scores['warranty'] = $warranty_score * 0.20;
        
        // 4. Delivery Score (15%)
        $delivery_days = $quotation->delivery_days ?? 30;
        $delivery_score = max(0, 100 - (max(0, $delivery_days - 7) * 3));
        $scores['delivery'] = $delivery_score * 0.15;
        
        // 5. Certification Score (10%)
        $certification_score = $this->evaluate_certifications($quotation);
        $scores['certification'] = $certification_score * 0.10;
        
        return array_sum($scores);
    }

    /**
     * Hitung skor finansial
     */
    public function calculate_financial_score($quotation, $all_quotations)
    {
        $scores = [];
        
        // 1. Price Competitiveness (60%)
        $price_score = $this->calculate_price_competitiveness($quotation, $all_quotations);
        $scores['price'] = $price_score * 0.60;
        
        // 2. Payment Terms (25%)
        $payment_score = $this->evaluate_payment_terms($quotation);
        $scores['payment'] = $payment_score * 0.25;
        
        // 3. Total Cost of Ownership (15%)
        $tco_score = $this->calculate_tco_score($quotation);
        $scores['tco'] = $tco_score * 0.15;
        
        return array_sum($scores);
    }

    /**
     * Hitung skor vendor
     */
    public function calculate_vendor_score($quotation)
    {
        $scores = [];
        
        // 1. Company Profile (30%)
        $company_score = $this->evaluate_company_profile($quotation);
        $scores['company'] = $company_score * 0.30;
        
        // 2. Past Performance (25%)
        $performance_score = $this->evaluate_past_performance($quotation);
        $scores['performance'] = $performance_score * 0.25;
        
        // 3. Technical Capability (25%)
        $capability_score = $this->evaluate_technical_capability($quotation);
        $scores['capability'] = $capability_score * 0.25;
        
        // 4. Document Compliance (20%)
        $document_score = $this->evaluate_document_compliance($quotation);
        $scores['document'] = $document_score * 0.20;
        
        return array_sum($scores);
    }

    /**
     * Hitung total skor
     */
    public function calculate_total_score($quotation, $all_quotations)
    {
        $technical_score = $this->calculate_technical_score($quotation) * 0.45;
        $financial_score = $this->calculate_financial_score($quotation, $all_quotations) * 0.35;
        $vendor_score = $this->calculate_vendor_score($quotation) * 0.20;
        
        return round($technical_score + $financial_score + $vendor_score, 2);
    }

    /**
     * Evaluasi compliance spesifikasi
     */
    private function evaluate_compliance($quotation)
    {
        // Scoring berdasarkan kesesuaian spesifikasi
        // Untuk saat ini gunakan scoring manual, bisa dikembangkan lebih kompleks
        
        $score = 80; // Base score
        
        // Bonus untuk device type yang sesuai
        if (!empty($quotation->device_type)) {
            $score += 10;
        }
        
        // Bonus untuk spesifikasi yang lengkap
        if (!empty($quotation->device_specification)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi kualitas brand
     */
    private function evaluate_brand_quality($quotation)
    {
        $tier_1_brands = ['Dell', 'HP', 'Lenovo', 'IBM', 'Cisco', 'Microsoft'];
        $tier_2_brands = ['ASUS', 'Acer', 'MSI', 'Fujitsu', 'Toshiba'];
        
        $brand = $quotation->device_brand ?? '';
        
        if (in_array($brand, $tier_1_brands)) {
            return 100;
        } elseif (in_array($brand, $tier_2_brands)) {
            return 85;
        } else {
            return 70;
        }
    }

    /**
     * Evaluasi sertifikasi
     */
    private function evaluate_certifications($quotation)
    {
        // Base score untuk produk yang ada sertifikasinya
        $score = 70;
        
        // Bonus untuk file supporting documents (asumsi berisi sertifikat)
        if (!empty($quotation->supporting_docs)) {
            $score += 30;
        }
        
        return min(100, $score);
    }

    /**
     * Hitung daya saing harga
     */
    private function calculate_price_competitiveness($quotation, $all_quotations)
    {
        $prices = array_column($all_quotations, 'total_price');
        $prices = array_filter($prices, function($price) { return $price > 0; });
        
        if (empty($prices)) {
            return 50;
        }
        
        $min_price = min($prices);
        $current_price = $quotation->total_price;
        
        if ($current_price <= 0) {
            return 0;
        }
        
        // Inverse scoring - harga terendah dapat skor tertinggi
        return min(100, ($min_price / $current_price) * 100);
    }

    /**
     * Evaluasi syarat pembayaran
     */
    private function evaluate_payment_terms($quotation)
    {
        $payment_terms = strtolower($quotation->payment_terms ?? '');
        
        if (strpos($payment_terms, '30') !== false || strpos($payment_terms, 'net 30') !== false) {
            return 100;
        } elseif (strpos($payment_terms, '45') !== false) {
            return 90;
        } elseif (strpos($payment_terms, '60') !== false) {
            return 80;
        } elseif (strpos($payment_terms, 'advance') !== false || strpos($payment_terms, 'dimuka') !== false) {
            return 60;
        } else {
            return 75; // Default score
        }
    }

    /**
     * Hitung TCO score
     */
    private function calculate_tco_score($quotation)
    {
        // TCO sederhana: harga total + asumsi maintenance cost
        $monthly_price = $quotation->monthly_rental_price ?? 0;
        $period = $quotation->rental_period_months ?? 12;
        $maintenance_factor = 0.1; // 10% dari harga untuk maintenance
        
        $tco = $monthly_price * $period * (1 + $maintenance_factor);
        
        // Check for division by zero
        if ($tco <= 0) {
            return 50; // Low score if no pricing data
        }
        
        // Scoring relatif terhadap harga normal
        $normal_price = $quotation->total_price ?? $tco;
        if ($normal_price > 0) {
            $efficiency = min(100, ($normal_price / $tco) * 100);
            return $efficiency;
        }
        
        return 80; // Default score
    }

    /**
     * Evaluasi profil perusahaan
     */
    private function evaluate_company_profile($quotation)
    {
        $score = 60; // Base score
        
        // Bonus untuk company profile yang lengkap
        if (!empty($quotation->company_profile)) {
            $score += 20;
        }
        
        // Bonus untuk vendor yang sudah terdaftar lama (simulasi)
        if (!empty($quotation->vendor_registration_date)) {
            $registration_date = strtotime($quotation->vendor_registration_date);
            $years = (time() - $registration_date) / (365 * 24 * 60 * 60);
            if ($years >= 3) {
                $score += 20;
            } elseif ($years >= 1) {
                $score += 10;
            }
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi kinerja masa lalu
     */
    private function evaluate_past_performance($quotation)
    {
        // Untuk implementasi sederhana, gunakan score berdasarkan status vendor
        $vendor_status = $quotation->vendor_status ?? 'active';
        
        switch ($vendor_status) {
            case 'premium':
                return 100;
            case 'active':
                return 85;
            case 'new':
                return 70;
            default:
                return 60;
        }
    }

    /**
     * Evaluasi kemampuan teknis
     */
    private function evaluate_technical_capability($quotation)
    {
        $score = 70; // Base score
        
        // Bonus untuk technical proposal yang lengkap
        if (!empty($quotation->technical_proposal)) {
            $score += 15;
        }
        
        // Bonus untuk technical notes yang detail
        if (!empty($quotation->technical_notes) && strlen($quotation->technical_notes) > 100) {
            $score += 15;
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi kelengkapan dokumen
     */
    private function evaluate_document_compliance($quotation)
    {
        $required_docs = ['technical_proposal', 'financial_proposal', 'company_profile'];
        $score = 0;
        $doc_weight = 100 / count($required_docs);
        
        foreach ($required_docs as $doc) {
            if (!empty($quotation->$doc)) {
                $score += $doc_weight;
            }
        }
        
        // Bonus untuk supporting documents
        if (!empty($quotation->supporting_docs)) {
            $score = min(100, $score + 10);
        }
        
        return $score;
    }

    /**
     * Generate evaluation report
     */
    public function generate_evaluation_report($id_tender)
    {
        $this->load->model('M_Quotation');
        $quotations = $this->M_Quotation->get_quotations_for_evaluation($id_tender);
        
        $report = [];
        
        foreach ($quotations as $quotation) {
            $technical_score = $this->calculate_technical_score($quotation);
            $financial_score = $this->calculate_financial_score($quotation, $quotations);
            $vendor_score = $this->calculate_vendor_score($quotation);
            $total_score = $this->calculate_total_score($quotation, $quotations);
            
            $report[] = [
                'id_quotation' => $quotation->id_quotation,
                'quotation_number' => $quotation->quotation_number ?? ('QUO-' . str_pad($quotation->id_quotation, 6, '0', STR_PAD_LEFT)),
                'vendor_name' => $quotation->vendor_name,
                'company_name' => $quotation->company_name,
                'total_price' => $quotation->total_price,
                'technical_score' => round($technical_score, 2),
                'financial_score' => round($financial_score, 2),
                'vendor_score' => round($vendor_score, 2),
                'total_score' => $total_score,
                'ranking' => 0, // Will be set after sorting
                'recommendation' => $this->get_recommendation($total_score),
                'risk_factors' => $this->assess_risk_factors($quotation)
            ];
        }
        
        // Sort by total score (descending)
        usort($report, function($a, $b) {
            return $b['total_score'] <=> $a['total_score'];
        });
        
        // Add ranking
        foreach ($report as $index => &$item) {
            $item['ranking'] = $index + 1;
        }
        
        return $report;
    }

    /**
     * Get recommendation based on score
     */
    private function get_recommendation($total_score)
    {
        if ($total_score >= 90) return 'Sangat Direkomendasikan';
        if ($total_score >= 80) return 'Direkomendasikan';
        if ($total_score >= 70) return 'Dapat Diterima';
        if ($total_score >= 60) return 'Perlu Pertimbangan';
        return 'Tidak Direkomendasikan';
    }

    /**
     * Assess risk factors
     */
    private function assess_risk_factors($quotation)
    {
        $risks = [];
        
        // Price too low risk
        if ($quotation->total_price > 0) {
            // Asumsi HPS, bisa diambil dari tender
            $estimated_market_price = $quotation->total_price * 1.2; // Simulasi
            if ($quotation->total_price < ($estimated_market_price * 0.7)) {
                $risks[] = 'Harga terlalu rendah (kemungkinan kualitas rendah)';
            }
        }
        
        // Delivery time risk
        if (($quotation->delivery_days ?? 0) > 45) {
            $risks[] = 'Waktu pengiriman terlalu lama';
        }
        
        // Warranty risk
        if (($quotation->warranty_months ?? 0) < 12) {
            $risks[] = 'Garansi kurang dari standar minimum';
        }
        
        // Document completeness risk
        $required_docs = ['technical_proposal', 'financial_proposal'];
        foreach ($required_docs as $doc) {
            if (empty($quotation->$doc)) {
                $risks[] = 'Dokumen ' . str_replace('_', ' ', $doc) . ' tidak lengkap';
            }
        }
        
        return $risks;
    }

    /**
     * Save evaluation result
     */
    public function save_evaluation($id_tender, $evaluation_data)
    {
        // Check if table exists, if not create simple logging
        if (!$this->db->table_exists($this->table_evaluation)) {
            // For now, just log the evaluation (table will be created later)
            log_message('info', 'Evaluation saved for tender ' . $id_tender . ': ' . json_encode($evaluation_data));
            return true;
        }
        
        $data = [
            'id_tender' => $id_tender,
            'evaluation_data' => json_encode($evaluation_data),
            'evaluated_by' => $this->session->userdata('user_id'),
            'evaluated_at' => date('Y-m-d H:i:s'),
            'created_at' => date('Y-m-d H:i:s')
        ];
        
        return $this->db->insert($this->table_evaluation, $data);
    }

    /**
     * Auto-update tender status when evaluation is completed
     */
    public function check_and_update_tender_evaluation_status($id_tender)
    {
        // Get all submitted quotations for this tender
        $this->db->select('id_quotation, technical_score, financial_score, vendor_score, total_score');
        $this->db->from('vendor_quotation');
        $this->db->where('id_tender', $id_tender);
        $this->db->where('submission_status', 'submitted');
        $quotations = $this->db->get()->result();

        if (empty($quotations)) {
            return false; // No submitted quotations
        }

        // Check if all quotations have been evaluated (have scores)
        $evaluated_count = 0;
        $qualified_vendors = 0;
        $min_threshold = 60; // Minimum score to be considered qualified

        foreach ($quotations as $quotation) {
            // Check if quotation has been evaluated (has scores)
            if (!empty($quotation->technical_score) && !empty($quotation->financial_score) && !empty($quotation->vendor_score)) {
                $evaluated_count++;
                
                // Check if vendor is qualified (meets minimum threshold)
                if ($quotation->total_score >= $min_threshold) {
                    $qualified_vendors++;
                }
            }
        }

        // Conditions for auto-completing evaluation:
        // 1. All submitted quotations have been evaluated
        // 2. At least 2 qualified vendors
        $total_quotations = count($quotations);
        $all_evaluated = ($evaluated_count == $total_quotations);
        $sufficient_qualified = ($qualified_vendors >= 2);

        if ($all_evaluated && $sufficient_qualified) {
            // Auto-update tender status to evaluation_completed
            $this->db->where('id_tender', $id_tender);
            $this->db->update('tender', [
                'status' => 'evaluation_completed',
                'evaluation_completed_at' => date('Y-m-d H:i:s'),
                'auto_evaluated' => 1 // Flag to indicate this was auto-completed
            ]);

            // Log the auto-completion
            log_message('info', "Tender {$id_tender} evaluation auto-completed: {$evaluated_count}/{$total_quotations} evaluated, {$qualified_vendors} qualified vendors");

            return true;
        }

        return false;
    }

    /**
     * Get evaluation completion status for a tender
     */
    public function get_evaluation_completion_status($id_tender)
    {
        // Get tender info
        $this->db->select('status, submission_deadline');
        $this->db->from('tender');
        $this->db->where('id_tender', $id_tender);
        $tender = $this->db->get()->row();

        if (!$tender) {
            return [
                'can_complete' => false,
                'reason' => 'Tender not found'
            ];
        }

        // Get quotation statistics
        $this->db->select('
            COUNT(*) as total_quotations,
            SUM(CASE WHEN submission_status = "submitted" THEN 1 ELSE 0 END) as submitted_quotations,
            SUM(CASE WHEN submission_status = "submitted" AND technical_score > 0 AND financial_score > 0 THEN 1 ELSE 0 END) as evaluated_quotations,
            SUM(CASE WHEN submission_status = "submitted" AND total_score >= 60 THEN 1 ELSE 0 END) as qualified_quotations
        ');
        $this->db->from('vendor_quotation');
        $this->db->where('id_tender', $id_tender);
        $stats = $this->db->get()->row();

        $reasons = [];
        
        if ($stats->submitted_quotations < 2) {
            $reasons[] = "Need at least 2 submitted quotations (current: {$stats->submitted_quotations})";
        }
        
        if ($stats->evaluated_quotations < $stats->submitted_quotations) {
            $pending = $stats->submitted_quotations - $stats->evaluated_quotations;
            $reasons[] = "Pending evaluation for {$pending} quotation(s)";
        }
        
        if ($stats->qualified_quotations < 2) {
            $reasons[] = "Need at least 2 qualified vendors with score ≥ 60 (current: {$stats->qualified_quotations})";
        }

        // Check if submission deadline has passed
        if (strtotime($tender->submission_deadline) > time()) {
            $reasons[] = "Submission deadline not yet reached";
        }

        return [
            'can_complete' => empty($reasons),
            'reason' => empty($reasons) ? 'Ready for completion' : implode('; ', $reasons),
            'stats' => $stats,
            'tender_status' => $tender->status
        ];
    }
}