<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: Bootstrap.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Bootstrap extends Engine_Application_Bootstrap_Abstract {

	public function __construct($application) {

    parent::__construct($application);
    if(Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.pluginactivated')) {
      $front = Zend_Controller_Front::getInstance();
      $front->registerPlugin(new Sesatoz_Plugin_Core);
    }
	}

  protected function _initFrontController() {
    include APPLICATION_PATH . '/application/modules/Sesatoz/controllers/Checklicense.php';
  }
}
