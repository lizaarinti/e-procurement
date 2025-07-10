<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
|--------------------------------------------------------------------------
| Email Configuration
|--------------------------------------------------------------------------
|
| Email configuration for E-Procurement BTM system
| Configure the email settings below according to your server setup
|
*/

// Email Protocol (mail, sendmail, smtp)
$config['protocol'] = 'smtp';

// SMTP Server Configuration
$config['smtp_host'] = 'smtp.hostinger.com';
$config['smtp_user'] = 'hello@baharihari.com';  // Change to your email
$config['smtp_pass'] = 'Seni@ti12345';  // Change to your app password
$config['smtp_port'] = 587;
$config['smtp_crypto'] = 'tls';  // tls for port 587

// Email Format
$config['mailtype'] = 'html';
$config['charset'] = 'utf-8';
$config['newline'] = "\r\n";
$config['wordwrap'] = TRUE;

// Email From Settings
$config['from_email'] = 'hello@baharihari.com';
$config['from_name'] = 'E-Procurement BTM';

// Reply To Settings
$config['reply_to_email'] = 'hello@baharihari.com';
$config['reply_to_name'] = 'Procurement BTM';

// Email Settings
$config['validate'] = TRUE;
$config['priority'] = 3;  // 1 = highest, 5 = lowest
$config['crlf'] = "\r\n";
$config['smtp_timeout'] = 30;

// Email Template Settings
$config['email_template_path'] = APPPATH . 'views/emails/';
$config['email_logo_url'] = 'assets/images/logo-btm.png'; // Will be processed later with base_url()
$config['company_name'] = 'Bank Tabungan Mandiri';
$config['company_address'] = 'Jl. Surya Sumantri No. 61, Bandung';
$config['company_phone'] = '(022) 2789-0000';
$config['company_website'] = 'www.btm.com';