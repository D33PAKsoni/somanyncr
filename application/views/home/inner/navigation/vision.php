<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Somany Institute Of Technology And Management</title>
    <link rel="icon" type="image/png" href="<?= base_url('public/home/')?>assets/images/landings/fav.png">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
<style>:root{--primary-color:#800020;--secondary-color:#D4AF37;--text-color:#333;--light-bg:#f9f5ea;--white:#ffffff;--shadow:0 4px 15px rgba(0,0,0,0.08);--transition:all 0.4s cubic-bezier(0.165,0.84,0.44,1);--border-radius:12px}*{margin:0;padding:0;box-sizing:border-box}
body{font-family:'Segoe UI',Tahoma,Geneva,Verdana,sans-serif;line-height:1.7;color:var(--text-color);background-color:var(--light-bg);overflow-x:hidden}.container{max-width:1200px;margin:0 auto;padding:2rem;overflow:hidden}.main-card{background-color:var(--white);border-radius:var(--border-radius);box-shadow:var(--shadow);overflow:hidden;position:relative;transform-style:preserve-3d;perspective:1000px;opacity:0;animation:fadeRotateIn 1s forwards 0.3s}
@keyframes fadeRotateIn{0%{opacity:0;transform:translateY(30px)rotateX(10deg)}
100%{opacity:1;transform:translateY(0)rotateX(0)}}.card-content{padding:2.5rem;position:relative}.section{margin-bottom:3rem;position:relative;opacity:0}.vision-section{animation:slideInLeft 1s forwards 0.5s}.mission-section{animation:slideInRight 1s forwards 0.8s}
@keyframes slideInLeft{0%{opacity:0;transform:translateX(-30px)}
100%{opacity:1;transform:translateX(0)}}
@keyframes slideInRight{0%{opacity:0;transform:translateX(30px)}
100%{opacity:1;transform:translateX(0)}}.section-header{display:flex;align-items:center;margin-bottom:20px;position:relative;z-index:2}.section-icon{position:relative;display:inline-flex;align-items:center;justify-content:center;width:60px;height:60px;font-size:24px;color:var(--white);background-color:var(--primary-color);border-radius:50%;margin-right:15px;box-shadow:0 5px 15px rgba(128,0,32,0.3)}.section-icon::after{content:'';position:absolute;top:-5px;left:-5px;right:-5px;bottom:-5px;border:2px dashed var(--secondary-color);border-radius:50%;opacity:0.5;animation:spin 15s linear infinite}
@keyframes spin{to{transform:rotate(360deg)}}.section-title{font-size:28px;color:var(--primary-color);margin:0;position:relative;font-weight:700;letter-spacing:1px}.section-title::after{content:'';position:absolute;bottom:-10px;left:0;width:80px;height:3px;background-color:var(--secondary-color);transition:width 0.4s ease}.section-header:hover.section-title::after{width:100%}.section-subtitle{font-style:italic;color:var(--primary-color);margin:15px 0;font-size:18px;font-weight:500;text-align:center;opacity:0;animation:fadeIn 0.8s forwards 1.2s}.vision-points{display:flex;flex-direction:column;gap:15px;margin-top:25px}.vision-point{display:flex;align-items:center;padding:15px;background-color:var(--white);border-radius:var(--border-radius);box-shadow:var(--shadow);transition:var(--transition);opacity:0;transform:translateY(20px)}.vision-point:nth-child(1){animation:slideUp 0.8s forwards 1.4s}.vision-point:nth-child(2){animation:slideUp 0.8s forwards 1.7s}
@keyframes slideUp{to{opacity:1;transform:translateY(0)}}.vision-point:hover{transform:translateY(-5px)!important;box-shadow:0 10px 25px rgba(0,0,0,0.1)}.vision-point-icon{background-color:var(--secondary-color);color:var(--primary-color);width:40px;height:40px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin-right:15px;font-size:18px;font-weight:bold}.vision-point-text{font-size:16px;font-weight:500;color:var(--text-color)}.mission-grid{display:grid;gap:25px}.mission-text p{margin-bottom:1.5rem;opacity:0;animation:fadeIn 0.8s forwards;position:relative;padding-left:15px}.mission-text p::before{content:'';position:absolute;left:0;top:8px;height:calc(100%-16px);width:3px;background:linear-gradient(to bottom,var(--secondary-color),var(--primary-color));border-radius:3px}.mission-text p:nth-child(1){animation-delay:1.2s}.mission-text p:nth-child(2){animation-delay:1.4s}.mission-text p:nth-child(3){animation-delay:1.6s}.mission-text p:nth-child(4){animation-delay:1.8s}.mission-text p:nth-child(5){animation-delay:2.0s}
@keyframes fadeIn{to{opacity:1}}.highlight{color:var(--primary-color);font-weight:600;display:inline-block;position:relative}.highlight::after{content:'';position:absolute;bottom:-2px;left:0;width:100%;height:2px;background-color:var(--secondary-color);transform:scaleX(0);transform-origin:left;transition:transform 0.3s ease}.highlight:hover::after{transform:scaleX(1)}.vision-section,.mission-section{position:relative;overflow:hidden;padding:25px;border-radius:var(--border-radius)}.vision-section{background:linear-gradient(to right,rgba(128,0,32,0.05),transparent)}.mission-section{background:linear-gradient(to left,rgba(212,175,55,0.05),transparent)}.animated-shapes{position:absolute;top:0;left:0;width:100%;height:100%;z-index:1;overflow:hidden;pointer-events:none}.shape{position:absolute;background-color:var(--secondary-color);opacity:0.1;border-radius:50%}.vision-section.shape-1{width:80px;height:80px;top:-20px;left:10%;animation:float 15s infinite alternate ease-in-out}.vision-section.shape-2{width:60px;height:60px;bottom:-15px;right:20%;animation:float 12s infinite alternate-reverse ease-in-out}.mission-section.shape-1{width:100px;height:100px;top:30%;right:5%;animation:float 20s infinite alternate ease-in-out}.mission-section.shape-2{width:50px;height:50px;bottom:10%;left:15%;animation:float 10s infinite alternate-reverse ease-in-out}
@keyframes float{0%{transform:translate(0,0)scale(1)rotate(0deg)}
50%{transform:translate(30px,20px)scale(1.2)rotate(180deg)}
100%{transform:translate(-20px,15px)scale(0.8)rotate(360deg)}}
@media(max-width:768px){.card-content{padding:1.5rem}.section-header{flex-direction:column;text-align:center}.section-icon{margin-right:0;margin-bottom:15px}.section-title::after{left:50%;transform:translateX(-50%)}.vision-point{flex-direction:column;text-align:center}.vision-point-icon{margin-right:0;margin-bottom:10px}.mission-text p{padding-left:12px}}</style>
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
    
</head>

<body>
    <?php $this->load->view('home/inner/components/header1.php'); ?>

<div class="container">
    <div class="main-card">

      <div class="card-content">
        <div class="section vision-section">
          <div class="section-header">
            <div class="section-icon">👁️</div>
            <h2 class="section-title">Vision</h2>
          </div>
          <div class="section-subtitle">SITM stands to deliver</div>
          
          <div class="vision-points">
            <div class="vision-point">
              <div class="vision-point-icon">🎯</div>
              <div class="vision-point-text">High class Technocrats and Global Managers</div>
            </div>
            <div class="vision-point">
              <div class="vision-point-icon">🎯</div>
              <div class="vision-point-text">Academic Excellence and Continuous Innovation</div>
            </div>
          </div>
        </div>
        
        <div class="section mission-section">
          <div class="section-header">
            <div class="section-icon">🚀</div>
            <h2 class="section-title">Mission</h2>
          </div>
          
          <div class="mission-grid">
            <div class="mission-text">
              <p>The mission of Somany Institute of Technology And Management is to expand human knowledge and benefit society through research integrated with education. We investigate the most challenging, fundamental problems in science and technology in a singularly collegial, interdisciplinary atmosphere, while educating outstanding students to become creative members of society.</p>
              
              <p>We aim to create <span class="highlight">cutting edge managers</span> capable of facing global challenges, both at individual and organizational level. Students are the heart and soul of the SITM. They provide the reason for the institute's existence.</p>
              
              <p>SITM aims to include in students a constant yearning for learning through the combination of academic rigor, contemporary curriculum design, passionate knowledge delivery, participative dialogue and discussion, interaction with leading practitioners and application orientation.</p>
              
              <p>Along with <span class="highlight">academic excellence</span>, students are sensitized to the concern of society and encouraged to address them with dedication and fervor. The result is a wholesome personality that creates value for organizations even while meeting the challenges of 21st century and bridging the chasm between the haves and the have-nots.</p>
              
              <p>Faculty, staff and administrators facilitate the transformational change that is sought to be brought about in the young people who pass through the corridors of SITM. People who walk the talk make the vital difference at SITM. By personal example, they inspire students as to the virtues of hard work, perseverance and a positive attitude.</p>
            </div>
            

          </div>
        </div>
      </div>
    </div>
  </div>
  
  
    <?php $this->load->view('home/inner/components/footer.php'); ?>

    <!-- End Footer -->





</body>

</html>