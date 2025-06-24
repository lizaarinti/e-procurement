<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daftar_vendor extends CI_Controller
{
    public $data = [];

    public function __construct()
    {
        parent::__construct();
        is_logged_in();
        $this->load->model('M_DaftarVendor');
        $this->load->model('App');
    }

    private function blocked()
    {
        $this->data['title'] = 'Page Is Blocked';
        $this->load->view('admin/auth/blocked', $this->data);
    }

    public function index()
    {
        $data['title']  = 'Daftar Vendor';
        $data['app']    = $this->App->aplikasi();
        $data['m']      = 'Master Vendor';
        $data['ml']     = 'Daftar Vendor';

        $this->template->load('templates/master', 'admin/daftar_vendor/list_daftar_vendor', $data);
    }

    public function ajax_list()
    {
        $list = $this->M_DaftarVendor->get_datatables();
        $data = array();
        $no = $_POST['start'];

        foreach ($list as $vendor) {
            $no++;
            $row = array();

            // Kolom sesuai dengan header table di view
            $row[] = $no; // No

            // Action buttons
            $row[] = '<div class="btn-group" role="group">
                        <button type="button" class="btn btn-sm btn-info" onclick="view_vendor(' . $vendor->id_vendor . ')">
                            <i class="fa fa-eye"></i> View
                        </button>
                        <button type="button" class="btn btn-sm btn-success" onclick="approve_vendor(' . $vendor->id_vendor . ')">
                            <i class="fa fa-check"></i> Approve
                        </button>
                        <button type="button" class="btn btn-sm btn-danger" onclick="reject_vendor(' . $vendor->id_vendor . ')">
                            <i class="fa fa-times"></i> Reject
                        </button>
                    </div>';

            // Status dengan badge - menggunakan registration_status
            $status_badge = '';
            switch ($vendor->registration_status) {
                case 'pending':
                    $status_badge = '<span class="badge badge-warning">Pending</span>';
                    break;
                case 'active':
                    $status_badge = '<span class="badge badge-success">Active</span>';
                    break;
                case 'rejected':
                    $status_badge = '<span class="badge badge-danger">Rejected</span>';
                    break;
                case 'suspended':
                    $status_badge = '<span class="badge badge-dark">Suspended</span>';
                    break;
                default:
                    $status_badge = '<span class="badge badge-info">New</span>';
            }
            $row[] = $status_badge; // Status

            $row[] = $vendor->company_name ?? 'N/A'; // Vendor
            $row[] = $vendor->business_category ?? 'N/A'; // Jenis Vendor (business_category)
            $row[] = date('d-m-Y', strtotime($vendor->created_at)); // Tanggal Bergabung (created_at)
            $row[] = ($vendor->contact_person ?? 'N/A') . '<br>' . ($vendor->phone ?? 'N/A'); // Kontak
            $row[] = $vendor->rejection_reason ?? '-'; // Catatan (rejection_reason)

            $data[] = $row;
        }

        $output = array(
            "draw" => $_POST['draw'],
            "recordsTotal" => $this->M_DaftarVendor->count_all(),
            "recordsFiltered" => $this->M_DaftarVendor->count_filtered(),
            "data" => $data,
        );

        echo json_encode($output);
    }

    public function approve($id)
    {
        $data = array(
            'registration_status' => 'active',
            'approved_by' => $this->session->userdata('id_user'), // atau sesuaikan dengan session
            'approved_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => null // clear rejection reason
        );

        $update = $this->M_DaftarVendor->update($id, $data);

        if ($update) {
            $response = array(
                'status' => true,
                'message' => 'Vendor berhasil di-approve'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Gagal approve vendor'
            );
        }

        echo json_encode($response);
    }

    public function reject($id)
    {
        $rejection_reason = $this->input->post('rejection_reason');

        $data = array(
            'registration_status' => 'rejected',
            'approved_by' => $this->session->userdata('id_user'), // atau sesuaikan dengan session
            'approved_date' => date('Y-m-d H:i:s'),
            'rejection_reason' => $rejection_reason
        );

        $update = $this->M_DaftarVendor->update($id, $data);

        if ($update) {
            $response = array(
                'status' => true,
                'message' => 'Vendor berhasil di-reject'
            );
        } else {
            $response = array(
                'status' => false,
                'message' => 'Gagal reject vendor'
            );
        }

        echo json_encode($response);
    }

    public function get_by_id($id)
    {
        $vendor = $this->M_DaftarVendor->get_by_id($id);
        echo json_encode($vendor);
    }
}