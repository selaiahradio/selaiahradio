<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: custom_themes.tpl 2018-10-05 00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */
 
?>
<div class="sesatoz_styling_buttons">
  <?php echo $this->htmlLink(array('route' => 'admin_default', 'module' => 'sesatoz', 'controller' => 'settings', 'action' => 'add-custom-theme'), $this->translate("Add New Custom Theme"), array('class' => 'smoothbox sesatoz_button sesatoz_add_theme', 'id' => 'custom_themes')); ?>
	<?php echo $this->htmlLink(array('route' => 'admin_default', 'module' => 'sesatoz', 'controller' => 'settings', 'action' => 'add-custom-theme'), $this->translate("Edit Custom Theme Name"), array('class' => 'smoothbox sesatoz_button', 'id' => 'edit_custom_themes')); ?>
	<?php echo $this->htmlLink(array('route' => 'admin_default', 'module' => 'sesatoz', 'controller' => 'settings', 'action' => 'delete-custom-theme'), $this->translate("Delete Custom Theme"), array('class' => 'smoothbox sesatoz_button', 'id' => 'delete_custom_themes')); ?>
	<a href="javascript:void(0);" class="sesatoz_button disabled" id="deletedisabled_custom_themes" style="display: none;"><?php echo $this->translate("Delete Custom Theme"); ?></a>
</div>
