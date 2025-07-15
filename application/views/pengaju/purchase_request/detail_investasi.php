<div class="modal fade" id="modal_detail_investasi" tabindex="-1" role="dialog" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow">
            <div class="modal-header bg-primary">
                <h5 class="modal-title text-white"><i class="fe-file-text"></i> Detail Purchase Request Investasi</h5>
                <button type="button" class="close text-white" data-dismiss="modal"><span>&times;</span></button>
            </div>

            <div class="modal-body">
                <div class="card border-light shadow-sm">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table table-centered table-borderless mt-2" style="font-weight: normal">
                                        <tbody class="bg-light">
                                            <tr><td colspan="6"><strong>Data Pengajuan Pembelian Investasi</strong></td></tr>
                                        </tbody>
                                        <tbody>
                                            <tr><td>Perusahaan</td><td>:</td><td id="detail_perusahaan"></td><td>Direktur</td><td>:</td><td id="detail_direktur"></td></tr>
                                            <tr><td>NIK</td><td>:</td><td id="detail_nik"></td><td>Investasi</td><td>:</td><td id="detail_investasi"></td></tr>
                                            <tr><td>Sifat</td><td>:</td><td id="detail_sifat"></td><td>Nilai Investasi</td><td>:</td><td id="detail_nilai_investasi"></td></tr>
                                            <tr><td>Wilayah Operasi</td><td>:</td><td id="detail_wilayah_operasi"></td><td>Unit Bisnis</td><td>:</td><td id="detail_unit_bisnis"></td></tr>
                                            <tr><td>Justifikasi</td><td>:</td><td id="detail_justifikasi"></td><td>Pajak</td><td>:</td><td id="detail_pajak"></td></tr>
                                            <tr><td>Unit Layanan</td><td>:</td><td id="detail_unit_layanan"></td><td>Tahun Anggaran</td><td>:</td><td id="detail_tahun_anggaran"></td></tr>
                                            <tr><td>File FS</td><td>:</td><td id="detail_file_fs"></td><td>Equity</td><td>:</td><td id="detail_equity"></td></tr>
                                            <tr><td>Kurs</td><td>:</td><td id="detail_kurs"></td><td>Interest Rate</td><td>:</td><td id="detail_interest_rate"></td></tr>
                                            <tr><td>Usia Ekonomis</td><td>:</td><td id="detail_usia_ekonomis"></td><td>Company Tax</td><td>:</td><td id="detail_company_tax"></td></tr>
                                            <tr><td>Waktu Pengerjaan</td><td>:</td><td id="detail_waktu_pengerjaan"></td><td>Bagian</td><td>:</td><td id="detail_bagian"></td></tr>
                                            <tr><td>Mata Anggaran</td><td>:</td><td id="detail_mata_anggaran"></td><td>PR Number</td><td>:</td><td id="detail_pr_numbers"></td></tr>
                                            <tr><td>Jenis Pengadaan</td><td>:</td><td id="detail_jenis_pengadaan"></td><td>Status</td><td>:</td><td id="detail_status"></td></tr>
                                        </tbody>

                                        <tbody class="bg-light">
                                            <tr><td colspan="6"><strong>Data Keekonomian</strong></td></tr>
                                        </tbody>
                                        <tbody>
                                            <tr><td>NPV</td><td>:</td><td id="detail_npv"></td><td>IRR</td><td>:</td><td id="detail_irr"></td></tr>
                                            <tr><td>PP</td><td>:</td><td id="detail_pp"></td><td>PI</td><td>:</td><td id="detail_pi"></td></tr>
                                            <tr><td>File Additional</td><td>:</td><td id="detail_file_additional"></td><td>File PR</td><td>:</td><td id="detail_file_pr"></td></tr>
                                            <tr><td>File Spesifikasi</td><td>:</td><td id="detail_file_spesifikasi"></td><td></td><td></td><td></td></tr>
                                        </tbody>

                                        <tbody class="bg-light">
                                            <tr><td colspan="6"><strong>Data PR Keekonomian</strong></td></tr>
                                        </tbody>
                                        <tbody>
                                            <tr><td>PR Number</td><td>:</td><td id="non_investasi_pr_number"></td><td>Jenis Pengadaan</td><td>:</td><td id="non_investasi_jenis_pengadaan"></td></tr>
                                            <tr><td>Document Date</td><td>:</td><td id="non_investasi_document_date"></td><td>Delivery Date</td><td>:</td><td id="non_investasi_delivery_date"></td></tr>
                                            <tr><td>Recepient</td><td>:</td><td id="non_investasi_recepient"></td><td>Requisitioner</td><td>:</td><td id="non_investasi_requisitioner"></td></tr>
                                            <tr><td>No Order</td><td>:</td><td id="non_investasi_no_order"></td><td>Order Text</td><td>:</td><td id="non_investasi_order_text"></td></tr>
                                            <tr></td><td>Location</td><td>:</td><td id="non_investasi_location"></td><td>Address</td><td>:</td><td id="non_investasi_address"></td></tr>

                                            <tr><td>Pemohon (Nama / NIK)</td><td>:</td><td id="non_investasi_pemohon"></td><td>Pemohon (Jabatan)</td><td>:</td><td id="non_investasi_jabatan_pemohon"></td></tr>
                                            <tr><td>Penyetuju (Nama / NIK)</td><td>:</td><td id="non_investasi_penyetuju"></td><td>Penyetuju (Jabatan)</td><td>:</td><td id="non_investasi_jabatan_penyetuju"></td></tr>
                                            <tr>
                                                <td>Rekanan</td><td>:</td><td>
                                                    <ul id="detail_investasi_rekanan" class="list-group mb-3">
                                                        <!-- Akan diisi lewat JavaScript -->
                                                    </ul>
                                                </td>
                                            </tr>
                                        </tbody>
                                    </table>
                                    <table class="table table-bordered" id="table_detail_investasi_items">
                                        <thead class="thead-light">
                                        <tr>
                                            <th>Item</th>
                                            <th>Material Number</th>
                                            <th>Description</th>
                                            <th>Qty</th>
                                            <th>Unit</th>
                                            <th>Price</th>
                                            <th>Currency</th>
                                            <th>Keterangan</th>
                                        </tr>
                                        </thead>
                                        <tbody></tbody>
                                    </table>
                                    
                                    <!-- Procurement Type Specific Details -->
                                    <div id="detail_procurement_specific" class="mt-3">
                                        <!-- Will be populated by JavaScript based on procurement type -->
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-danger" data-dismiss="modal"><i class="fe-x-circle"></i> Tutup</button>
            </div>
        </div>
    </div>
</div>
