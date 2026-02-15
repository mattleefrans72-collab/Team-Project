<?php
$router->get('/TeamProjectManage/public/index.php/register', 'App\\Controllers\\RegistrationController@index')->only('guest');
$router->post('/TeamProjectManage/public/index.php/register', 'App\\Controllers\\RegistrationController@store')->only('guest');
//Login
$router->get('/TeamProjectManage/public/', 'App\\Controllers\\SessionController@index')->only('guest');
$router->post('/TeamProjectManage/public/', 'App\\Controllers\\SessionController@store')->only('guest');
$router->delete('/TeamProjectManage/public/', 'App\\Controllers\\SessionController@destroy')->only('auth');

$router->get('/TeamProjectManage/public/index.php/forgot-password', 'App\\Controllers\\SessionController@forgotPassword')->only('guest');
$router->post('/TeamProjectManage/public/index.php/forgot-password', 'App\\Controllers\\SessionController@forgotPasswordPost')->only('guest');

$router->get('/TeamProjectManage/public/index.php/board', 'App\\Controllers\\TeamBoardController@index')->only('auth');
// ----------------------------------------------------------------
// Projects and Team Boards
$router->get('/TeamProjectManage/public/index.php/projects', 'App\\Controllers\\ProjectsController@index')->only('auth');
$router->get('/TeamProjectManage/public/index.php/project_teams', 'App\\Controllers\\ProjectTeamsController@index')->only('auth');
$router->get('/TeamProjectManage/public/index.php/teamboard', 'App\\Controllers\\TeamBoardController@index')->only('auth');

// API endpoints for teams (CRUD)
$router->get('/TeamProjectManage/public/index.php/api/teams', 'App\\Controllers\\ProjectTeamsController@apiIndex')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/teams', 'App\\Controllers\\ProjectTeamsController@apiStore')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/teams/update', 'App\\Controllers\\ProjectTeamsController@apiUpdate')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/teams/delete', 'App\\Controllers\\ProjectTeamsController@apiDestroy')->only('auth');

// Projects API (merged into ProjectsController)
$router->get('/TeamProjectManage/public/index.php/api/projects', 'App\\Controllers\\ProjectsController@apiIndex')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/projects', 'App\\Controllers\\ProjectsController@apiStore')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/projects/update', 'App\\Controllers\\ProjectsController@apiUpdate')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/projects/delete', 'App\\Controllers\\ProjectsController@apiDestroy')->only('auth');

// Tasks API (merged into TeamBoardController)
$router->get('/TeamProjectManage/public/index.php/api/tasks', 'App\\Controllers\\TeamBoardController@tasksIndex')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/tasks', 'App\\Controllers\\TeamBoardController@tasksStore')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/tasks/update', 'App\\Controllers\\TeamBoardController@tasksUpdate')->only('auth');
$router->post('/TeamProjectManage/public/index.php/api/tasks/delete', 'App\\Controllers\\TeamBoardController@tasksDestroy')->only('auth');
// ----------------------------------------------------------------

$router->get('/TeamProjectManage/public/index.php/todo', 'App\\Controllers\\TodoController@index')->only('auth')->perms(['employee']);

$router->get('/TeamProjectManage/public/index.php/knowledge', 'App\\Controllers\\KnowledgeSharingController@index')->only('auth');

$router->get('/TeamProjectManage/public/index.php/knowledge/viewtopic', 'App\\Controllers\\KnowledgeSharingController@viewTopic')->only('auth');
$router->post('/TeamProjectManage/public/index.php/knowledge/viewtopic', 'App\\Controllers\\KnowledgeSharingController@viewTopic')->only('auth');

$router->get('/TeamProjectManage/public/index.php/knowledge/create/topic', 'App\\Controllers\\KnowledgeSharingController@createTopic')->only('auth');
$router->post('/TeamProjectManage/public/index.php/knowledge/create/topic', 'App\\Controllers\\KnowledgeSharingController@createTopic')->only('auth');

$router->get('/TeamProjectManage/public/index.php/knowledge/categories', 'App\\Controllers\\KnowledgeSharingController@categories')->only('auth');
$router->get('/TeamProjectManage/public/index.php/knowledge/create/categories', 'App\\Controllers\\KnowledgeSharingController@createCategories')->only('auth');
$router->post('/TeamProjectManage/public/index.php/knowledge/create/categories', 'App\\Controllers\\KnowledgeSharingController@createCategories')->only('auth');

$router->get('/TeamProjectManage/public/index.php/knowledge/create/post', 'App\\Controllers\\KnowledgeSharingController@createPost')->only('auth');
$router->post('/TeamProjectManage/public/index.php/knowledge/create/post', 'App\\Controllers\\KnowledgeSharingController@createPost')->only('auth');


$router->get('/TeamProjectManage/public/index.php/calendar', 'App\\Controllers\\CalendarController@index')->only('auth');
$router->post('/TeamProjectManage/public/index.php/calendar/SaveEvents', 'App\\Controllers\\CalendarController@saveEvents')->only('auth');
$router->get('/TeamProjectManage/public/index.php/calendar/LoadEvents', 'App\\Controllers\\CalendarController@loadEvents')->only('auth');

$router->get('/TeamProjectManage/public/index.php/discussion', 'App\\Controllers\\DiscussionController@index');
$router->post('/TeamProjectManage/public/index.php/discussion/handler', 'App\\Controllers\\DiscussionController@handler')->only('auth');

$router->get('/TeamProjectManage/public/index.php/notification', 'App\\Controllers\\NotificationController@index')->only('auth');
$router->post('/TeamProjectManage/public/index.php/notification/handler', 'App\\Controllers\\NotificationController@handler')->only('auth');

$router->get('/TeamProjectManage/public/index.php/settings', 'App\\Controllers\\SettingsController@index')->only('auth');
$router->get('/TeamProjectManage/public/index.php/settings/reset', 'App\\Controllers\\SettingsController@reset')->only('auth')->perms(['manager']);
$router->post('/TeamProjectManage/public/index.php/settings/reset', 'App\\Controllers\\SettingsController@resetPost')->only('auth')->perms(['manager']);
$router->get('/TeamProjectManage/public/index.php/settings/confirm-password', 'App\\Controllers\\SettingsController@confirmPassword')->only('auth');
$router->post('/TeamProjectManage/public/index.php/settings/confirm-password', 'App\\Controllers\\SettingsController@confirmPasswordPost')->only('auth');
$router->post('/TeamProjectManage/public/index.php/settings/updateProfile', 'App\\Controllers\\SettingsController@updateProfile')->only('auth');
$router->post('/TeamProjectManage/public/index.php/settings/security', 'App\\Controllers\\SettingsController@updateSecurity')->only('auth');

$router->get('/TeamProjectManage/public/index.php/dashboard', 'App\\Controllers\\DashboardController@index')->only('auth')->perms(['manager', 'teamleader']);

$router->get('/TeamProjectManage/public/index.php/mylist', 'App\\Controllers\\ListController@index')->only('auth');

$router->get('/TeamProjectManage/public/index.php/analytics', 'App\\Controllers\\AnalyticsController@index')->only('auth')->perms(['teamleader', 'employee']);

?>