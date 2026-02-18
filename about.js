function validateabout(){
    let name =document.adduser.Name.value;
    let phone=document.adduser.Phone.value;
    let description=document.adduser.description.value;
    let email=document.adduser.email.value;


    if(name==null||name==""){
        alert("Enter the name");
        return false;
    }
    if(description==null || description==null){
    alert("Enter the description");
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