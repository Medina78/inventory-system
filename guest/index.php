<?php
require_once __DIR__ . '/../includes/header.php';
?>

<main class="page">

<section class="hero guest-hero fade-in">

    <div class="hero-content">

        <span class="dashboard-badge">
            ✨ Welcome to NovaTech
        </span>

        <h1>
            Smart solutions for modern businesses
        </h1>

        <p>
            NovaTech helps businesses stay organized, improve efficiency,
            and keep operations running smoothly with powerful tools and insights.
        </p>

        <div class="hero-actions">

            <a class="btn btn-primary"
            href="<?php echo rtrim(BASE_URL,'/'); ?>/register.php">
                Create Account →
            </a>


            <a class="btn btn-ghost"
            href="<?php echo rtrim(BASE_URL,'/'); ?>/login.php">
                Login
            </a>

        </div>


        <div class="hero-badges">

            <span>⚡ Fast & Reliable</span>
            <span>📊 Business Insights</span>
            <span>🔒 Secure Access</span>

        </div>

    </div>


    <div class="hero-image-wrapper">

        <img class="hero-image"
        src="<?php echo rtrim(BASE_URL,'/'); ?>/assets/img/homepage1.jpg"
        alt="NovaTech">

    </div>


</section>



<section class="cards guest-cards fade-in">


<div class="card floating-card">

<h3>
🚀 Powerful Platform
</h3>

<p>
Designed to help businesses organize their workflow,
monitor activity, and make better decisions.
</p>

</div>



<div class="card floating-card">

<h3>
📈 Better Visibility
</h3>

<p>
Understand your business operations with clear
information and simple tools.
</p>

</div>



<div class="card floating-card">

<h3>
💡 Simple Experience
</h3>

<p>
A clean and modern system built with usability
and efficiency in mind.
</p>

</div>


</section>



<section class="cta-section fade-in">

<h2>
Ready to join NovaTech?
</h2>

<p>
Create your account today and experience a smarter way
to manage business operations.
</p>


<a class="btn btn-primary"
href="<?php echo rtrim(BASE_URL,'/'); ?>/register.php">

Get Started

</a>


</section>


</main>

<style>
.guest-hero{
    min-height:650px;
}


.guest-cards{
    margin-top:60px;
}


.floating-card{

    position:relative;

    overflow:hidden;

    transition:.4s ease;

    border-radius:30px;

}


.floating-card:hover{

    transform:translateY(-12px);

    box-shadow:
    0 25px 50px rgba(123,94,248,.25);

}



.floating-card::before{

    content:"";

    position:absolute;

    width:150px;
    height:150px;

    background:
    radial-gradient(circle,
    rgba(123,94,248,.25),
    transparent);

    top:-60px;
    right:-60px;

}



.guest-hero .hero-content h1{

    background:linear-gradient(
    90deg,
    #7b5ef8,
    #4b8cff
    );

    -webkit-background-clip:text;
    color:transparent;

}



.guest-hero .hero-image{

    border-radius:35px;

    box-shadow:
    0 30px 70px rgba(40,30,100,.25);

    animation:
    floating 5s ease-in-out infinite;

}



@keyframes floating{

0%,100%{
transform:translateY(0);
}

50%{
transform:translateY(-15px);
}

}
</style>



<?php require_once __DIR__ . '/../includes/footer.php'; ?>