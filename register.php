<?php
require_once 'includes/header.php';
?>

<main class="signup-page">

<div class="signup-wrapper">


<div class="signup-image">

    <div class="signup-overlay">

        <h1>
        Welcome to NovaTech
        </h1>

        <p>
        Create your account and discover a smarter shopping experience.
        </p>

    </div>


    <img src="<?php echo rtrim(BASE_URL,'/'); ?>/assets/img/signin.jpg">

</div>



<div class="signup-card">


<h2>
Create Account ✨
</h2>


<p class="muted">
Join NovaTech today.
</p>



<form id="signup-form">


<div class="field">

<label>
Full Name
</label>

<input 
class="input"
name="name"
placeholder="Your name"
required>

</div>



<div class="field">

<label>
Email
</label>

<input 
class="input"
name="email"
type="email"
placeholder="example@email.com"
required>

</div>



<div class="field">

<label>
Password
</label>

<input 
class="input"
name="password"
type="password"
placeholder="Minimum 6 characters"
required>

</div>



<button class="btn btn-primary signup-btn">

Create Account →

</button>


</form>



<p class="login-link">

Already have an account?

<a href="<?php echo rtrim(BASE_URL,'/'); ?>/login.php">
Login
</a>

</p>



</div>

</div>

</main>

<style>
    .signup-page{

min-height:80vh;

display:flex;

align-items:center;

justify-content:center;

padding:50px 20px;

}



.signup-wrapper{

display:grid;

grid-template-columns:1fr 1fr;

max-width:1000px;

width:100%;

background:white;

border-radius:35px;

overflow:hidden;

box-shadow:
0 30px 80px rgba(30,20,90,.15);

}



.signup-image{

position:relative;

height:600px;

}



.signup-image img{

width:100%;

height:100%;

object-fit:cover;

}



.signup-overlay{

position:absolute;

z-index:2;

color:white;

padding:50px;

bottom:0;

}



.signup-overlay::before{

content:"";

position:absolute;

inset:0;

background:
linear-gradient(
transparent,
rgba(20,20,50,.8)
);

z-index:-1;

}



.signup-card{

padding:60px;

display:flex;

flex-direction:column;

justify-content:center;

}



.signup-card h2{

font-size:38px;

color:#1f2851;

margin-bottom:10px;

}



.signup-btn{

width:100%;

margin-top:20px;

}



.signup-card .field{

margin-bottom:20px;

}



.signup-card label{

display:block;

margin-bottom:8px;

font-weight:700;

color:#1f2851;

}



@media(max-width:800px){

.signup-wrapper{

grid-template-columns:1fr;

}


.signup-image{

height:250px;

}


.signup-card{

padding:35px;

}

}
</style>


<script>

const form = document.getElementById("signup-form");


form.addEventListener("submit",function(e){

e.preventDefault();


const data = new FormData(form);


fetch(
"<?php echo rtrim(BASE_URL,'/'); ?>/register-process.php",
{
method:"POST",
body:data
}
)

.then(res=>res.json())

.then(data=>{

if(data.success){

window.location.href=data.redirect;

}

else{

alert(data.error);

}

})

.catch(()=>{

alert("Something went wrong.");

});


});

</script>


<?php require_once 'includes/footer.php'; ?>