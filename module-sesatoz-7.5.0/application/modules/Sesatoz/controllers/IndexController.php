<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: IndexController.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_IndexController extends Core_Controller_Action_Standard {

  public function newsletterAction() {

    $email = $this->_getParam('email', null);
    $table = Engine_Api::_()->getDbTable('newsletteremails', 'sesatoz');

    $isExist = Engine_Api::_()->getDbTable('newsletteremails', 'sesatoz')->isExist($email);
    if(empty($isExist)) {
        $getUserId = Engine_Api::_()->sesatoz()->getUserId($email);
        if(!empty($getUserId)) {
            $user = Engine_Api::_()->getItem('user', $getUserId);
            $values = array('user_id' => $getUserId, 'level_id' => $user->level_id, 'email' => $email);
        } else {
            $values = array('user_id' => 0, 'level_id' => 5, 'email' => $email);
        }
        $db = Engine_Db_Table::getDefaultAdapter();
        $db->beginTransaction();
        try {
            $item = $table->createRow();
            $item->setFromArray($values);
            $item->save();
            $db->commit();
            $user = Engine_Api::_()->getItem('user', 1);
            Engine_Api::_()->getApi('mail', 'core')->sendSystem($email, 'sesatoz_mobile_subscribe', array('sender_title' => $user->getTitle(), 'host' => $_SERVER['HTTP_HOST']));

            $this->view->newsletteremail_id = $item->newsletteremail_id;
        } catch(Exception $e) {
            $db->rollBack();
            throw $e;
        }
    } else {
        $this->view->newsletteremail_id = 0;
    }
  }

  public function sendappemailAction() {

    $email = $this->_getParam('sesatoz_app_email', null);
    if(empty($email))
        return;

    $androidlink = $this->_getParam('androidlink', null);
    $ioslink = $this->_getParam('ioslink', null);

    $applinkcontent = '';
    if($androidlink)
        $applinkcontent .= 'Android: ' . $androidlink;
    if($ioslink)
        $applinkcontent .= '<br /> iOS: ' . $ioslink;


    $user = Engine_Api::_()->getItem('user', 1);
    $db = Engine_Db_Table::getDefaultAdapter();
    $db->beginTransaction();
    try {
        Engine_Api::_()->getApi('mail', 'core')->sendSystem($email, 'sesatoz_mobile_applinnk', array('sender_title' => $user->getTitle(), 'host' => $_SERVER['HTTP_HOST'], 'applinkcontent' => $applinkcontent));

        $this->view->mobile_app_linksent = 1;
    } catch(Exception $e) {
        $db->rollBack();
        throw $e;
    }
  }

  public function searchAction() {

    $text = $this->_getParam('text', null);
    $table = Engine_Api::_()->getDbtable('search', 'core');
    $select = $table->select()->where('title LIKE ? OR description LIKE ? OR keywords LIKE ? OR hidden LIKE ?', '%' . $text . '%')->order('id DESC');
    $select->limit('10');

    $results = Zend_Paginator::factory($select);
    foreach ($results as $result) {
      $itemType = $result->type;
      if (Engine_Api::_()->hasItemType($itemType)) {
        if ($itemType == 'sesblog')
          continue;
        $item = Engine_Api::_()->getItem($itemType, $result->id);
        $item_type = ucfirst($item->getShortType());
        $photo_icon_photo = $this->view->itemPhoto($item, 'thumb.icon');
        $data[] = array(
            'id' => $result->id,
            'label' => strip_tags($item->getTitle()),
            'photo' => $photo_icon_photo,
            'url' => $item->getHref(),
            'resource_type' => $item_type,
        );
      }
    }
    return $this->_helper->json($data);
  }
}
