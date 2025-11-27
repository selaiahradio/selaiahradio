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

class Sesatoz_Widget_HomeSliderController extends Engine_Content_Widget_Abstract {

  public function indexAction() {

    $this->view->viewer_id = $viewer_id = Engine_Api::_()->user()->getViewer()->getIdentity();
    $settings = Engine_Api::_()->getApi('settings', 'core');
    $this->view->staticContent = $settings->getSetting('sesatoz.staticcontent', '');
    $this->view->bgimage = $settings->getSetting('sesatoz.banner.bgimage', '');
    $this->view->sesatoz_banner_content = explode('||',$settings->getSetting('sesatoz.banner.content', ''));
    $this->view->height = $this->_getParam('height', '600');
		$this->view->inside_ouside = $this->_getParam('inside_ouside',1);
    if($viewer_id == 0) {
      $defaultoptn = array('search','miniMenu','mainMenu','logo', 'socialshare');
      $nonloggedinHeaderCondition = $settings->getSetting('sesatoz.header.nonloggedin.options','a:4:{i:0;s:6:"search";i:1;s:8:"miniMenu";i:2;s:8:"mainMenu";i:3;s:4:"logo";}');
      if(!is_array($nonloggedinHeaderCondition))
        $this->view->show_mini = 0;
      else {
      if(is_array($nonloggedinHeaderCondition) && !engine_in_array('miniMenu',$nonloggedinHeaderCondition))
        $this->view->show_mini = 0;
      else
        $this->view->show_mini = 1;
      }
    }
  }
}
