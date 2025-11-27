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

class Sesatoz_Widget_MobileAppController extends Engine_Content_Widget_Abstract {

  public function indexAction() {
    $this->view->design = $this->_getParam('design', 1);
    $this->view->heading = $this->_getParam('heading', 'Our Mobile Apps');
    $this->view->description = $this->_getParam('description', 'Get access to our community on your smart mobile phones and access all the features quickly easily accessible within your palm.');
    $this->view->newsheading = $this->_getParam('newsheading', 'Get our apps');
    $this->view->newsdescription = $this->_getParam('newsdescription', 'Enter your email and we’ll send you the links to them. Open the links in your phone and download our app.');
    $this->view->allParams = $allParams = $this->_getAllParams();
    if(empty($allParams))
        return $this->setNoRender();
  }
}
