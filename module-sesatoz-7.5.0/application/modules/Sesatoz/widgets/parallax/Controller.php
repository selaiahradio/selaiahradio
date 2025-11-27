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

class Sesatoz_Widget_ParallaxController extends Engine_Content_Widget_Abstract {

  public function indexAction() {

    $this->view->heading = $this->_getParam('heading', 'Stay in touch. Share moments.');
    $this->view->description = $this->_getParam('description', '');
    $this->view->buttontext = $this->_getParam('buttontext', 'Join Us Today');
    $this->view->buttonlink = $this->_getParam('buttonlink', 'signup');
    $sesatoz_header = Zend_Registry::isRegistered('sesatoz_header') ? Zend_Registry::get('sesatoz_header') : null;
    if(empty($sesatoz_header))
      return $this->setNoRender();
    $this->view->storage = Engine_Api::_()->storage();
    $this->view->bgimage = $this->_getParam('bgimage', 0);
  }

}
