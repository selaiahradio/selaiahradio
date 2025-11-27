<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: disimss_message.tpl 2018-10-05 00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */
 
?>
<?php echo $this->partial('_admin_breadcrumb.tpl', 'core', array('parentMenuItemName' => 'core_admin_main_plugins', 'childMenuItemName' => 'core_admin_main_plugins_sesatoz')); ?>
<style>
.sesatoz_nav_btns{
	float:right;
	margin-top:-62px !important;
}
.sesatoz_nav_btns a{
	background-color:#208ed3;
	border-radius:3px;
	background-position:10px center;
	background-repeat:no-repeat;
	color:#fff !important;
	float:left;
	font-weight:bold;
	padding:7px 15px 7px 30px;
	margin-left:10px;
	position:relative;
}
.sesatoz_nav_btns a:before{
	font-family:'Font Awesome 5 Free';
	left:10px;
	position:absolute;
	font-size:17px;
	font-weight:normal;
	top:5px;
}
.sesatoz_nav_btns a:hover{
	text-decoration:none;
	opacity:.8;
}
.sesatoz_nav_btns .request-btn:before{
	content:"\f059"
}
</style>

<h2 class="page_heading"><?php echo $this->translate("SNS - Responsive A to Z Theme") ?></h2>
<div class="sesatoz_nav_btns">
  <a href="<?php echo $this->url(array('module' => 'sesatoz', 'controller' => 'settings', 'action' => 'support'),'admin_default',true); ?>" class="request-btn">Help & Support</a>
</div>
<?php if(!Engine_Api::_()->getDbTable('modules', 'core')->isModuleEnabled('sesbasic')) { ?>
  	<div class="tip"><span><?php echo $this->translate("This plugin requires \"<a href='https://socialnetworking.solutions/social-engine/socialenginesolutions-basic-required-plugin/' target='_blank'>SocialNetworking.Solutions (SNS) Basic Required Plugin </a>\" to be installed and enabled on your website for Location and various other features to work. Please get the plugin from <a href='https://socialnetworking.solutions/social-engine/socialenginesolutions-basic-required-plugin/' target='_blank'>here</a> to install and enable on your site."); ?></span></div>
  <?php } ?>
<?php $sesatoz_landingpage = Zend_Registry::isRegistered('sesatoz_landingpage') ? Zend_Registry::get('sesatoz_landingpage') : null; ?>
<?php if(!empty($sesatoz_landingpage)) { ?>
  <?php if(is_countable($this->navigation) && engine_count($this->navigation) ): ?>
    <div class='tabs'>
      <?php echo $this->navigation()->menu()->setContainer($this->navigation)->render(); ?>
    </div>
  <?php endif; ?>
<?php } ?>
