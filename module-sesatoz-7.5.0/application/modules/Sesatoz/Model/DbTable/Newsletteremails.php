<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: Newsletteremails.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Model_DbTable_Newsletteremails extends Core_Model_Item_DbTable_Abstract {

    protected $_rowClass = "Sesatoz_Model_Newsletteremail";

    public function isExist($email) {

        return $this->select()
                        ->from($this->info('name'), array('newsletteremail_id'))
                        ->where('email =?', $email)
                        ->query()
                        ->fetchColumn();
    }
}
