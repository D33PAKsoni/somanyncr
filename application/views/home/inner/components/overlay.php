
<div class="overlay-container overlay-container2">
    <div class="overlay">
        <p class="close close2">X</p>
        <img src="<?= base_url('public/home/')?>assets/images/overlay/ODE.webp" alt="ODE">
    </div>
</div>

<div class="overlay-container overlay-container2" style="display: none">
    <div class="overlay">
        <p class="close close2">X</p>
        <img src="<?= base_url('public/home/')?>assets/images/overlay/flyer.webp" alt="flyer">
    </div>
</div>

<div class="overlay-container overlay-container2" style="display: none">
    <div class="overlay">
        <p class="close close2">X</p>
        <img src="<?= base_url('public/home/')?>assets/images/overlay/scheme.webp" alt="Scholarship Scheme">
    </div>
</div>

<div class="overlay-container overlay-container2" style="display: none">
    <div class="overlay">
        <p class="close close2">X</p>
        <img src="<?= base_url('public/home/')?>assets/images/overlay/image4.webp" alt="job">
    </div>
</div>

<script>
    const overlay1 = document.getElementsByClassName("overlay-container2")[0];
    const close1 = document.getElementsByClassName("close2")[0];
    
    const overlay2 = document.getElementsByClassName("overlay-container2")[1];
    const close2 = document.getElementsByClassName("close2")[1];
    
    const overlay3 = document.getElementsByClassName("overlay-container2")[2];
    const close3 = document.getElementsByClassName("close2")[2];
    
    const overlay4 = document.getElementsByClassName("overlay-container2")[3];
    const close4 = document.getElementsByClassName("close2")[3];

    overlay1.addEventListener("click",()=>{
        overlay1.style.display = 'none';
        overlay2.style.display = 'flex';
    });
    close1.addEventListener("click",()=>{
        overlay1.style.display = 'none';
        overlay2.style.display = 'flex';
    });
    
    overlay2.addEventListener("click",()=>{
        overlay2.style.display = 'none';
        overlay3.style.display = 'flex';
    });
    close2.addEventListener("click",()=>{
        overlay2.style.display = 'none';
        overlay3.style.display = 'flex';
    });
    
    
    overlay3.addEventListener("click",()=>{
        overlay3.style.display = 'none';
        overlay4.style.display = 'flex';
    });
    close3.addEventListener("click",()=>{
        overlay3.style.display = 'none';
        overlay4.style.display = 'flex';
        // overlay1.style.display = 'block';
    });
    

    overlay4.addEventListener("click",()=>{
        overlay4.style.display = 'none';
        document.getElementById('contactFormOverlay').style.display = 'flex';
        document.body.style.overflow = 'hidden'; 
    });
    close4.addEventListener("click",()=>{
        overlay4.style.display = 'none';
        document.getElementById('contactFormOverlay').style.display = 'flex';
        document.body.style.overflow = 'hidden'; 
    });
</script>