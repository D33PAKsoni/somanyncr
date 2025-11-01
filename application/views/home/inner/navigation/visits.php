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
      /* Core Styles */
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
      }

      :root {
        --primary: #810000;
        --secondary: #fecd55;
        --dark: #222;
        --light: #f8f8f8;
        --white: #fff;
      }
      
      .contact-item a{
          text-decoration:none;
          color:white;
      }



      .industry-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 20px;
      }

      /* Navigation */
      /* Navigation styles - updated for div instead of nav */
      .industry-navigation {
        background-color: #962727;
        border-bottom: 3px solid var(--secondary);
        position: sticky;
        top: 0;
        z-index: 1;
      }

      .industry-navigation ul {
        display: flex;
        justify-content: center;
        list-style: none;
      }

      .industry-navigation ul li {
        padding: 15px;
      }

      .industry-navigation ul li a {
        color: var(--white);
        text-decoration: none;
        font-weight: 500;
        padding: 5px 10px;
        border-radius: 4px;
        transition: all 0.3s ease;
      }

      .industry-navigation ul li a:hover {
        background-color: var(--secondary);
        color: var(--primary);
      }

      /* Main Sections */
      section {
        padding: 20px 0;
        animation: fadeIn 1s ease-out;
      }

      section h2 {
        color: var(--primary);
        font-size: 2.2rem;
        margin-bottom: 30px;
        text-align: center;
        position: relative;
      }

      section h2::after {
        content: "";
        position: absolute;
        bottom: -10px;
        left: 50%;
        transform: translateX(-50%);
        width: 100px;
        height: 3px;
        background-color: var(--secondary);
      }

      .industry-intro-text {
        max-width: 800px;
        margin: 0 auto 40px;
        text-align: center;
        font-size: 1.1rem;
        line-height: 1.8;
      }

      /* Visitors Section */
      .visitors-section {
        background-color: rgba(254, 205, 85, 0.1);
      }

      .visitors-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: space-between;
        gap: 30px;
        margin-top: 40px;
      }

      .visitors-column {
        flex: 1;
        min-width: 300px;
      }

      .visitors-column h3 {
        color: var(--primary);
        font-size: 1.5rem;
        margin-bottom: 20px;
        text-align: center;
      }

      .visitor-card {
        background-color: var(--white);
        border-radius: 10px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        padding: 15px 25px;
        margin-bottom: 15px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        animation: fadeInUp 0.5s ease-out;
        animation-fill-mode: both;
      }

      .visitor-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
      }

      .visitor-name {
        font-weight: bold;
        color: var(--primary);
      }

      .visitor-position {
        color: var(--dark);
        font-size: 0.95rem;
      }

      /* Stats Counter */
      .industry-stats-container {
        display: flex;
        flex-wrap: wrap;
        justify-content: center;
        gap: 30px;
        margin: 50px 0;
      }

      .industry-stat-item {
        background-color: var(--primary);
        color: var(--white);
        padding: 30px;
        border-radius: 10px;
        text-align: center;
        min-width: 200px;
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        animation: fadeIn 1s ease-out;
      }

      .industry-stat-number {
        font-size: 3rem;
        font-weight: bold;
        margin-bottom: 10px;
        color: var(--secondary);
      }

      .industry-stat-label {
        font-size: 1.1rem;
      }


      /* Animations */
      @keyframes fadeIn {
        from {
          opacity: 0;
        }
        to {
          opacity: 1;
        }
      }

      @keyframes fadeInUp {
        from {
          opacity: 0;
          transform: translateY(20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      @keyframes fadeInDown {
        from {
          opacity: 0;
          transform: translateY(-20px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }

      /* Animation delays for staggered effect */
      .visitor-card:nth-child(2) {
        animation-delay: 0.1s;
      }
      .visitor-card:nth-child(3) {
        animation-delay: 0.2s;
      }
      .visitor-card:nth-child(4) {
        animation-delay: 0.3s;
      }
      .visitor-card:nth-child(5) {
        animation-delay: 0.4s;
      }
      .visitor-card:nth-child(6) {
        animation-delay: 0.5s;
      }

      /* Responsive Styles */
      @media (max-width: 768px) {
        .header-content h1 {
          font-size: 2.2rem;
        }

        .industry-navigation ul {
          flex-direction: column;
          align-items: center;
        }

        .visitors-container {
          flex-direction: column;
        }

        .stats-container {
          flex-direction: column;
          align-items: center;
        }

        .stat-item {
          width: 100%;
          max-width: 300px;
        }
      }
    </style>
        <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
</head>

<body>
    <?php $this->load->view('home/inner/components/header1.php'); ?>
    
    <div>
  
    <div class="industry-navigation">
      <ul>
        <li><a href="#industry-overview">Overview</a></li>
        <li><a href="#industry-academic">Academic Visitors</a></li>
        <li><a href="#industry-industry">Industry Visitors</a></li>
      </ul>
    </div>

    <section id="industry-overview">
      <div class="industry-container">
        <h2>Industrial Visits Overview</h2>
        <p class="industry-intro-text">
          SITM emphasizes the importance of industry-academia
          collaboration. Our institute regularly hosts distinguished
          professionals from both academic institutions and industries to
          provide students with diverse perspectives and real-world insights.
        </p>

        <div class="industry-stats-container">
          <div class="industry-stat-item">
            <div class="industry-stat-number" id="industry-academic-count">18+</div>
            <div class="industry-stat-label">Academic Visitors</div>
          </div>
          <div class="industry-stat-item">
            <div class="industry-stat-number" id="industry-industry-count">19+</div>
            <div class="industry-stat-label">Industry Professionals</div>
          </div>
          <div class="industry-stat-item">
            <div class="industry-stat-number" id="industry-departments-count">5+</div>
            <div class="industry-stat-label">Academic Departments</div>
          </div>
        </div>
      </div>
    </section>

    <section id="industry-academic" class="visitors-section">
      <div class="industry-container">
        <h2>Persons from Academic Institutions</h2>
        <div class="visitors-container">
          <div class="visitors-column">
            <div class="visitor-card">
              <div class="visitor-name">Dr. Ranjeet Singh</div>
              <div class="visitor-position">Professor (Mechanical Dept)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. H.L. Verma</div>
              <div class="visitor-position">Professor GJU Hissar</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. Mukesh Dhuuna</div>
              <div class="visitor-position">Professor IMSAR, MDU Rohtak</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. Dalip Singh</div>
              <div class="visitor-position">Professor IMSAR, MDU Rohtak</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. S.K. Sharma</div>
              <div class="visitor-position">Director PGRC Rewari</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Bhupender</div>
              <div class="visitor-position">Sr. Lecturer (Mechanical Dept)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. Harbhajan Bansal</div>
              <div class="visitor-position">Professor GJU Hissar</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. M.K. Agarwal</div>
              <div class="visitor-position">Professor (Mechanical Dept)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. K.S. Kasana</div>
              <div class="visitor-position">Professor (Mechanical Dept)</div>
            </div>
          </div>
          <div class="visitors-column">
            <div class="visitor-card">
              <div class="visitor-name">Dr. D.P. Kothari</div>
              <div class="visitor-position">Professor (Mechanical Dept)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. Dharamender</div>
              <div class="visitor-position">Professor (Computer Science)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. Vikas Agarwal</div>
              <div class="visitor-position">
                Astt. Professor (Computer Science)
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. Baij Nath</div>
              <div class="visitor-position">Professor (Computer Science)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Amit Goyal</div>
              <div class="visitor-position">
                Sr. Lecturer (Computer Science)
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Ashok Yadav</div>
              <div class="visitor-position">
                Sr. Lecturer (Computer Science)
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Ajay Loura</div>
              <div class="visitor-position">
                Sr. Lecturer (Computer Science)
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. Naveen Rajpal</div>
              <div class="visitor-position">Professor (Computer Science)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. C.L. Mittal</div>
              <div class="visitor-position">Professor (ECE Dept)</div>
            </div>
          </div>
          <div class="visitors-column">
            <div class="visitor-card">
              <div class="visitor-name">Dr. C.R. Singla</div>
              <div class="visitor-position">Professor (ECE Dept)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. B.R. Gupta</div>
              <div class="visitor-position">Professor (ECE Dept)</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. M.K. Kaushik</div>
              <div class="visitor-position">Lecturer (ECE) IIT Dept</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. S.S. Chahal</div>
              <div class="visitor-position">Prof. Dept. of Commerce Rohtak</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Dr. S.D. Vashishtha</div>
              <div class="visitor-position">Prof. Dept. of Commerce Rohtak</div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="industry-industry">
      <div class="industry-container">
        <h2>Persons from Industry</h2>
        <div class="visitors-container">
          <div class="visitors-column">
            <div class="visitor-card">
              <div class="visitor-name">Mr. L.R. Pruthi</div>
              <div class="visitor-position">Sr. Executive Hero Honda</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Mr. Pranav Bhatnagar</div>
              <div class="visitor-position">
                G.M. M/S Hitachi MetGlass India Ltd. Gurgaon
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Mr. Sharad Mishra</div>
              <div class="visitor-position">
                G.M. Continetal Engines Pvt. Ltd. Bhiwadi
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Mr. Lalit Lohani</div>
              <div class="visitor-position">Head Gemco Controls Pvt. Ltd.</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Mr. S.C. Arya</div>
              <div class="visitor-position">
                G.M.Works, Paras Fab International, Raajsthan
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Naveen Kakkar</div>
              <div class="visitor-position">
                Head Marketing HCL Infosystems Ltd. Noida
              </div>
            </div>
          </div>
          <div class="visitors-column">
            <div class="visitor-card">
              <div class="visitor-name">Sh. P.P. Gulati</div>
              <div class="visitor-position">
                Head (HR) Elymer International Pvt. Ltd. Faridabad
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. P.K. Gidara</div>
              <div class="visitor-position">Legal Officer, Hero Honda</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. R.S. Malik</div>
              <div class="visitor-position">Head Gemco Controls Pvt. Ltd.</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Avinash Gupta</div>
              <div class="visitor-position">
                Jindal Stainless Steel Structures, Delhi
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Vinay Maheshwari</div>
              <div class="visitor-position">
                Neel Metal Products Ltd. Gurgaon
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Captain J.C. Nangia</div>
              <div class="visitor-position">
                DGM Aryan Clean Coal Technologies Ltd. Rewari
              </div>
            </div>
          </div>
          <div class="visitors-column">
            <div class="visitor-card">
              <div class="visitor-name">Sh. AVV Rao</div>
              <div class="visitor-position">
                GM, TQM & HR Continental Engines Ltd Bhiwadi
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Shibaji Basu</div>
              <div class="visitor-position">
                DGM Exide Industries Ltd. Bawal
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. P.S. Shrinivasn</div>
              <div class="visitor-position">
                Vice President Lucas TVS Ltd. Rewari
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. K.C. Chawla</div>
              <div class="visitor-position">
                Director, Omax Autos Ltd. Dharuhera
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. A.K. Rao</div>
              <div class="visitor-position">
                President (Work), Techpro, System Ltd. Bawal
              </div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. C.B. Chattopadhyay</div>
              <div class="visitor-position">GM, Techpro Systems Ltd Bawal</div>
            </div>
            <div class="visitor-card">
              <div class="visitor-name">Sh. Dinesh Mallick</div>
              <div class="visitor-position">DGM, Amtek, Dharuhera</div>
            </div>
          </div>
        </div>
      </div>
    </section>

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
      // Animation for counter stats
      document.addEventListener("DOMContentLoaded", function () {
        // Animate elements on scroll
        const animatedElements = document.querySelectorAll(".visitor-card");

        const observer = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                entry.target.style.opacity = "1";
                entry.target.style.transform = "translateY(0)";
              }
            });
          },
          {
            threshold: 0.1,
          }
        );

        animatedElements.forEach((element) => {
          element.style.opacity = "0";
          element.style.transform = "translateY(20px)";
          element.style.transition = "opacity 0.5s ease, transform 0.5s ease";
          observer.observe(element);
        });

        // Smooth scrolling for navigation
        // Smooth scrolling for navigation - Updated selector
        document
          .querySelectorAll(".industry-navigation a, .back-to-top")
          .forEach((anchor) => {
            anchor.addEventListener("click", function (e) {
              e.preventDefault();

              const targetId = this.getAttribute("href");
              if (targetId === "#") {
                window.scrollTo({
                  top: 0,
                  behavior: "smooth",
                });
              } else {
                document.querySelector(targetId).scrollIntoView({
                  behavior: "smooth",
                });
              }
            });
          });

        // Simple animation for the stats numbers
        const statsObserver = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              if (entry.isIntersecting) {
                const statElements = document.querySelectorAll(".industry-stat-number");
                statElements.forEach((stat) => {
                  const finalValue =
                    stat.id === "industry-academic-count"
                      ? "18+"
                      : stat.id === "industry-industry-count"
                      ? "19+"
                      : stat.id === "industry-departments-count"
                      ? "5+"
                      : "0";
                  stat.innerHTML = finalValue;
                  stat.style.opacity = 1;
                });
                statsObserver.unobserve(entry.target);
              }
            });
          },
          { threshold: 0.5 }
        );

        const statsContainer = document.querySelector(".industry-stats-container");
        if (statsContainer) {
          statsObserver.observe(statsContainer);
        }
      });
    </script>
</body>

</html>