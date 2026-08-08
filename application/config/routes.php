<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING — AthenaOS v2.0
| -------------------------------------------------------------------------
*/
$route['default_controller']   = 'landing/Landing';
$route['404_override']         = '';
$route['translate_uri_dashes'] = FALSE;

// ── AthenaOS HMVC Module Routes ─────────────────────────────
$route['landing']              = 'landing/Landing';
$route['landing/(.*)']         = 'landing/Landing/$1';

$route['auth']                 = 'auth/Auth';
$route['auth/(.*)']            = 'auth/Auth/$1';

$route['dashboard']            = 'dashboard/Dashboard';
$route['dashboard/(.*)']       = 'dashboard/Dashboard/$1';

$route['academic']             = 'academic/Academic';
$route['academic/(.*)']        = 'academic/Academic/$1';

$route['career']               = 'career/Career';
$route['career/(.*)']          = 'career/Career/$1';

$route['reputation']           = 'reputation/Reputation';
$route['reputation/(.*)']      = 'reputation/Reputation/$1';

$route['energy']               = 'energy/Energy';
$route['energy/(.*)']          = 'energy/Energy/$1';

$route['intelligence']         = 'intelligence/Intelligence';
$route['intelligence/(.*)']    = 'intelligence/Intelligence/$1';

$route['search']               = 'search/Search';
$route['search/(.*)']          = 'search/Search/$1';

$route['settings']             = 'settings/Settings';
$route['settings/(.*)']        = 'settings/Settings/$1';
