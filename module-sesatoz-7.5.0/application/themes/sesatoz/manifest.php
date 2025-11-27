<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Themes
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: manifest.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */
 
return array (
  'package' => 
  array (
    'type' => 'theme',
    'name' => 'SNS - Responsive A to Z Theme',
    'version' => '7.5.0',
    'path' => 'application/themes/sesatoz',
    'repository' => 'socialnetworking.solutions',
    'title' => '<span style="color:#DDDDDD">SNS - Responsive A t Z Theme</span>',
    'thumb' => 'atoz_theme.jpg',
    'author' => '<a href="https://socialnetworking.solutions/" target="_blank" title="Visit our website!">SocialNetworking.Solutions</a>',
    'actions' => 
    array (
      0 => 'install',
      1 => 'upgrade',
      2 => 'refresh',
      3 => 'remove',
    ),
    'callback' => 
    array (
      'class' => 'Engine_Package_Installer_Theme',
    ),
    'directories' => 
    array (
      0 => 'application/themes/sesatoz',
    ),
    'description' => '',
  ),
  'includefiles' =>
    array (
      'sesatoz-custom.css',
      'media-queries.css',
      'theme.css',
      'variables.css',
      'theme-variables.css',
    ),
  'files' => 
  array (
    'theme.css',
    'variables.css',
		'media-queries.css',
    'sesatoz-custom.css'
  )
); 
