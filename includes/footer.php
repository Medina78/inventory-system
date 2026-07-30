<style>
footer{
    width:100%;
    background:linear-gradient(135deg,#151c4a,#2b2268);
    border-top:3px solid #8b5cf6;
    color:white;
    padding:18px 40px;
    box-shadow:0 -5px 20px rgba(0,0,0,.25);
}

.footer-content{
    max-width:1400px;
    margin:auto;
    display:flex;
    justify-content:space-between;
    align-items:center;
    flex-wrap:wrap;
    gap:20px;
}

.logo{
    font-size:24px;
    font-weight:bold;
    color:white;
}

.footer-links{
    display:flex;
    gap:30px;
}

.footer-links a{
    color:#d6d6e8;
    text-decoration:none;
}

.footer-right{
    color:#cfcfe8;
    font-size:14px;
}

@media(max-width:768px){
    .footer-content{
        flex-direction:column;
        text-align:center;
    }
}
</style>


<footer>

    <div class="footer-content">

        <div class="logo">
            NovaTech
        </div>

        <div class="footer-links">
            <a href="#">Home</a>
            <a href="#">About</a>
            <a href="#">Projects</a>
            <a href="#">Contact</a>
        </div>

        <div class="footer-right">
            © 2026 NovaTech. All rights reserved.
        </div>

    </div>

</footer>