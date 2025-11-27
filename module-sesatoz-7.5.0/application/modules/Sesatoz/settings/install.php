<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: install.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Installer extends Engine_Package_Installer_Module {

  public function onInstall() {

    $db = $this->getDb();

		//Theme Color Default Installation
    $theme = APPLICATION_PATH . '/application/themes/sesatoz';
    @chmod($theme, 0777);
    $filename = $theme . '/theme-variables.css';
    $fileExists = @file_exists($filename);
    if (empty($fileExists)) {
      @chmod($theme, 0777);
      $fh = @fopen($filename, 'w');
      $constant = ':root {
        --sesatoz-body-background-image:public/admin/blank.png;
        --sesatoz-user-photo-round:1;
        --sesatoz-left-columns-width:300px;
        --sesatoz-right-columns-width:300px;
        --sesatoz-header-design:1;
        --sesatoz-sidepanel-effect:2;
        --sesatoz-footer-background-image:public/admin/blank.png;
        --sesatoz-header-background-color:#191919;
        --sesatoz-menu-logo-font-color:#FB0060;
        --sesatoz-mainmenu-background-color:#FB0060;
        --sesatoz-mainmenu-links-color:#FFFFFF;
        --sesatoz-mainmenu-links-hover-color:#FFFFFF;
        --sesatoz-minimenu-links-color:#FFFFFF;
        --sesatoz-minimenu-links-hover-color:#FFFFFF;
        --sesatoz-minimenu-icon-background-color:#5D5D5D;
        --sesatoz-minimenu-icon-background-active-color:#FB0060;
        --sesatoz-minimenu-icon-color:#FFFFFF;
        --sesatoz-minimenu-icon-active-color:#FFFFFF;
        --sesatoz-header-searchbox-background-color:#ECEFF1;
        --sesatoz-header-searchbox-text-color:#FFFFFF;
        --sesatoz-toppanel-userinfo-background-color:#FB0060;
        --sesatoz-toppanel-userinfo-font-color:#FFFFFF;
        --sesatoz-footer-background-color:#222222;
        --sesatoz-footer-links-color:#FFFFFF;
        --sesatoz-footer-links-hover-color:#FB0060;
        --sesatoz-theme-color:#FB0060;
        --sesatoz-body-background-color:#ECEFF1;
        --sesatoz-font-color:#243238;
        --sesatoz-font-color-light:#999999;
        --sesatoz-heading-color:#243238;
        --sesatoz-links-color:#243238;
        --sesatoz-links-hover-color:#FB0060;
        --sesatoz-content-header-background-color:#FFFFFF;
        --sesatoz-content-header-font-color:#243238;
        --sesatoz-content-background-color:#FFFFFF;
        --sesatoz-content-background-color-alt:#f2f2f2;
        --sesatoz-content-border-color:#EBECEE;
        --sesatoz-form-label-color:#243238;
        --sesatoz-input-background-color:#FFFFFF;
        --sesatoz-input-font-color:#6D6D6D;
        --sesatoz-input-border-color:#CACACA;
        --sesatoz-button-background-color:#FB0060;
        --sesatoz-button-background-color-hover:#243238;
        --sesatoz-button-font-color:#FFFFFF;
        --sesatoz-button-font-hover-color:#FFFFFF;
			  --sesatoz-button-border-color:#208ED3;
			  --sesatoz-button-border-color-hover:#208ED3;
			  --sesatoz-secondary-button-background-color:#f2f2f2;
			  --sesatoz-secondary-button-background-color-hover:#e5e5e5;
			  --sesatoz-secondary-button-font-color:#212529;
			  --sesatoz-secondary-button-font-color-hover:#212529;
			  --sesatoz-secondary-button-border-color:#E4E6EB;
			  --sesatoz-secondary-button-border-color-hover:#d8dadf;
        --sesatoz-comment-background-color:#FDFDFD;
        --sesatoz-body-fontfamily:Roboto;
        --sesatoz-body-fontsize:14px;
        --sesatoz-heading-fontfamily:Roboto;
        --sesatoz-heading-fontsize:17px;
        --sesatoz-mainmenu-fontfamily:Roboto;
        --sesatoz-mainmenu-fontsize:13px;
        --sesatoz-tab-fontfamily:Roboto;
        --sesatoz-tab-fontsize:15px;
        --sesatoz-mainmenu-links-background-color-hover:#D90053;
      }';
      @fwrite($fh, $constant);
      @chmod($filename, 0777);
      @fclose($fh);
      @chmod($filename, 0777);
      @chmod($filename, 0777);
      
      $db->query('INSERT IGNORE INTO `engine4_core_settings` (`name`, `value`) VALUES
      ("sesatoz.theme.color", 1);');
    }
    //Theme Color Default Installation
    parent::onInstall();
  }

  function onEnable() {

    $db = $this->getDb();

    //Header
		$db->query('DELETE FROM `engine4_core_content` WHERE `engine4_core_content`.`name` = "core.menu-main";');
		$db->query('DELETE FROM `engine4_core_content` WHERE `engine4_core_content`.`name` = "core.menu-mini";');
		$db->query('DELETE FROM `engine4_core_content` WHERE `engine4_core_content`.`name` = "core.menu-logo";');
		$db->query('DELETE FROM `engine4_core_content` WHERE `engine4_core_content`.`name` = "core.search-mini";');
    $parent_content_id = $db->select()
		        ->from('engine4_core_content', 'content_id')
		        ->where('type = ?', 'container')
		        ->where('page_id = ?', '1')
		        ->where('name = ?', 'main')
		        ->limit(1)
		        ->query()
		        ->fetchColumn();
		if($parent_content_id) {
		
			$select = new Zend_Db_Select($db);
			$select_content = $select
					->from('engine4_core_content')
					->where('page_id = ?', 1)
					->where('type = ?', 'widget')
					->where('name = ?', 'sesatoz.header')
					->limit(1);
			$content_id = $select_content->query()->fetchObject()->content_id;
			if(empty($content_id)) {
				$db->insert('engine4_core_content', array(
					'type' => 'widget',
					'name' => 'sesatoz.header',
					'page_id' => 1,
					'parent_content_id' => $parent_content_id,
					'order' => 20,
				));
			}
		}

	  //Footer
	  $db->query('DELETE FROM `engine4_core_content` WHERE `engine4_core_content`.`name` = "core.menu-footer";');
		$parent_content_id = $db->select()
		        ->from('engine4_core_content', 'content_id')
		        ->where('type = ?', 'container')
		        ->where('page_id = ?', '2')
		        ->where('name = ?', 'main')
		        ->limit(1)
		        ->query()
		        ->fetchColumn();
		if(!empty($parent_content_id)) {
			$select = new Zend_Db_Select($db);
			$select_content = $select
					->from('engine4_core_content')
					->where('page_id = ?', 2)
					->where('type = ?', 'widget')
					->where('name = ?', 'sesatoz.menu-footer')
					->limit(1);
			$content_id = $select_content->query()->fetchObject()->content_id;
			
			if(empty($content_id)) {
				$db->insert('engine4_core_content', array(
					'type' => 'widget',
					'name' => 'sesatoz.menu-footer',
					'page_id' => 2,
					'parent_content_id' => $parent_content_id,
					'order' => 9,
				));
			}
	  }

    $select = new Zend_Db_Select($db);
    $select->from('engine4_core_themes', 'name')
            ->where('active = ?', 1)
            ->limit(1);
    $themeActive = $select->query()->fetch();
    if($themeActive) {
			$db->query("UPDATE  `engine4_core_themes` SET  `active` =  '0' WHERE  `engine4_core_themes`.`name` ='".$themeActive['name']."' LIMIT 1");
			$db->query("UPDATE  `engine4_core_modules` SET  `enabled` =  '0' WHERE  `engine4_core_modules`.`name` ='".$themeActive['name']."' LIMIT 1");
	    $db->query("UPDATE  `engine4_core_themes` SET  `active` =  '1' WHERE  `engine4_core_themes`.`name` ='sesatoz' LIMIT 1");
    }

    parent::onEnable();
  }

  public function onDisable() {

    $db = $this->getDb();

    //Header
    $db->query("DELETE FROM `engine4_core_content` WHERE `engine4_core_content`.`name` = 'sesatoz.header';");
    $parent_content_id = $db->select()
            ->from('engine4_core_content', 'content_id')
            ->where('type = ?', 'container')
            ->where('page_id = ?', '1')
            ->where('name = ?', 'main')
            ->limit(1)
            ->query()
            ->fetchColumn();
    if($parent_content_id) {
      $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'core.menu-mini',
        'page_id' => 1,
        'parent_content_id' => $parent_content_id,
        'order' => 9,
      ));
      $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'core.search-mini',
        'page_id' => 1,
        'parent_content_id' => $parent_content_id,
        'order' => 10,
      ));
      $db->insert('engine4_core_content', array(
          'type' => 'widget',
          'name' => 'core.menu-logo',
          'page_id' => 1,
          'parent_content_id' => $parent_content_id,
          'order' => 11,
      ));
      $db->insert('engine4_core_content', array(
          'type' => 'widget',
          'name' => 'core.menu-main',
          'page_id' => 1,
          'parent_content_id' => $parent_content_id,
          'order' => 12,
      ));
    }
    
    //Footer Work
    $db->query('DELETE FROM engine4_core_content WHERE `engine4_core_content`.`page_id` = 2 AND `engine4_core_content`.`name` = "sesatoz.menu-footer";');
    $db->query('DELETE FROM engine4_core_content WHERE `engine4_core_content`.`page_id` = 2 AND `engine4_core_content`.`name` = "core.menu-footer";');
    $parent_content_id = $db->select()
            ->from('engine4_core_content', 'content_id')
            ->where('type = ?', 'container')
            ->where('page_id = ?', '2')
            ->where('name = ?', 'main')
            ->limit(1)
            ->query()
            ->fetchColumn();
    if(!empty($parent_content_id)) {
      $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'core.menu-footer',
        'page_id' => 2,
        'parent_content_id' => $parent_content_id,
        'order' => 9,
      ));
    }
    
    //Theme Enabled and disabled
    $select = new Zend_Db_Select($db);
    $select->from('engine4_core_themes', 'name')
            ->where('active = ?', 1)
            ->limit(1);
    $themeActive = $select->query()->fetch();
    if($themeActive) {
      $db->query("UPDATE  `engine4_core_themes` SET  `active` =  '0' WHERE  `engine4_core_themes`.`name` ='".$themeActive['name']."' LIMIT 1");
      $db->query("UPDATE  `engine4_core_modules` SET  `enabled` =  '1' WHERE  `engine4_core_modules`.`name` ='harmony' LIMIT 1");
      $db->query("UPDATE  `engine4_core_themes` SET  `active` =  '1' WHERE  `engine4_core_themes`.`name` ='harmony' LIMIT 1");
    }
    $db->query("UPDATE `engine4_core_settings` SET `value` = '0' WHERE `engine4_core_settings`.`name` = 'harmony.changelanding';");
    
    parent::onDisable();
  }
}
