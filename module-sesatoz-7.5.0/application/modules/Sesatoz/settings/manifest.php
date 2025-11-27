<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: manifest.php 2018-10-05  00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

return array(
	'package' => array(
        'type' => 'module',
        'name' => 'sesatoz',
        //'sku' => 'sesatoz',
        'version' => '7.5.0',
        'dependencies' => array(
            array(
                'type' => 'module',
                'name' => 'core',
                'minVersion' => '7.0.0',
            ),
        ),
        'path' => 'application/modules/Sesatoz',
        'title' => 'SNS - Responsive A to Z Theme',
        'description' => 'SNS - Responsive A to Z Theme',
        'author' => '<a href="https://socialnetworking.solutions" style="text-decoration:underline;" target="_blank">SocialNetworking.Solutions</a>',
		'thumb' => 'application/modules/Sesatoz/externals/images/thumb.png',
        'actions' => array(
                'install',
                'upgrade',
                'refresh',
                'enable',
                'disable',
        ),
        'callback' => array(
                'path' => 'application/modules/Sesatoz/settings/install.php',
                'class' => 'Sesatoz_Installer',
        ),
        'directories' =>
        array(
            'application/modules/Sesatoz',
            'application/themes/sesatoz'
        ),
        'files' => array(
            'application/languages/en/sesatoz.csv',
            'public/admin/blank.png',
            'public/admin/slide1.jpg',
            'public/admin/slide2.jpg',
            'public/admin/slide3.jpg',
            'public/admin/slide4.jpg',
            'public/admin/slider-bg-01.jpg',
            'public/admin/content-circle-bg.jpg',
            'public/admin/photo-icon.png',
            'public/admin/trophy.png',
            'public/admin/music-icon.png',
            'public/admin/video-icon.png',
            'public/admin/event-icon.png',
            'public/admin/group-icon.png',
            'public/admin/popup-bg.png',
            'public/admin/logo-az.png',
            'public/admin/hero-13.jpg',
            'public/admin/screenshot.png',
        ),
	),
    'loadDefault' => array(
    'js' => array(
      'application/modules/Sesatoz/externals/scripts/clip.js',
      'application/modules/Sesatoz/externals/scripts/jquery-latest.min.js',
      'application/modules/Sesatoz/externals/scripts/jquery.counterup.min.js',
      'application/modules/Sesatoz/externals/scripts/jquery.min.js',
      'application/modules/Sesatoz/externals/scripts/jquery.scrollbar.min.js',
      'application/modules/Sesatoz/externals/scripts/jquerymin.js',
      'application/modules/Sesatoz/externals/scripts/lity.min.js',
      'application/modules/Sesatoz/externals/scripts/slick.min.js',
      'application/modules/Sesatoz/externals/scripts/typed.js',
      'application/modules/Sesatoz/externals/scripts/waypoints.min.js',
      'application/modules/Sesatoz/externals/scripts/wow.min.js',
    ),
    'css' => array(
      'application/modules/Sesatoz/externals/styles/animate.css',
      'application/modules/Sesatoz/externals/styles/jquery.scrollbar.css',
      'application/modules/Sesatoz/externals/styles/lity.min.css',
      'application/modules/Sesatoz/externals/styles/styles.css',
    ),
  ),
	// Hooks ---------------------------------------------------------------------
	'hooks' => array(
		array(
			'event' => 'onRenderLayoutDefault',
			'resource' => 'Sesatoz_Plugin_Core'
		),
    array(
			'event' => 'onRenderLayoutDefaultSimple',
			'resource' => 'Sesatoz_Plugin_Core'
		),
    array(
      'event' => 'onUserDeleteBefore',
      'resource' => 'Sesatoz_Plugin_Core',
    ),
	),
	// Items ---------------------------------------------------------------------
	'items' => array(
		'sesatoz_slideimage', 'sesatoz_slide', 'sesatoz_banner', 'sesatoz_customthemes', 'sesatoz_newsletteremail'
	),
);
