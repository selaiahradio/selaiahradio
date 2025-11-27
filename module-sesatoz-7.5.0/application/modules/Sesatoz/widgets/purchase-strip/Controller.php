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

class Sesatoz_Widget_PurchaseStripController extends Engine_Content_Widget_Abstract {

  public function indexAction() {
    $this->view->allParams = $allParams = $this->_getAllParams();
    if(empty($allParams))
        return $this->setNoRender();
  }

}
