<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------
| AUTO-LOADER
| -------------------------------------------------------------------
| Library dan helper di bawah ini dimuat otomatis di setiap request,
| sehingga tidak perlu dipanggil ulang di setiap controller.
*/
$autoload['packages']  = array();
$autoload['libraries'] = array('database', 'session', 'form_validation');
$autoload['drivers']   = array();
$autoload['helper']    = array('url', 'form', 'html', 'format');
$autoload['config']    = array();
$autoload['language']  = array();
$autoload['model']     = array();
