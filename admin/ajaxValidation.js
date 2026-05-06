$(document).ready(function(){

  $("#checkValidation").click(function(){

    var email = $("#userEmail").val().trim();
    var password = $("#userPassword").val().trim();

    if(email == "" || password == ""){
        $("#message").html("<span style='color:red;'>All fields required</span>");
        return;
    }

    $.ajax({
      url:'showData.php',
      type:'POST',
      data:{email:email, password:password},

      success:function(response){
          console.log("Response:", response);

          if(response.trim() == "1"){
              $("#message").html("<span style='color:green;'>Login Success</span>");

              setTimeout(function(){
                  window.location = "index.php";
              },1000);

          } else {
              $("#message").html("<span style='color:red;'>Invalid Email or Password</span>");
          }
      },

      error:function(){
          $("#message").html("<span style='color:red;'>Server Error</span>");
      }
    });

  });

});
