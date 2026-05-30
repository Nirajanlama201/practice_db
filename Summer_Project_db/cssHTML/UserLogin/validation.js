function validateTextInput(event) {
    const inputField = event.target;
    const inputValue = inputField.value.trim();
    const errorField = document.getElementById('error');
    const textPattern = /^[A-Za-z\s]+$/; // Allow letters and spaces
    
    if (!textPattern.test(inputValue)) {
        errorField.textContent = 'Please enter text only (letters and spaces)!';
        inputField.style.borderColor = 'red';
    } else {
        errorField.textContent = '';
        inputField.style.borderColor = 'green';
    }
}


        function validateTextInput(inputField) {
            const inputValue = inputField.value.trim();
            const textPattern = /^[A-Za-z\s]+$/; // Allow letters and spaces
            
            if (!textPattern.test(inputValue)) {
                inputField.style.borderColor = 'red';
                alert('Please enter text only (letters and spaces)!');
            } else {
                inputField.style.borderColor = 'green';
            }
        }

        function validateTextInput(inputField) {
            const inputValue = inputField.value.trim();
            const errorField = document.getElementById('error');
            const textPattern = /^[A-Za-z\s]+$/; // Allow letters and spaces
            
            if (!textPattern.test(inputValue)) {
                errorField.textContent = 'Please enter text only (letters and spaces)!';
                inputField.style.borderColor = 'red';
            } else {
                errorField.textContent = '';
                inputField.style.borderColor = 'green';
            }
        }

        function validatePattern() {
            const inputField = document.getElementById('patternInput');
            const inputValue = inputField.value.trim();
            const errorField = document.getElementById('error');
            const pattern = /^[A-Za-z]+$/;  // Example pattern: only alphabetic characters
            
            if (inputValue === '') {
                errorField.textContent = 'Input cannot be empty!';
                inputField.style.borderColor = 'red';
            } else if (!pattern.test(inputValue)) {
                errorField.textContent = 'Please enter only alphabetic characters!';
                inputField.style.borderColor = 'red';
            } else {
                errorField.textContent = '';
                inputField.style.borderColor = 'green';
            }
        }


        function validateEmail() {
            const inputField = document.getElementById('emailInput');
            const inputValue = inputField.value.trim();
            const errorField = document.getElementById('error');
            const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            
            if (inputValue === '') {
                errorField.textContent = 'Email cannot be empty!';
                inputField.style.borderColor = 'red';
            } else if (!emailPattern.test(inputValue)) {
                errorField.textContent = 'Please enter a valid email address!';
                inputField.style.borderColor = 'red';
            } else {
                errorField.textContent = '';
                inputField.style.borderColor = 'green';
            }
        }

        function validateInput() {
            const inputField = document.getElementById('textInput');
            const inputValue = inputField.value.trim();
            const errorField = document.getElementById('error');
            
            if (inputValue === '') {
                errorField.textContent = 'Input cannot be empty!';
                inputField.style.borderColor = 'red';
            } else {
                errorField.textContent = '';
                inputField.style.borderColor = 'green';
            }
        }

        <form onsubmit="event.preventDefault(); validateInput();">
        <label for="textInput">Enter some text:</label>
        <input type="text" id="textInput" name="textInput">
        <button type="submit">Submit</button>
    </form>
    <p id="error" style="color: red;"></p>
</body>
</html>


<form onsubmit="event.preventDefault(); validateEmail();">
<label for="emailInput">Enter your email:</label>
<input type="text" id="emailInput" name="emailInput">
<button type="submit">Submit</button>
</form>
<p id="error" style="color: red;"></p>
</body>
</html>
In this example, the validateEmail function uses a regular expression to check if the input value matches the pattern of a typical email address. If it doesn't, it displays an appropriate error message.

General Pattern Validation:
You can adapt the pattern to match different requirements, such as checking for only alphabetic characters, numeric characters, or custom patterns.


function validatePattern() {
    const inputField = document.getElementById('patternInput');
    const inputValue = inputField.value.trim();
    const errorField = document.getElementById('error');
    const pattern = /^[A-Za-z]+$/;  // Example pattern: only alphabetic characters
    
    if (inputValue === '') {
        errorField.textContent = 'Input cannot be empty!';
        inputField.style.borderColor = 'red';
    } else if (!pattern.test(inputValue)) {
        errorField.textContent = 'Please enter only alphabetic characters!';
        inputField.style.borderColor = 'red';
    } else {
        errorField.textContent = '';
        inputField.style.borderColor = 'green';
    }
}

<form onsubmit="event.preventDefault(); validatePattern();">
<label for="patternInput">Enter text:</label>
<input type="text" id="patternInput" name="patternInput">
<button type="submit">Submit</button>
</form>
<p id="error" style="color: red;"></p>