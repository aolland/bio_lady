function Validation_infos(){

var nom = document.getElementById("nom").value;
var prenom = document.getElementById("prenom").value;
var age = document.getElementById("age").value;
var phone = document.getElementById("phone").value;
var address = document.getElementById("address").value;
var password = document.getElementById("password").value;
var confirm = document.getElementById("confirm").value;

var email = document.getElementById("mail").value; 

if(nom=="" || prenom=="" || address=="" || email==""){
alert("Fill all fields");
return false;
}

if(age<17 || age>100){
alert("Invalid age");
return false;
}

if(phone.length<9){
alert("Invalid phone number");
return false;
}

if(password.length<8){
alert("Password too short");
return false;
}

if(password!=confirm){
alert("Passwords do not match");
return false;
}

var gender = document.querySelector('input[name="gender"]:checked');

if(gender==null){
alert("Select gender");
return false;
}

alert("Account created successfully");
return true;
}

function Validation_order(){

var quantity = document.getElementById("quantity").value;

var size = document.querySelector('input[name="size"]:checked');

if(size == null){
alert("Please select a size");
return false;
}

alert("Quantity: " + quantity);
alert("Size: " + size.value);

alert("Order confirmed!");
return true;

}
function Validation_login() {
    let email = document.getElementById("email").value;
    let password = document.getElementById("password").value;

    if (email === "" && password === "") {
        alert("Email and Password are empty");
        return false;
    }

    if (email === "") {
        alert("Please enter your Email");
        return false;
    }

    if (password === "") {
        alert("Please enter your Password");
        return false;
    }
    if(email !== " " && password !==" "){
        alert("login succesful")
    }

    return true;
}