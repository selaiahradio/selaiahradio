<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: index.tpl 2018-10-05 00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */
 
?>

<?php
  $allParams = $this->allParams;
	$request = Zend_Controller_Front::getInstance()->getRequest();
	$moduleName = $request->getModuleName();
?>
<div class="sesatoz_banner_container sesatoz_bxs" style="height:<?php echo $allParams['height']; ?>px;">
	<div class="sesatoz_banner_inner" style="height:<?php echo $allParams['height']; ?>px;background-image:url(<?php echo Engine_Api::_()->core()->getFileUrl($allParams['backgroundimage']); ?>);">
  	<div id="sesatoz_custom_navigation_banner" <?php if($allParams['textalignment'] == 'center'): ?> class="_txtcenter" <?php endif; ?>></div>
  </div>
</div>
<script type="application/javascript">
en4.core.runonce.add(function(e){
    var bowsermenulength = scriptJquery('.layout_<?php echo $moduleName; ?>_browse_menu').find('.tabs').find('ul').length;
      if(bowsermenulength == 0){
        scriptJquery('.layout_<?php echo $moduleName; ?>_browse_menu').hide();
    }
    if(scriptJquery('.layout_<?php echo $moduleName; ?>_browse_menu').length) {
      scriptJquery ("body").addClass('sesatoz_menubanner');
      var navigationMenu = scriptJquery('.layout_<?php echo $moduleName; ?>_browse_menu').find('.headline');
      var finalNavigationTitle = "<h2>"+navigationMenu.find('h2').html()+"</h2>";
      scriptJquery('#sesatoz_custom_navigation_banner').html(finalNavigationTitle);
      navigationMenu.find('h2').remove();
      var height = scriptJquery(".layout_page_header").height();
      if(document.getElementById("global_wrapper")) {
        document.getElementById("global_wrapper").setStyle("margin-top", height+"px");
      }
    } else {
      scriptJquery('.layout_sesatoz_custom_navigation_menu').hide();
    }
});
</script>
