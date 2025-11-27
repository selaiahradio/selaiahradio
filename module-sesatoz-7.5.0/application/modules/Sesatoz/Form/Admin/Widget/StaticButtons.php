<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: StaticButtons.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Form_Admin_Widget_StaticButtons extends Engine_Form {

  public function init() {

    $this->setTitle('SNS - Responsive A to Z Theme - Static Buttons');
    $this->setDescription('SNS - Responsive A to Z Theme - Static Buttons');

    $this->addElement('Text', 'heading', array(
      'label' => 'Enter the Heading',
    ));
    
    $this->addElement('Text', 'buttton1text', array(
      'label' => 'Enter Button 1 Text',
    ));
    $this->addElement('Text', 'buttton1url', array(
      'label' => 'Enter Button 1 Url',
    ));
    
    $this->addElement('Text', 'buttton2text', array(
      'label' => 'Enter Button 2 Text',
    ));
    $this->addElement('Text', 'buttton2url', array(
      'label' => 'Enter Button 2 Url',
    ));
    
    
    $this->addElement('Text', 'buttton3text', array(
      'label' => 'Enter Button 3 Text',
    ));
    $this->addElement('Text', 'buttton3url', array(
      'label' => 'Enter Button 3 Url',
    ));
  }
}
