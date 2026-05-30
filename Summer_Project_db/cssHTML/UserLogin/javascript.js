function message() {
    alert("Remember your password");
  }

  function validateForm() {
    var username = document.getElementById("username").value;
    var password = document.getElementById("password").value;

    // Simple validation
    if (username.trim() === "" || password.trim() === "") {
      alert("Username and password are required.");
      return false;
    }

    return true;
  }

function validateUname() {
    var input = document.getElementById('Username');
    var Error = document.getElementById('uname-error');

    // Regular expression pattern for alphanumeric characters only
    var pattern = /^(?!.*[@#$%^*~<>{}()[;.?/+=^~!',":&`\n]).*$/;
    // var pattern = /^[a-zA-Z]).*$/;
    
    var pattern1 = /^(?![0-9@#$%^*~<>{}()[;\n]).*$/;
    var pattern2 = /^.{0,50}$/;

    if (!pattern.test(input.value)) {
      Error.textContent = "Username cannot contain special characters.";
      input.setCustomValidity("Invalid Username");
    } else if (!pattern1.test(input.value)) {
      Error.textContent = "Username cannot begin with a number.";
      input.setCustomValidity("Invalid Username");
    } else if (!pattern2.test(input.value)) {
      Error.textContent = "Username cannot exceed 50 characters.";
      input.setCustomValidity("Invalid Username");
    } else {
      Error.textContent = "";
      input.setCustomValidity("");
    }

   

  }


  function validateEmail() {
    var input = document.getElementById('email');
    var Error = document.getElementById('email-error');

    // Regular expression pattern for alphanumeric characters only
    var pattern = /^(?!.*[#$%^*~<>{}()[;?/+=^~!',":&`\n]).*$/;
    var pattern1 = /^(?!^\.)[^0-9#$%^*~<>{}()[;\n].*$/;
    var pattern2 = /^.{0,50}$/;
    var pattern3 = /^(?:[a-zA-Z0-9._%+-]+@(?:gmail|yahoo)\.com)$/;

    if (!pattern.test(input.value)) {
      Error.textContent = "Email must not contain invalid characters.";
      input.setCustomValidity("Invalid Email");
    } else if (!pattern1.test(input.value)) {
      Error.textContent = "Email must begin with alphabets.";
      input.setCustomValidity("Invalid Email");
    } else if (!pattern2.test(input.value)) {
      Error.textContent = "Email must be at most 50 characters long.";
      input.setCustomValidity("Invalid Email");
    } else if (!pattern3.test(input.value) ) {
      Error.textContent = "Invalid Email!";
      input.setCustomValidity("Invalid Email");
    } else {
      Error.textContent = "";
      input.setCustomValidity("");
    }
  }

  function validatePw() {
    var input = document.getElementById('password');
    var Error = document.getElementById('pw-error');

    // Regular expression pattern for alphanumeric characters only
    var pattern = /[A-Z]/;
    var pattern1 = /[0-9]/;
    var pattern2 = /^.{6,}$/;

    if (!pattern.test(input.value)) {
      Error.textContent = "Password must contain at least 1 capital letter.";
      input.setCustomValidity("Invalid Password");
    } else if (!pattern1.test(input.value)) {
      Error.textContent = "Password must contain at least 1 number.";
      input.setCustomValidity("Invalid Password");
    } else if (!pattern2.test(input.value)) {
      Error.textContent = "Password must be at least 6 characters long.";
      input.setCustomValidity("Invalid Password");
    } else {
      Error.textContent = "";
      input.setCustomValidity("");
    }
  }

  function validateNum(){
    var input = document.getElementById('number');
    var Error = document.getElementById('Nw-error');

    var pattern = /^\d{10}$/;
    if (!pattern.test(input.value)) {
      Error.textContent = "number must exactly 10 digits.";
      input.setCustomValidity("Invalid number");
    }else {
      Error.textContent = "";
      input.setCustomValidity("");
    }
  }