<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: Core.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Plugin_Core extends Zend_Controller_Plugin_Abstract{

	public function onRenderLayoutDefault() {

    if( defined('_ENGINE_ADMIN_NEUTER') && _ENGINE_ADMIN_NEUTER ) return;
    
    if(Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.pluginactivated')) {
		$view = Zend_Registry::isRegistered('Zend_View') ? Zend_Registry::get('Zend_View') : null;
    
    $settings = Engine_Api::_()->getApi('settings', 'core');
   
    $request = Zend_Controller_Front::getInstance()->getRequest();
    $moduleName = $request->getModuleName();
    $actionName = $request->getActionName();
    $controllerName = $request->getControllerName();

    // if(Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.header.design', 2) == 2 && isset($_COOKIE['sesatoz']) && $_COOKIE['sesatoz'] == 2){
    //   $toogleClass = 'sidebar-toggled'; 
    // }else if(empty($_COOKIE['sesatoz'])){
    //   $toogleClass = 'sidebar-toggled';
    // } else
    //   $toogleClass = '';
      
    if(Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.landingpage.style', 0) && ($moduleName == 'core' && $actionName == 'index' && $controllerName == 'index') ) {
      $class=" sesatoz_landing_page";
    } else if($moduleName == 'core' && $actionName == 'index' && $controllerName == 'index') {
      $class=" sesatoz_boxed_landing_page";
    } else {
      $class=" ";
    }

    $script = '
      en4.core.runonce.add(function(e) {
      scriptJquery(".activesesatoz").removeClass("activesesatoz");
      });';
      $view->headScript()->appendScript($script);
    if(!empty($class)){
      $script = '
        en4.core.runonce.add(function(e) {
         scriptJquery("body").addClass("'.$class.'");
        });';
      $view->headScript()->appendScript($script);
    }

    if (Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.header.design', 2) == 2){
      $script = "
      en4.core.runonce.add(function(e) {
      scriptJquery ('body').addClass('showmenupanel');
      });";
      $view->headScript()->appendScript($script);
    
      $script = "
        en4.core.runonce.add(function(e) {
        scriptJquery ('body').addClass('sidebar-panel-overlay');
        });";
      $view->headScript()->appendScript($script);
    }

    $settings = Engine_Api::_()->getApi('settings', 'core');
    $loggedinHeaderCondition = $settings->getSetting('sesatoz.header.loggedin.options', 'a:4:{i:0;s:6:"search";i:1;s:8:"miniMenu";i:2;s:8:"mainMenu";i:3;s:4:"logo";}');

    if(( (is_array($loggedinHeaderCondition) && engine_in_array('mainMenu',$loggedinHeaderCondition))) && (Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.header.design', 2) == 2)){ 
      $script = "
      en4.core.runonce.add(function(e) {
        scriptJquery ('body').addClass('sidebar-panel-enable');
      });";
      $view->headScript()->appendScript($script);
    } 
         
    if(!empty($toogleClass)){
      $script = '
        en4.core.runonce.add(function(e) {
        scriptJquery("body").addClass("'.$toogleClass.'");
        });';
      $view->headScript()->appendScript($script);
    }
    if(!empty($class)){
      $script = '
        en4.core.runonce.add(function(e) {
         scriptJquery("body").addClass("'.$class.'");
        });';
      $view->headScript()->appendScript($script);
    }

		$script = '
			 en4.core.runonce.add(function(e) {
        var height = scriptJquery(".layout_page_header").height();
				if(document.getElementById("global_wrapper")) {
					scriptJquery("#global_wrapper").css("margin-top", height+"px");
				}
			});';
    $view->headScript()->appendScript($script);

		if(Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.header.transparent', 0)) {
      $script = '
			 en4.core.runonce.add(function(e) {
				$(document.body).addClass("global_header_transparent");
        window.addEvent("scroll", function() {
          if(window.getScrollTop() > 50 ){
            $(document.body).addClass("global_header_opacity");
          }else{
            $(document.body).removeClass("global_header_opacity");
          }
        });
			});';
			$view->headScript()->appendScript($script);
		}

    //Google Font Work
    $usegoogleFont = $settings->getSetting('sesatoz.googlefonts', 0);
    if(!empty($usegoogleFont)) {
      $string = 'https://fonts.googleapis.com/css?family=';

      $bodyFontFamily = $settings->getSetting('sesatoz.googlebody.fontfamily'); 
      $string .= str_replace('"', '', $bodyFontFamily);
      $string .= ':'.$settings->getSetting('sesatoz.googlebody.fontfamilyvariants');

      $headingFontFamily = $settings->getSetting('sesatoz.googleheading.fontfamily');
      $string .= '|'.str_replace('"', '', $headingFontFamily);
      $string .= ':'.$settings->getSetting('sesatoz.googleheading.fontfamilyvariants');
      
      $mainmenuFontFamily = $settings->getSetting('sesatoz.googlemainmenu.fontfamily');
      $string .= '|'.str_replace('"', '', $mainmenuFontFamily);
      $string .= ':'.$settings->getSetting('sesatoz.googlemainmenu.fontfamilyvariants');

      $tabFontFamily = $settings->getSetting('sesatoz.googletab.fontfamily');
      $string .= '|'.str_replace('"', '', $tabFontFamily);
      $string .= ':'.$settings->getSetting('sesatoz.googletab.fontfamilyvariants');

      $view->headLink()->appendStylesheet($string);
    }
    }
	}

  public function onRenderLayoutDefaultSimple($event) {
    return $this->onRenderLayoutDefault($event, 'simple');
  }

  public function onUserDeleteBefore($event) {

    $payload = $event->getPayload();
    if (Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.pluginactivated') && $payload instanceof User_Model_User) {
        $table = Engine_Api::_()->getDbTable('newsletteremails', 'sesatoz');
        $table->delete(array('user_id =?' => $payload->getIdentity()));
    }
  }
}
