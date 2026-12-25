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
$route['saveoppounity'] = 'Welcome/saveoppounity';



$route['createunit'] = 'Welcome/createunit';
$route['unitlist'] = 'Welcome/unitlist';


$route['createsubunit'] = 'Welcome/createsubunit';
$route['subunitlist'] = 'Welcome/subunitlist';
$route['task'] = 'Welcome/task';
$route['createtask'] = 'Welcome/createtask';
$route['completetask'] = 'Welcome/completetask';

$route['potentialclient'] = 'Welcome/potentialclient';
$route['potentiallist'] = 'Welcome/potentiallist';


$route['maincategory'] = 'Welcome/maincategory';
$route['maincategorylist'] = 'Welcome/maincategorylist';

$route['createchecklist'] = 'Welcome/createchecklist';
$route['checklist'] = 'Welcome/checklist';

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

$route['schoolmanagement'] = 'Welcome/schoolmanagement';
$route['schoolmanagelist'] = 'Welcome/schoolmanagelist';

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
$route['customerlist'] = 'Welcome/customerlist';
$route['createcustomer'] = 'Welcome/createcustomer';
$route['vendorlist'] = 'Welcome/vendorlist';
$route['createvendor'] = 'Welcome/createvendor';
$route['managerlist'] = 'Welcome/managerlist';
$route['createmanager'] = 'Welcome/createmanager';

$route['categorylist'] = 'Welcome/categorylist';

$route['newcategorylist'] = 'Welcome/newcategorylist';

$route['createcategory'] = 'Welcome/createcategory';

$route['subcategorylist'] = 'Welcome/subcategorylist';
$route['createsubcategory'] = 'Welcome/createsubcategory';
$route['get_subcategories'] = 'Welcome/get_subcategories_by_category';
$route['get_subcategories/(:num)'] = 'Welcome/get_subcategories_by_category/$1';

$route['getSubSubcategory'] = 'Welcome/getSubSubcategory';


$route['signup'] = 'Welcome/signup';
$route['login'] = 'Welcome/login';

$route['vendoradslist'] = 'Welcome/vendoradslist';

$route['motorlist'] = 'Welcome/motorlist';

$route['motorpost'] = 'Welcome/motorpost';

$route['postadd'] = 'Welcome/postadd';

$route['searchproduct'] = 'Welcome/searchproduct';

$route['aboutus'] = 'Welcome/aboutus';
$route['privacy'] = 'Welcome/privacy';


$route['joblisting'] = 'Welcome/joblisting';

$route['jobdetails'] = 'Welcome/jobdetails';

$route['verifyotp'] = 'Welcome/verifyotp';
$route['resend_signup_otp'] = 'Welcome/resend_signup_otp';
$route['change_signup_email'] = 'Welcome/change_signup_email';

$route['motorsdetail'] = 'Welcome/motorsdetail';

$route['propertylist'] = 'Welcome/propertylist';
$route['propertydetail'] = 'Welcome/propertydetail';

$route['electroniclist'] = 'Welcome/electroniclist';
$route['electronicdetail'] = 'Welcome/electronicdetail';

$route['postadd'] = 'Welcome/postadd';

$route['motorpostform'] = 'Welcome/motorpostform';
$route['jobpostform'] = 'Welcome/jobpostform';

$route['joblist'] = 'Welcome/joblist';



$route['getSubSubCategories'] = 'Welcome/getSubSubCategories';
$route['demojob'] = 'Welcome/demojob';
$route['postcvform'] = 'Welcome/postcvform';

$route['sellproperty'] = 'Welcome/sellproperty';

$route['rentproperty'] = 'Welcome/rentproperty';

$route['classified'] = 'Welcome/classified';

$route['classifiedpostform'] = 'Welcome/classifiedpostform';


$route['communitypostform'] = 'Welcome/communitypostform';

$route['communitylist'] = 'Welcome/communitylist';

$route['homemotorlist'] = 'Welcome/homemotorlist';

$route['homepropertylist'] = 'Welcome/homepropertylist';

$route['homeclassifiedlist'] = 'Welcome/homeclassifiedlist';

$route['homecommunity'] = 'Welcome/homecommunity';

$route['businesspostform'] = 'Welcome/businesspostform';

$route['homebusiness'] = 'Welcome/homebusiness';

$route['businessdetail'] = 'Welcome/businessdetail';

$route['classifieddetail'] = 'Welcome/classifieddetail';

$route['communitydetail'] = 'Welcome/communitydetail';

$route['classifiedcate'] = 'Welcome/classifiedcate';

$route['addbybusiness'] = 'Welcome/addbybusiness';


$route['communitycate'] = 'Welcome/communitycate';

$route['communitybusiness'] = 'Welcome/communitybusiness';

$route['vendordemo'] = 'Welcome/vendordemo';

$route['advertisementmanagement'] = 'Welcome/advertisementmanagement';

$route['allistingds'] = 'Welcome/allistingds';

$route['leads'] = 'Welcome/leads';

$route['postjob'] = 'Welcome/postjob';

$route['jobenquiry'] = 'Welcome/jobenquiry';

$route['enquirylist'] = 'Welcome/enquirylist';

$route['transactionhistory'] = 'Welcome/transactionhistory';

$route['adsreport'] = 'Welcome/adsreport';

$route['editprofile'] = 'Welcome/editprofile';

$route['chat'] = 'Welcome/chat';

$route['Support'] = 'Welcome/Support';

$route['myjobapplication'] = 'Welcome/myjobapplication';

$route['myjobprofile'] = 'Welcome/myjobprofile';

$route['mybooking'] = 'Welcome/mybooking';

$route['accountsetting'] = 'Welcome/accountsetting';

$route['termsandcondition'] = 'Welcome/termsandcondition';


$route['privacypolicy'] = 'Welcome/privacypolicy';

$route['frauddisclaimer'] = 'Welcome/frauddisclaimer';

$route['matrimonialpostform'] = 'Welcome/matrimonialpostform';

$route['matrimoniallist'] = 'Welcome/matrimoniallist';

$route['CategoryBusinessDirectory'] = 'Welcome/CategoryBusinessDirectory';

$route['categorybusiness'] = 'Welcome/categorybusiness';

$route['categoryjobs'] = 'Welcome/categoryjobs';

$route['categorymotors'] = 'Welcome/categorymotors';

$route['categoryrealestate'] = 'Welcome/categoryrealestate';

$route['categoryclassifieds'] = 'Welcome/categoryclassifieds';

$route['categorycommunity'] = 'Welcome/categorycommunity';

$route['categorymatrimonial'] = 'Welcome/categorymatrimonial';



$route['categorymatrimonial'] = 'Welcome/categorymatrimonial';

$route['appliedjob'] = 'Welcome/appliedjob';

$route['jobenquirylist'] = 'Welcome/jobenquirylist';

$route['listingpage'] = 'Welcome/listingpage';

$route['brokerage'] = 'Welcome/brokerage';

$route['investor'] = 'Welcome/investor';
$route['services'] = 'Welcome/services';

$route['contactus'] = 'Welcome/contactus';
$route['leadership'] = 'Welcome/leadership';

$route['viewlisting'] = 'Welcome/viewlisting';


$route['forgotpassword'] = 'Welcome/forgotpassword';
$route['leadership'] = 'Welcome/leadership';
$route['enterotp'] = 'Welcome/enterotp';

$route['sellerpanel'] = 'Welcome/sellerpanel';
$route['buyerpanel'] = 'Welcome/buyerpanel';

$route['create_password'] = 'Welcome/create_password'; 

$route['employee_password'] = 'Welcome/employee_password'; 

$route['pagelisting'] = 'Welcome/pagelisting'; 
$route['buyerassetscloser'] = 'Welcome/buyerassetscloser'; 

$route['maadvisory'] = 'Welcome/maadvisory'; 
$route['postmerger'] = 'Welcome/postmerger'; 
$route['businessvaluation'] = 'Welcome/businessvaluation'; 
$route['growthstrategy'] = 'Welcome/growthstrategy'; 
$route['investorrelations'] = 'Welcome/investorrelations'; 
$route['dealstructuring'] = 'Welcome/dealstructuring'; 

$route['favorites'] = 'Welcome/favorites'; 
$route['filterpage'] = 'Welcome/filterpage'; 
$route['changepassword'] = 'Welcome/changepassword'; 
$route['editoppounity'] = 'Welcome/editoppounity'; 
$route['editbusiness'] = 'Welcome/editbusiness'; 
$route['faq'] = 'Welcome/faq'; 
$route['auraforgetcheck'] = 'Welcome/auraforgetcheck'; 
$route['view_document'] = 'Welcome/view_document'; 

$route['interested'] = 'Welcome/interested'; 







