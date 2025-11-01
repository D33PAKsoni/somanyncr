<?php
defined('BASEPATH') OR exit('No direct script access allowed');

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
$route['default_controller'] = 'web';

$route['404_override'] = '';
$route['course/(:any)'] = 'web/course/$1';
$route['translate_uri_dashes'] = FALSE;
$route['privacy_policy'] = 'web/privacy_policy';
$route['terms_conditions'] = 'web/terms_conditions';
// $route['gallery'] = 'web/gallery';
$route['gallery/(:any)'] = 'web/gallery/$1';
$route['notif'] = 'web/notif';
$route['contact'] = 'web/contact';
$route['about'] = 'web/about';
$route['vision'] = 'web/vision';
$route['board'] = 'web/board';
$route['approvals'] = 'web/approvals';
$route['message'] = 'web/message';



$route['honored'] = 'web/honored';
$route['location'] = 'web/location';
$route['placement'] = 'web/placement';
$route['infrastructure'] = 'web/infrastructure';
$route['hostel'] = 'web/hostel';
$route['studentlife'] = 'web/studentlife';
$route['career'] = 'web/career';
$route['admission'] = 'web/admission';
$route['feedback'] = 'web/feedback';
$route['scholarship'] = 'web/scholarship';
$route['brochure'] = 'web/brochure';
$route['workshops'] = 'web/workshops';
$route['visits'] = 'web/visits';
$route['industyprogram'] = 'web/industyprogram';

$route['admin/login'] = 'AdminAuth/login';
$route['admin/logout'] = 'AdminAuth/logout';
$route['admin/dashboard'] = 'Admin/index';
$route['admin'] = 'Admin/index';



$route['grievance'] = 'grievance/index';
$route['grievance/view_details/(:num)'] = 'grievance/view_details/$1';
$route['grievance/filter'] = 'grievance/filter';

$route['grievance/submit'] = 'grievance/submit';
$route['grievance/track'] = 'grievance/track';
$route['grievance/check-status'] = 'grievance/check_status';


$route['feedback'] = 'feedback/index';
$route['feedback/submit'] = 'feedback/submit';
$route['feedback/success/(:any)'] = 'feedback/success/$1';
$route['feedback/track'] = 'feedback/track';
$route['feedback/check_status'] = 'feedback/check_status';


$route['admin/dashboard'] = 'admin_dashboard/index';
$route['admin/dashboard/grievances'] = 'admin_dashboard/grievances';
$route['admin/dashboard/grievances/(:num)'] = 'admin_dashboard/grievances/$1';
$route['admin/dashboard/feedbacks'] = 'admin_dashboard/feedbacks';
$route['admin/dashboard/feedbacks/(:num)'] = 'admin_dashboard/feedbacks/$1';
$route['admin/dashboard/suggestions'] = 'admin_dashboard/suggestions';
$route['admin/dashboard/suggestions/(:num)'] = 'admin_dashboard/suggestions/$1';



$route['video-gallery/page/(:num)'] = 'video_gallery/index/$1';
$route['video-gallery/search'] = 'video_gallery/search';
$route['video-gallery/video/(:num)'] = 'video_gallery/view/$1';
$route['video-gallery'] = 'video_gallery/index';
$route['video-gallery/(:num)'] = 'video_gallery/index/$1';

$route['gallery'] = 'gallery/index';

// Gallery with category filter
$route['gallery/index/(:any)'] = 'gallery/index/$1';

// Gallery with category and page number
$route['gallery/index/(:any)/(:num)'] = 'gallery/index/$1/$2';

// Get image data for modal (AJAX endpoint)
$route['gallery/get_image/(:num)'] = 'gallery/get_image/$1';