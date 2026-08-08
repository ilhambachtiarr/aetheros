<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING — AthenaOS v2.0
| -------------------------------------------------------------------------
*/
$route['default_controller']   = 'landing';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

// ── AthenaOS HMVC Module Routes ─────────────────────────────
$route['landing']              = 'landing/landing';
$route['landing/(.*)']         = 'landing/landing/$1';

$route['auth']                 = 'auth/auth';
$route['auth/(.*)']            = 'auth/auth/$1';

$route['dashboard']            = 'dashboard/dashboard';
$route['dashboard/(.*)']       = 'dashboard/dashboard/$1';

$route['academic']             = 'academic/academic';
$route['academic/(.*)']        = 'academic/academic/$1';

$route['career']               = 'career/career';
$route['career/(.*)']          = 'career/career/$1';

$route['reputation']           = 'reputation/reputation';
$route['reputation/(.*)']      = 'reputation/reputation/$1';

$route['energy']               = 'energy/energy';
$route['energy/(.*)']          = 'energy/energy/$1';

$route['intelligence']         = 'intelligence/intelligence';
$route['intelligence/(.*)']    = 'intelligence/intelligence/$1';

$route['search']               = 'search/search';
$route['search/(.*)']          = 'search/search/$1';

$route['settings']             = 'settings/settings';
$route['settings/(.*)']        = 'settings/settings/$1';
