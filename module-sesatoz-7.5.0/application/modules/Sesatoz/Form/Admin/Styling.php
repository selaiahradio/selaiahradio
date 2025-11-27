<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: Styling.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Form_Admin_Styling extends Engine_Form {

  public function init() {

    $settings = Engine_Api::_()->getApi('settings', 'core');
    $sesatozApi = Engine_Api::_()->sesatoz();
    $this->setTitle('Manage Color Schemes')
            ->setDescription('Here, you can manage the color schemes of your website.');

    $settings = Engine_Api::_()->getApi('settings', 'core');
    $api = Engine_Api::_()->core();

    $theme_color = $settings->getSetting('sesatoz.theme.color', 1);

    $customThemes = Engine_Api::_()->getDbTable('customthemes', 'sesatoz')->getCustomThemes(array('all' => 1));
    foreach($customThemes as $customTheme) {
      if(engine_in_array($customTheme['theme_id'], array(1,2,3,4,6,7,8,9,10,11,12,13))) {
        $themeOptions[$customTheme['theme_id']] = '<img src="./application/modules/Sesatoz/externals/images/color-scheme/'.$customTheme['theme_id'].'.png" alt="" />';
      } else {
        $themeOptions[$customTheme['theme_id']] = '<img src="./application/modules/Sesatoz/externals/images/color-scheme/custom.png" alt="" /> <span class="custom_theme_name">'. $customTheme->name.'</span>';
      }
    }

    $this->addElement('Radio', 'theme_color', array(
      'label' => 'Color Schemes',
      'multiOptions' => $themeOptions,
      'onclick' => 'changeThemeColor(this.value, "")',
      'escape' => false,
      'value' => $theme_color,
    ));

    $this->addElement('dummy', 'custom_themes', array(
      'decorators' => array(array('ViewScript', array(
        'viewScript' => 'application/modules/Sesatoz/views/scripts/custom_themes.tpl',
        'class' => 'form element',
      )))
    ));

    $themecustom = Engine_Api::_()->getDbTable('customthemes', 'sesatoz')->getThemeKey(array('theme_id'=>$theme_color, 'default' => 0));
    foreach($themecustom as $value) {
      ${$value['column_key']} = $value['value'];
    }

    //Start Header Styling
    $this->addElement('Dummy', 'header_settings', array(
        'label' => 'Header Styling Settings',
    ));
    $this->addElement('Text', "sesatoz_header_background_color", array(
        'label' => 'Header Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_header_background_color,
    ));

    $this->addElement('Text', "sesatoz_menu_logo_font_color", array(
        'label' => 'Menu Logo Font Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_menu_logo_font_color,
    ));

    $this->addElement('Text', "sesatoz_mainmenu_background_color", array(
        'label' => 'Main Menu Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_mainmenu_background_color,
    ));

    $this->addElement('Text', "sesatoz_mainmenu_links_color", array(
        'label' => 'Main Menu Link Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_mainmenu_links_color,
    ));
    $this->addElement('Text', "sesatoz_mainmenu_links_background_color_hover", array(
        'label' => 'Main Menu Background Hover Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_mainmenu_links_background_color_hover,
    ));
    $this->addElement('Text', "sesatoz_mainmenu_links_hover_color", array(
        'label' => 'Main Menu Link Hover Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_mainmenu_links_hover_color,
    ));

    $this->addElement('Text', "sesatoz_minimenu_links_color", array(
        'label' => 'Mini Menu Link Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_minimenu_links_color,
    ));

    $this->addElement('Text', "sesatoz_minimenu_links_hover_color", array(
        'label' => 'Mini Menu Link Hover Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_minimenu_links_hover_color,
    ));

    $this->addElement('Text', "sesatoz_minimenu_icon_background_color", array(
        'label' => 'Mini Menu Icon Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_minimenu_icon_background_color,
    ));
    $this->addElement('Text', "sesatoz_minimenu_icon_background_active_color", array(
        'label' => 'Mini Menu Active Icon Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_minimenu_icon_background_active_color,
    ));

    $this->addElement('Text', "sesatoz_minimenu_icon_color", array(
        'label' => 'Mini Menu Icon Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_minimenu_icon_color,
    ));
    $this->addElement('Text', "sesatoz_minimenu_icon_active_color", array(
        'label' => 'Mini Menu Icon Active Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_minimenu_icon_active_color,
    ));

    $this->addElement('Text', "sesatoz_header_searchbox_background_color", array(
        'label' => 'Header Searchbox Border Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_header_searchbox_background_color,
    ));

    $this->addElement('Text', "sesatoz_header_searchbox_text_color", array(
        'label' => 'Header Searchbox Text Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_header_searchbox_text_color,
    ));

    //Top Panel Color
    $this->addElement('Text', "sesatoz_toppanel_userinfo_background_color", array(
        'label' => 'Background Color for User section in Main Menu',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_toppanel_userinfo_background_color,
    ));
    $this->addElement('Text', "sesatoz_toppanel_userinfo_font_color", array(
        'label' => 'Font Color for User Section in Main Menu',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_toppanel_userinfo_font_color,
    ));
    //Top Panel Color


    $this->addDisplayGroup(array('sesatoz_header_background_color', 'sesatoz_menu_logo_font_color', 'sesatoz_mainmenu_background_color', 'sesatoz_mainmenu_links_color', 'sesatoz_mainmenu_links_background_color_hover', 'sesatoz_mainmenu_links_hover_color', 'sesatoz_minimenu_links_color', 'sesatoz_minimenu_links_hover_color', 'sesatoz_minimenu_icon_background_color', 'sesatoz_minimenu_icon_background_active_color', 'sesatoz_minimenu_icon_color', 'sesatoz_minimenu_icon_active_color',  'sesatoz_header_searchbox_background_color', 'sesatoz_header_searchbox_text_color','sesatoz_toppanel_userinfo_background_color','sesatoz_toppanel_userinfo_font_color'), 'header_settings_group', array('disableLoadDefaultDecorators' => true));
    $header_settings_group = $this->getDisplayGroup('header_settings_group');
    $header_settings_group->setDecorators(array('FormElements', 'Fieldset', array('HtmlTag', array('tag' => 'div', 'id' => 'header_settings_group'))));
    //End Header Styling
    //Start Footer Styling
    $this->addElement('Dummy', 'footer_settings', array(
        'label' => 'Footer Styling Settings',
    ));
    $this->addElement('Text', "sesatoz_footer_background_color", array(
        'label' => 'Footer Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_footer_background_color,
    ));

//     $this->addElement('Text', "sesatoz_footer_heading_color", array(
//         'label' => 'Footer Heading Color',
//         'allowEmpty' => false,
//         'required' => true,
//         'class' => 'SEcolor',
//         'value' => $sesatoz_footer_heading_color,
//     ));

    $this->addElement('Text', "sesatoz_footer_links_color", array(
        'label' => 'Footer Link Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_footer_links_color,
    ));

    $this->addElement('Text', "sesatoz_footer_links_hover_color", array(
        'label' => 'Footer Link Hover Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_footer_links_hover_color,
    ));
    $this->addDisplayGroup(array('sesatoz_footer_background_color', 'sesatoz_footer_heading_color', 'sesatoz_footer_links_color', 'sesatoz_footer_links_hover_color'), 'footer_settings_group', array('disableLoadDefaultDecorators' => true));
    $footer_settings_group = $this->getDisplayGroup('footer_settings_group');
    $footer_settings_group->setDecorators(array('FormElements', 'Fieldset', array('HtmlTag', array('tag' => 'div', 'id' => 'footer_settings_group'))));
    //End Footer Styling
    //Start Body Styling
    $this->addElement('Dummy', 'body_settings', array(
        'label' => 'Body Styling Settings',
    ));
    $this->addElement('Text', "sesatoz_theme_color", array(
        'label' => 'Theme Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_theme_color,
    ));


    $this->addElement('Text', "sesatoz_body_background_color", array(
        'label' => 'Body Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_body_background_color,
    ));

    $this->addElement('Text', "sesatoz_font_color", array(
        'label' => 'Font Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_font_color,
    ));

    $this->addElement('Text', "sesatoz_font_color_light", array(
        'label' => 'Font Light Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_font_color_light,
    ));

    $this->addElement('Text', "sesatoz_heading_color", array(
        'label' => 'Heading Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_heading_color,
    ));

    $this->addElement('Text', "sesatoz_links_color", array(
        'label' => 'Link Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_links_color,
    ));

    $this->addElement('Text', "sesatoz_links_hover_color", array(
        'label' => 'Link Hover Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_links_hover_color,
    ));

    $this->addElement('Text', "sesatoz_content_header_background_color", array(
        'label' => 'Content Header Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_content_header_background_color,
    ));
    $this->addElement('Text', "sesatoz_content_header_font_color", array(
        'label' => 'Content Header Font Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_content_header_font_color,
    ));

    $this->addElement('Text', "sesatoz_content_background_color", array(
        'label' => 'Content Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_content_background_color,
    ));

    $this->addElement('Text', "sesatoz_content_background_color_alt", array(
        'label' => 'Content Background Alt Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_content_background_color_alt,
    ));

    $this->addElement('Text', "sesatoz_content_border_color", array(
        'label' => 'Content Border Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_content_border_color,
    ));

    $this->addElement('Text', "sesatoz_form_label_color", array(
        'label' => 'Form Label Font Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_form_label_color,
    ));

    $this->addElement('Text', "sesatoz_input_background_color", array(
        'label' => 'Input Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_input_background_color,
    ));

    $this->addElement('Text', "sesatoz_input_font_color", array(
        'label' => 'Input Font Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_input_font_color,
    ));

    $this->addElement('Text', "sesatoz_input_border_color", array(
        'label' => 'Input Border Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_input_border_color,
    ));

    $this->addElement('Text', "sesatoz_button_background_color", array(
        'label' => 'Button Background Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_button_background_color,
    ));
    $this->addElement('Text', "sesatoz_button_background_color_hover", array(
        'label' => 'Button Background Hovor Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_button_background_color_hover,
    ));

    $this->addElement('Text', "sesatoz_button_font_color", array(
        'label' => 'Button Font Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_button_font_color,
    ));
    $this->addElement('Text', "sesatoz_button_font_hover_color", array(
        'label' => 'Button Font Hover Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_button_font_hover_color,
    ));
    $this->addElement('Text', "sesatoz_button_border_color", array(
        'label' => 'Button Border Color',
        'allowEmpty' => false,
        'required' => true,
        'class' => 'SEcolor',
        'value' => $sesatoz_button_border_color,
    ));
    $this->addElement('Text', "sesatoz_button_border_color_hover", array(
      'label' => 'Button Border Hover Color',
      'allowEmpty' => false,
      'required' => true,
      'class' => 'SEcolor',
      'value' => $sesatoz_button_border_color_hover,
    ));
    $this->addElement('Text', "sesatoz_secondary_button_background_color", array(
      'label' => 'Secondary Button Background Color',
      'allowEmpty' => false,
      'required' => true,
      'class' => 'SEcolor',
      'value' => $sesatoz_secondary_button_background_color,
    ));
    $this->addElement('Text', "sesatoz_secondary_button_background_color_hover", array(
      'label' => 'Secondary Button Background Hover Color',
      'allowEmpty' => false,
      'required' => true,
      'class' => 'SEcolor',
      'value' => $sesatoz_secondary_button_background_color_hover,
    ));
    $this->addElement('Text', "sesatoz_secondary_button_font_color", array(
      'label' => 'Secondary Button Font Color',
      'allowEmpty' => false,
      'required' => true,
      'class' => 'SEcolor',
      'value' => $sesatoz_secondary_button_font_color,
    ));
    $this->addElement('Text', "sesatoz_secondary_button_font_color_hover", array(
      'label' => 'Secondary Button Font Hover Color',
      'allowEmpty' => false,
      'required' => true,
      'class' => 'SEcolor',
      'value' => $sesatoz_secondary_button_font_color_hover,
    ));
    $this->addElement('Text', "sesatoz_secondary_button_border_color", array(
      'label' => 'Secondary Button Border Color',
      'allowEmpty' => false,
      'required' => true,
      'class' => 'SEcolor',
      'value' => $sesatoz_secondary_button_border_color,
    ));
    $this->addElement('Text', "sesatoz_secondary_button_border_color_hover", array(
      'label' => 'Secondary Button Border Hover Color',
      'allowEmpty' => false,
      'required' => true,
      'class' => 'SEcolor',
      'value' => $sesatoz_secondary_button_border_color_hover,
    ));
    $this->addElement('Text', "sesatoz_comments_background_color", array(
      'label' => 'Comments Background Color',
      'allowEmpty' => false,
      'required' => true,
      'class' => 'SEcolor',
      'value' => $sesatoz_comments_background_color,
    ));


    $this->addDisplayGroup(array('sesatoz_theme_color','sesatoz_body_background_color', 'sesatoz_font_color', 'sesatoz_font_color_light', 'sesatoz_heading_color', 'sesatoz_links_color', 'sesatoz_links_hover_color', 'sesatoz_content_header_background_color', 'sesatoz_content_header_font_color', 'sesatoz_content_background_color', 'sesatoz_content_background_color_alt', 'sesatoz_content_border_color', 'sesatoz_form_label_color', 'sesatoz_input_background_color', 'sesatoz_input_font_color', 'sesatoz_input_border_color', 'sesatoz_button_background_color', 'sesatoz_button_background_color_hover', 'sesatoz_button_font_color', 'sesatoz_button_font_hover_color', 'sesatoz_button_border_color','sesatoz_button_border_color_hover','sesatoz_secondary_button_background_color','sesatoz_secondary_button_background_color_hover','sesatoz_secondary_button_font_color','sesatoz_secondary_button_font_color','sesatoz_secondary_button_font_color_hover','sesatoz_secondary_button_border_color','sesatoz_secondary_button_border_color_hover', 'sesatoz_comments_background_color'), 'body_settings_group', array('disableLoadDefaultDecorators' => true));
    $body_settings_group = $this->getDisplayGroup('body_settings_group');
    $body_settings_group->setDecorators(array('FormElements', 'Fieldset', array('HtmlTag', array('tag' => 'div', 'id' => 'body_settings_group'))));
    //End Body Styling

    //Add submit button
    $this->addElement('Button', 'save', array(
        'label' => 'Save Changes',
        'type' => 'submit',
        'ignore' => true,
        'decorators' => array('ViewHelper')
    ));
    $this->addElement('Button', 'submit', array(
        'label' => 'Save as Draft',
        'type' => 'submit',
        'ignore' => true,
        'decorators' => array('ViewHelper')
    ));
    $this->addDisplayGroup(array('save', 'submit'), 'buttons');
  }

}
