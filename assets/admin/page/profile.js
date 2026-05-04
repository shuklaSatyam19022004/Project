var siteUrl = $("#siteUrl").attr('href');

$(document).on("click","#authenticateUpdateProfile",function(){

    if(checkValidate()){
        var id = $("#id").val();
    var email = $("#email").val().trim();
var password = $("#password").val().trim();

var formData = new FormData();

formData.append("email",email);
formData.append('password',password);
formData.append('id',id);

$.ajax({
     url: siteUrl = "admin/profile/update",
     type:'post',
     data:formData,
     async:false,
     contentType:false,
        processData:false,
        success:function(result){
            if(result.indexOf("1")> -1){
                window.location.reload();
            }else if (result.indexOf("2") > -1) {
                 $("#msgemail").html("please try again");
                $("#msgemail").show();
            }
        }
})
    }
})

function checkValidate(){
    var valid =  true ;
    var email = $("#email").val();

    $(".message").html("&nbsp;");
	$(".message").css("font-size", "13px");
	$(".message").css("color", "red");
	$(".message").css("float", "left");
	$(".message").hide();
    if(email.length == 0){
        $('#msgemail').show();
		$('#msgemail').html('Enter email');
		valid = false;
    }

        return valid;
}


