<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Somany Institute Of Technology And Management</title>
    <link rel="icon" type="image/png" href="<?= base_url('public/home/')?>assets/images/landings/fav.png">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
 <style> :root {--primary-color: #810000;--secondary-color: #D3AF35;--text-color: #333;--light-bg: #f8f8f8;--white: #ffffff;--shadow: 0 4px 15px rgba(0, 0, 0, 0.08);--transition: all 0.4s cubic-bezier(0.165, 0.84, 0.44, 1);--border-radius: 12px;}* {margin: 0;padding: 0;box-sizing: border-box;}body {font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;line-height: 1.7;color: var(--text-color);background-color: var(--light-bg);overflow-x: hidden;}.container {max-width: 1200px;margin: 0 auto;padding: 2rem;overflow: hidden;}.grid-container {display: grid;grid-template-columns: 1fr;gap: 2rem;margin-bottom: 2rem;}.main-card {background-color: var(--white);border-radius: var(--border-radius);box-shadow: var(--shadow);overflow: hidden;position: relative;transform-style: preserve-3d;perspective: 1000px;opacity: 0;animation: fadeRotateIn 1s forwards 0.3s;}@keyframes fadeRotateIn {0% {opacity: 0;transform: translateY(30px) rotateX(10deg);}100% {opacity: 1;transform: translateY(0) rotateX(0);}}.card-header {padding: 0;position: relative;overflow: hidden;height: 70px;width: 40%;min-width: 200px;margin: 0 auto;border-radius: 12px;margin-top:10px;}.card-header>h2{padding: 0px !important;text-align: center;}.card-header-bg {background: linear-gradient(135deg, var(--primary-color), #470000);height: 100%;width: 100%;position: absolute;z-index: 1;}.animated-shapes {position: absolute;top: 0;left: 0;width: 100%;height: 100%;z-index: 2;overflow: hidden;}.shape {position: absolute;background-color: var(--secondary-color);opacity: 0.2;border-radius: 50%;}.shape-1 {width: 80px;height: 80px;top: -20px;left: 10%;animation: float 15s infinite alternate ease-in-out;}.shape-2 {width: 60px;height: 60px;bottom: -15px;right: 20%;animation: float 12s infinite alternate-reverse ease-in-out;}.shape-3 {width: 40px;height: 40px;top: 50%;left: 60%;animation: float 10s infinite alternate ease-in-out;}@keyframes float {0% {transform: translate(0, 0) scale(1) rotate(0deg);}50% {transform: translate(30px, 20px) scale(1.2) rotate(180deg);}100% {transform: translate(-20px, 15px) scale(0.8) rotate(360deg);}}.card-title {position: relative;z-index: 3;color: var(--white);padding: 2rem;font-size: 2.2rem;font-weight: 700;text-shadow: 0 2px 4px rgba(0,0,0,0.2);opacity: 0;transform: translateY(20px);animation: slideUp 0.8s forwards 0.6s;}@keyframes slideUp {to {opacity: 1;transform: translateY(0);}}.card-content {padding: 2.5rem;position: relative;}.card-content p {margin-bottom: 1.5rem;opacity: 0;animation: fadeIn 0.8s forwards;animation-delay: calc(0.8s + var(--delay, 0s));}.card-content p:nth-child(1) {--delay: 0s;}.card-content p:nth-child(2) {--delay: 0.2s;}.card-content p:nth-child(3) {--delay: 0.4s;}.card-content p:nth-child(4) {--delay: 0.6s;}@keyframes fadeIn {to {opacity: 1;}}.highlight {color: var(--primary-color);font-weight: 600;display: inline-block;position: relative;}.highlight::after {content: '';position: absolute;bottom: -2px;left: 0;width: 100%;height: 2px;background-color: var(--secondary-color);transform: scaleX(0);transform-origin: left;transition: transform 0.3s ease;}.highlight:hover::after {transform: scaleX(1);}.timeline-section {margin: 4rem 0;position: relative;}.section-title {color: var(--primary-color);font-size: 1.8rem;margin-bottom: 2rem;text-align: center;position: relative;opacity: 0;animation: fadeIn 1s forwards 1.4s;}.section-title::after {content: '';position: absolute;bottom: -10px;left: 50%;transform: translateX(-50%);width: 80px;height: 4px;background-color: var(--secondary-color);}.timeline {position: relative;max-width: 1000px;margin: 0 auto;padding: 1rem 0;}.timeline::before {content: '';position: absolute;top: 0;bottom: 0;width: 4px;background-color: #ddd;left: 50%;transform: translateX(-50%);border-radius: 2px;}.timeline-item {padding: 0 3rem 2rem;position: relative;width: 50%;opacity: 0;transform: translateX(-50px);animation: slideInRight 0.8s forwards;animation-delay: calc(1.6s + var(--delay, 0s));}.timeline-item:nth-child(1) {--delay: 0s;}.timeline-item:nth-child(2) {--delay: 0.3s;}.timeline-item:nth-child(3) {--delay: 0.6s;}.timeline-item:nth-child(even) {left: 50%;transform: translateX(50px);animation-name: slideInLeft;}@keyframes slideInRight {to {opacity: 1;transform: translateX(0);}}@keyframes slideInLeft {to {opacity: 1;transform: translateX(0);}}.timeline-content {background-color: var(--white);padding: 1.5rem;border-radius: var(--border-radius);box-shadow: var(--shadow);position: relative;transition: var(--transition);}.timeline-content:hover {transform: translateY(-5px);box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);}.timeline-content::before {content: '';position: absolute;top: 24px;width: 20px;height: 20px;background-color: var(--white);transform: rotate(45deg);}.timeline-item:nth-child(odd) .timeline-content::before {right: -10px;}.timeline-item:nth-child(even) .timeline-content::before {left: -10px;}.timeline-date {display: inline-block;padding: 0.5rem 1rem;background-color: var(--primary-color);color: var(--white);border-radius: 4px;font-weight: bold;margin-bottom: 1rem;}.timeline-dot {position: absolute;width: 24px;height: 24px;background-color: var(--secondary-color);border-radius: 50%;top: 24px;z-index: 2;box-shadow: 0 0 0 4px rgba(211, 175, 53, 0.3);right: -12px;}.timeline-item:nth-child(even) .timeline-dot {left: -12px;}.features-grid {display: grid;grid-template-columns: repeat(3, 1fr);gap: 1.5rem;margin-top: 3rem;}.feature-card {background-color: var(--white);border-radius: var(--border-radius);box-shadow: var(--shadow);padding: 2rem;text-align: center;transition: var(--transition);position: relative;overflow: hidden;opacity: 0;transform: translateY(30px);animation: slideUp 0.8s forwards;animation-delay: calc(2.2s + var(--delay, 0s));}.feature-card:nth-child(1) {--delay: 0s;}.feature-card:nth-child(2) {--delay: 0.2s;}.feature-card:nth-child(3) {--delay: 0.4s;}.feature-card:hover {transform: translateY(-10px);}.feature-card::before {content: '';position: absolute;top: 0;left: 0;right: 0;height: 5px;background-color: var(--secondary-color);transform: scaleX(0);transform-origin: left;transition: transform 0.4s ease;}.feature-card:hover::before {transform: scaleX(1);}.feature-icon {position: relative;display: inline-flex;align-items: center;justify-content: center;width: 80px;height: 80px;margin-bottom: 1.5rem;font-size: 2.5rem;color: var(--primary-color);background-color: rgba(129, 0, 0, 0.1);border-radius: 50%;}.feature-icon::after {content: '';position: absolute;top: -5px;left: -5px;right: -5px;bottom: -5px;border: 2px dashed var(--secondary-color);border-radius: 50%;opacity: 0.5;animation: spin 15s linear infinite;}@keyframes spin {to {transform: rotate(360deg);}}.feature-title {color: var(--primary-color);font-size: 1.3rem;margin-bottom: 1rem;}.cta-box {background: linear-gradient(135deg, var(--primary-color), #470000);color: var(--white);border-radius: var(--border-radius);padding: 3rem;text-align: center;margin-top: 4rem;position: relative;overflow: hidden;opacity: 0;animation: fadeIn 1s forwards 2.6s;}.cta-box::before {content: '';position: absolute;top: -50%;left: -50%;width: 200%;height: 200%;background: radial-gradient(rgba(255, 255, 255, 0.1), transparent);transform: rotate(30deg);animation: shimmer 5s infinite linear;}@keyframes shimmer {to {transform: rotate(390deg);}}.cta-title {font-size: 1.8rem;margin-bottom: 1.5rem;position: relative;}.cta-button {display: inline-block;background-color: var(--secondary-color);color: var(--primary-color);font-weight: bold;padding: 1rem 2.5rem;border-radius: 30px;text-decoration: none;transition: var(--transition);position: relative;overflow: hidden;z-index: 1;}.cta-button::after {content: '';position: absolute;top: 0;left: 0;width: 0;height: 100%;background-color: rgba(255, 255, 255, 0.2);transition: width 0.3s ease;z-index: -1;}.cta-button:hover {transform: translateY(-3px);box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);}.cta-button:hover::after {width: 100%;}@media (min-width: 768px) {.grid-container {grid-template-columns: 3fr 2fr;}.main-card {grid-column: 1 / 3;}}@media (max-width: 992px) {.timeline::before {left: 40px;}.timeline-item {width: 100%;padding-left: 80px;padding-right: 0;}.timeline-item:nth-child(even) {left: 0;}.timeline-dot {left: 26px;right: auto;}.timeline-item:nth-child(even) .timeline-dot {left: 26px;}.timeline-item:nth-child(odd) .timeline-content::before, .timeline-item:nth-child(even) .timeline-content::before {left: -10px;right: auto;}}@media (max-width: 768px) {.features-grid {grid-template-columns: 1fr;}.card-header {height: 50px;}.card-title {font-size: 1.8rem;padding: 1.5rem;}}</style>    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
</head>

<body>
    <?php $this->load->view('home/inner/components/header1.php'); ?>
      <div class="container">
        <!-- Main Content Card -->
        <div class="main-card">
            <div class="card-header">
                <div class="card-header-bg"></div>
                <div class="animated-shapes">
                    <div class="shape shape-1"></div>
                    <div class="shape shape-2"></div>
                    <div class="shape shape-3"></div>
                </div>
                <h2 class="card-title">Welcome</h2>
            </div>
            
            <div class="card-content">
                <p>
                    Somany Institute of Technology & Management was established under the aegis of <span class="highlight">Swatantrata Senani R.D. Somany Shikshan Sansthan</span> which is an embodiment of the vision and inspiration of Swatantrata Senani Sh. R.D. Somany. He was a veteran freedom fighter and an educationist. Somany Sansthan is working in the interest of Education, Social upliftment & National Interest since 1945, even before independence.
                </p>
                
                <p>
                    SITM is the buzz name of Somany Institute of Technology & Management, The Institute was very well established in 2000 with a clear vision of providing quality technical education for higher studies. Today, the institute is known for imparting excellent technical & professional education in the field of Engineering & Management.
                </p>
                
                <p>
                    SITM is nestled in serene and pollution free environment, which is away from the din and bustle of city life. It provides ideal environment for studying as well as for personal grooming. The campus is well equipped with important amenities such as classrooms, drawing hall, laboratories, seminar halls, library, computer centre, work shops, hostel, canteen and indoor as well as out door sports facilities.
                </p>
                
                <p>
                    Famous for its knowledge generation and curriculum delivery mechanism, SITM enjoys the acceptance of its 6000 students and their families. The institute reflects its own culture, character and humanistic approach along with smooth interpersonal relationship aiming at the extensive capacity building of the students. Also high standard of discipline is maintained in the campus to attain perfection in the quest of outstanding position in the field of education.
                </p>
            </div>
        </div>
        
        <!-- Timeline Section -->
        <div class="timeline-section">
            <h3 class="section-title">Our Journey</h3>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-date">1945</div>
                        <h4>Foundation</h4>
                        <p>Swatantrata Senani R.D. Somany Shikshan Sansthan was established, working in the interest of Education, Social upliftment & National Interest.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-date">2000</div>
                        <h4>SITM Established</h4>
                        <p>Somany Institute of Technology & Management was established with a clear vision of providing quality technical education for higher studies.</p>
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-dot"></div>
                    <div class="timeline-content">
                        <div class="timeline-date">Present</div>
                        <h4>Growing Community</h4>
                        <p>Today, SITM enjoys the acceptance of its 6000 students and their families, with a continued focus on excellence in Engineering & Management education.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Feature Cards -->
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🎓</div>
                <h3 class="feature-title">Quality Education</h3>
                <p>Imparting excellent technical & professional education in the field of Engineering & Management with modern teaching methodologies.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">🏛️</div>
                <h3 class="feature-title">Modern Campus</h3>
                <p>Well-equipped facilities including classrooms, laboratories, library, workshops, and sports amenities in a serene, pollution-free environment.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">👨‍🎓</div>
                <h3 class="feature-title">Student Development</h3>
                <p>Focus on extensive capacity building of students through disciplined learning and humanistic approach to education.</p>
            </div>
        </div>
        
        <!-- Call to Action -->
        <div class="cta-box">
            <h3 class="cta-title">Join the SITM Community</h3>
            <p>Discover how SITM can help you achieve your educational and career goals</p>
            <a href="#" class="cta-button">Explore Programs</a>
        </div>
    </div>
    
  
    <?php $this->load->view('home/inner/components/footer.php'); ?>

    <!-- End Footer -->


    <!--<div class="scroll-top option-2">-->
    <!--    <div class="scroll-icon">-->
    <!--        <i class="fa fa-angle-up"></i>-->
    <!--    </div>-->
    <!--</div>-->

<script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>

<script>
            document.addEventListener('DOMContentLoaded', function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('visible');
                    }
                });
            }, {
                threshold: 0.1
            });
            
            // Animated elements collection
            const animatedElements = document.querySelectorAll('.feature-card, .timeline-item, .cta-box');
            
            animatedElements.forEach(el => {
                observer.observe(el);
                el.classList.add('animated');
            });
            
            // Hover animations for highlight text
            const highlights = document.querySelectorAll('.highlight');
            
            highlights.forEach(highlight => {
                highlight.addEventListener('mouseenter', function() {
                    this.style.color = '#D3AF35';
                });
                
                highlight.addEventListener('mouseleave', function() {
                    this.style.color = '#810000';
                });
            });
            
            // Add parallax effect to shapes
            document.addEventListener('mousemove', function(e) {
                const shapes = document.querySelectorAll('.shape');
                const strength = 15;
                
                const x = (window.innerWidth / 2 - e.pageX) / strength;
                const y = (window.innerHeight / 2 - e.pageY) / strength;
                
                shapes.forEach(shape => {
                    shape.style.transform = `translate(${x}px, ${y}px)`;
                });
            });
            
            // Additional animation for timeline dots on hover
            const timelineDots = document.querySelectorAll('.timeline-dot');
            
            timelineDots.forEach(dot => {
                dot.addEventListener('mouseenter', function() {
                    this.style.transform = 'scale(1.2)';
                    this.style.backgroundColor = '#D3AF35';
                    this.style.boxShadow = '0 0 0 8px rgba(211, 175, 53, 0.2)';
                });
                
                dot.addEventListener('mouseleave', function() {
                    this.style.transform = 'scale(1)';
                    this.style.backgroundColor = '#D3AF35';
                    this.style.boxShadow = '0 0 0 4px rgba(211, 175, 53, 0.3)';
                });
            });
        });
</script>
<script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
</body>

</html>