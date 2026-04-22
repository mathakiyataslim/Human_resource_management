$(document).ready(function () {

  //************success-message************//
  let successmsg = $('#success');
  if (successmsg.length > 0) {

    successmsg.delay(1000).fadeOut(2000, function () {
      $(this).remove();
    });
  }


 
});
