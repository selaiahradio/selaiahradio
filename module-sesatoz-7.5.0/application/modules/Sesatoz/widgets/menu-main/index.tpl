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
$module_name = Zend_Controller_Front::getInstance()->getRequest()->getModuleName();
$action_name = Zend_Controller_Front::getInstance()->getRequest()->getActionName();
$controller_name = Zend_Controller_Front::getInstance()->getRequest()->getControllerName();
?>
<?php if ($this->headerDesign == 1) { ?>
  <?php $countMenu = 0; ?>
  <a class="atoz_mobile_nav_toggle" id="atoz_mobile_nav_toggle" href="javascript:void(0);"><i class="fa fa-bars"></i></a>
  <div class="sesatoz_mobile_nav sesatoz_main_menu" id="atoz_mobile_nav">
    <ul class="navigation">
      <?php foreach ($this->navigation as $navigationMenu): ?>
        <?php
        $explodedString = explode(' ', @$navigationMenu->class);
        $menuName = end($explodedString);
        $moduleName = str_replace('core_main_', '', $menuName);
        if (strpos($moduleName, 'custom_') !== 0) {
          $moduleName = $moduleName . '_main';
        }
        ?>
        <?php $mainMenuIcon = Engine_Api::_()->sesatoz()->getMenuIcon(end($explodedString)); ?>
        <?php
        if ($this->submenu) {
          $subMenus = Engine_Api::_()->getApi('menus', 'core')->getNavigation($moduleName);
          $menuSubArray = $subMenus->toArray();
        } else
          $subMenus = array();
        ?>
        <li class="<?php if ($navigationMenu->active): ?>active<?php endif; ?> <?php if (engine_count($subMenus) > 0): ?>toggled_menu_parant<?php endif; ?>">
          <?php if (end($explodedString) == 'core_main_invite'): ?>
            <a <?php if ($navigationMenu->get('target')): ?> target='<?php echo $navigationMenu->get('target') ?>' <?php endif; ?> class="<?php echo $navigationMenu->class ?>" href='<?php echo $this->url(array('module' => 'invite'), $navigationMenu->route, true) ?>'>
            <?php elseif (end($explodedString) == 'core_main_home' && ($this->viewer->getIdentity() != 0)): ?>
              <a <?php if ($navigationMenu->get('target')): ?> target='<?php echo $navigationMenu->get('target') ?>' <?php endif; ?> class="<?php echo $navigationMenu->class ?>" href='<?php echo $this->url(array('action' => 'home'), $navigationMenu->route, true) ?>'>
              <?php else: ?>
                <a <?php if ($navigationMenu->get('target')): ?> target='<?php echo $navigationMenu->get('target') ?>' <?php endif; ?> class="<?php echo $navigationMenu->class ?>" href='<?php echo $navigationMenu->getHref() ?>'>
                <?php endif; ?>
                <?php if (!empty($mainMenuIcon)): ?>
                  <i class="menuicon" style="background-image:url(<?php echo $this->storage->get($mainMenuIcon, '')->getPhotoUrl(); ?>);"></i>
                <?php endif; ?>
                <?php if (engine_count($subMenus) > 0): ?><i class="expcoll-icon sesatoz_menu_main"></i><?php endif; ?>
                <span><?php echo $this->translate($navigationMenu->label); ?></span>
                </a>
                <?php if (engine_count($subMenus) > 0 && $this->submenu): ?>
                  <ul class="sesatoz_toggle_sub_menu" style="display:none;">
                    <?php
                    $counter = 0;
                    foreach ($subMenus as $subMenu):
                      $active = isset($menuSubArray[$counter]['active']) ? $menuSubArray[$counter]['active'] : 0;
                    ?>
                      <li class="seatoz_clearfix <?php echo ($active) ? 'selected_sub_main_menu' : '' ?>">
                        <a <?php if ($subMenu->get('target')): ?> target='<?php echo $subMenu->get('target') ?>' <?php endif; ?> href="<?php echo $subMenu->getHref(); ?>" class="<?php echo $subMenu->getClass(); ?>">
                          <?php if ($this->show_menu_icon): ?><i class="fa fa-angle-right"></i><?php endif; ?><span><?php echo $this->translate($subMenu->getLabel()); ?></span>
                        </a>
                      </li>
                    <?php
                      $counter++;
                    endforeach; ?>
                  </ul>
                <?php endif; ?>
        </li>
      <?php endforeach; ?>
    </ul>
  </div>
  <div class="sesatoz_main_menu">
    <ul class="navigation">
      <?php foreach ($this->navigation as $navigationMenu):
        $explodedString = explode(' ', $navigationMenu->class);
      ?>
        <?php if ($countMenu < $this->max): ?>
          <?php $mainMenuIcon = Engine_Api::_()->sesatoz()->getMenuIcon(end($explodedString)); ?>
          <li <?php if ($navigationMenu->active): ?><?php echo "class='active'"; ?><?php endif; ?>>
            <?php if (end($explodedString) == 'core_main_invite'): ?>
              <a <?php if ($navigationMenu->get('target')): ?> target='<?php echo $navigationMenu->get('target') ?>' <?php endif; ?> class="<?php echo $navigationMenu->class ?>" href='<?php echo $this->url(array('module' => 'invite'), $navigationMenu->route, true) ?>'>
              <?php elseif (end($explodedString) == 'core_main_home' && ($this->viewer->getIdentity() != 0)): ?>
                <a <?php if ($navigationMenu->get('target')): ?> target='<?php echo $navigationMenu->get('target') ?>' <?php endif; ?> class="<?php echo $navigationMenu->class ?>" href='<?php echo $this->url(array('action' => 'home'), $navigationMenu->route, true) ?>'>
                <?php else: ?>
                  <a <?php if ($navigationMenu->get('target')): ?> target='<?php echo $navigationMenu->get('target') ?>' <?php endif; ?> class="<?php echo $navigationMenu->class ?>" href='<?php echo empty($navigationMenu->uri) ? $this->url(array(), $navigationMenu->route, true) : $navigationMenu->uri ?>'>
                  <?php endif; ?>
                  <?php if (!empty($mainMenuIcon)): ?>
                    <i class="menuicon" style="background-image:url(<?php echo $this->storage->get($mainMenuIcon, '')->getPhotoUrl(); ?>);"></i>
                  <?php endif; ?>
                  <span><?php echo $this->translate($navigationMenu->label); ?></span>
                  </a>
                  <?php

                  $menuName = end($explodedString);
                  $moduleName = str_replace('core_main_', '', $menuName);
                  if (strpos($moduleName, 'custom_') !== 0) {
                    $moduleName = $moduleName . '_main';
                  }
                  $subMenus = Engine_Api::_()->getApi('menus', 'core')->getNavigation($moduleName);
                  $menuSubArray = $subMenus->toArray();
                  ?>
                  <?php if (engine_count($subMenus) > 0 && $this->submenu): ?>
                    <ul class="main_menu_submenu">
                      <?php
                      $counter = 0;
                      foreach ($subMenus as $subMenu):
                        $active = isset($menuSubArray[$counter]['active']) ? $menuSubArray[$counter]['active'] : 0;
                      ?>
                        <li class="seatoz_clearfix <?php echo ($active) ? 'selected_sub_main_menu' : '' ?>">
                          <a <?php if ($subMenu->get('target')): ?> target='<?php echo $subMenu->get('target') ?>' <?php endif; ?> href="<?php echo $subMenu->getHref(); ?>" class="<?php echo $subMenu->getClass(); ?>">
                            <?php if ($this->show_menu_icon): ?><i class="fa fa-angle-right"></i><?php endif; ?><span><?php echo $this->translate($subMenu->getLabel()); ?></span>
                          </a>
                        </li>
                      <?php
                        $counter++;
                      endforeach; ?>
                    </ul>
                  <?php endif; ?>

          </li>
        <?php else: ?>
          <?php break; ?>
        <?php endif; ?>
        <?php $countMenu++; ?>
      <?php endforeach; ?>
      <?php if (engine_count($this->navigation) > $this->max): ?>
        <?php $countMenu = 0; ?>
        <li class="more_tab">
          <a class="menu_core_main core_menu_more" href="javascript:void(0);">
            <span><?php echo $this->translate($this->moretext); ?> + </span>
          </a>
          <ul class="main_menu_submenu">
            <?php foreach ($this->navigation as  $navigationMenu):
              $explodedString = explode(' ', $navigationMenu->class);
            ?>
              <?php $mainMenuIcon = Engine_Api::_()->sesatoz()->getMenuIcon(end($explodedString)); ?>
              <?php if ($countMenu >= $this->max): ?>
                <li <?php if ($navigationMenu->active): ?><?php echo "class='active'"; ?><?php endif; ?>>
                  <a href='<?php echo $navigationMenu->getHref() ?>' class="<?php echo $navigationMenu->getClass() ? ' ' . $navigationMenu->getClass() : ''  ?>"
                    <?php if ($navigationMenu->get('target')): ?> target='<?php echo $navigationMenu->get('target') ?>' <?php endif; ?>>
                    <?php if (!empty($mainMenuIcon)): ?>
                      <i class="menuicon" style="background-image:url(<?php echo $this->storage->get($mainMenuIcon, '')->getPhotoUrl(); ?>);"></i>
                    <?php endif; ?>
                    <span><?php echo $this->translate($navigationMenu->getlabel()) ?></span>
                  </a>
                </li>
              <?php endif; ?>
              <?php $countMenu++; ?>
            <?php endforeach; ?>
          </ul>
        </li>
      <?php endif; ?>
    </ul>
  </div>
  <script>
    en4.core.runonce.add(function() {
      scriptJquery(".atoz_mobile_nav_toggle  ").click(function() {
        if (scriptJquery(".sesatoz_mobile_nav ").hasClass('header_body_open')) {
          scriptJquery(".sesatoz_mobile_nav").removeClass('header_body_open')
        } else {
          scriptJquery(".sesatoz_mobile_nav").addClass('header_body_open');
        }
      });
    });

    AttachEventListerSE('click', '.sesatoz_menu_main', function(e) {
      if (scriptJquery(this).parent().parent().find('ul').children().length == 0)
        return true;
      e.preventDefault();
      if (scriptJquery(this).parent().hasClass('open_toggled_menu')) {
        scriptJquery('.open_toggled_menu').parent().find('ul').slideToggle('slow');
        scriptJquery(this).parent().removeClass('open_toggled_menu');
      } else {
        scriptJquery('.open_toggled_menu').parent().find('ul').slideToggle('slow');
        scriptJquery(this).parent().parent().find('ul').slideToggle('slow');
        scriptJquery('.open_toggled_menu').removeClass('open_toggled_menu');
        scriptJquery(this).parent().addClass('open_toggled_menu');
      }
      return false;
    });

    en4.core.runonce.add(function(e) {
      var height = scriptJquery('.layout_page_header').height();
      if (document.getElementById('global_wrapper')) {
        scriptJquery('#atoz_mobile_nav').css('top', height + "px");
      }
    });
  </script>

<?php  } else { ?>
  <script>
    function showHideInformation(id) {
      if (document.getElementById(id).style.display == 'block') {
        document.getElementById(id).style.display = 'none';
        document.getElementById('down_arrow').style.display = 'block';
        document.getElementById('uparrow').style.display = 'none';
      } else {
        document.getElementById(id).style.display = 'block';
        document.getElementById('down_arrow').style.display = 'none';
        document.getElementById('uparrow').style.display = 'block';
      }
    }
  </script>
  <div class="menu_left_panel" id="menu_left_panel" style="background-image:url(<?php echo Engine_Api::_()->core()->getFileUrl($this->backgroundImg); ?>);">
    <div class="menu_left_panel_container mCustomScrollbar" data-mcs-theme="minimal-dark">
      <?php if ($this->viewer()->getIdentity() != 0) { ?>
        <div class="menu_left_panel_top_section clearfix" style="background-image:url(<?php echo Engine_Api::_()->core()->getFileUrl($this->menuinformationimg); ?>);">
          <div class="menu_left_panel_top_section_img">
            <?php echo $this->htmlLink($this->viewer()->getHref(), $this->itemPhoto($this->viewer(), 'thumb.profile')) ?>
          </div>
          <div class="menu_left_panel_top_section_name">
            <span><?php echo $this->viewer()->getTitle(); ?></span>
            <a href="javascript:void(0);" class="menu_left_panel_top_section_btn" onclick="showHideInformation('sesatoz_information');"><i class="fa fa-chevron-down" id="down_arrow"></i><i id="uparrow" class="fa fa-chevron-up" style="display:none;"></i></a>
          </div>
          <div class="menu_left_panel_top_section_options clearfix" style="display:none;" id="sesatoz_information">
            <div class="dropdown_caret"><span class="caret_outer"></span><span class="caret_inner"></span></div>
            <?php //echo $this->content()->renderWidget("user.home-links"); 
            ?>
            <?php // This is rendered by application/modules/core/views/scripts/_navIcons.tpl
            echo $this->navigation()->menu()->setContainer($this->homelinksnavigation)->setPartial(array('_navIcons.tpl', 'core'))->render();
            ?>
          </div>
        </div>
      <?php } ?>

      <div class="menu_left_panel_nav_container seatoz_clearfix">
        <ul class="menu_left_panel_nav clearfix navigation">
          <?php foreach ($this->navigation as $navigationMenu): ?>
            <?php
            $explodedString = explode(' ', @$navigationMenu->class);
            $menuName = end($explodedString);
            $moduleName = str_replace('core_main_', '', $menuName);
            ?>
            <?php $mainMenuIcon = Engine_Api::_()->sesatoz()->getMenuIcon(end($explodedString));

            ?>
            <?php
            if ($this->submenu) {
              $subMenus = Engine_Api::_()->getApi('menus', 'core')->getNavigation($moduleName . '_main');
              $menuSubArray = $subMenus->toArray();
            } else
              $subMenus = array();
            ?>
            <li class="<?php if ($navigationMenu->active): ?>active<?php endif; ?> <?php if (engine_count($subMenus) > 0): ?>toggled_menu_parant<?php endif; ?>">
              <?php if (end($explodedString) == 'core_main_invite'): ?>
                <a class="<?php echo $navigationMenu->class ?>" href='<?php echo $this->url(array('module' => 'invite'), $navigationMenu->route, true) ?>'>
                <?php elseif (end($explodedString) == 'core_main_home' && ($this->viewer->getIdentity() != 0)): ?>
                  <a class="<?php echo $navigationMenu->class ?>" href='<?php echo $this->url(array('action' => 'home'), $navigationMenu->route, true) ?>'>
                  <?php else: ?>
                    <a class="<?php echo $navigationMenu->class ?>" href='<?php echo $navigationMenu->getHref() ?>'>
                    <?php endif; ?>
                    <?php if (!empty($mainMenuIcon)): ?>
                      <i class="menuicon" style="background-image:url(<?php echo $this->storage->get($mainMenuIcon, '')->getPhotoUrl(); ?>);"></i>
                    <?php endif; ?>
                    <?php if (engine_count($subMenus) > 0): ?><i class="expcoll-icon sesatoz_menu_main"></i><?php endif; ?>
                    <span><?php echo $this->translate($navigationMenu->label); ?></span>
                    </a>
                    <?php if (engine_count($subMenus) > 0 && $this->submenu): ?>
                      <ul class="sesatoz_toggle_sub_menu" style="display:none;">
                        <?php
                        $counter = 0;
                        foreach ($subMenus as $subMenu):
                          $active = isset($menuSubArray[$counter]['active']) ? $menuSubArray[$counter]['active'] : 0;
                        ?>
                          <li class="seatoz_clearfix <?php echo ($active) ? 'selected_sub_main_menu' : '' ?>">
                            <a href="<?php echo $subMenu->getHref(); ?>" class="<?php echo $subMenu->getClass(); ?>">
                              <?php if ($this->show_menu_icon): ?><i class="fa fa-angle-right"></i><?php endif; ?><span><?php echo $this->translate($subMenu->getLabel()); ?></span>
                            </a>
                          </li>
                        <?php
                          $counter++;
                        endforeach; ?>
                      </ul>
                    <?php endif; ?>


            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>

  <script type="text/javascript">
    AttachEventListerSE('click', '.sesatoz_menu_main', function(e) {
      if (scriptJquery(this).parent().parent().find('ul').children().length == 0)
        return true;
      e.preventDefault();
      if (scriptJquery(this).parent().hasClass('open_toggled_menu')) {
        scriptJquery('.open_toggled_menu').parent().find('ul').slideToggle('slow');
        scriptJquery(this).parent().removeClass('open_toggled_menu');
      } else {
        scriptJquery('.open_toggled_menu').parent().find('ul').slideToggle('slow');
        scriptJquery(this).parent().parent().find('ul').slideToggle('slow');
        scriptJquery('.open_toggled_menu').removeClass('open_toggled_menu');
        scriptJquery(this).parent().addClass('open_toggled_menu');
      }
      return false;
    });



    AttachEventListerSE('click', '#sidebar_panel_menu_btn', function() {
      if (scriptJquery(this).hasClass('activesesatoz')) {
        scriptJquery(this).removeClass('activesesatoz');
        scriptJquery("body").removeClass('header-nav-open');
      } else {
        scriptJquery(this).addClass('activesesatoz');
        scriptJquery("body").addClass('header-nav-open');
      }
    });

    en4.core.runonce.add(function() {
      var menuElement = scriptJquery('.sesatoz_menu_main').parent().parent("[class*='active']");
      menuElement.find('ul').show();
      if (menuElement.find('ul').length)
        menuElement.find('a').addClass('open_toggled_menu');
      var slectedIndex = scriptJquery('.selected_sub_main_menu').index();
      if (scriptJquery('.selected_sub_main_menu').parent().hasClass('sesatoz_toggle_sub_menu')) {
        scriptJquery('.selected_sub_main_menu').parent().children().each(function(index, element) {
          if (index == slectedIndex)
            return false;
          scriptJquery(this).addClass('sesatoz_sub_menu_selected');
        });
      }
    })
    // cookie get and set function
    function setCookiePannel(cname, cvalue, exdays) {
      var d = new Date();
      d.setTime(d.getTime() + (exdays * 24 * 60 * 60 * 1000));
      var atozires = "expires=" + d.toGMTString();
      document.cookie = cname + "=" + cvalue + "; " + atozires + "; path=/";
    }

    function getCookiePannel(cname) {
      var name = cname + "=";
      var ca = document.cookie.split(';');
      for (var i = 0; i < ca.length; i++) {
        var c = ca[i];
        while (c.charAt(0) == ' ') c = c.substring(1);
        if (c.indexOf(name) != -1) return c.substring(name.length, c.length);
      }
      return "";
    }
    // end cookie get and set function.
    function getVisible() {
      var $el = scriptJquery('#global_footer'),
        scrollTop = scriptJquery(this).scrollTop(),
        scrollBot = scrollTop + scriptJquery(this).height(),
        elTop = $el.offset().top,
        elBottom = elTop + $el.outerHeight(),
        visibleTop = elTop < scrollTop ? scrollTop : elTop,
        visibleBottom = elBottom > scrollBot ? scrollBot : elBottom;
      var height = visibleBottom - visibleTop;
      doResizeForButton();
      //		if(height > 0){
      //		  scriptJquery('#menu_left_panel').css('bottom',height+'px');
      //		}else
      //		  scriptJquery('#menu_left_panel').css('bottom','0px');
    }

    scriptJquery(window).on('scroll resize', getVisible);

    function doResizeForButton() {
      //scriptJquery('.layout_sesatoz_menu_main').show();
      <?php
      // if(empty($_COOKIE['sesatoz'])){ 
      ?>
      //   scriptJquery ('#sidebar_panel_menu_btn').addClass('activesesatoz');
      // <?php
          // }
          // 
          ?>
      // if(getCookiePannel('sesatoz') == 2 && getCookiePannel('sesatoz') != '') {
      //   scriptJquery('#sidebar_panel_menu_btn').addClass('activesesatoz');
      // 	scriptJquery('#sidebar_panel_menu_btn').trigger('click');
      // }

      var height = scriptJquery(".layout_sesatoz_header").height();
      if (document.getElementById("menu_left_panel")) {
        scriptJquery("#menu_left_panel").css("top", height + "px");
      }

      var heightPannel = scriptJquery("#menu_left_panel").height();
      scriptJquery('#global_content').css('min-height', heightPannel + 'px');
    }
    en4.core.runonce.add(function() {
      setTimeout(function() {
        doResizeForButton();
      }, 1000);
    });
  </script>

<?php } ?>