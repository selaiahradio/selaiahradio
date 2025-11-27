<?php

 /**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: footer-settings.tpl 2018-10-05 00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */
 
?>

<?php include APPLICATION_PATH .  '/application/modules/Sesatoz/views/scripts/dismiss_message.tpl';?>
<div class='clear atoz_header_settings_form'>
  <div class='settings'>
    <?php echo $this->form->render($this); ?>
  </div>
</div>
<script>

en4.core.runonce.add(function() {
  socialmedialinks("<?php echo Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.socialenable', 1); ?>");
  enableleftcolumn("<?php echo Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.leftcolumnenable', 1); ?>");
  enablerightcolumn("<?php echo Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.rightcolumnenable', 1); ?>");
});

function enablerightcolumn(value) {
  if(value == 1){
    if(document.getElementById('sesatoz_rightcolhdingtext-wrapper'))
      document.getElementById('sesatoz_rightcolhdingtext-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_rightcolhdingdes-wrapper'))
      document.getElementById('sesatoz_rightcolhdingdes-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_leftcolhdingbtn1-wrapper'))
      document.getElementById('sesatoz_leftcolhdingbtn1-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_leftcolhdingbtn2-wrapper'))
      document.getElementById('sesatoz_leftcolhdingbtn2-wrapper').style.display = 'flex';
  } else {
    if(document.getElementById('sesatoz_rightcolhdingtext-wrapper'))
      document.getElementById('sesatoz_rightcolhdingtext-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_rightcolhdingdes-wrapper'))
      document.getElementById('sesatoz_rightcolhdingdes-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_leftcolhdingbtn1-wrapper'))
      document.getElementById('sesatoz_leftcolhdingbtn1-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_leftcolhdingbtn2-wrapper'))
      document.getElementById('sesatoz_leftcolhdingbtn2-wrapper').style.display = 'none';
  }
} 

function enableleftcolumn(value) {
  if(value == 1){
    if(document.getElementById('sesatoz_leftcolhdingtext-wrapper'))
      document.getElementById('sesatoz_leftcolhdingtext-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_leftcolhdingdes-wrapper'))
      document.getElementById('sesatoz_leftcolhdingdes-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_leftcolhdinglocation-wrapper'))
      document.getElementById('sesatoz_leftcolhdinglocation-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_leftcolhdingemail-wrapper'))
      document.getElementById('sesatoz_leftcolhdingemail-wrapper').style.display = 'flex';
    if(document.getElementById('sesatoz_leftcolhdingphone-wrapper'))
      document.getElementById('sesatoz_leftcolhdingphone-wrapper').style.display = 'flex';
  } else {
    if(document.getElementById('sesatoz_leftcolhdingtext-wrapper'))
      document.getElementById('sesatoz_leftcolhdingtext-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_leftcolhdingdes-wrapper'))
      document.getElementById('sesatoz_leftcolhdingdes-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_leftcolhdinglocation-wrapper'))
      document.getElementById('sesatoz_leftcolhdinglocation-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_leftcolhdingemail-wrapper'))
      document.getElementById('sesatoz_leftcolhdingemail-wrapper').style.display = 'none';
    if(document.getElementById('sesatoz_leftcolhdingphone-wrapper'))
      document.getElementById('sesatoz_leftcolhdingphone-wrapper').style.display = 'none';
  }
} 


function socialmedialinks(value){
  if(value == 1){
    if(document.getElementById('sesatoz_socialsharelink-wrapper'))
      document.getElementById('sesatoz_socialsharelink-wrapper').style.display = 'flex';
  } else {
    if(document.getElementById('sesatoz_socialsharelink-wrapper'))
      document.getElementById('sesatoz_socialsharelink-wrapper').style.display = 'none';
  }
}
</script>
