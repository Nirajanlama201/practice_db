const form =document.getElementById('form');
const username =document.getElementById('username');
const email =document.getElementById('email');
const phone =document.getElementById('phone');
const password =document.getElementById('password');
const cpassword =document.getElementById('cpassword');
// add event
form.addEventListener('submit',(event) =>{
    event.preventDefault();
    validate();
})
const sendData = (usernameVal,sRate,count) => {
    if(sRate===count){
        alert('registration successfull');
    }  
}
//for final data validation
const successMsg =(usernameVal)=>{
    let formCon = document.getElementsByClassName('form-control');
    var count = formCon.length - 1;
    for(var i=0;i<formCon.length;i++){
        if(formCon[i].className===" form-control success ")
        {
            var sRate = 0 + i;
            console.log(sRate); 
            sendData(count); 
        }
        else{
            return false;
        }
    }
}
//more email validation
const isEmail =(emailVal)=>{
    var atSymbol = emailval.indexOf("@");
    if(atSymbol <1) return false;
    var dot = emailval.lastIndexOf('.');
    if(dot <= atSymbol + 2) return false; 
    if(dot === emailVal.length -1) return false; 
    return true;
}
//define the validate function
function validate(){
    const usernameVal =username.value.trim();
    const emailVal =email.value.trim();
    const phoneVal =phone.value.trim();
    const passwordVal =password.value.trim();
    const cpasswordVal =cpassword.value.trim();
     // Validate name
    if(usernameVal=== ""){
        setErrormsg(username,'username cannot be blank');
    }
    else if(usernameVal.length<=2){
        setErrorMsg(username,'name min 3 char');
    }
    else{
        setSuccessMsg(username);
    }
    // validate email
    if(emailval=== ""){
        setErrorMsg(email,'email cannot be blank');
    }
    else if(!isEmail(emailVal)){
        setErrorMsg(email,'not a valid email');
    }
    else{
        setSuccessMsg(email);
    }
     // validate phone
     if(phoneVal=== ""){
        setErrorMsg(phone,'phone cannot be blank');
    }
    else if(!isEmail(phoneVal.length!=10)){
        setErrorMsg(phone,'not a valid number');
    }
    else{
        setSuccessMsg(phone);
    }
    // validate password
    if(passwordVal=== ""){
        setErrorMsg(password,'password cannot be blank');
    }
    else if(!isEmail(passwordVal.length<=5)){
        setErrorMsg(password,'minimum 6 digit');
    }
    else{
        setSuccessMsg(password);
    }
    // validate Cpassword
    if(cpasswordVal=== ""){
        setErrorMsg(cpassword,'password cannot be blank');
    }
    else if(!isEmail(passwordVal!= cpasswordVal)){
        setErrorMsg(cpassword,'password is not matching');
    }
    else{
        setSuccessMsg(cpassword);
    }
    successMsg(usernameVal );
}

function setErrorMsg(input, errormsgs){
    const formControl = input.parentElement;
    const small = formControl.querySelector('small');
    formControl.className ="input-box error";
    small.innerText = errormsgs;
} 
function setSuccessMsg(input){
    const formControl = input.parentElement;
    formControl.className ="input-box success";
}
