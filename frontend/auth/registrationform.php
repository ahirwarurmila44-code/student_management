<!DOCTYPE html>
<html>
<head>
    <title>LMS</title>
    <style>
        .inputDiv input{
            padding:10px;
            margin:3px;
        }
    </style>
</head>
<body>
<div class="container">
    <div class="row">Registration form</div>
    <div class="row"><a class="btn" href="../../index.php">Back</a></div>
</div>
<div class="formDiv">
    <div class="formHeader"></div>
    <div class="formBody">
        <form class="userForm" id="userForm" enctype="multipart/form-data">
            <div class="inputDiv">
                <input type="text" name="name" class="name" id="name" placeholder="Name">
                <span class="Errname" id="Errname"></span>
            </div>
            <div class="inputDiv">
                <input type="email" name="email" class="email" id="email" placeholder="Email Address">
                <span class="Erremail" id="Erremail"></span>
            </div>
            <div class="inputDiv">
                <input type="password" name="password" class="password" id="password" placeholder="Password">
                <span class="Errpassword" id="Errpassword"></span>
            </div>
            
            <div class="inputDiv">
                <input type="text" name="mobile" class="mobile" id="mobile" placeholder="Enter Mobile Number">
                <span class="Errmobile" id="Errmobile"></span>
            </div>
            <div class="inputDiv">
                <input type="radio" name="gender" value="male" class="gender" id="gender_male" > Male
                <input type="radio" name="gender" value="female" class="gender" id="gender_female" >Female
                <span class="Errgender" id="Errgender"></span>
            </div>
            
            <button type="submit" class="" name="submit"  id="submit"  >Submit</button>
        </form>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function(){
    $("#userForm").on('submit',function(e){
        e.preventDefault();
        let formdata = new FormData(this);
        var name = $('#name').val().trim();
        var email = $('#email').val().trim();
        var password = $('#password').val().trim();
        var mobile = $('#mobile').val().trim();
        var gender = $('input[name="gender"]:checked').val().trim();
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        
        if(name==''){
            $('#Errname').text('Name is required.').css('color','red');
        }else{
            $('#Errname').text('');
        }
        if(email==''){
            $('#Erremail').text('Email is required.').css('color','red');
        }else{
            $('#Erremail').text('');
        }

        if(!emailRegex.test(email)){
            $('#Erremail').text('Enter valid Email .').css('color','red');
        }else{
            $('#Erremail').text('');
        }
        if(password==''){
            $('#Errpassword').text('Password is required.').css('color','red');
        }else{
            $('#Errpassword').text('');
        }

        if(mobile==''){
            $('#Errmobile').text('Mobile is required.').css('color','red');
        }
        else if(isNaN(mobile) || mobile.length>10){
            $('#Errmobile').text('Only 10 digits /numbers are allowed.').css('color','red');
        }else{
            $('#Errmobile').text('');
        }

        if(!gender){
            $('#Errgender').text('Gender is required.').css('color','red');
        }else{
            $('#Errgender').text('');
        }

     
        $.ajax({
            url:'../../backend/auth/registration.php',
            method:'POST',
            data:formdata,
            cache:false,
            contentType:false,
            processData:false,
            success:function(d){
                //console.log(d.status);
                if(d === "new"){
                    alert("Account is saved successfully.");
                    $('#userForm')[0].reset();
                    console.log("Redirecting.....");
                    window.location.href = '../../index.php';
                }
                else if(d === 'already'){
                     alert("Account Already exist.");
                    $('#userForm')[0].reset();
                    console.log("Redirecting.....");
                    window.location.href = '../../index.php';
                   
                }else{
                     $.each(d.errors , function(key , value){
                        $('#Err'+key).text(value).css('color','red');
                    })
                }
            },
            error:function(status, xhr) {
                console.log(xhr.responseText);
            }     
          })
    })
});
</script>
</body>
</html>