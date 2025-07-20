<?php
defined('BASEPATH') or exit('No direct script access allowed');

// Purchase Order routes (Admin)
$route['purchase_order'] = 'purchase_order/index';
$route['purchase_order/ajax_list'] = 'purchase_order/ajax_list';
$route['purchase_order/detail/(:num)'] = 'purchase_order/detail/$1';
$route['purchase_order/create_from_quotation/(:num)'] = 'purchase_order/create_from_quotation/$1';
$route['purchase_order/update_status/(:num)'] = 'purchase_order/update_status/$1';
$route['purchase_order/send_to_vendor/(:num)'] = 'purchase_order/send_to_vendor/$1';
$route['purchase_order/process_approval/(:num)'] = 'purchase_order/process_approval/$1';
$route['purchase_order/upload_document/(:num)'] = 'purchase_order/upload_document/$1';

// Vendor Purchase Order routes
$route['vendor_po'] = 'vendor_po/index';
$route['vendor_po/ajax_list'] = 'vendor_po/ajax_list';
$route['vendor_po/detail/(:num)'] = 'vendor_po/detail/$1';
$route['vendor_po/acknowledge/(:num)'] = 'vendor_po/acknowledge/$1';
$route['vendor_po/update_delivery/(:num)'] = 'vendor_po/update_delivery/$1';
$route['vendor_po/upload_document/(:num)'] = 'vendor_po/upload_document/$1';

// Vendor SPK routes
$route['vendor_spk'] = 'vendor/spk';
$route['vendor/spk'] = 'vendor/spk';
$route['vendor/download_spk/(:any)'] = 'vendor/download_spk/$1';

// Vendors SPK routes (new structure)
$route['vendors/spk'] = 'vendor/spk';
$route['vendors/download_spk/(:any)'] = 'vendor/download_spk/$1';
$route['vendors/get_all_spk'] = 'vendor/get_all_spk';

// Daftar Vendor routes
$route['daftar_vendor'] = 'daftar_vendor/index';
$route['daftar_vendor/ajax_list'] = 'daftar_vendor/ajax_list';
$route['daftar_vendor/get_by_id/(:num)'] = 'daftar_vendor/get_by_id/$1';
$route['daftar_vendor/approve_vendor/(:num)'] = 'daftar_vendor/approve_vendor/$1';
$route['daftar_vendor/reject_vendor/(:num)'] = 'daftar_vendor/reject_vendor/$1';
$route['daftar_vendor/get_vendor_documents/(:num)'] = 'daftar_vendor/get_vendor_documents/$1';
$route['daftar_vendor/download_document/(:num)'] = 'daftar_vendor/download_document/$1';

// Direct vendor_quotation routes (high priority)
$route['vendor_quotation'] = 'vendor_quotation/index';
$route['vendor_quotation/ajax_list'] = 'vendor_quotation/ajax_list';
$route['vendor_quotation/ajax_list_items'] = 'vendor_quotation/ajax_list_items';
$route['vendor_quotation/update/(:num)'] = 'vendor_quotation/update/$1';
$route['vendor_quotation/create/(:num)'] = 'vendor_quotation/create/$1';
$route['vendor_quotation/store/(:num)'] = 'vendor_quotation/store/$1';
$route['vendor_quotation/submit/(:num)'] = 'vendor_quotation/submit/$1';

// Vendor negotiation routes
$route['vendor_negotiation'] = 'vendor_negotiation/index';
$route['vendor_negotiation/detail/(:any)'] = 'vendor_negotiation/detail/$1';
$route['vendor_negotiation/round_detail/(:any)'] = 'vendor_negotiation/round_detail/$1';
$route['vendor_negotiation/response_history/(:any)'] = 'vendor_negotiation/response_history/$1';
$route['vendor_negotiation/respond_invitation'] = 'vendor_negotiation/respond_invitation';
$route['vendor_negotiation/submit_response'] = 'vendor_negotiation/submit_response';
$route['vendor_negotiation/send_message'] = 'vendor_negotiation/send_message';
$route['vendor_negotiation/send_clarification'] = 'vendor_negotiation/send_clarification';
$route['vendor_negotiation/get_messages/(:any)'] = 'vendor_negotiation/get_messages/$1';
$route['vendor_negotiation/mark_messages_read/(:any)'] = 'vendor_negotiation/mark_messages_read/$1';

// Admin tender negotiation routes
$route['tender_negotiation'] = 'tender_negotiation/index';
$route['tender_negotiation/detail/(:any)'] = 'tender_negotiation/detail/$1';
$route['tender_negotiation/round_detail/(:any)'] = 'tender_negotiation/round_detail/$1';
$route['tender_negotiation/create_round'] = 'tender_negotiation/create_round';
$route['tender_negotiation/complete_round/(:any)'] = 'tender_negotiation/complete_round/$1';
$route['tender_negotiation/extend_deadline/(:any)'] = 'tender_negotiation/extend_deadline/$1';
$route['tender_negotiation/start/(:any)'] = 'tender_negotiation/start/$1';
$route['tender_negotiation/complete/(:any)'] = 'tender_negotiation/complete/$1';
$route['tender_negotiation/set_winner'] = 'tender_negotiation/set_winner';
$route['tender_negotiation/get_participants_summary/(:any)'] = 'tender_negotiation/get_participants_summary/$1';
$route['tender_negotiation/upload_document'] = 'tender_negotiation/upload_document';
$route['tender_negotiation/get_documents/(:any)'] = 'tender_negotiation/get_documents/$1';
$route['tender_negotiation/download_document/(:any)'] = 'tender_negotiation/download_document/$1';

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/user_guide/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'auth';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Member shop
$route['setting-app']                    = 'settingApp';
$route['setting-app/insert']            = 'settingApp/insert';
$route['setting-app/update']            = 'settingApp/ajax_update';
$route['setting-app/delete']            = 'settingApp/delete';
$route['setting-app/id']                = 'settingApp/get_by_id';
$route['setting-app/get-id/(:any)']        = 'settingApp/get_by_id/$1';

// Public Tender Routes
$route['tender'] = 'public_tender/index';
$route['tender-portal'] = 'public_tender/index';
$route['public-tender'] = 'public_tender/index';


// Vendors Tender Routes
$route['vendors/tender'] = 'vendor_tender/index';
$route['vendors/tender/list'] = 'vendor_tender/index';
$route['vendors/tender/ajax_list'] = 'vendor_tender/ajax_list';
$route['vendors/tender/detail/(:num)'] = 'vendor_tender/detail/$1';

// Direct Vendor Tender Controller Routes (for cases where vendors/tender URL structure conflicts)
$route['vendor_tender'] = 'vendor_tender/index';
$route['vendor_tender/index'] = 'vendor_tender/index';
$route['vendor_tender/ajax_list'] = 'vendor_tender/ajax_list';
$route['vendor_tender/detail/(:num)'] = 'vendor_tender/detail/$1';

// Vendors Quotation Routes (untuk masa depan)
$route['vendors/quotation'] = 'vendor_quotation/index';
$route['vendors/quotation/create/(:num)'] = 'vendor_quotation/create/$1';
$route['vendors/quotation/edit/(:num)'] = 'vendor_quotation/edit/$1';
$route['vendors/quotation/submit/(:num)'] = 'vendor_quotation/submit/$1';


// Vendors Dashboard Routes
$route['vendors'] = 'Vendor/dashboard';
$route['vendors/dashboard'] = 'Vendor/dashboard';
$route['vendors/profile'] = 'Vendor/profile';
$route['vendors/register'] = 'Vendor/register';
$route['vendors/complete_profile'] = 'Vendor/complete_profile';
$route['vendors/process_registration'] = 'Vendor/process_registration';
$route['vendors/submit_quotation/(:num)'] = 'vendor_tender/submit_quotation/$1';

// Vendors Quotation Routes - Updated and Complete
$route['vendors/quotation'] = 'vendor_quotation/index';
$route['vendors/quotation/ajax_list'] = 'vendor_quotation/ajax_list';
$route['vendors/quotation/ajax_stats'] = 'vendor_quotation/ajax_stats';
$route['vendors/quotation/create/(:num)'] = 'vendor_quotation/create/$1';
$route['vendors/quotation/store/(:num)'] = 'vendor_quotation/store/$1';
$route['vendors/quotation/edit/(:num)'] = 'vendor_quotation/edit/$1';
$route['vendors/quotation/submit/(:num)'] = 'vendor_quotation/submit/$1';
$route['vendors/quotation/withdraw/(:num)'] = 'vendor_quotation/withdraw/$1';
$route['vendors/quotation/detail/(:num)'] = 'vendor_quotation/detail/$1';

// Routes moved to top for priority

// Update existing vendors tender routes untuk redirect ke quotation
$route['vendors/tender/submit_quotation/(:num)'] = 'vendor_tender/submit_quotation/$1';



// Admin Quotation Management Routes
$route['quotation'] = 'quotation/index';
$route['quotation/list'] = 'quotation/index';
$route['quotation/ajax_list'] = 'quotation/ajax_list';
$route['quotation/detail/(:num)'] = 'quotation/detail/$1';
$route['quotation/evaluate'] = 'quotation/evaluate';
$route['quotation/set_winner'] = 'quotation/set_winner';
$route['quotation/export'] = 'quotation/export_excel';
$route['quotation/create_po_from_quotation/(:num)'] = 'quotation/create_po_from_quotation/$1';
$route['quotation/create_po_from_quotation'] = 'quotation/create_po_from_quotation';

// Admin Quotation Management (with admin prefix)
$route['admin/quotation'] = 'quotation/index';
$route['admin/quotation/list'] = 'quotation/index';
$route['admin/quotation/ajax_list'] = 'quotation/ajax_list';
$route['admin/quotation/detail/(:num)'] = 'quotation/detail/$1';
$route['admin/quotation/evaluate'] = 'quotation/evaluate';
$route['admin/quotation/set_winner'] = 'quotation/set_winner';
$route['admin/quotation/export'] = 'quotation/export_excel';

// Admin Tender Management Routes
$route['admin_tender'] = 'admin_tender/index';
$route['admin_tender/ajax_list'] = 'admin_tender/ajax_list';
$route['admin_tender/detail/(:num)'] = 'admin_tender/detail/$1';
$route['admin_tender/edit_deadline/(:num)'] = 'admin_tender/edit_deadline/$1';
$route['admin_tender/update_deadline'] = 'admin_tender/update_deadline';
$route['admin_tender/quick_edit_deadline'] = 'admin_tender/quick_edit_deadline';
$route['admin_tender/publish/(:num)'] = 'admin_tender/publish/$1';
$route['admin_tender/cancel/(:num)'] = 'admin_tender/cancel/$1';
$route['admin_tender/test_actions'] = 'admin_tender/test_actions';
$route['admin_tender/debug_db'] = 'admin_tender/debug_db';

// Tender Evaluation Routes
$route['tender_evaluation'] = 'tender_evaluation/index';
$route['tender_evaluation/dashboard/(:num)'] = 'tender_evaluation/dashboard/$1';
$route['tender_evaluation/detail/(:num)'] = 'tender_evaluation/detail/$1';
$route['tender_evaluation/comparison/(:num)'] = 'tender_evaluation/comparison/$1';
$route['tender_evaluation/export_excel/(:num)'] = 'tender_evaluation/export_excel/$1';
$route['tender_evaluation/ajax_recalculate/(:num)'] = 'tender_evaluation/ajax_recalculate/$1';
$route['tender_evaluation/save_decision'] = 'tender_evaluation/save_decision';

// Member shop
// $route['rekening-toko']						= 'admin/rekening_toko';
// $route['brekening-toko/insert']				= 'admin/rekening_toko/insert';
// $route['brekening-toko/update']				= 'admin/rekening_toko/update';
// $route['brekening-toko/delete']				= 'admin/rekening_toko/delete';
// $route['brekening-toko/get-id/(:any)']		= 'admin/rekening_toko/get_by_id/$1';
