<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: header-settings.tpl 2018-10-05 00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */
 
?>
<?php include APPLICATION_PATH .  '/application/modules/Sesatoz/views/scripts/dismiss_message.tpl';?>
<div class='tabs'>
  <ul class="navigation">
    <li class="active">
      <?php echo $this->htmlLink(array('route' => 'admin_default', 'module' => 'sesatoz', 'controller' => 'manage', 'action' => 'header-settings'), $this->translate('Header Settings')) ?>
    </li>
    <li>
      <?php echo $this->htmlLink(array('route' => 'admin_default', 'module' => 'sesatoz', 'controller' => 'manage', 'action' => 'index'), $this->translate('Main Menu Icons')) ?>
    </li>
  </ul>
</div>
<div class='clear atoz_header_settings_form'>
  <div class='settings'>
    <?php echo $this->form->render($this); ?>
  </div>
</div>
<script>

en4.core.runonce.add(function() {
  showSocialShare("<?php echo Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.show.socialshare', 1); ?>");
  showHeaderDesigns("<?php echo Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.header.design', 1); ?>");
});

function showHeaderDesigns(value) {

  if(value == 1) {
    if(document.getElementById('sesatoz_menu_img-wrapper'))
      document.getElementById('sesatoz_menu_img-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_menuinformation_img-wrapper'))
      document.getElementById('sesatoz_menuinformation_img-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_limit-wrapper'))
      document.getElementById('sesatoz_limit-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_moretext-wrapper'))
      document.getElementById('sesatoz_moretext-wrapper').style.display = 'flex';
  } else {
    if(document.getElementById('sesatoz_menu_img-wrapper'))
      document.getElementById('sesatoz_menu_img-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_menuinformation_img-wrapper'))
      document.getElementById('sesatoz_menuinformation_img-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_limit-wrapper'))
      document.getElementById('sesatoz_limit-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_moretext-wrapper'))
      document.getElementById('sesatoz_moretext-wrapper').style.display = 'none';
  }
}

function showSocialShare(value) {

  if(value == 1) {
    if(document.getElementById('sesatoz_facebookurl-wrapper'))
      document.getElementById('sesatoz_facebookurl-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_googleplusurl-wrapper'))
      document.getElementById('sesatoz_googleplusurl-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_twitterurl-wrapper'))
      document.getElementById('sesatoz_twitterurl-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_pinteresturl-wrapper'))
      document.getElementById('sesatoz_pinteresturl-wrapper').style.display = 'flex';
  } else {
    if(document.getElementById('sesatoz_facebookurl-wrapper'))
      document.getElementById('sesatoz_facebookurl-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_googleplusurl-wrapper'))
      document.getElementById('sesatoz_googleplusurl-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_twitterurl-wrapper'))
      document.getElementById('sesatoz_twitterurl-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_pinteresturl-wrapper'))
      document.getElementById('sesatoz_pinteresturl-wrapper').style.display = 'none';
  }
}
</script>
