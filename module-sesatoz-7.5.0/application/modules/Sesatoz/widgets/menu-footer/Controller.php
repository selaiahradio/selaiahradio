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

class Sesatoz_Widget_MenuFooterController extends Engine_Content_Widget_Abstract {

  public function indexAction() {

    $this->view->navigation = Engine_Api::_()->getApi('menus', 'core')->getNavigation('core_footer');
    $this->view->quickLinksMenu = Engine_Api::_()->getApi('menus', 'core')->getNavigation('sesatoz_quicklinks_footer');

    //Languages
    $this->view->languageNameList = Engine_Api::_()->getApi('languages', 'core')->getLanguages();
    $settings = Engine_Api::_()->getApi('settings', 'core');

    $this->view->aboutusdescription =  $settings->getSetting('sesatoz.aboutusdescription', 'Lorem Ipsum Is Simply Dummy Text Of The Printing And Typesetting Industry.');
    $this->view->quicklinksenable =  $settings->getSetting('sesatoz.quicklinksenable', '1');
    $this->view->quicklinksheading =  $settings->getSetting('sesatoz.quicklinksheading', 'QUICK LINKS');
    $this->view->helpenable =  $settings->getSetting('sesatoz.helpenable', '1');
    $this->view->helpheading =  $settings->getSetting('sesatoz.helpheading', 'HELP');
    $this->view->socialenable =  $settings->getSetting('sesatoz.socialenable', '1');
    $this->view->socialheading =  $settings->getSetting('sesatoz.socialheading', 'SOCIAL');
    $this->view->core_social_sites = Engine_Api::_()->getApi('menus', 'core')->getNavigation('core_social_sites');
    $sesatoz_header = Zend_Registry::isRegistered('sesatoz_header') ? Zend_Registry::get('sesatoz_header') : null;
    if(empty($sesatoz_header))
      return $this->setNoRender();
    $this->view->leftcolhdingtext = $settings->getSetting('sesatoz.leftcolhdingtext', 'ABOUT & CONTACT');
    $this->view->leftcolhdingdes = $settings->getSetting('sesatoz.leftcolhdingdes', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry.');
    $this->view->leftcolhdinglocation = $settings->getSetting('sesatoz.leftcolhdinglocation', '');
    $this->view->leftcolhdingemail = $settings->getSetting('sesatoz.leftcolhdingemail', '');
    $this->view->leftcolhdingphone = $settings->getSetting('sesatoz.leftcolhdingphone', '');
    $this->view->leftcolumnenable = $settings->getSetting('sesatoz.leftcolumnenable', 1);
    $this->view->rightcolhdingbtn1 = $settings->getSetting('sesatoz.rightcolhdingbtn1', '');
    $this->view->rightcolhdingbtn2 = $settings->getSetting('sesatoz.rightcolhdingbtn2', '');
    $this->view->sesatoz_twitterembed = $settings->getSetting('sesatoz.twitterembed', '');
  }
}
