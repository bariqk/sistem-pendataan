<?php
defined('BASEPATH') OR exit('No direct script access allowed');


$route['default_controller'] = 'LandingPage';
$route['dashboard'] = 'Admin';
$route['admin'] = 'Auth';
$route['profil_admin'] = 'Admin/edit_profile';
$route['login_user'] = 'Auth/login_user';
$route['register'] = 'Auth/register';
$route['user'] = 'Admin/user';
$route['form'] = 'Form/index';
$route['edit_profile'] = 'Admin/edit_profile';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;
