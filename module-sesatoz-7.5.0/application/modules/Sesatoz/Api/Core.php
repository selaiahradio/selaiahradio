<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: Core.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Api_Core extends Core_Api_Abstract {
  
  public function groupMembers($groupId = '') {
    $table = Engine_Api::_()->getDbTable('users', 'user');
    $subtable = Engine_Api::_()->getDbTable('membership', 'group');
    $tableName = $table->info('name');
    $subtableName = $subtable->info('name');
    $select = $table->select()
            ->from($tableName, array('user_id', 'photo_id','displayname'))
            ->setIntegrityCheck(false)
            ->join($subtableName, '`' . $subtableName . '`.`user_id` = `' . $tableName . '`.`user_id`', array('resource_approved', 'user_approved', 'active'))
            ->where('`' . $subtableName . '`.`resource_id` = ?', $groupId)
            ->where('resource_approved =?', 1)
            ->where('user_approved =?', 1)
            ->where($subtableName . '.active =?', 1)
            ->order('RAND()');
    return $table->fetchAll($select);
  }

  public function getUserId($email) {

    $table = Engine_Api::_()->getDbTable('users','user');
    return Engine_Api::_()->getDbTable('users','user')->select()
                    ->from($table, array('user_id'))
                    ->where('email =?', $email)
                    ->query()
                    ->fetchColumn();
  }

  public function getModulesEnable() {
    $modules = Engine_Api::_()->getDbTable('modules','core')->getEnabledModuleNames();
    $moduleArray = array();
    if(engine_in_array('album',$modules))
      $moduleArray['album'] = 'Albums';
    if(engine_in_array('blog',$modules))
      $moduleArray['blog'] = 'Blogs';
    if(engine_in_array('video',$modules))
      $moduleArray['video'] = 'Videos';
    if(engine_in_array('classified',$modules))
      $moduleArray['classified'] = 'Classifieds';
    if(engine_in_array('group',$modules))
      $moduleArray['group'] = 'Groups';
    if(engine_in_array('event',$modules))
      $moduleArray['event'] = 'Events';
    if(engine_in_array('music',$modules))
      $moduleArray['music_playlist'] = 'Music';
    if(engine_in_array('sesalbum',$modules))
      $moduleArray['sesalbum_album'] = 'SNS - Advanced Photos & Albums Plugin';
    if(engine_in_array('sesblog',$modules))
      $moduleArray['sesblog_blog'] = 'SNS - Advanced Blog Plugin';
    if(engine_in_array('sesjob',$modules))
      $moduleArray['sesjob_job'] = 'SNS - Advanced Job Plugin';
    if(engine_in_array('sesvideo',$modules))
      $moduleArray['sesvideo_video'] = 'SNS - Advanced Videos & Channels Plugin';
    if(engine_in_array('sesevent',$modules))
      $moduleArray['sesevent_event'] = 'SNS - Advanced Events Plugin';
    if(engine_in_array('sesmusic',$modules))
      $moduleArray['sesmusic_album'] = 'SNS - Advanced Music Albums, Songs & Playlists Plugin';
    if(engine_in_array('sespage',$modules))
      $moduleArray['sespage_page'] = 'SNS - Page Directories Plugin';
    if(engine_in_array('sesgroup',$modules))
      $moduleArray['sesgroup_group'] = 'SNS - Group Communities Plugin ';
    if(engine_in_array('sesbusiness',$modules))
      $moduleArray['businesses'] = 'SNS - Business Directories Plugin';
    if(engine_in_array('sescontest',$modules))
      $moduleArray['contest'] = 'SNS - Advanced Contests Plugin';
  	if(engine_in_array('sesarticle',$modules))
	  $moduleArray['sesarticle'] = 'SNS - Advanced Article Plugin';
    return $moduleArray;
  }
  
  public function getMenuIcon($menuName) {

    $table = Engine_Api::_()->getDbTable('menuitems', 'core');
    $menuId =  $table->select()
                    ->from($table, 'id')
                    ->where('name =?', $menuName)
                    ->query()
                    ->fetchColumn();
    if($menuId){
      $row = Engine_Api::_()->getDbTable('menusicons','sesbasic')->getRow($menuId);
    if($row)
      return $row->icon_id;
    }
   return false;
  }

  public function setPhoto($photo, $menuId = null) {

    //GET PHOTO DETAILS
    $mainName = dirname($photo['tmp_name']) . '/' . $photo['name'];

    //GET VIEWER ID
    $photo_params = array(
        'parent_id' => $menuId,
        'parent_type' => "sesatoz_slideshow_image",
    );
    copy($photo['tmp_name'], $mainName);
    try {
      $photoFile = Engine_Api::_()->storage()->create($mainName, $photo_params);
    } catch (Exception $e) {
      if ($e->getCode() == Storage_Api_Storage::SPACE_LIMIT_REACHED_CODE) {
        echo $e->getMessage();
        exit();
      }
    }

    return $photoFile;
  }

  public function themeConstants($themeColor = array(), $fonts = array()) {

    $settings = Engine_Api::_()->getApi('settings', 'core');
    
    $constant = array(
      "sesatoz_body_background_image" => "url(".Engine_Api::_()->core()->getFileUrl($settings->getSetting('sesatoz.body.background.image', 'public/admin/blank.png')).')',
  		"sesatoz_left_columns_width" => $settings->getSetting('sesatoz.left.columns.width', '300px'),
      "sesatoz_right_columns_width" => $settings->getSetting('sesatoz.right.columns.width', '300px'),
      "sesatoz_header_design" => $settings->getSetting('sesatoz.header.design', 1),
      "sesatoz_footer_background_image" => "url(".Engine_Api::_()->core()->getFileUrl($settings->getSetting('sesatoz.footer.background.image', 'public/admin/blank.png')).')',
    );

    $themeColorsArray = array();
    if(engine_count($themeColor) > 0) {
      foreach($themeColor as $key => $value) {
        $themeColorsArray["".$key.""] = "".$value."";
      }
    } else {
      $themecustom = Engine_Api::_()->getDbTable('customthemes', 'sesatoz')->getThemeKey(array('theme_id'=> $settings->getSetting('sesatoz.theme.color', 1)));
      foreach($themecustom as $value) {
        $themeColorsArray["".$value['column_key'].""] = "".$value['value']."";
      }
    } 
    $constant = array_merge($constant, $themeColorsArray);

    //Fonts
    if(engine_count($fonts) > 0) { 
      $fontsArray = array();
      foreach($fonts as $key => $value) {
        $fontsArray["".$key.""] = "".$value."";
      }
    } else {
      $fontsArray = array(
        "sesatoz_body_fontfamily" => !empty($settings->getSetting('sesatoz.googlefonts', 0)) ? $settings->getSetting('sesatoz_googlebody_fontfamily') : ($settings->getSetting('sesatoz_body_fontfamily') ? $settings->getSetting('sesatoz_body_fontfamily') : "Roboto"),
        "sesatoz_heading_fontfamily" => !empty($settings->getSetting('sesatoz.googlefonts', 0)) ? $settings->getSetting('sesatoz_googleheading_fontfamily') : ($settings->getSetting('sesatoz_heading_fontfamily') ? $settings->getSetting('sesatoz_heading_fontfamily') : "Roboto"),
        "sesatoz_mainmenu_fontfamily" => !empty($settings->getSetting('sesatoz.googlefonts', 0)) ? $settings->getSetting('sesatoz_googlemainmenu_fontfamily') : ($settings->getSetting('sesatoz_mainmenu_fontfamily') ? $settings->getSetting('sesatoz_mainmenu_fontfamily') : "Roboto"),
        "sesatoz_tab_fontfamily" => !empty($settings->getSetting('sesatoz.googlefonts', 0)) ? $settings->getSetting('sesatoz_googletab_fontfamily') : ($settings->getSetting('sesatoz_tab_fontfamily') ? $settings->getSetting('sesatoz_tab_fontfamily') : "Roboto"),
        "sesatoz_body_fontsize" => !empty($settings->getSetting('sesatoz.googlefonts', 0)) ? $settings->getSetting('sesatoz_googlebody_fontsize') : ($settings->getSetting('sesatoz_body_fontsize') ? $settings->getSetting('sesatoz_body_fontsize') : "14px"),
        "sesatoz_heading_fontsize" => !empty($settings->getSetting('sesatoz.googlefonts', 0)) ? $settings->getSetting('sesatoz_googleheading_fontsize') : ($settings->getSetting('sesatoz_heading_fontsize') ? $settings->getSetting('sesatoz_heading_fontsize') : "17px"),
        "sesatoz_mainmenu_fontsize" => !empty($settings->getSetting('sesatoz.googlefonts', 0)) ? $settings->getSetting('sesatoz_googlemainmenu_fontsize') : ($settings->getSetting('sesatoz_mainmenu_fontsize') ? $settings->getSetting('sesatoz_mainmenu_fontsize') : "13px"),
        "sesatoz_tab_fontsize" => !empty($settings->getSetting('sesatoz.googlefonts', 0)) ? $settings->getSetting('sesatoz_googletab_fontsize') : ($settings->getSetting('sesatoz_tab_fontsize') ? $settings->getSetting('sesatoz_tab_fontsize') : "15px"),
      );
    }

    $constant = array_merge($constant, $fontsArray);

    return $constant;
  }
}
