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


<div class="sesatoz_newsletter_wrapper clearfix sesatoz_bxs">
	<div class="sesatoz_newsletter_wrapper_inner">
     <div class="icon"><img src="application/modules/Sesatoz/externals/images/icon-letter.png" /></div>
     <div class="head">
       <p><?php echo $this->translate("Our"); ?></p>
       <h4><?php echo $this->translate("Newsletter"); ?></h4>
     </div>
     <div class="input-box">
       <input name="email" id="sesatoz_newsletteremail" type="email" placeholder="<?php echo $this->translate('Enter Your Email Address'); ?>"/>
       <button id="sesatoz_newsletterbutton" type="submit">Subscribe</button>
     </div>
     <div style="display:none;" class="sesatoz_newsletter_tip" id='sesatoz_newsletter_successmsg'><span><?php echo $this->translate("Thank you for subscribing."); ?></span></div>
  </div>
</div>
<script>
  en4.core.runonce.add(function() {
    
    scriptJquery("#sesatoz_newsletterbutton").click(function(e) {
      e.preventDefault();
      var sesatoz_newsletteremail = scriptJquery('#sesatoz_newsletteremail').val();
      if(sesatoz_newsletteremail)
        sendNewsletter();
    });
    
    scriptJquery('#sesatoz_newsletteremail').keydown(function(e) {
      if (e.which === 13) {
        sendNewsletterAtoZ();
      }
    });
  });
  
  function sendNewsletter() {
  
    var newsletter_email = scriptJquery('#sesatoz_newsletteremail').val();
    if(newsletter_email == '')
      return;
    scriptJquery('#sesatoz_newsletteremail').val('');
    en4.core.request.send(scriptJquery.ajax({
      url: en4.core.baseUrl + 'sesatoz/index/newsletter',
      data: {
        format: 'json',
        'email': newsletter_email,
      },
      success: function(responseJSON) {
        if(responseJSON.newsletteremail_id) {
          scriptJquery('#sesatoz_newsletter_successmsg').show();
          scriptJquery('#sesatoz_newsletter_successmsg').fadeOut("slow", function(){
            setTimeout(function() {
              scriptJquery('#sesatoz_newsletter_successmsg').hide();
            }, 5000);
          });
        } else {
          scriptJquery('#sesatoz_newsletter_erromsg').show();
          scriptJquery('#sesatoz_newsletter_erromsg').fadeOut("slow", function(){
            setTimeout(function() {
              scriptJquery('#sesatoz_newsletter_erromsg').hide();
            }, 5000);
          });

        }
      }
    }));
  }
</script>
