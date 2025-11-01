<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Somany Institute Of Technology And Management</title>
    <link rel="icon" type="image/png" href="<?= base_url('public/home/')?>assets/images/landings/fav.png">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/landings.css">    
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
    <link rel="canonical" href="https://admission.somanyitmncr.com/">
</head>

<body>

        <?php $this->load->view('home/inner/components/header1.php'); ?>
        
  <div class="course_container">
      <div class="course_header">
          <div class="course_img"><img src="<?= base_url('public/home/')?>assets/images/courses/team.webp" alt="Gears"></div> 
          <div class="course_intro">
              <h2>Bachelor of Business Administration</h2>
              <!--<div class="mdu_logo"><img src="<?= base_url('public/home/')?>assets/images/mdu.png"><p>In Afiliation with MDU Rohtak</p></div>-->
              <p>Eligibility:  <span>10+2 any stream with minimum 45% marks</span></p>
              <p>Duration:  <span>3 Years</span></p>
              <a href="javascript:void(0)">Apply Now</a>
          </div>
      </div>
      <div class="course_accordion">
      <!-- Course Introduction -->
      <div class="course_accordion-item">
        <div class="course_accordion-header">
          <h3>Course Introduction</h3>
          <svg
            class="course_accordion-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M6 9l6 6 6-6" />
          </svg>
        </div>
        <div class="course_accordion-content">
           <p class="course_text">Shape Your Future with a BBA</p>

           <p>At Somany Institute of Technology and Management, our Bachelor of Business Administration (BBA) program, affiliated with MDU Rohtak, is a 3-year undergraduate course designed to provide a comprehensive understanding of business management principles and practices. This program aims to equip students with the skills and knowledge needed to excel in the dynamic world of business and management.</p>
           
           <p class="course_text">Hands-On Learning and Industry Exposure</p>
           <p>We emphasize practical learning through case studies, live projects, and internships. Our students engage in collaborative projects and industry interactions, gaining exposure to real-world challenges and business practices. This approach hones their analytical and problem-solving skills, preparing them for leadership roles in the business world.</p>
           <p class="course_text">Career Prospects</p>
           <p>Graduates of our BBA program can pursue careers in various fields such as marketing, finance, human resources, operations, consulting, and entrepreneurship. The course serves as a gateway to the dynamic world of business, offering a solid foundation for those aspiring to innovate and excel in management.</p>
        </div>
      </div>

      <!-- Syllabus -->
      <div class="course_accordion-item">
        <div class="course_accordion-header">
          <h3>Syllabus</h3>
          <svg
            class="course_accordion-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M6 9l6 6 6-6" />
          </svg>
        </div>
        <div class="course_accordion-content">
          <p>Detailed curriculum covering various topics...</p>
        </div>
      </div>

      <!-- Faculty -->
      <!--<div class="course_accordion-item">-->
      <!--  <div class="course_accordion-header">-->
      <!--    <h3>Faculty</h3>-->
      <!--    <svg-->
      <!--      class="course_accordion-icon"-->
      <!--      viewBox="0 0 24 24"-->
      <!--      fill="none"-->
      <!--      stroke="currentColor"-->
      <!--      stroke-width="2"-->
      <!--    >-->
      <!--      <path d="M6 9l6 6 6-6" />-->
      <!--    </svg>-->
      <!--  </div>-->
      <!--  <div class="course_accordion-content">-->
      <!--    <p>Our experienced faculty members...</p>-->
      <!--  </div>-->
      <!--</div>-->

      <!-- Student Testimonial -->
      <div class="course_accordion-item">
        <div class="course_accordion-header">
          <h3>Student Testimonial</h3>
          <svg
            class="course_accordion-icon"
            viewBox="0 0 24 24"
            fill="none"
            stroke="currentColor"
            stroke-width="2"
          >
            <path d="M6 9l6 6 6-6" />
          </svg>
        </div>
        <div class="course_accordion-content">
          <p>Hear from our successful alumni...</p>
        </div>
      </div>
    </div>
  </div>
  

        <?php $this->load->view('home/inner/components/footer.php'); ?>




    <script src="<?= base_url('public/home/')?>assets/js/jquery-3.4.0.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/popper.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/jquery.easing.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/bootstrap.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/aos.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/owl.carousel.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/swiper.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/jquery.fancybox.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/jquery.waypoints.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/jquery.counterup.min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/jquery.matchHeight-min.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/bootnavbar.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/main.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/jquery.magnific-popup.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/jquery.barfiller.js"></script>
    <script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>

    <script>
    $('.our_videos').owlCarousel({
        autoplay: true,
        navText: ['<i class="fas fa-angle-left"></i>', '<i class="fas fa-angle-right"></i>'],
        autoplayTimeout: 5000,
        autoplayHoverPause: true,
        loop: true,
        margin: 50,
        responsiveClass: true,
        nav: true,
        loop: true,
        stagePadding: 0,
        responsive: {
            0: {
                items: 1
            },
            568: {
                items: 2
            },
            600: {
                items: 3
            },
            1000: {
                items: 2
            }
        }
    })
    $(document).ready(function() {
        $('.popup-youtube').magnificPopup({
            disableOn: 320,
            type: 'iframe',
            mainClass: 'mfp-fade',
            removalDelay: 160,
            preloader: false,
            fixedContentPos: true
        });
    });
    $('.item_video').magnificPopup({
        delegate: 'a',
    });


    $(function() {
        $('[data-bs-toggle="tooltip"]').tooltip({
            trigger: 'manual'
        }).tooltip('show');
    });

    // $( window ).scroll(function() {
    // if($( window ).scrollTop() > 10){  // scroll down abit and get the action
    $(".progress-bar").each(function() {
        each_bar_width = $(this).attr('aria-valuenow');
        $(this).width(each_bar_width + '%');
    });

    //  }
    // });

    $(document).ready(function() {
        $('#demo-bar').barfiller({
            barColor: '#2E5C5C'
        });
        $('#demo-bar2').barfiller({
            barColor: '#800000'
        });
        $('#demo-bar3').barfiller({
            barColor: '#800080'
        });
        $('#demo-bar4').barfiller({
            barColor: '#400080'
        });
        $('#demo-bar5').barfiller({
            barColor: '#004040'
        });
    });
    
    // <!--contact bar-->
    
    // const contactBar = document.getElementById('contactBar');

    // window.addEventListener('scroll', () => {
    //   if (window.scrollY > 10) {
    //     contactBar.classList.add('contact-barhidden');
    //   } else {
    //     contactBar.classList.remove('contact-barhidden');
    //   }
    // });
    
    // <!--contact bar ends-->
    
    // Course accordion
          document
        .querySelectorAll(".course_accordion-header")
        .forEach((header) => {
          header.addEventListener("click", () => {
            const item = header.parentElement;
            item.classList.toggle("collapsed");
          });
        });
        
    // Course accordion ends
            // <!--Navbar starts-->
    // Toggle mobile menu
      const mobileMenuButton = document.querySelector(".mobile-menu-button");
      const mobileMenu = document.querySelector(".mobile-menu");

      mobileMenuButton.addEventListener("click", () => {
        mobileMenu.classList.toggle("active");
        const icon = mobileMenuButton.querySelector("svg");

        if (mobileMenu.classList.contains("active")) {
          icon.innerHTML = '<path d="M18 6L6 18M6 6l12 12"/>';
        } else {
          icon.innerHTML = '<path d="M3 12h18M3 6h18M3 18h18"/>';
        }
      });

      // Toggle mobile dropdowns
      document
        .querySelectorAll(".mobile-nav-item .nav-button")
        .forEach((button) => {
          button.addEventListener("click", () => {
            const dropdown = button.nextElementSibling;
            const chevron = button.querySelector(".chevron");

            dropdown.classList.toggle("active");
            chevron.classList.toggle("rotate");
          });
        });
    // <!--Nabar ends-->
    
    
    </script>
</body>

</html>