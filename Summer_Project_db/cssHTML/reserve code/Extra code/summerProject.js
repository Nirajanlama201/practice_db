

// let color=prompt("Enter color");
// document.body.style.backgroundColor=color;
function validateName(){


var correct_way = /^[A-Za-z]+$/;
var username=document.getElementById('username').value.trim();
var age=document.getElementById('age').value.trim();
var gender=document.getElementById('gender').value.trim();
var street=document.getElementById('street').value.trim();
var parmanent=document.getElementById('street-two').value.trim();
// template literals
let sentence= `${street} is the address of ${username}`;
console.log(sentence);
//concat implementation
let sent=parmanent.concat(" is parmanent address and ",street ," is mailing address");
console.log(sent);

//array implementation
let allData=["correct_way","username","age","gender","street","parmanent"]
for(var i=0;i<=allData.length;i++){
    console.log(allData[i]);

}

//date validation
  var ptrn=/\d\d\d\d\-\d\d\-\d\d/g;
    var result=ptrn.test(age);
    var day=age.substr(age.length-2,2);
    var month=age.substr(age.length-5,2);
if (result==false){
    alert("wrong format");
}
if(day>32){
    alert("day must be less than 32");
}
if(month>12){
    alert("month must be less than or equal 12")
}

switch(gender){ 
    case 'Male': 
        console.log('male');
        break;
    case 'Female':
        alert('female');
        break;
    case 'Prefer':
        alert('pre fer not to say');
        break;

    default:
        alert('you have not select any one');

}



if(username=== ""){
    document.getElementById("Message").innerHTML="** please fill username";
    return false;
}
if(username.length<3){
    document.getElementById("Message").innerHTML="**Name must be least 3 character";
    return false;
}
if(username.length>20){
    document.getElementById("Message").innerHTML="**Exceeds maximum character";
    return false;
}
 
if(username.match(correct_way)){
    true;
}
else{
    document.getElementById("Message").innerHTML="** only alphabet";
    return false;
}
}
let confirm=1234;
let i;




// while(i!=confirm){
//     alert("it is not the number that i expected");
//     i=prompt("enter number once again.");
// }
// alert("you have entered correct number ");