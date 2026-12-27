<?php
defined('BASEPATH') OR exit('No direct script access allowed');




$route['default_controller'] = 'welcome';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;


$route['index'] = 'Welcome/index';
$route['pageindex'] = 'Welcome/pageindex';

$route['login'] = 'Welcome/login';
$route['userlist'] = 'Welcome/userlist';
$route['createuser'] = 'Welcome/createuser';


$route['createproduct'] = 'Welcome/createproduct';
$route['productlist'] = 'Welcome/productlist';


$route['createunit'] = 'Welcome/createunit';
$route['unitlist'] = 'Welcome/unitlist';


$route['createsubunit'] = 'Welcome/createsubunit';
$route['activeuseredit'] = 'Welcome/activeuseredit';
$route['dashboard'] = 'Welcome/dashboard';
$route['createtask'] = 'Welcome/createtask';
$route['completetask'] = 'Welcome/completetask';

$route['potentialclient'] = 'Welcome/potentialclient';
$route['potentiallist'] = 'Welcome/potentiallist';


$route['changebidstatus'] = 'Welcome/changebidstatus';


$route['maincategory'] = 'Welcome/maincategory';
$route['maincategorylist'] = 'Welcome/maincategorylist';

$route['createchecklist'] = 'Welcome/createchecklist';
$route['addlisting'] = 'Welcome/addlisting';


$route['inactiveedit'] = 'Welcome/inactiveedit';



$route['maincategory'] = 'Welcome/maincategory';
$route['maincategorylist'] = 'Welcome/maincategorylist';

$route['checklist'] = 'Welcome/checklist';
$route['addchecklist'] = 'Welcome/addchecklist';

$route['potentialemployee'] = 'Welcome/potentialemployee';
$route['potentialemployeelist'] = 'Welcome/potentialemployeelist';

$route['webassessment'] = 'Welcome/webassessment';
$route['webinquiry'] = 'Welcome/webinquiry';

$route['questionnaire'] = 'Welcome/questionnaire';

$route['email'] = 'Welcome/email';
$route['bulkemail'] = 'Welcome/bulkemail';

$route['createbanner'] = 'Welcome/createbanner';
$route['contactuslist'] = 'Welcome/contactuslist';

$route['studentlist'] = 'Welcome/studentlist';
$route['agentlist'] = 'Welcome/agentlist';

$route['employerslist'] = 'Welcome/employerslist';
$route['createemployer'] = 'Welcome/createemployer';

$route['generateEmployerId'] = 'Welcome/generateEmployerId';

$route['addcase'] = 'Welcome/addcase';
$route['case'] = 'Welcome/case';
$route['createcase'] = 'Welcome/createcase';
$route['createtemplate'] = 'Welcome/createtemplate';
$route['templatelist'] = 'Welcome/templatelist';
$route['activeuserlist'] = 'Welcome/activeuserlist';
$route['createcustomer'] = 'Welcome/createcustomer';
$route['deactiveuserlist'] = 'Welcome/deactiveuserlist';
$route['alluserlist'] = 'Welcome/alluserlist';
$route['createvendor'] = 'Welcome/createvendor';
$route['managerlist'] = 'Welcome/managerlist';
$route['createmanager'] = 'Welcome/createmanager';

$route['categorylist'] = 'Welcome/categorylist';

$route['newcategorylist'] = 'Welcome/newcategorylist';

$route['createcategory'] = 'Welcome/createcategory';
$route['createcategory/(:num)'] = 'Welcome/createcategory/$1';

$route['subcategorylist'] = 'Welcome/subcategorylist';
$route['subcategorylist/unassigned'] = 'Welcome/subcategorylist/unassigned';
$route['subcategorylist/(:num)'] = 'Welcome/subcategorylist/$1';
$route['createsubcategory'] = 'Welcome/createsubcategory';
$route['createsubcategory/(:num)'] = 'Welcome/createsubcategory/$1';
$route['get_subcategories'] = 'Welcome/get_subcategories_by_category';
$route['get_subcategories/(:num)'] = 'Welcome/get_subcategories_by_category/$1';

$route['taglist'] = 'Welcome/taglist';
$route['tag_save'] = 'Welcome/tag_save';
$route['tag_status'] = 'Welcome/tag_status';
$route['tag_delete'] = 'Welcome/tag_delete';
$route['get_tags'] = 'Welcome/get_tags_json';


$route['createsubsubcategory'] = 'Welcome/createsubsubcategory';
$route['subsubcategorylist'] = 'Welcome/subsubcategorylist';

$route['aboutus'] = 'Welcome/aboutus';
$route['termcondition'] = 'Welcome/termcondition';
$route['privacypolicy'] = 'Welcome/privacypolicy';



$route['allopportunities'] = 'Welcome/allopportunities';
$route['activeopportunitie'] = 'Welcome/activeopportunitie';
$route['inactiveopportunitie'] = 'Welcome/inactiveopportunitie';
$route['rejectedopportunitie'] = 'Welcome/rejectedopportunitie';
$route['completedopportunitie'] = 'Welcome/completedopportunitie';
$route['assingopportunitie'] = 'Welcome/assingopportunitie';

$route['alllisting'] = 'Welcome/alllisting';

$route['incompliancedeals'] = 'Welcome/incompliancedeals';

$route['pendingfinancialclosure'] = 'Welcome/pendingfinancialclosure';

$route['pendingassetclosure'] = 'Welcome/pendingassetclosure';

 

$route['allemployee'] = 'Welcome/allemployee';
$route['activeemployee'] = 'Welcome/activeemployee';
$route['inactiveemployee'] = 'Welcome/inactiveemployee';


$route['alldeals'] = 'Welcome/alldeals';
$route['pendingdeal'] = 'Welcome/pendingdeal';
$route['progressdeal'] = 'Welcome/progressdeal';
$route['documentationdeal'] = 'Welcome/documentationdeal';
$route['document'] = 'Welcome/document';
$route['confirmdeal'] = 'Welcome/confirmdeal';
$route['completedeal'] = 'Welcome/completedeal';


$route['ticketopen'] = 'Welcome/ticketopen'; 
$route['ticketclose'] = 'Welcome/ticketclose'; 

$route['inquiry'] = 'Welcome/inquiry';


$route['allbids'] = 'Welcome/allbids';
$route['assingbids'] = 'Welcome/assingbids';
$route['openbids'] = 'Welcome/openbids';
$route['rejectedbids'] = 'Welcome/rejectedbids';

$route['send'] = 'Welcome/send';
$route['recive'] = 'Welcome/recive';
$route['compose'] = 'Welcome/compose';


$route['editprofile'] = 'Welcome/editprofile';

$route['addbusiness'] = 'Welcome/addbusiness';
$route['bannerlist'] = 'Welcome/bannerlist';

$route['opportunitefee'] = 'Welcome/opportunitefee';

$route['businesslist'] = 'Welcome/businesslist';

$route['activate_user'] = 'Welcome/activate_user';
$route['frauddisclaim'] = 'Welcome/frauddisclaim';
$route['frauddisclaim'] = 'Welcome/frauddisclaim';
$route['createplan'] = 'Welcome/createplan';
$route['createemployee'] = 'Welcome/createemployee';
$route['statusupdateoppounity'] = 'Welcome/statusupdateoppounity';
$route['brokerlist'] = 'Welcome/brokerlist';
$route['createbroker'] = 'Welcome/createbroker';
$route['activate_user'] = 'Welcome/activate_user';
$route['inactive'] = 'Welcome/inactive';
$route['inactivebusiness'] = 'Welcome/inactivebusiness';
$route['oppounityedit'] = 'Welcome/oppounityedit';
$route['createagreement'] = 'Welcome/createagreement';
$route['assignagreement'] = 'Welcome/assignagreement';
$route['dealpayment'] = 'Welcome/dealpayment';
$route['finacialcloser'] = 'Welcome/finacialcloser';

$route['assetscloser'] = 'Welcome/assetscloser';
$route['investorlist'] = 'Welcome/investorlist';

$route['subscriberlist'] = 'Welcome/subscriberlist';
$route['editsubscribe'] = 'Welcome/editsubscribe';

$route['userinvestment'] = 'Welcome/userinvestment';
$route['changepaymentstatus'] = 'Welcome/changepaymentstatus';

$route['createseller'] = 'Welcome/createseller';
$route['createperposal'] = 'Welcome/createperposal';
$route['createbid'] = 'Welcome/createbid';
$route['userdetails'] = 'Welcome/userdetails';

$route['createdealsdrop'] = 'Welcome/createdealsdrop';
$route['dealsdroplist'] = 'Welcome/dealsdroplist';
$route['contentcreater'] = 'Welcome/contentcreater';
$route['contentlist'] = 'Welcome/contentlist';

$route['contentlist'] = 'Welcome/contentlist';
$route['homepage_settings'] = 'Welcome/homepage_settings';
$route['contactpage_settings'] = 'Welcome/contactpage_settings';
$route['email_settings'] = 'Welcome/email_settings';
$route['email_settings/test_connection'] = 'Welcome/email_settings_test_connection';
$route['email_settings/send_test'] = 'Welcome/email_settings_send_test';

$route['changepassword'] = 'Welcome/changepassword';






