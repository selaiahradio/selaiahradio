<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: AdminSettingsController.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_AdminSettingsController extends Core_Controller_Action_Admin {

  public function indexAction() {

    $db = Engine_Db_Table::getDefaultAdapter();

    $this->view->navigation = Engine_Api::_()->getApi('menus', 'core')->getNavigation('sesatoz_admin_main', array(), 'sesatoz_admin_main_settings');

    $this->view->form = $form = new Sesatoz_Form_Admin_Global();

    if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {
      $values = $form->getValues();
      
      include_once APPLICATION_PATH . "/application/modules/Sesatoz/controllers/License.php";
      
      if (Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.pluginactivated')) {
        
        //Landing Page Work
        $changelanding = Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.layout.enable', 0);
        if (isset($values['sesatoz_layout_enable']) && !empty($values['sesatoz_layout_enable']) && $changelanding != $values['sesatoz_layout_enable']) {
          $this->landingpagesetup($values['sesatoz_layout_enable']);
        }
				//Landing Page Work

				//Here we have set the value of theme active.
				$themeactive = Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.themeactive');
				if (empty($themeactive)) {

					$db->query("INSERT IGNORE INTO `engine4_core_themes` (`name`, `title`, `description`, `active`) VALUES ('sesatoz', 'Atoz', '', 0)");
          $themeName = 'sesatoz';
					$themeTable = Engine_Api::_()->getDbtable('themes', 'core');
					$themeSelect = $themeTable->select()
									->orWhere('theme_id = ?', $themeName)
									->orWhere('name = ?', $themeName)
									->limit(1);
					$theme = $themeTable->fetchRow($themeSelect);
					if ($theme) {
						$db = $themeTable->getAdapter();
						$db->beginTransaction();
						try {
							$themeTable->update(array('active' => 0), array('1 = ?' => 1));
							$theme->active = true;
							$theme->save();
							// clear scaffold cache
							Core_Model_DbTable_Themes::clearScaffoldCache();

							$db->commit();
						} catch (Exception $e) {
							$db->rollBack();
							throw $e;
						}
					}
					Engine_Api::_()->getApi('settings', 'core')->setSetting('sesatoz.themeactive', 1);
				}

				//Start Make extra file for atoz theme custom css
        $themeDirName = APPLICATION_PATH . '/application/themes/sesatoz';
        @chmod($themeDirName, 0777);
        if (!is_readable($themeDirName)) {
          $itemError = Zend_Registry::get('Zend_Translate')->_("You have not read permission on below file path. So, please give chmod 777 recursive permission to continue this process. Path Name: %s", $themeDirName);
          $form->addError($itemError);
          return;
        }
        $fileName = $themeDirName . '/sesatoz-custom.css';
        $fileexists = @file_exists($fileName);
        if (empty($fileexists)) {
          @chmod($themeDirName, 0777);
          if (!is_writable($themeDirName)) {
            $itemError = Zend_Registry::get('Zend_Translate')->_("You have not writable permission on below file path. So, please give chmod 777 recursive permission to continue this process. <br /> Path Name: $themeDirName");
            $form->addError($itemError);
            return;
          }
          $fh = @fopen($fileName, 'w');
          @fwrite($fh, '/* ADD YOUR CUSTOM CSS HERE */');
          @chmod($fileName, 0777);
          @fclose($fh);
          @chmod($fileName, 0777);
          @chmod($fileName, 0777);
        }
        //Start Make extra file for atoz theme custom css

        foreach ($values as $key => $value) {
          if (Engine_Api::_()->getApi('settings', 'core')->hasSetting($key, $value))
              Engine_Api::_()->getApi('settings', 'core')->removeSetting($key);
          if (!$value && strlen($value) == 0)
              continue;
          Engine_Api::_()->getApi('settings', 'core')->setSetting($key, $value);
        }

        //Save constant
        $themeConstants = Engine_Api::_()->sesatoz()->themeConstants();
        Engine_Api::_()->core()->saveThemeVariables($themeConstants, $form, 'sesatoz');

				$form->addNotice('Your changes have been saved.');
				if($error)
				$this->_helper->redirector->gotoRoute(array());
      }
    }
  }

  public function supportAction() {

    $this->view->navigation = Engine_Api::_()->getApi('menus', 'core')->getNavigation('sesatoz_admin_main', array(), 'sesatoz_admin_main_support');

  }

  public function stylingAction() {

    $this->view->navigation = Engine_Api::_()->getApi('menus', 'core')->getNavigation('sesatoz_admin_main', array(), 'sesatoz_admin_main_styling');

    $settings = Engine_Api::_()->getApi('settings', 'core');

    $this->view->customtheme_id = $this->_getParam('customtheme_id', null);

    $this->view->form = $form = new Sesatoz_Form_Admin_Styling();

    if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {

      $db = Engine_Db_Table::getDefaultAdapter();
      
      $values = $form->getValues();
      unset($values['header_settings']);
      unset($values['footer_settings']);
      unset($values['body_settings']);
      unset($values['custom_themes']);
      $theme_id = $values['theme_color'];

      if (isset($_POST['save'])) {
        $themeConstants = Engine_Api::_()->sesatoz()->themeConstants($values);
        Engine_Api::_()->core()->saveThemeVariables($themeConstants, $form, 'sesatoz');
        Engine_Api::_()->getApi('settings', 'core')->setSetting('sesatoz.theme.color', $theme_id);
      }

      foreach ($values as $key => $value) {
        if ((isset($_POST['submit']) || isset($_POST['save'])) && $values['theme_color'] > '13') {
          foreach($values as $key => $value) {
            $db->query("UPDATE `engine4_sesatoz_customthemes` SET `value` = '".$value."' WHERE `engine4_sesatoz_customthemes`.`theme_id` = '".$theme_id."' AND  `engine4_sesatoz_customthemes`.`column_key` = '".$key."';");
          }
        }
      }

      $form->addNotice('Your changes have been saved.');
      if($values['theme_color'] != 5 || $values['custom_theme_color'] < 13) {
        $this->_helper->redirector->gotoRoute(array('module' => 'sesatoz', 'controller' => 'settings', 'action' => 'styling'),'admin_default',true);
      } else if($values['theme_color'] == 5 && $values['custom_theme_color'] > 13) {
        $this->_helper->redirector->gotoRoute(array('module' => 'sesatoz', 'controller' => 'settings', 'action' => 'styling', 'customtheme_id' => $values['custom_theme_color']),'admin_default',true);
      }
    }
    $this->view->activatedTheme = $settings->getSetting('sesatoz.theme.color', 1);
  }

  public function getcustomthemecolorsAction() {

    $customtheme_id = $this->_getParam('customtheme_id', null);
    if(empty($customtheme_id))
      return;
    
    if(engine_in_array($customtheme_id, array(1,2,3,4,6,7,8,9,10,11,12,13)))
      $default = 0;
    else
      $default = 1;
      
    $themecustom = Engine_Api::_()->getDbTable('customthemes', 'sesatoz')->getThemeKey(array('theme_id'=>$customtheme_id, 'default' => $default));
    $customthecolorArray = array();
    foreach($themecustom as $value) {
      $customthecolorArray[] = $value['column_key'].'||'.$value['value'];
    }
    echo json_encode($customthecolorArray);die;
  }

  public function addCustomThemeAction() {

    $this->_helper->layout->setLayout('admin-simple');
    $customtheme_id = $this->_getParam('customtheme_id', 0);
    $this->view->form = $form = new Sesatoz_Form_Admin_CustomTheme();
    if ($customtheme_id) {
      $form->setTitle("Edit Custom Theme Name");
      $form->submit->setLabel('Save Changes');
      $customtheme = Engine_Api::_()->getDbTable('customthemes', 'sesatoz')->getThemeRow(array('customtheme_id' => $customtheme_id));
      $form->populate($customtheme->toArray());
    }
    if ($this->getRequest()->isPost()) {
      if (!$form->isValid($this->getRequest()->getPost()))
        return;
      $db = Engine_Api::_()->getDbtable('customthemes', 'sesatoz')->getAdapter();
      $db->beginTransaction();
      try {
        $table = Engine_Api::_()->getDbtable('customthemes', 'sesatoz');
        $values = $form->getValues();

        if(!$customtheme_id) {
            $customtheme = $table->createRow();
            $customtheme->setFromArray($values);
            $customtheme->save();

            $theme_id = $customtheme->customtheme_id;

            if(!empty($values['customthemeid'])) {

                $dbInsert = Engine_Db_Table::getDefaultAdapter();

                $getThemeValues = Engine_Api::_()->getDbTable('customthemes', 'sesatoz')->getThemeValues(array('customtheme_id' => $values['customthemeid']));
                foreach($getThemeValues as $key => $value) {
                    $dbInsert->query("INSERT INTO `engine4_sesatoz_customthemes` (`name`, `value`, `column_key`,`default`,`theme_id`) VALUES ('".$values['name']."','".$value->value."','".$value->column_key."','1','".$theme_id."') ON DUPLICATE KEY UPDATE `value`='".$value->value."';");
                }
                $db->query("UPDATE `engine4_sesatoz_customthemes` SET `value` = '" . $theme_id . "' WHERE theme_id = " . $theme_id . " AND column_key = 'custom_theme_color';");
                $db->query('DELETE FROM `engine4_sesatoz_customthemes` WHERE `engine4_sesatoz_customthemes`.`theme_id` = "0";');
            }
        } else if(!empty($customtheme_id)) {
            $db->query("UPDATE `engine4_sesatoz_customthemes` SET `name` = '" . $values['name'] . "' WHERE theme_id = " . $customtheme_id);
        }
        $db->commit();
        if(!$customtheme_id) {
          $message = 'Custom theme edited successfully.';
        } else {
          $message = 'New Custom theme created successfully.';
        }
        return $this->_forward('success', 'utility', 'core', array(
          'parentRedirect' => Zend_Controller_Front::getInstance()->getRouter()->assemble(array('module' => 'sesatoz', 'controller' => 'settings', 'action' => 'styling', 'customtheme_id' => $customtheme->customtheme_id),'admin_default',true),
          'messages' => array($message)
        ));
      } catch (Exception $e) {
        $db->rollBack();
        throw $e;
      }

    }

  }

  public function deleteCustomThemeAction() {

    $this->_helper->layout->setLayout('admin-simple');
    $this->view->customtheme_id = $customtheme_id = $this->_getParam('customtheme_id', 0);

    if ($this->getRequest()->isPost()) {
      $db = Engine_Db_Table::getDefaultAdapter();
      $db->beginTransaction();

      try {
        $dbQuery = Zend_Db_Table_Abstract::getDefaultAdapter();
        $dbQuery->query("DELETE FROM engine4_sesatoz_customthemes WHERE theme_id = ".$customtheme_id);
        $db->commit();
        $activatedTheme = Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.theme.color', 1);
        $this->_forward('success', 'utility', 'core', array(
            'parentRedirect' => Zend_Controller_Front::getInstance()->getRouter()->assemble(array('module' => 'sesatoz', 'controller' => 'settings', 'action' => 'styling', 'customtheme_id' => $activatedTheme),'admin_default',true),
            'messages' => array('You have successfully delete custom theme.')
        ));
      } catch (Exception $e) {
        $db->rollBack();
        throw $e;
      }

    } else {
      // Output
      $this->renderScript('admin-settings/delete-custom-theme.tpl');
    }
  }

  public function widgetCheck($params = array()) {

    $db = Zend_Db_Table_Abstract::getDefaultAdapter();
    return $db->select()
                    ->from('engine4_core_content', 'content_id')
                    ->where('type = ?', 'widget')
                    ->where('page_id = ?', $params['page_id'])
                    ->where('name = ?', $params['widget_name'])
                    ->limit(1)
                    ->query()
                    ->fetchColumn();
  }
  
  public function landingpagesetup() {

    $db = Zend_Db_Table_Abstract::getDefaultAdapter();

    // Get page param
    $pageTable = Engine_Api::_()->getDbtable('pages', 'core');
    $contentTable = Engine_Api::_()->getDbtable('content', 'core');
    
    // Make new page
    $pageObject = $pageTable->createRow();
    $pageObject->displayname = "Backup - Landing Page";
    $pageObject->provides = 'no-subject';
    $pageObject->save();
    $new_page_id = $pageObject->page_id;
    
    $old_page_content = $db->select()
        ->from('engine4_core_content')
        ->where('`page_id` = ?', 3)
        ->order(array('type', 'content_id'))
        ->query()
        ->fetchAll();
    
    $content_count = engine_count($old_page_content);
    for($i = 0; $i < $content_count; $i++){
      $contentRow = $contentTable->createRow();
      $contentRow->page_id = $new_page_id;
      $contentRow->type = $old_page_content[$i]['type'];
      $contentRow->name = $old_page_content[$i]['name'];
      if( $old_page_content[$i]['parent_content_id'] != null ) {
        $contentRow->parent_content_id = $content_id_array[$old_page_content[$i]['parent_content_id']];            
      }
      else{
        $contentRow->parent_content_id = $old_page_content[$i]['parent_content_id'];
      }
      $contentRow->order = $old_page_content[$i]['order'];
      $contentRow->params = $old_page_content[$i]['params'];
      $contentRow->attribs = $old_page_content[$i]['attribs'];
      $contentRow->save();
      $content_id_array[$old_page_content[$i]['content_id']] = $contentRow->content_id;
    }

    $widgetOrder = 1;
    $page_id = 3;
    $db->query('DELETE FROM `engine4_core_content` WHERE `engine4_core_content`.`page_id` = "3";');

    // Insert top
    $db->insert('engine4_core_content', array(
        'type' => 'container',
        'name' => 'top',
        'page_id' => $page_id,
        'order' => $widgetOrder++,
    ));
    $top_id = $db->lastInsertId();
    // Insert main
    $db->insert('engine4_core_content', array(
        'type' => 'container',
        'name' => 'main',
        'page_id' => $page_id,
        'order' => $widgetOrder++,
    ));
    $main_id = $db->lastInsertId();
    // Insert top-middle
    $db->insert('engine4_core_content', array(
        'type' => 'container',
        'name' => 'middle',
        'page_id' => $page_id,
        'parent_content_id' => $top_id,
        'order' => $widgetOrder++,
    ));
    $top_middle_id = $db->lastInsertId();
    // Insert main-middle
    $db->insert('engine4_core_content', array(
        'type' => 'container',
        'name' => 'middle',
        'page_id' => $page_id,
        'parent_content_id' => $main_id,
        'order' => $widgetOrder++,
    ));
    $main_middle_id = $db->lastInsertId();

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.home-slider',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $top_middle_id,
        'params' => '{"height":"650","title":"","nomobile":"0","name":"sesatoz.home-slider"}',
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.features',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.highlight',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"sesatoz_highlight_module":"sesevent_event","popularitycriteria":"like_count","sesatoz_highlight_design":"1","widgetdescription":"","title":"Popular Events","nomobile":"0","name":"sesatoz.highlight"}',
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.features-block-two',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"heading":"What Unique Are We Doing Inside?","description":"Our Community is unique due to various factors. Few of them are mentioned below:","dummy1":null,"fe1img":"","fe1heading":"Flexible","fe1description":"Our community is available 24x7, so you can use it as per your flexibility and requirement. We are available all time.","dummy2":null,"fe2img":"","fe2heading":"Lifetime Free","fe2description":"Our membership is free for lifetime. We time to time have paid memberships that can be subscribed on requirement basis.","dummy3":null,"fe3img":"","fe3heading":"Responsive","fe3description":"Our community is 100% responsive, so you can use it anywhere, & anytime from your laptop, mobile or any another device.","dummy4":null,"fe4img":"","fe4heading":"Directories","fe4description":"If you are business owner, or have any directory to highlight in this community, you can easily upload the same in Directories section.","dummy5":null,"fe5img":"","fe5heading":"Groups","fe5description":"Create your own groups, or join existing groups in our community and meet many new people inside.","dummy6":null,"fe6img":"","fe6heading":"Secure","fe6description":"Our website is secure and thus any transactions if made through our community are 100% secure and safe.","dummy7":null,"fe7img":"","fe7heading":"E-commerce","fe7description":"We are coming up with our own e-commerce store where you can sell, purchase products of your choice.","dummy8":null,"fe8img":"","fe8heading":"Easy to Use","fe8description":"Our community is very user friendly and easy to use. We also have FAQs and tutorials if in case you need any help.","title":"","nomobile":"0","name":"sesatoz.highlight"}',
    ));
    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.highlight',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"sesatoz_highlight_module":"sesalbum_album","popularitycriteria":"creation_date","sesatoz_highlight_design":"2","widgetdescription":"","title":"Popular Albums","nomobile":"0","name":"sesatoz.highlight"}',
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.features-block-three',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"heading":"How it Works?","description":"You must be wondering how our community works. It\u2019s too easy and in few steps:","dummy1":null,"fe1img":"","fe1heading":"Signup \/ Login","fe1description":"You need to signup on our community to get started. If already have an account, simply login with your details.","dummy2":null,"fe2img":"","fe2heading":"Post Content","fe2description":"Start by posting your updates, content like groups, contests, pages, businesses, blogs, quotes, etc inside.","dummy3":null,"fe3img":"","fe3heading":"Share Globally","fe3description":"You can share content, profiles or posts from within this community to many social networking sites globally.","title":"","nomobile":"0","name":"sesatoz.features-block-three"}',
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.highlight',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"sesatoz_highlight_module":"sesvideo_video","popularitycriteria":"creation_date","sesatoz_highlight_design":"5","widgetdescription":"","title":"Popular Videos","nomobile":"0","name":"sesatoz.highlight"}',
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.highlight',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"sesatoz_highlight_module":"sesmusic_album","popularitycriteria":"like_count","sesatoz_highlight_design":"4","widgetdescription":"","title":"Popular Music","nomobile":"0","name":"sesatoz.highlight"}',
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.counters',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"backgroundimage":"public\/admin\/hero-13.jpg","counter1":"5000+","counter1text":"Members","counter2":"6500+","counter2text":"Directories","counter3":"10000+","counter3text":"Products","counter4":"2000+","counter4text":"Prayers","title":"","nomobile":"0","name":"sesatoz.counters"}',
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.highlight',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
    ));
    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.mobile-app',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"heading":"Download App","description":"Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged.","design":"2","mobilescreenshot":"public\/admin\/screenshot.png","androidlink":"#","ioslink":"#","title":"","nomobile":"0","name":"sesatoz.mobile-app"}',
    ));
    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.highlight',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"sesatoz_highlight_module":"sesblog_blog","popularitycriteria":"creation_date","sesatoz_highlight_design":"3","widgetdescription":"","title":"Popular Blogs","nomobile":"0","name":"sesatoz.highlight"}',
    ));
    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.member-cloud',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
        'params' => '{"title":"","name":"sesatoz.member-cloud"}',
    ));

    $db->insert('engine4_core_content', array(
        'type' => 'widget',
        'name' => 'sesatoz.static-buttons',
        'page_id' => 3,
        'order' => $widgetOrder++,
        'parent_content_id' => $main_middle_id,
    ));
  }

  //Upload Home Banner images
	public function uploadHomeBanner(){

		$db = Zend_Db_Table_Abstract::getDefaultAdapter();
		$slideData = array('slide_1', 'slide_2', 'slide_3');
		foreach($slideData as $data) {
      $data1 = explode('_', $data);
      $PathFile = APPLICATION_PATH . DIRECTORY_SEPARATOR . 'application' . DIRECTORY_SEPARATOR . 'modules' . DIRECTORY_SEPARATOR . 'Sesatoz' . DIRECTORY_SEPARATOR . "externals" . DIRECTORY_SEPARATOR . "images" . DIRECTORY_SEPARATOR . "homebanner" . DIRECTORY_SEPARATOR;
      if (is_file($PathFile . $data . '.jpg')) {
        $storage = Engine_Api::_()->getItemTable('storage_file');
        $filename = $storage->createFile($PathFile . $data.'.jpg', array(
            'parent_id' => $data1[1],
            'parent_type' => 'sesatoz_slide',
            'user_id' => Engine_Api::_()->user()->getViewer()->getIdentity(),
        ));
        $file_id = $filename->file_id;
        $db->query("UPDATE `engine4_sesatoz_slides` SET `file_id` = '" . $file_id . "' WHERE slide_id = " . $data1[1]);
      }
		}
	}

  public function typographyAction() {

    $this->view->navigation = Engine_Api::_()->getApi('menus', 'core')->getNavigation('sesatoz_admin_main', array(), 'sesatoz_admin_main_typography');

    $this->view->form = $form = new Sesatoz_Form_Admin_Typography();

    if ($this->getRequest()->isPost() && $form->isValid($this->getRequest()->getPost())) {

      $values = $form->getValues();
      
      $fontArray = array();

      if($values['sesatoz_googlefonts']) {

        $googleFontVariants = Engine_Api::_()->core()->getGoogleFonts('variants');

        $fontArray['sesatoz_body_fontfamily'] = $values['sesatoz_googlebody_fontfamily'];
        $fontArray['sesatoz_heading_fontfamily'] = $values['sesatoz_googleheading_fontfamily'];
        $fontArray['sesatoz_mainmenu_fontfamily'] = $values['sesatoz_googlemainmenu_fontfamily'];
        $fontArray['sesatoz_tab_fontfamily'] = $values['sesatoz_googletab_fontfamily'];

        $fontArray['sesatoz_body_fontsize'] = $values['sesatoz_googlebody_fontsize'];
        $fontArray['sesatoz_heading_fontsize'] = $values['sesatoz_googleheading_fontsize'];
        $fontArray['sesatoz_mainmenu_fontsize'] = $values['sesatoz_googlemainmenu_fontsize'];
        $fontArray['sesatoz_tab_fontsize'] = $values['sesatoz_googletab_fontsize'];

        $values['sesatoz_googlebody_fontfamilyvariants'] = implode(",", $googleFontVariants[$values['sesatoz_googlebody_fontfamily']]);
        $values['sesatoz_googleheading_fontfamilyvariants'] = implode(",", $googleFontVariants[$values['sesatoz_googleheading_fontfamily']]);
        $values['sesatoz_googlemainmenu_fontfamilyvariants'] = implode(",", $googleFontVariants[$values['sesatoz_googlemainmenu_fontfamily']]);
        $values['sesatoz_googletab_fontfamilyvariants'] = implode(",", $googleFontVariants[$values['sesatoz_googletab_fontfamily']]);
      } else {
        $fontArray['sesatoz_body_fontfamily'] = $values['sesatoz_body_fontfamily'];
        $fontArray['sesatoz_heading_fontfamily'] = $values['sesatoz_heading_fontfamily'];
        $fontArray['sesatoz_mainmenu_fontfamily'] = $values['sesatoz_mainmenu_fontfamily'];
        $fontArray['sesatoz_tab_fontfamily'] = $values['sesatoz_tab_fontfamily'];

        $fontArray['sesatoz_body_fontsize'] = $values['sesatoz_body_fontsize'];
        $fontArray['sesatoz_heading_fontsize'] = $values['sesatoz_heading_fontsize'];
        $fontArray['sesatoz_mainmenu_fontsize'] = $values['sesatoz_mainmenu_fontsize'];
        $fontArray['sesatoz_tab_fontsize'] = $values['sesatoz_tab_fontsize'];
      }

      foreach ($values as $key => $value) {
        Engine_Api::_()->getApi('settings', 'core')->setSetting($key, $value);
      }
      
      //Save constant
      $themeConstants = Engine_Api::_()->sesatoz()->themeConstants(array(), $fontArray);
      Engine_Api::_()->core()->saveThemeVariables($themeConstants, $form, 'sesatoz');

      $form->addNotice('Your changes have been saved.');
      $this->_helper->redirector->gotoRoute(array());
    }
  }
}
