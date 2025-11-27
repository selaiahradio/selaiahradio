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
<?php $allParams = $this->allParams; ?>

<?php if($allParams['design'] == 1) { ?>
  <div class="sesatoz_app_wrapper clearfix sesatoz_bxs">
    <div class="sesatoz_app_wrapper_inner">
      <div class="cont_right">
        <?php if($allParams['mobilescreenshot']) { ?>
          <div class="mobile_img">
            <img src="<?php echo Engine_Api::_()->core()->getFileUrl($allParams['mobilescreenshot']); ?>" />
          </div>
        <?php } ?>
      </div>
      <div class="cont_left">
        <?php if($this->heading) { ?>
          <h4><?php echo $this->translate($this->heading); ?></h4>
        <?php } ?>
        <?php if($this->description) { ?>
          <p class="sesatoz_text_light"><?php echo $this->translate($this->description); ?></p>
        <?php } ?>
        <ul class="sesatoz_text_light">
          <li><?php echo $this->translate("Simple search, instant updates and a great user experience."); ?></li>
          <li><?php echo $this->translate("Upload Photos, Manage albums & Edit your profile easily."); ?></li>
          <li><?php echo $this->translate("Get instant notifications about all key updates."); ?></li>
          <li><?php echo $this->translate("Download our apps which are the best rated in online communities."); ?></li>
        </ul>
        <div class="sesatoz_emailbox">
          <?php if($this->newsheading) { ?>
            <h3><?php echo $this->translate($this->newsheading); ?></h3>
          <?php } ?>
          <?php if($this->newsdescription) { ?>
            <p class="_des sesatoz_text_light"><?php echo $this->translate($this->newsdescription); ?></p>
          <?php } ?>
          <?php if($allParams['showapptext']) { ?>
            <div class="_inputbox">
              <form class="clearfix" method="post">
                <input id="sesatoz_app_email" type="email" name="app_name" placeholder='<?php echo $this->translate("Enter Your Email"); ?>'><button id="sesatoz_app_link" class="button"><?php echo $this->translate("E-mail App Links"); ?></button>
              </form>
            </div>
          <?php } ?>
          <?php if($allParams['ioslink']) { ?> 
            <a href="<?php echo $this->translate($allParams['ioslink']); ?>" target="_blank"><img src="application/modules/Sesatoz/externals/images/a-store.png" /></a>
          <?php } ?>
          <?php if($allParams['androidlink']) { ?>
            <a href="<?php echo $this->translate($allParams['androidlink']); ?>" target="_blank"><img src="application/modules/Sesatoz/externals/images/g-play.png" /></a>
          <?php } ?>
        </div>
      </div>
    </div>
  </div>
<?php } else { ?>
  <div class="sesatoz_app_two_wrapper clearfix sesatoz_bxs">
    <div class="sesatoz_app_second" style="background-image:url(application/modules/Sesatoz/externals/images/app-sec-bg.png);">
      <div class="sesatoz_app_second_inner">
        <div class="app_second_left">
          <p class="mobile-friendly"><?php echo $this->translate("Mobile Friendly"); ?></p>
          <?php if($this->heading) { ?>
            <h3><?php echo $this->translate($this->heading); ?></h3>
          <?php } ?>
          <?php if($this->description) { ?>
            <h5><?php echo $this->translate($this->description); ?></h5>
          <?php } ?>
          <div class="devices-row">
              <img src="application/modules/Sesatoz/externals/images/tab-icon.png"  />
              <img src="application/modules/Sesatoz/externals/images/mobile-icon.png"  />
          </div>
          <p class="support"><?php echo $this->translate("Download the Apps Now"); ?></p>
          <div>
          <?php if($allParams['ioslink']) { ?> 
            <a href="<?php echo $this->translate($allParams['ioslink']); ?>" target="_blank"><img src="application/modules/Sesatoz/externals/images/a-store.png" /></a>
          <?php } ?>
          <?php if($allParams['androidlink']) { ?>
            <a href="<?php echo $this->translate($allParams['androidlink']); ?>" target="_blank"><img src="application/modules/Sesatoz/externals/images/g-play.png" /></a>
          <?php } ?>
          </div>
        </div>
          <div class="app_second_right">
            <div class="app-img">
              <img src="<?php echo Engine_Api::_()->core()->getFileUrl($allParams['mobilescreenshot']); ?>" />
            </div>
        </div>
      </div>
    </div>
  </div>
<?php } ?>
<script>
  en4.core.runonce.add(function() {
    scriptJquery("#sesatoz_app_link").click(function(e) {
      e.preventDefault();
      var sesatoz_app_email = scriptJquery('#sesatoz_app_email').val();
      if(sesatoz_app_email)
        sendAppEmail();
    });
    
    scriptJquery('#sesatoz_app_email').keydown(function(e) {
      if (e.which === 13) {
        sendAppEmail();
      }
    });
  });
  
  function sendAppEmail() {
  
    var sesatoz_app_email = scriptJquery('#sesatoz_app_email').val();
    if(sesatoz_app_email == '')
      return;
    scriptJquery('#sesatoz_app_email').val('');
    en4.core.request.send(scriptJquery.ajax({
      url: en4.core.baseUrl + 'sesatoz/index/sendappemail',
      data: {
        format: 'json',
        'sesatoz_app_email': sesatoz_app_email,
        'androidlink': '<?php echo $allParams["androidlink"]; ?>',
        'ioslink': '<?php echo $allParams["ioslink"]; ?>',
      },
      success: function(responseJSON) {
        if(responseJSON.mobile_app_linksent) {
          //location.reload();
        }
      }
    }));
  }
</script>
