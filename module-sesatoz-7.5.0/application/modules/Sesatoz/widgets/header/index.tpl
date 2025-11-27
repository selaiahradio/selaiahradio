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
<?php if(empty($this->viewer_id)) { ?>
  <script>
    en4.core.runonce.add(function(e) {
      if(scriptJquery('.core_mini_auth'))
        scriptJquery('.core_mini_auth').find('span').html('<?php echo $this->translate("Sign In"); ?>');
      if(scriptJquery('.core_mini_signup'))
        scriptJquery('.core_mini_signup').find('span').html('<?php echo $this->translate("Sign Up"); ?>');
    });
  </script>
<?php } ?>
<div class="<?php if($this->headerDesign == 1){ ?> sesatoz_header_horrizontal<?php }else{ ?>sesatoz_header_vertical<?php } ?>">
  <div class="header_top clearfix">
    <div class="header_top_container clearfix">

      <?php if($this->show_menu): ?>	
        <?php if(Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.header.design', 2) == 2) { ?>
          <div class="sidebar_panel_menu_btn">
            <a href="javascript:void(0);" id="sidebar_panel_menu_btn"><i></i></a>
          </div> 
        <?php } ?>
      <?php endif; ?> 

      <?php if($this->show_logo):?>
        <div class="header_logo">
          <?php echo $this->content()->renderWidget('sesatoz.menu-logo'); ?>
        </div>
      <?php endif; ?>
      <?php if($this->show_search):?>
        <a href="javascript:void(0);" class="mobile_search_toggle_btn fa fa-search" id="mobile_search_toggle"></a>
      <?php endif; ?>
      <div class="minimenu_search_box" id="minimenu_search_box">
        <?php if($this->show_search):
          if(defined('sesadvancedsearch')){
              echo $this->content()->renderWidget("advancedsearch.search");
          }else{
              echo $this->content()->renderWidget("core.search-mini");
          }
          ?>
        <?php endif; ?>  
      </div>
      <?php if($this->show_mini):?>
        <div class="header_minimenu <?php if(Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.miniuserphotoround',1)): ?> _isrounded <?php endif; ?><?php if(empty($this->viewer_id)) { ?> _guestmenu<?php } ?>">
          <?php echo $this->content()->renderWidget("core.menu-mini"); ?>
        </div>
      <?php endif; ?>
    </div>
  </div>
  <?php if($this->show_menu):?>
    <div class="header_main_menu clearfix" id="sesatoz_main_menu">
      <div class="header_main_menu_container">
        <?php if(Engine_Api::_()->getDbTable('modules', 'core')->isModuleEnabled('sesmenu')) { ?>
          <?php echo $this->content()->renderWidget("sesmenu.main-menu"); ?>
        <?php } else { ?>
          <?php echo $this->content()->renderWidget("sesatoz.menu-main"); ?>
        <?php } ?>
      </div>
    </div>
  <?php endif; ?>
</div>
<script>
	en4.core.runonce.add(function(e){
	var height = scriptJquery('.layout_page_header').height();
		if(document.getElementById('global_wrapper')) {
	    scriptJquery('#global_wrapper').css('margin-top', height+"px");
	  }
	});

  scriptJquery("#core_menu_mini_menu > ul > li > a").click(function() {
    scriptJquery(this).parent().addClass('active').siblings().removeClass('active');
  });
  AttachEventListerSE('click','#mobile_search_toggle',function(){
    if(scriptJquery (this).hasClass('active')){
     scriptJquery (this).removeClass('active');
     scriptJquery ('.minimenu_search_box').removeClass('open_search');
    }else{
     scriptJquery (this).addClass('active');
     scriptJquery ('.minimenu_search_box').addClass('open_search');
    }
 });

  en4.core.runonce.add(function(e) {
    var wow = new WOW ({
     offset:       75,          // distance to the element when triggering the animation (default is 0)
      mobile:       false,       // trigger animations on mobile devices (default is true)
    });
   wow.init();
  });
</script>
