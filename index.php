<!DOCTYPE html>
<html>
<head>
    <title>Task 2 Form</title>
</head>
<body style="font-family: Arial; background-color: #f2f2f2;">

<h2 style="color: darkblue;">User Registration</h2>

<form method="POST" action="process.php" 
      onsubmit="return validateForm()" 
      style="background:white; padding:20px; width:400px; border-radius:10px;">

    Name:<br>
    <input type="text" id="name" name="name" style="width:100%; padding:5px;"><br><br>

    Email:<br>
    <input type="email" id="email" name="email" style="width:100%; padding:5px;"><br><br>

    Password:<br>
    <input type="password" id="password" name="password" style="width:100%; padding:5px;"><br><br>

    Age:<br>
    <input type="number" id="age" name="age" style="width:100%; padding:5px;"><br><br>

    <button type="submit" style="background:green; color:white; padding:10px; border:none;">
        Submit
    </button>

</form>

<script>
function validateForm() {
    let name = document.getElementById("name").value;
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;
    let age = document.getElementById("age").value;

    if(name === "" || email === "" || password === "" || age === ""){
        alert("All fields are required!");
        return false;
    }

    if(password.length < 6){
        alert("Password must be at least 6 characters!");
        return false;
    }

    if(age < 18){
        alert("You must be 18 or older!");
        return false;
    }

    return true;
}
</script>

</body>
</html>
