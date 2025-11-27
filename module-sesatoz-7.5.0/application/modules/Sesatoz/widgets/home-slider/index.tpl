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
  $identity = $this->identity;
  $contentArray = array();
  foreach($this->sesatoz_banner_content as $content) {
    $contentArray[] = $this->translate($content);
  }
?>
<script type="text/javascript">

  en4.core.runonce.add(function() {
    var showDuration = 3000;
    var images = scriptJquery('#homeslideshow_container_<?php echo $identity; ?>').find('img');
    var currentIndex = 0;
    var interval;
    images.each(function(img,i){ 
      if(i > 0) {
        img.set('opacity',0);
      }
    });

    var show = function() {
      var elem = scriptJquery('#homeslideshow_container_<?php echo $identity ?>').find('img');
      elem.eq(currentIndex).animate({ opacity: 0 });
      currentIndex = currentIndex < elem.length - 1 ? currentIndex+1 : 0;
      scriptJquery(elem).eq(currentIndex).animate({ opacity: 1 })
    }
    en4.core.runonce.add(function() {
      interval = setInterval(show, 10000);
    });
  });

  var insideOutside = <?php echo $this->inside_ouside; ?>;
  en4.core.runonce.add(function() {
    scriptJquery(".sesatoz_slider_caption_text").typed({
      strings: <?php echo json_encode($contentArray); ?>,
      typeSpeed: 60,
      backDelay: 500,
      contentType:"text",
      loop:true,
      shuffle:true,
      showCursor:false,
      callback: function () { scriptJquery(this) }
    });
    var htmlElement<?php echo "_".$identity ?> = scriptJquery("body");
    if(insideOutside){ 
      htmlElement<?php echo "_".$identity ?>.addClass('header_transparency');
    }
	});

scriptJquery(window).scroll(function() {    
    var scroll = scriptJquery(window).scrollTop();
    if (scroll >= 100) {
        scriptJquery("body").removeClass("header_transparency");
    }
		else if (insideOutside && scroll <= 101){
			scriptJquery("body").addClass("header_transparency");
		}
}); //missin
</script>
<div class="sesatoz_home_slider clearfix sesatoz_bxs" style="height:<?php echo $this->height; ?>px;">
  <div id="homeslideshow_container_<?php echo $this->identity; ?>"  class="sesatoz_home_slider_img">
    <?php for($i=1;$i<=5;$i++) { ?>
      <?php $item = Engine_Api::_()->getApi('settings', 'core')->getSetting('sesatoz.banner.bgimage.'.$i, ''); ?>
      <?php if(!empty($item)) { ?>
        <img src="<?php echo Engine_Api::_()->core()->getFileUrl($item); ?>" />
      <?php } ?>
    <?php } ?>
  </div>
  <div class="sesatoz_home_slider_cont clearfix">
    <div class="sesatoz_home_slider_cont_inner clearfix">
      <div class="sesatoz_home_slider_cont_inner_cont">
        <h1 class="wow slideInDown"><?php echo $this->translate($this->staticContent); ?></h1>
        <div class="sesatoz_slider_caption">
					<span id="typed" class="sesatoz_slider_caption_text"></span>
        </div>
        <?php if(empty($this->viewer_id)) { ?>
        <div class="sesatoz_home_slider_btns"> <a href="login"><?php echo $this->translate("Sign In"); ?> <i class="fa fa-arrow-circle-right"></i></a> <a href="signup"><?php echo $this->translate("Sign Up"); ?></a> </div>
        <?php } ?>
      </div>
    </div>
  </div>
</div>
