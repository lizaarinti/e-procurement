<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Template {
    
                
		var $template_data = array();
		
		function set($name, $value)
		{
			$this->template_data[$name] = $value;
		}
	
		function load($template = '', $view = '' , $view_data = array(), $return = FALSE)
		{               
			$this->CI =& get_instance();
			
			// Normalize path for Windows compatibility
			$view = str_replace('\\', '/', $view);
			$template = str_replace('\\', '/', $template);
			
			// Debug logging
			log_message('debug', 'Template::load - Loading view: ' . $view);
			log_message('debug', 'Template::load - Using template: ' . $template);
			
			try {
				$this->set('contents', $this->CI->load->view($view, $view_data, TRUE));			
				return $this->CI->load->view($template, $this->template_data, $return);
			} catch (Exception $e) {
				log_message('error', 'Template::load - Error: ' . $e->getMessage());
				show_error('Error loading view: ' . $view . ' - ' . $e->getMessage());
			}
		}
}



/* End of file Template.php */
/* Location: ./system/application/libraries/Template.php */