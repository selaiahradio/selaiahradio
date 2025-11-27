<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: Controller.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Widget_HeaderController extends Engine_Content_Widget_Abstract {

  public function indexAction() {

    $settings = Engine_Api::_()->getApi('settings', 'core');
    $defaultoptn = array('search','miniMenu','mainMenu','logo', 'socialshare');
		$loggedinHeaderCondition = $settings->getSetting('sesatoz.header.loggedin.options', 'a:4:{i:0;s:6:"search";i:1;s:8:"miniMenu";i:2;s:8:"mainMenu";i:3;s:4:"logo";}');
		$nonloggedinHeaderCondition = $settings->getSetting('sesatoz.header.nonloggedin.options','a:4:{i:0;s:6:"search";i:1;s:8:"miniMenu";i:2;s:8:"mainMenu";i:3;s:4:"logo";}');


    $this->view->headerDesign = Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.header.design', 2);
    $this->view->viewer_id = $viewer_id = Engine_Api::_()->user()->getViewer()->getIdentity();
    $sesatoz_header = Zend_Registry::isRegistered('sesatoz_header') ? Zend_Registry::get('sesatoz_header') : null;
    if(empty($sesatoz_header)) {
      return $this->setNoRender();
    }
    if($viewer_id != 0) {
      $this->view->show_menu = (is_array($loggedinHeaderCondition) && engine_in_array('mainMenu',$loggedinHeaderCondition)) ? 1 : 0;
      $this->view->show_mini = (is_array($loggedinHeaderCondition) && engine_in_array('miniMenu',$loggedinHeaderCondition)) ? 1 : 0;
      $this->view->show_logo = (is_array($loggedinHeaderCondition) && engine_in_array('logo',$loggedinHeaderCondition)) ? 1 : 0;
      $this->view->show_search = (is_array($loggedinHeaderCondition) && engine_in_array('search',$loggedinHeaderCondition)) ? 1 : 0;
      $this->view->show_socialshare = (is_array($loggedinHeaderCondition) && engine_in_array('socialshare',$loggedinHeaderCondition)) ? 1 : 0;
    } else {
      $this->view->show_menu = (is_array($nonloggedinHeaderCondition) && engine_in_array('mainMenu',$nonloggedinHeaderCondition)) ? 1 : 0;
      $this->view->show_mini = (is_array($nonloggedinHeaderCondition) && engine_in_array('miniMenu',$nonloggedinHeaderCondition)) ? 1 : 0;
      $this->view->show_logo = (is_array($nonloggedinHeaderCondition) && engine_in_array('logo',$nonloggedinHeaderCondition)) ? 1 : 0;
      $this->view->show_search = (is_array($nonloggedinHeaderCondition) && engine_in_array('search',$nonloggedinHeaderCondition)) ? 1 : 0;
      $this->view->show_socialshare = (is_array($nonloggedinHeaderCondition) && engine_in_array('socialshare',$nonloggedinHeaderCondition)) ? 1 : 0;
		}
  }
}
