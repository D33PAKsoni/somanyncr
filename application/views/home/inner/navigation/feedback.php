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

        <style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f9fafb;
            color: #111827;
            line-height: 1.5;
        }

        /* Container styles */
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 4rem 1rem;
        }

        /* Header styles */
        .feedbackheader {
            text-align: center;
            margin-bottom: 4rem;
        }

        .feedbackheader h1 {
            font-size: 2.5rem;
            font-weight: 700;
            color: #111827;
            margin-bottom: 1rem;
        }

        .feedbackheader p {
            font-size: 1.25rem;
            color: #4b5563;
        }

        /* Grid layout */
        .testimonials-grid {
            display: grid;
            grid-template-columns: repeat(1, 1fr);
            gap: 2rem;
        }

        @media (min-width: 768px) {
            .testimonials-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (min-width: 1024px) {
            .testimonials-grid {
                grid-template-columns: repeat(3, 1fr);
            }
        }

        /* Testimonial card styles */
        .testimonial-card {
            background-color: white;
            border-radius: 0.5rem;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease-in-out;
        }

        .testimonial-card:hover {
            transform: scale(1.03);
        }

        .testimonial-content {
            font-style: italic;
            color: #4b5563;
            margin-bottom: 1.5rem;
        }

        /* Client info styles */
        .client-info {
            display: flex;
            align-items: center;
        }

        .client-image {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            margin-right: 1rem;
        }

        .client-details {
            flex-grow: 1;
        }

        .client-name {
            font-weight: 600;
            color: #111827;
        }

        .client-position {
            font-size: 0.875rem;
            color: #6b7280;
        }
    </style>
    <!--<link rel="canonical" href="https://admission.somanyitmncr.com/">-->
</head>

<body>
    <?php $this->load->view('home/inner/components/header.php'); ?>

  <div class="new_container">
        <div class="feebackheader">
            <h1>What Our Students Say</h1>
            <p>Real feedback from our valued alumini</p>
        </div>

        <div class="testimonials-grid">
            <div class="testimonial-card">
                <div class="testimonial-content">
                    "Between a City and highway. Very convenient to reach. One of the famous institute in the area. No idea about education quality. But has a large number of students and programs offered."                </div>
                <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">Manoj Kumar</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-content">
                 "Very good experience from here. Every thing is good teachers, classroom, canteen, playground, hostel.etc"
                </div>
                <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">Rahul Kumar</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-content">
                "I Deepika Rao was a student of your esteemed institution from IT stream. Here I want to share some of my thoughts about your college. It was a great journey to be a part of your esteemed institution as it's the best college of this region with well qualified faculty and amazing infra."
                </div>
                <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">DEEPIKA</div>
                    </div>
                </div>
            </div>            
             <div class="testimonial-card">
                <div class="testimonial-content">
                "Sitm group of institution is a place from where a person passed out with a stock of knowledge. a student passed out from this college can face the outside world easily."                </div>
                <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">Ankur Kumar</div>
                    </div>
                </div>
            </div>
            <div class="testimonial-card">
                <div class="testimonial-content">
                "The college is good.It has good infrastructure having well equipped labs.The teachers are cooperative and they have good knowledge.The college environment is good as well as safe.The campus is well maintained."                </div>
                <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">Pooja Sharma</div>
                    </div>
                </div>
            </div>           
             <div class="testimonial-card">
                <div class="testimonial-content">
                "One of the best college in Rewari. The faculty is really good as they are always available to solve any doubts.I can assure you that taking admission in this college is worth but the thing matters is the hard work which can take you furthure ahead in your life. Placement is also good in this college."                <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">Deepak Singh</div>
                    </div>
                </div>
            </div></div>
            <div class="testimonial-card">
                <div class="testimonial-content">
                "The college is good. It has good infrastructure and advanced lab facilities .Teachers are very friendly. They provide good knowledge. It is a well secured place, especially for girls."                <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">Jitesh Kumar</div>
                    </div>
                </div>
            </div>      </div>     
             <div class="testimonial-card">
                <div class="testimonial-content">
                "A really good college. It has a good infrastructure,great faculty members. Teachers are way more cooperative and friendly. Good facilities and education is being provided to the students. All over a great college to be a part of."                

           <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">Pankaj Raja</div>
                    </div>
                </div>
            </div></div>
            <div class="testimonial-card">
                <div class="testimonial-content">
                "This college has one of the best environment. The faculty is really outstanding and understanding. It has a brilliant campus providing high quality education."                </div>
                <div class="client-info">
                    <div class="client-details">
                        <div class="client-name">Arun Kumar</div>
                    </div>
                </div>
            </div>              
            <!--<div class="testimonial-card">-->
            <!--    <div class="testimonial-content">-->
            <!--        "SITM College was a very positive educational experience for me. The faculty really cares about their students and were always more than willing to help in any way they could. Besides the great educational experience, I also enjoyed the athletic and social aspect of this college. There were plenty of ways to get involved, such as collegian sports and other activities, volunteer opportunities. The college has a decent library as well with good atmosphere. I loved my time at SITM"-->
            <!--    </div>-->
            <!--    <div class="client-info">-->
            <!--        <div class="client-details">-->
            <!--            <div class="client-name">Atul Arora</div>-->
            <!--        </div>-->
            <!--    </div>-->
            <!--</div>-->
        
        </div>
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