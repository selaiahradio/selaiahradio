<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: FeaturesBlockThree.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

class Sesatoz_Form_Admin_Widget_FeaturesBlockThree extends Engine_Form {

  public function init() {

    $this->setTitle('SNS - Responsive A to Z Theme - Features Block Three');
    $this->setDescription('This widget will display feature blocks on landing page of this Theme.');

    $this->addElement('Text', 'heading', array(
      'label' => 'Enter the Heading',
    ));
    $this->addElement('Text', 'description', array(
      'label' => 'Enter the Description',
    ));
    
    // Get available files
    $banner_options = array('' => '');
    $files = Engine_Api::_()->getDbTable('files', 'core')->getFiles(array('fetchAll' => 1, 'extension' => array('gif', 'jpg', 'jpeg', 'png', 'webp')));
    foreach( $files as $file ) {
      $banner_options[$file->storage_path] = $file->name;
    }
    
    for($i=1;$i<=3;$i++) {
      $dummy = 'dummy'.$i;
      $fe1img = 'fe'.$i.'img';
      $fe1heading = 'fe'.$i.'heading';
      $fe1description = 'fe'.$i.'description';
      
      $this->addElement('Dummy', $dummy, array(
          'label' => "<span style='font-weight:bold;'>Feature ".$i."</span>",
      ));
      $this->getElement($dummy)->getDecorator('Label')->setOptions(array('placement' => 'PREPEND', 'escape' => false));
      $this->addElement('Select', $fe1img, array(
        'label' => 'Upload Icon. Image to be chosen in this widget should be first uploaded from the "Layout" >> "File & Media Manager" section.',
        'multiOptions' => $banner_options,
      ));
      $this->addElement('Text', $fe1heading, array(
        'label' => 'Title',
      ));
      $this->addElement('Text', $fe1description, array(
        'label' => 'Description',
      ));
    }
  }
}
