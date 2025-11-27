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

class Sesatoz_Widget_BannerSlideshowController extends Engine_Content_Widget_Abstract {

  public function indexAction() {

    $this->view->banner_id = $banner_id = $this->_getParam('banner_id', 0);
    if (!$banner_id)
      return $this->setNoRender();
      
    $banner = Engine_Api::_()->getItem('sesatoz_banner', $banner_id);
    if(empty($banner->enabled))
      return $this->setNoRender();
      
    $this->view->full_width = $this->_getParam('full_width', 1);
    $this->view->height = $this->_getParam('height', '583');

    $sesatoz_bannerwidget = Zend_Registry::isRegistered('sesatoz_bannerwidget') ? Zend_Registry::get('sesatoz_bannerwidget') : null;
    if(empty($sesatoz_bannerwidget)) {
      return $this->setNoRender();
    }
    $this->view->paginator = $paginator = Engine_Api::_()->getDbtable('slides', 'sesatoz')->getSlides($banner_id,'',true);
    if (is_countable($paginator) && engine_count($paginator) == 0)
      return $this->setNoRender();
	}
}
