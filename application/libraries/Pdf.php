<?php
defined('BASEPATH') OR exit('No direct script access allowed');

require_once(dirname(__FILE__) . '/dompdf/autoload.inc.php');

class Pdf
{
    function createPDF($html, $filename='', $download=TRUE, $paper='A4', $orientation='P'){
        $dompdf = new Dompdf\Dompdf();
        $dompdf->load_html($html);
        $dompdf->set_paper($paper, $orientation);
        $dompdf->render();
        if($download)
            $dompdf->stream($filename.'.pdf', array('Attachment' => 1));
        else
            $dompdf->stream($filename.'.pdf', array('Attachment' => 0));
    }
    
    function create($html, $filepath, $download=FALSE, $paper='A4', $orientation='P'){
        try {
            $dompdf = new Dompdf\Dompdf();
            
            // Configure DomPDF options
            $dompdf->set_option('enable_php', true);
            $dompdf->set_option('enable_remote', true);
            $dompdf->set_option('font_dir', dirname(__FILE__) . '/dompdf/lib/fonts/');
            $dompdf->set_option('font_cache', dirname(__FILE__) . '/dompdf/lib/fonts/');
            $dompdf->set_option('temp_dir', sys_get_temp_dir());
            $dompdf->set_option('chroot', dirname(__FILE__) . '/dompdf/');
            $dompdf->set_option('log_output_file', false);
            $dompdf->set_option('enable_font_subsetting', false);
            
            $dompdf->load_html($html);
            $dompdf->set_paper($paper, $orientation);
            $dompdf->render();
            
            if($download) {
                // Stream for download
                $filename = basename($filepath, '.pdf');
                $dompdf->stream($filename.'.pdf', array('Attachment' => 1));
                return true;
            } else {
                // Save to file
                $output = $dompdf->output();
                $result = file_put_contents($filepath, $output);
                return $result !== false;
            }
        } catch (Exception $e) {
            error_log('PDF creation error: ' . $e->getMessage());
            return false;
        }
    }
}

/* End of file Mypdf.php */
/* Location: ./application/libraries/Mypdf.php */

   

  