<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$autoload['packages'] = array();
$autoload['libraries'] = array('database', 'session', 'form_validation');
$autoload['drivers'] = array();
$autoload['helper'] = array('url', 'form', 'rbac');
$autoload['config'] = array();
$autoload['language'] = array();
$autoload['model'] = array('Rbac_model');
