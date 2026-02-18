function validatelogin(){
    let email=(document.adduser.e-mail.value);
    let password=(document.adduser.password.value);

    if(email==null||email==""){
        alert("You have entered an invalid email address!")
      return (false);
    }
    if(phone==null||phone==""){
        alert("Enter the telephone number!")
        return (false);
      }

}