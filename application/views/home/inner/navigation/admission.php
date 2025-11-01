<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Somany Institute Of Technology And Management</title>
    <link rel="icon" type="image/png" href="<?= base_url('public/home/')?>assets/images/landings/fav.png">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/bootstrap.min.css">
    <!--<link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/owl.carousel.min.css">-->
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/font-awesome.min.css">
    <!--<link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/aos.css">-->
    <!--<link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/swiper.min.css">-->
    <!--<link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/jquery.fancybox.min.css">-->
    <link rel="stylesheet" href="<?= base_url('public/home/')?>style.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/landings.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/header.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
    <!--<link rel="canonical" href="https://admission.somanyitmncr.com/">-->
</head>

<body>
    <?php $this->load->view('home/inner/components/header.php'); ?>

  <div class="new_container">
      <h2>Admission Form</h2>
      <p>Admission form applicants to SITM come from varied walks of life, and represent many states of India. Continually growing in stature and winning accolades every year. Admission to SITM is carried out as per the norms rules and regulations prescribed by All India Council for Technical Education and Maharishi Dayanand University of Rohtak are applicable.</p>
      <h5>Document Requirements</h5>

          <p>10th, 12th Mark sheet,</p>
          <p>AIEEE Result,</p>
          <p>Photographs,</p>
          <p>Character Certificate etc.</p>
     <br>
      <h5>Registration</h5>
      <p>For Registration through management seat student should visit the campus or send their details at somanyitmncr@gmail.com along with a bank deposit receipt or DD/draft/Chq (in favor of "Somany Institute of Technology & Management, Rewari") as Registration Fees. (Registration Fee = Rs. 10,000/- only.)</p>
        <h5>SITM Bank Details</h5>
        <p><strong>Bank Name:</strong> Axis Bank</p>
        <p><strong>Account Name:</strong> Somany Institute of Technology & Management, Rewari</p>
        <p><strong>Account number:</strong> 226010200000541</p>
        <p><strong>Branch Name:</strong> Rewari</p>
        <p><strong>IFSC Code :</strong> UTIB0000226</p>
</div>
    <?php $this->load->view('home/inner/components/footer.php'); ?>

    <!-- End Footer -->


    <div class="scroll-top option-2">
        <div class="scroll-icon">
            <i class="fa fa-angle-up"></i>
        </div>
    </div>




    <!--<script src="<?= base_url('public/home/')?>assets/js/jquery-3.4.0.min.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/popper.min.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/jquery.easing.min.js"></script>-->
    <script src="<?= base_url('public/home/')?>assets/js/bootstrap.min.js"></script>
    <!--<script src="<?= base_url('public/home/')?>assets/js/aos.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/owl.carousel.min.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/swiper.min.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/jquery.fancybox.min.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/jquery.waypoints.min.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/jquery.counterup.min.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/jquery.matchHeight-min.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/bootnavbar.js"></script>-->
    <script src="<?= base_url('public/home/')?>assets/js/main.js"></script>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
    <!--<script src="<?= base_url('public/home/')?>assets/js/jquery.magnific-popup.js"></script>-->
    <!--<script src="<?= base_url('public/home/')?>assets/js/jquery.barfiller.js"></script>-->
    <!--<script type="text/javascript" src="https://www.gstatic.com/charts/loader.js"></script>-->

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
    
    <!--contact bar-->
    
    const contactBar = document.getElementById('contactBar');

    window.addEventListener('scroll', () => {
      if (window.scrollY > 10) {
        contactBar.classList.add('contact-barhidden');
      } else {
        contactBar.classList.remove('contact-barhidden');
      }
    });
    
    <!--contact bar ends-->
    
    
    // notif starts
            const notifications = [
            { 
                id: 1, 
                title: "2nd Year Classes Started for Session 2025", 
                dueDate: new Date() 
            },
            { 
                id: 2, 
                title: "Notice for student ID card issued", 
                dueDate: new Date() 
            }
        ];

        // Hand pointing SVG
        const handIcon = `ðŸ‘‰`;

        function createAccordion() {
            const accordion = document.getElementById('notificationAccordion');
            const currentDate = new Date();

            // Separate notifications by due date
            const newNotifications = notifications.filter(note => 
                note.dueDate >= currentDate.setHours(0,0,0,0)
            );
            const archivedNotifications = notifications.filter(note => 
                note.dueDate < currentDate.setHours(0,0,0,0)
            );

            // Create accordion sections
            const sections = [
                { 
                    title: 'New', 
                    notifications: newNotifications, 
                    active: true 
                },
                { 
                    title: 'Archived', 
                    notifications: archivedNotifications, 
                    active: false 
                }
            ];

            sections.forEach(section => {
                // Create accordion header
                const header = document.createElement('div');
                header.className = 'accordion-header';
                header.innerHTML = `
                    <h3>${section.title} (${section.notifications.length})</h3>
                    <span>â–¼</span>
                `;

                // Create accordion content
                const content = document.createElement('div');
                content.className = `accordion-content ${section.active ? 'active' : ''}`;

                // Populate notifications
                if (section.notifications.length > 0) {
                    section.notifications.forEach(note => {
                        const noteItem = document.createElement('div');
                        noteItem.className = 'notif-item';
                        noteItem.innerHTML = `
                            ${handIcon}
                            <span>${note.title}</span>
                        `;
                        content.appendChild(noteItem);
                    });
                } else {
                    content.innerHTML = '<p>No notifications</p>';
                }

                // Toggle functionality
                header.addEventListener('click', () => {
                    content.classList.toggle('active');
                    header.querySelector('span').textContent = 
                        content.classList.contains('active') ? 'â–²' : 'â–¼';
                });

                // Append to accordion
                accordion.appendChild(header);
                accordion.appendChild(content);
            });
        }

        // Initialize on load
        document.addEventListener('DOMContentLoaded', createAccordion);
    
    // notif ends
    
    
    </script>
</body>

</html>