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
    public function get_evaluation_criteria($tender_type = 'barang')
    {
        if ($tender_type === 'jasa_konsultasi') {
            return $this->get_consultation_evaluation_criteria();
        }
        
        if ($tender_type === 'jasa_konstruksi' || $tender_type === 'jasa_kontruksi') {
            return $this->get_construction_evaluation_criteria();
        }
        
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
     * Konfigurasi kriteria evaluasi untuk jasa konsultasi
     */
    public function get_consultation_evaluation_criteria()
    {
        return [
            'technical' => [
                'weight' => 50,
                'criteria' => [
                    'methodology_approach' => [
                        'name' => 'Pendekatan Metodologi',
                        'weight' => 30,
                        'description' => 'Kesesuaian dan kualitas metodologi yang diusulkan'
                    ],
                    'solution_design' => [
                        'name' => 'Desain Solusi',
                        'weight' => 25,
                        'description' => 'Ketepatan dan inovasi dalam desain solusi'
                    ],
                    'deliverable_quality' => [
                        'name' => 'Kualitas Deliverable',
                        'weight' => 20,
                        'description' => 'Kualitas dan kelengkapan deliverable yang dijanjikan'
                    ],
                    'timeline_feasibility' => [
                        'name' => 'Kelayakan Timeline',
                        'weight' => 15,
                        'description' => 'Realisme dan ketepatan timeline yang diusulkan'
                    ],
                    'risk_management' => [
                        'name' => 'Manajemen Risiko',
                        'weight' => 10,
                        'description' => 'Identifikasi dan strategi mitigasi risiko'
                    ]
                ]
            ],
            'financial' => [
                'weight' => 25,
                'criteria' => [
                    'price_competitiveness' => [
                        'name' => 'Daya Saing Harga',
                        'weight' => 50,
                        'description' => 'Kompetitif tidaknya harga yang ditawarkan'
                    ],
                    'cost_breakdown' => [
                        'name' => 'Rincian Biaya',
                        'weight' => 30,
                        'description' => 'Transparansi dan detail rincian biaya'
                    ],
                    'payment_schedule' => [
                        'name' => 'Jadwal Pembayaran',
                        'weight' => 20,
                        'description' => 'Kelayakan dan fleksibilitas jadwal pembayaran'
                    ]
                ]
            ],
            'team_expertise' => [
                'weight' => 25,
                'criteria' => [
                    'team_qualification' => [
                        'name' => 'Kualifikasi Tim',
                        'weight' => 35,
                        'description' => 'Kualifikasi dan sertifikasi anggota tim'
                    ],
                    'relevant_experience' => [
                        'name' => 'Pengalaman Relevan',
                        'weight' => 30,
                        'description' => 'Pengalaman tim dalam proyek serupa'
                    ],
                    'team_structure' => [
                        'name' => 'Struktur Tim',
                        'weight' => 20,
                        'description' => 'Kesesuaian struktur tim dengan kebutuhan proyek'
                    ],
                    'key_expertise' => [
                        'name' => 'Keahlian Utama',
                        'weight' => 15,
                        'description' => 'Keahlian utama yang dimiliki tim'
                    ]
                ]
            ]
        ];
    }

    /**
     * Kriteria evaluasi untuk jasa konstruksi
     */
    public function get_construction_evaluation_criteria()
    {
        return [
            'technical' => [
                'weight' => 50,
                'criteria' => [
                    'construction_method' => [
                        'name' => 'Metode Konstruksi',
                        'weight' => 25,
                        'description' => 'Kesesuaian dan efisiensi metode konstruksi yang diusulkan'
                    ],
                    'design_quality' => [
                        'name' => 'Kualitas Desain',
                        'weight' => 20,
                        'description' => 'Kualitas dan kelayakan desain teknis'
                    ],
                    'material_specification' => [
                        'name' => 'Spesifikasi Material',
                        'weight' => 20,
                        'description' => 'Kualitas dan kesesuaian spesifikasi material'
                    ],
                    'safety_compliance' => [
                        'name' => 'Kepatuhan K3',
                        'weight' => 15,
                        'description' => 'Kepatuhan terhadap standar keselamatan dan kesehatan kerja'
                    ],
                    'construction_timeline' => [
                        'name' => 'Timeline Konstruksi',
                        'weight' => 10,
                        'description' => 'Realisme dan efisiensi jadwal pelaksanaan'
                    ],
                    'environmental_compliance' => [
                        'name' => 'Kepatuhan Lingkungan',
                        'weight' => 10,
                        'description' => 'Kepatuhan terhadap standar lingkungan'
                    ]
                ]
            ],
            'financial' => [
                'weight' => 25,
                'criteria' => [
                    'price_competitiveness' => [
                        'name' => 'Daya Saing Harga',
                        'weight' => 45,
                        'description' => 'Kompetitif tidaknya harga yang ditawarkan'
                    ],
                    'cost_breakdown' => [
                        'name' => 'Rincian Biaya',
                        'weight' => 30,
                        'description' => 'Transparansi dan detail rincian biaya konstruksi'
                    ],
                    'payment_terms' => [
                        'name' => 'Syarat Pembayaran',
                        'weight' => 25,
                        'description' => 'Kelayakan dan fleksibilitas syarat pembayaran'
                    ]
                ]
            ],
            'company_capability' => [
                'weight' => 25,
                'criteria' => [
                    'construction_experience' => [
                        'name' => 'Pengalaman Konstruksi',
                        'weight' => 30,
                        'description' => 'Pengalaman perusahaan dalam proyek konstruksi serupa'
                    ],
                    'technical_capability' => [
                        'name' => 'Kemampuan Teknis',
                        'weight' => 25,
                        'description' => 'Kapabilitas teknis perusahaan dan SDM'
                    ],
                    'equipment_resources' => [
                        'name' => 'Sumber Daya Peralatan',
                        'weight' => 20,
                        'description' => 'Ketersediaan dan kualitas peralatan konstruksi'
                    ],
                    'certification_license' => [
                        'name' => 'Sertifikasi & Ijin',
                        'weight' => 15,
                        'description' => 'Kelengkapan sertifikasi dan ijin usaha konstruksi'
                    ],
                    'quality_assurance' => [
                        'name' => 'Jaminan Kualitas',
                        'weight' => 10,
                        'description' => 'Sistem jaminan kualitas dan garansi pekerjaan'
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
        // Check if this is a consultation quotation
        if ($this->is_consultation_quotation($quotation)) {
            return $this->calculate_consultation_technical_score($quotation);
        }
        
        // Check if this is a construction quotation
        if ($this->is_construction_quotation($quotation)) {
            return $this->calculate_construction_technical_score($quotation);
        }
        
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
     * Hitung skor teknis untuk jasa konsultasi
     */
    public function calculate_consultation_technical_score($quotation)
    {
        $scores = [];
        
        // 1. Methodology Approach Score (30%)
        $methodology_score = $this->evaluate_methodology_approach($quotation);
        $scores['methodology'] = $methodology_score * 0.30;
        
        // 2. Solution Design Score (25%)
        $solution_score = $this->evaluate_solution_design($quotation);
        $scores['solution'] = $solution_score * 0.25;
        
        // 3. Deliverable Quality Score (20%)
        $deliverable_score = $this->evaluate_deliverable_quality($quotation);
        $scores['deliverable'] = $deliverable_score * 0.20;
        
        // 4. Timeline Feasibility Score (15%)
        $timeline_score = $this->evaluate_timeline_feasibility($quotation);
        $scores['timeline'] = $timeline_score * 0.15;
        
        // 5. Risk Management Score (10%)
        $risk_score = $this->evaluate_risk_management($quotation);
        $scores['risk'] = $risk_score * 0.10;
        
        return array_sum($scores);
    }

    /**
     * Hitung skor finansial
     */
    public function calculate_financial_score($quotation, $all_quotations)
    {
        // Check if this is a consultation quotation
        if ($this->is_consultation_quotation($quotation)) {
            return $this->calculate_consultation_financial_score($quotation, $all_quotations);
        }
        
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
     * Hitung skor finansial untuk jasa konsultasi
     */
    public function calculate_consultation_financial_score($quotation, $all_quotations)
    {
        $scores = [];
        
        // 1. Price Competitiveness (50%)
        $price_score = $this->calculate_price_competitiveness($quotation, $all_quotations);
        $scores['price'] = $price_score * 0.50;
        
        // 2. Cost Breakdown (30%)
        $breakdown_score = $this->evaluate_cost_breakdown($quotation);
        $scores['breakdown'] = $breakdown_score * 0.30;
        
        // 3. Payment Schedule (20%)
        $schedule_score = $this->evaluate_payment_schedule($quotation);
        $scores['schedule'] = $schedule_score * 0.20;
        
        return array_sum($scores);
    }

    /**
     * Hitung skor vendor
     */
    public function calculate_vendor_score($quotation)
    {
        // Check if this is a consultation quotation
        if ($this->is_consultation_quotation($quotation)) {
            return $this->calculate_consultation_team_score($quotation);
        }
        
        // Check if this is a construction quotation
        if ($this->is_construction_quotation($quotation)) {
            return $this->calculate_construction_company_score($quotation);
        }
        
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
     * Hitung skor tim & keahlian untuk jasa konsultasi
     */
    public function calculate_consultation_team_score($quotation)
    {
        $scores = [];
        
        // 1. Team Qualification (35%)
        $qualification_score = $this->evaluate_team_qualification($quotation);
        $scores['qualification'] = $qualification_score * 0.35;
        
        // 2. Relevant Experience (30%)
        $experience_score = $this->evaluate_relevant_experience($quotation);
        $scores['experience'] = $experience_score * 0.30;
        
        // 3. Team Structure (20%)
        $structure_score = $this->evaluate_team_structure($quotation);
        $scores['structure'] = $structure_score * 0.20;
        
        // 4. Key Expertise (15%)
        $expertise_score = $this->evaluate_key_expertise($quotation);
        $scores['expertise'] = $expertise_score * 0.15;
        
        return array_sum($scores);
    }

    /**
     * Hitung total skor
     */
    public function calculate_total_score($quotation, $all_quotations)
    {
        // Check if this is a consultation quotation
        if ($this->is_consultation_quotation($quotation)) {
            return $this->calculate_consultation_total_score($quotation, $all_quotations);
        }
        
        // Check if this is a construction quotation
        if ($this->is_construction_quotation($quotation)) {
            return $this->calculate_construction_total_score($quotation, $all_quotations);
        }
        
        $technical_score = $this->calculate_technical_score($quotation) * 0.45;
        $financial_score = $this->calculate_financial_score($quotation, $all_quotations) * 0.35;
        $vendor_score = $this->calculate_vendor_score($quotation) * 0.20;
        
        return round($technical_score + $financial_score + $vendor_score, 2);
    }

    /**
     * Hitung total skor untuk jasa konsultasi
     */
    public function calculate_consultation_total_score($quotation, $all_quotations)
    {
        $technical_score = $this->calculate_consultation_technical_score($quotation) * 0.50;
        $financial_score = $this->calculate_consultation_financial_score($quotation, $all_quotations) * 0.25;
        $team_score = $this->calculate_consultation_team_score($quotation) * 0.25;
        
        return round($technical_score + $financial_score + $team_score, 2);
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

    /**
     * Helper method to detect consultation quotations
     */
    private function is_consultation_quotation($quotation)
    {
        return !empty($quotation->consultation_approach) || 
               !empty($quotation->team_size) || 
               !empty($quotation->team_structure);
    }

    // =====================================
    // CONSULTATION EVALUATION METHODS
    // =====================================

    /**
     * Evaluasi pendekatan metodologi untuk jasa konsultasi
     */
    private function evaluate_methodology_approach($quotation)
    {
        $score = 70; // Base score
        
        // Bonus untuk pendekatan yang jelas
        if (!empty($quotation->consultation_approach)) {
            $approach_scores = [
                'waterfall' => 85,
                'agile' => 90,
                'hybrid' => 95,
                'lean' => 85,
                'custom' => 80
            ];
            
            $score = $approach_scores[$quotation->consultation_approach] ?? 75;
        }
        
        // Bonus untuk dokumentasi metodologi
        if (!empty($quotation->methodology_document)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi desain solusi untuk jasa konsultasi
     */
    private function evaluate_solution_design($quotation)
    {
        $score = 75; // Base score
        
        // Evaluasi berdasarkan proposal teknis
        if (!empty($quotation->technical_proposal)) {
            $score += 15;
        }
        
        // Evaluasi berdasarkan fase layanan
        $phases = $this->get_quotation_phases($quotation);
        if (!empty($phases)) {
            $phase_count = count($phases);
            if ($phase_count >= 3 && $phase_count <= 6) {
                $score += 10; // Optimal phase count
            }
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi kualitas deliverable untuk jasa konsultasi
     */
    private function evaluate_deliverable_quality($quotation)
    {
        $score = 70; // Base score
        
        // Evaluasi berdasarkan detail deliverable dalam fase
        $phases = $this->get_quotation_phases($quotation);
        if (!empty($phases)) {
            $total_deliverable_length = 0;
            foreach ($phases as $phase) {
                $total_deliverable_length += strlen($phase->deliverables ?? '');
            }
            
            // Bonus untuk deliverable yang detail
            if ($total_deliverable_length > 500) {
                $score += 20;
            } elseif ($total_deliverable_length > 200) {
                $score += 10;
            }
        }
        
        // Bonus untuk proposal finansial yang lengkap
        if (!empty($quotation->financial_proposal)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi kelayakan timeline untuk jasa konsultasi
     */
    private function evaluate_timeline_feasibility($quotation)
    {
        $score = 80; // Base score
        
        // Evaluasi berdasarkan estimasi durasi
        $estimated_duration = $quotation->estimated_duration ?? 0;
        $duration_unit = $quotation->duration_unit ?? 'days';
        
        // Convert to days for comparison
        $days = $estimated_duration;
        if ($duration_unit === 'weeks') {
            $days = $estimated_duration * 7;
        } elseif ($duration_unit === 'months') {
            $days = $estimated_duration * 30;
        }
        
        // Reasonable timeline (30-180 days)
        if ($days >= 30 && $days <= 180) {
            $score += 15;
        } elseif ($days >= 14 && $days <= 365) {
            $score += 10;
        }
        
        // Bonus untuk timeline yang konsisten dengan fase
        $phases = $this->get_quotation_phases($quotation);
        if (!empty($phases)) {
            $total_phase_days = array_sum(array_column($phases, 'duration_days'));
            if (abs($total_phase_days - $days) <= 7) {
                $score += 5; // Timeline konsisten
            }
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi manajemen risiko untuk jasa konsultasi
     */
    private function evaluate_risk_management($quotation)
    {
        $score = 75; // Base score
        
        // Evaluasi berdasarkan proposal teknis (asumsi ada risk management)
        if (!empty($quotation->technical_proposal)) {
            $score += 15;
        }
        
        // Evaluasi berdasarkan pengalaman tim
        if (!empty($quotation->previous_experience)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi rincian biaya untuk jasa konsultasi
     */
    private function evaluate_cost_breakdown($quotation)
    {
        $score = 80; // Base score
        
        // Evaluasi berdasarkan fase yang detail
        $phases = $this->get_quotation_phases($quotation);
        if (!empty($phases)) {
            $phases_with_cost = array_filter($phases, function($phase) {
                return !empty($phase->cost) && $phase->cost > 0;
            });
            
            $cost_ratio = count($phases_with_cost) / count($phases);
            $score += ($cost_ratio * 15); // Bonus untuk rincian biaya per fase
        }
        
        // Bonus untuk proposal finansial yang lengkap
        if (!empty($quotation->financial_proposal)) {
            $score += 5;
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi jadwal pembayaran untuk jasa konsultasi
     */
    private function evaluate_payment_schedule($quotation)
    {
        $score = 85; // Base score
        
        // Evaluasi berdasarkan persentase pembayaran yang wajar
        $phases = $this->get_quotation_phases($quotation);
        if (!empty($phases)) {
            $total_percentage = array_sum(array_column($phases, 'payment_percentage'));
            
            if ($total_percentage >= 90 && $total_percentage <= 110) {
                $score += 10; // Persentase pembayaran yang wajar
            }
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi kualifikasi tim untuk jasa konsultasi
     */
    private function evaluate_team_qualification($quotation)
    {
        $score = 75; // Base score
        
        // Evaluasi berdasarkan ukuran tim
        $team_size = $quotation->team_size ?? 0;
        if ($team_size >= 2 && $team_size <= 10) {
            $score += 10; // Ukuran tim yang optimal
        }
        
        // Bonus untuk CV tim yang dilampirkan
        if (!empty($quotation->team_cv)) {
            $score += 15;
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi pengalaman relevan untuk jasa konsultasi
     */
    private function evaluate_relevant_experience($quotation)
    {
        $score = 70; // Base score
        
        // Evaluasi berdasarkan pengalaman yang didokumentasikan
        if (!empty($quotation->previous_experience)) {
            $experience_length = strlen($quotation->previous_experience);
            
            if ($experience_length > 500) {
                $score += 25;
            } elseif ($experience_length > 200) {
                $score += 15;
            } elseif ($experience_length > 100) {
                $score += 10;
            }
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi struktur tim untuk jasa konsultasi
     */
    private function evaluate_team_structure($quotation)
    {
        $score = 80; // Base score
        
        // Evaluasi berdasarkan struktur tim yang didokumentasikan
        if (!empty($quotation->team_structure)) {
            $structure_length = strlen($quotation->team_structure);
            
            if ($structure_length > 300) {
                $score += 15;
            } elseif ($structure_length > 150) {
                $score += 10;
            } elseif ($structure_length > 50) {
                $score += 5;
            }
        }
        
        return min(100, $score);
    }

    /**
     * Evaluasi keahlian utama untuk jasa konsultasi
     */
    private function evaluate_key_expertise($quotation)
    {
        $score = 75; // Base score
        
        // Evaluasi berdasarkan keahlian yang didokumentasikan
        if (!empty($quotation->key_expertise)) {
            $expertise_length = strlen($quotation->key_expertise);
            
            if ($expertise_length > 400) {
                $score += 20;
            } elseif ($expertise_length > 200) {
                $score += 15;
            } elseif ($expertise_length > 100) {
                $score += 10;
            }
        }
        
        return min(100, $score);
    }

    /**
     * Helper method untuk mendapatkan fase quotation
     */
    private function get_quotation_phases($quotation)
    {
        if (!isset($quotation->id_quotation)) {
            return [];
        }
        
        $this->db->where('id_quotation', $quotation->id_quotation);
        $this->db->order_by('phase_order', 'ASC');
        return $this->db->get('vendor_quotation_services')->result();
    }

    // =====================================
    // CONSTRUCTION EVALUATION METHODS
    // =====================================

    /**
     * Helper method to detect construction quotations
     */
    private function is_construction_quotation($quotation)
    {
        // Check if this is a construction service by looking at tender type
        return !empty($quotation->jenis_pengadaan) && 
               ($quotation->jenis_pengadaan === 'jasa_konstruksi' || 
                $quotation->jenis_pengadaan === 'jasa_kontruksi');
    }

    /**
     * Hitung skor teknis untuk jasa konstruksi
     */
    public function calculate_construction_technical_score($quotation)
    {
        $scores = [];
        
        // 1. Construction Method Score (25%)
        $method_score = $this->evaluate_construction_method($quotation);
        $scores['method'] = $method_score * 0.25;
        
        // 2. Design Quality Score (20%)
        $design_score = $this->evaluate_construction_design($quotation);
        $scores['design'] = $design_score * 0.20;
        
        // 3. Material Specification Score (20%)
        $material_score = $this->evaluate_material_specification($quotation);
        $scores['material'] = $material_score * 0.20;
        
        // 4. Safety Compliance Score (15%)
        $safety_score = $this->evaluate_safety_compliance($quotation);
        $scores['safety'] = $safety_score * 0.15;
        
        // 5. Construction Timeline Score (10%)
        $timeline_score = $this->evaluate_construction_timeline($quotation);
        $scores['timeline'] = $timeline_score * 0.10;
        
        // 6. Environmental Compliance Score (10%)
        $env_score = $this->evaluate_environmental_compliance($quotation);
        $scores['environment'] = $env_score * 0.10;
        
        return array_sum($scores);
    }

    /**
     * Hitung skor perusahaan untuk jasa konstruksi
     */
    public function calculate_construction_company_score($quotation)
    {
        $scores = [];
        
        // 1. Construction Experience (30%)
        $experience_score = $this->evaluate_construction_experience($quotation);
        $scores['experience'] = $experience_score * 0.30;
        
        // 2. Technical Capability (25%)
        $capability_score = $this->evaluate_technical_capability($quotation);
        $scores['capability'] = $capability_score * 0.25;
        
        // 3. Equipment Resources (20%)
        $equipment_score = $this->evaluate_equipment_resources($quotation);
        $scores['equipment'] = $equipment_score * 0.20;
        
        // 4. Certification & License (15%)
        $cert_score = $this->evaluate_certification_license($quotation);
        $scores['certification'] = $cert_score * 0.15;
        
        // 5. Quality Assurance (10%)
        $quality_score = $this->evaluate_quality_assurance($quotation);
        $scores['quality'] = $quality_score * 0.10;
        
        return array_sum($scores);
    }

    /**
     * Hitung total skor untuk jasa konstruksi
     */
    public function calculate_construction_total_score($quotation, $all_quotations)
    {
        $technical_score = $this->calculate_construction_technical_score($quotation) * 0.50;
        $financial_score = $this->calculate_financial_score($quotation, $all_quotations) * 0.25;
        $company_score = $this->calculate_construction_company_score($quotation) * 0.25;
        
        return round($technical_score + $financial_score + $company_score, 2);
    }

    // Individual evaluation methods for construction

    private function evaluate_construction_method($quotation)
    {
        $score = 60; // Base score
        
        // Technical proposal quality
        if (!empty($quotation->technical_proposal)) {
            $score += 20;
        }
        
        // Methodology description
        if (!empty($quotation->methodology_document)) {
            $score += 15;
        }
        
        // Construction approach detail
        if (!empty($quotation->technical_notes) && strlen($quotation->technical_notes) > 200) {
            $score += 5;
        }
        
        return min(100, $score);
    }

    private function evaluate_construction_design($quotation)
    {
        $score = 65; // Base score
        
        // Design documentation
        if (!empty($quotation->technical_proposal)) {
            $score += 15;
        }
        
        // Supporting documents
        if (!empty($quotation->supporting_docs)) {
            $score += 10;
        }
        
        // Technical specifications detail
        if (!empty($quotation->technical_notes)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    private function evaluate_material_specification($quotation)
    {
        $score = 70; // Base score
        
        // Material list/specifications
        if (!empty($quotation->technical_proposal)) {
            $score += 15;
        }
        
        // Quality certificates for materials
        if (!empty($quotation->supporting_docs)) {
            $score += 10;
        }
        
        // Detailed material breakdown
        if (!empty($quotation->technical_notes) && strlen($quotation->technical_notes) > 150) {
            $score += 5;
        }
        
        return min(100, $score);
    }

    private function evaluate_safety_compliance($quotation)
    {
        $score = 75; // Base score
        
        // Safety plan/documentation
        if (!empty($quotation->supporting_docs)) {
            $score += 15;
        }
        
        // Safety certifications
        if (!empty($quotation->technical_proposal)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    private function evaluate_construction_timeline($quotation)
    {
        $score = 80; // Base score
        
        // Timeline documentation
        if (!empty($quotation->technical_proposal)) {
            $score += 10;
        }
        
        // Detailed project schedule
        if (!empty($quotation->technical_notes)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    private function evaluate_environmental_compliance($quotation)
    {
        $score = 75; // Base score
        
        // Environmental impact assessment
        if (!empty($quotation->supporting_docs)) {
            $score += 15;
        }
        
        // Environmental management plan
        if (!empty($quotation->technical_proposal)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    private function evaluate_construction_experience($quotation)
    {
        $score = 70; // Base score
        
        // Portfolio/previous projects
        if (!empty($quotation->previous_experience)) {
            $exp_length = strlen($quotation->previous_experience);
            if ($exp_length > 500) {
                $score += 20;
            } elseif ($exp_length > 200) {
                $score += 15;
            } elseif ($exp_length > 100) {
                $score += 10;
            }
        }
        
        // Supporting documentation
        if (!empty($quotation->supporting_docs)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    private function evaluate_equipment_resources($quotation)
    {
        $score = 75; // Base score
        
        // Equipment list/inventory
        if (!empty($quotation->technical_proposal)) {
            $score += 15;
        }
        
        // Equipment certificates/specifications
        if (!empty($quotation->supporting_docs)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    private function evaluate_certification_license($quotation)
    {
        $score = 70; // Base score
        
        // Construction licenses
        if (!empty($quotation->supporting_docs)) {
            $score += 20;
        }
        
        // Professional certifications
        if (!empty($quotation->technical_proposal)) {
            $score += 10;
        }
        
        return min(100, $score);
    }

    private function evaluate_quality_assurance($quotation)
    {
        $score = 80; // Base score
        
        // Quality management system
        if (!empty($quotation->technical_proposal)) {
            $score += 10;
        }
        
        // Quality documentation
        if (!empty($quotation->supporting_docs)) {
            $score += 10;
        }
        
        return min(100, $score);
    }
}