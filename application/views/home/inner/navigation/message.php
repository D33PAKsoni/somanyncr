<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Somany Institute Of Technology And Management</title>
    <link rel="icon" type="image/png" href="<?= base_url('public/home/')?>assets/images/landings/fav.png">

    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
    <style>
        .message-container{max-width:900px;margin:40px auto;background:linear-gradient(145deg,#ffffff,#f9f5ea);border-radius:12px;box-shadow:0 10px 30px rgb(0 0 0 / .1);overflow:hidden;border:1px solid rgb(212 175 55 / .3);position:relative;animation:fadeIn 1s ease forwards}.message-header{background:linear-gradient(135deg,#800020,#600010);padding:25px 30px;position:relative;overflow:hidden}.message-header::before{content:'';position:absolute;top:-50%;left:-50%;width:200%;height:200%;background:radial-gradient(rgb(255 255 255 / .1),transparent);animation:shimmer 12s infinite linear}@keyframes shimmer{to{transform:rotate(360deg)}}.message-title{color:#fff;font-size:28px;font-weight:700;margin:0;position:relative;text-align:center;letter-spacing:1px}.message-title::after{content:'';display:block;width:80px;height:3px;background-color:#D4AF37;margin:12px auto 0}.message-content{padding:30px;position:relative}.message-content::before{content:'"';position:absolute;top:20px;left:20px;font-size:120px;color:rgb(128 0 32 / .05);font-family:Georgia,serif;line-height:0}.message-paragraph{margin-bottom:20px;line-height:1.8;text-align:justify;position:relative;font-size:16px;opacity:0;animation:fadeUp 0.8s forwards}.message-paragraph:nth-child(1){animation-delay:0.2s}.message-paragraph:nth-child(2){animation-delay:0.4s}.message-paragraph:nth-child(3){animation-delay:0.6s}.message-paragraph:nth-child(4){animation-delay:0.8s}@keyframes fadeUp{from{opacity:0;transform:translateY(20px)}to{opacity:1;transform:translateY(0)}}@keyframes fadeIn{from{opacity:0}to{opacity:1}}.message-footer{padding:20px 30px;border-top:1px solid rgb(212 175 55 / .3);background-color:rgb(249 245 234 / .5)}.message-signature{font-style:italic;font-weight:600;color:#800020;text-align:right}.message-author{margin-top:10px;text-align:right;line-height:1.6}.message-author-name{font-weight:700;color:#800020;font-size:18px;display:block}.message-author-title{font-size:14px;color:#666}.message-decoration{position:absolute;bottom:0;right:0;width:150px;height:150px;background:radial-gradient(circle at bottom right,rgb(212 175 55 / .1),transparent 70%);z-index:1;pointer-events:none}.message-content p{position:relative;z-index:2}@media (max-width:768px){.message-container{margin:20px}.message-header{padding:20px}.message-title{font-size:22px}.message-content{padding:20px}.message-paragraph{font-size:15px}.message-footer{padding:15px 20px}}
    </style>
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
</head>

<body>
    <?php $this->load->view('home/inner/components/header1.php'); ?>

<div class="message-container">
  <div class="message-header">
    <h2 class="message-title">Vice Chairman's Message</h2>
  </div>
  
  <div class="message-content">
    <p class="message-paragraph">
      It would be my proud privilege to welcome new batch of students in engineering & management or of higher studies that are aspiring to be with us to fulfill their loved dream of becoming a successful professional in their chosen field of study. I congratulate the parents who have reposed their faith in us and got their wards admitted to our group of institutions.
    </p>
    
    <p class="message-paragraph">
      I am confident that our college is committed to maintaining an academically rich and professionally competent environment by encouraging the enterprising skills of our students. Our students, the future engineers, scientists, executives and entrepreneurs have to be nurtured and encouraged with a creative approach.
    </p>
    
    <p class="message-paragraph">
      We firmly believe that in time to come we shall be counted amongst the best at the global level as well. I have no doubt to say that the present world belongs to technology, science, innovation, management, research. I hope our unique approach creates a difference to the nation.
    </p>
    
    <p class="message-paragraph">
      We are dedicated to the service of Society and the Nation in the field of education since 1945. This foundation of education – "The lamp of knowledge" was lighted by freedom fighter Sh. R. D. Somany. Carrying this legacy, we have established Swatantrata Senani R. D. Somany Sikhshan Sansthan and striving to spread the lights of this lamp far and wide. We wish to bring revolution in education and enhance quality of life of all members of society in the best possible manner.
    </p>
    
    <p class="message-paragraph">
      I wish the students, faculty, staff member a bright and prosperous future ahead, filled with joy, success and innovation.
    </p>
    
    <div class="message-decoration"></div>
  </div>
  
  <div class="message-footer">
    <div class="message-signature">With Regards,</div>
    <div class="message-author">
      <span class="message-author-name">Vishal Somany</span>
      <span class="message-author-title">Advocate, Supreme Court of India</span>
      <span class="message-author-title">Vice Chairman</span>
      <span class="message-author-title">Somany Education Institution, Rewari</span>
    </div>
  </div>
</div>

    <?php $this->load->view('home/inner/components/footer.php'); ?>

    <!-- End Footer -->





</body>

</html>