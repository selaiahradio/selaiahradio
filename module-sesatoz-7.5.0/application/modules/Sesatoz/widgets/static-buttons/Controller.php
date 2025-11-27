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

class Sesatoz_Widget_StaticButtonsController extends Engine_Content_Widget_Abstract {

  public function indexAction() {
  
    $this->view->heading = $this->_getParam('heading', 'Post your ideas, listings, quotes, prayers, groups and share globally !!');
    
    $this->view->buttton1text = $this->_getParam('buttton1text', 'Explore Popular Blogs');
    $this->view->buttton1url = $this->_getParam('buttton1url', 'blogs');
    
    $this->view->buttton2text = $this->_getParam('buttton2text', 'Post Your Listing');
    $this->view->buttton2url = $this->_getParam('buttton2url', 'listings');
    
    $this->view->buttton3text = $this->_getParam('buttton3text', 'Join Groups of Your Interest');
    $this->view->buttton3url = $this->_getParam('buttton3url', 'groups');
  }
}
