
function validatecreate(){
    let name =document.adduser.name.value;
    let address=document.adduser.address.value;
    let phone=document.adduser.phone.value;
    let email=(document.adduser.e-mail.value);
    let password=(document.adduser.password.value);
    let cpassword=(document.adduser.Confirm.value);
    if(name==null||name==""){
        alert("Enter the name");
        return false;
    }
    if(address==null || address==null){
    alert("Enter the address");
    return false;
    }
    
    }
    if(email==null||email==""){
        alert("You have entered an invalid email address!")
      return (false);
    }
    if(phone==null||phone==""){
        alert("Enter the telephone number!")
        return (false);
    }
    if(password != cpassword)
    {	
        alert("Passwords did not match");
    } else {
        alert("Password created successfully");
    }


      
  
  
    




    


