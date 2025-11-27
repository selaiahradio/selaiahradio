<?php

/**
 * socialnetworking.solutions
 *
 * @category   Application_Modules
 * @package    Sesatoz
 * @copyright  Copyright 2014-2020 Ahead WebSoft Technologies Pvt. Ltd.
 * @license    https://socialnetworking.solutions/license/
 * @version    $Id: typography.tpl 2018-10-05 00:00:00 socialnetworking.solutions $
 * @author     socialnetworking.solutions
 */

?>

<?php include APPLICATION_PATH .  '/application/modules/Sesatoz/views/scripts/dismiss_message.tpl';?>
<div class='clear sesatoz_typography_setting'>
  <div class='settings'>
    <?php echo $this->form->render($this); ?>
  </div>
</div>

<script>
  en4.core.runonce.add(function() {
    usegooglefont('<?php echo Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.googlefonts', 0);?>');
  });
  
  function usegooglefont(value) {
    if(value == 1) {
      if(document.getElementById('sesatoz_bodygrp'))
        document.getElementById('sesatoz_bodygrp').style.display = 'none';
      if(document.getElementById('sesatoz_headinggrp'))
        document.getElementById('sesatoz_headinggrp').style.display = 'none';
      if(document.getElementById('sesatoz_mainmenugrp'))
        document.getElementById('sesatoz_mainmenugrp').style.display = 'none';
      if(document.getElementById('sesatoz_tabgrp'))
        document.getElementById('sesatoz_tabgrp').style.display = 'none';
      if(document.getElementById('sesatoz_googlebodygrp'))
        document.getElementById('sesatoz_googlebodygrp').style.display = 'block';
      if(document.getElementById('sesatoz_googleheadinggrp'))
        document.getElementById('sesatoz_googleheadinggrp').style.display = 'block';
      if(document.getElementById('sesatoz_googlemainmenugrp'))
        document.getElementById('sesatoz_googlemainmenugrp').style.display = 'block';
      if(document.getElementById('sesatoz_googletabgrp'))
        document.getElementById('sesatoz_googletabgrp').style.display = 'block';
    } else {
      if(document.getElementById('sesatoz_bodygrp'))
        document.getElementById('sesatoz_bodygrp').style.display = 'block';
      if(document.getElementById('sesatoz_headinggrp'))
        document.getElementById('sesatoz_headinggrp').style.display = 'block';
      if(document.getElementById('sesatoz_mainmenugrp'))
        document.getElementById('sesatoz_mainmenugrp').style.display = 'block';
      if(document.getElementById('sesatoz_tabgrp'))
        document.getElementById('sesatoz_tabgrp').style.display = 'block';
      if(document.getElementById('sesatoz_googlebodygrp'))
        document.getElementById('sesatoz_googlebodygrp').style.display = 'none';
      if(document.getElementById('sesatoz_googleheadinggrp'))
        document.getElementById('sesatoz_googleheadinggrp').style.display = 'none';
      if(document.getElementById('sesatoz_googlemainmenugrp'))
        document.getElementById('sesatoz_googlemainmenugrp').style.display = 'none';
      if(document.getElementById('sesatoz_googletabgrp'))
        document.getElementById('sesatoz_googletabgrp').style.display = 'none';
    }
  }
</script>
<script type="application/javascript">
  scriptJquery('.core_admin_main_sesatoz').parent().addClass('active');
</script>
