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

    .container {
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 20px;
    }

    /* Navigation */
    .navigation {
      background-color: #962727;
      border-bottom: 3px solid var(--secondary);
      position: sticky;
      top: 0;
      z-index: 1;
    }

    .navigation ul {
      display: flex;
      justify-content: center;
      list-style: none;
    }

    .navigation ul li {
      padding: 15px;
    }

    .navigation ul li a {
      color: var(--white);
      text-decoration: none;
      font-weight: 500;
      padding: 5px 10px;
      border-radius: 4px;
      transition: all 0.3s ease;
    }

    .navigation ul li a:hover {
      background-color: var(--secondary);
      color: var(--primary);
    }

    /* Main Sections */
    section {
      padding: 30px 0;
      /*padding-top: 60px;*/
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

    section h3 {
      color: var(--primary);
      font-size: 1.5rem;
      margin: 15px 0;
    }

    .intro-text {
      max-width: 800px;
      margin: 0 auto 40px;
      text-align: center;
      font-size: 1.1rem;
      line-height: 1.8;
    }

    /* Stats Counter */
    .stats-container {
      display: flex;
      flex-wrap: wrap;
      justify-content: center;
      gap: 30px;
      margin: 50px 0;
    }

    .stat-item {
      background-color: var(--primary);
      color: var(--white);
      padding: 30px;
      border-radius: 10px;
      text-align: center;
      min-width: 200px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      animation: fadeIn 1s ease-out;
    }

    .stat-number {
      font-size: 3rem;
      font-weight: bold;
      margin-bottom: 10px;
      color: var(--secondary);
    }

    .stat-label {
      font-size: 1.1rem;
    }

    /* Event Cards */
    .event-cards {
      display: flex;
      flex-wrap: wrap;
      gap: 20px;
      justify-content: center;
    }

    .event-card {
      background-color: var(--white);
      border-radius: 10px;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      padding: 25px;
      margin-bottom: 20px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
      width: 100%;
      max-width: 560px;
      animation: fadeInUp 0.5s ease-out;
      animation-fill-mode: both;
    }

    .event-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
    }

    .event-card h4 {
      color: var(--primary);
      font-size: 1.3rem;
      margin-bottom: 10px;
    }

    .event-card p {
      margin-bottom: 10px;
    }

    .event-date {
      color: var(--primary);
      font-weight: bold;
    }

    /* Competition Styles */
    .competitions-section {
      background-color: rgba(254, 205, 85, 0.1);
    }

    /* Workshop Table */
    .workshop-table {
      width: 100%;
      border-collapse: collapse;
      margin: 30px 0;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
      background-color: var(--white);
      border-radius: 10px;
      overflow: hidden;
    }

    .workshop-table th {
      background-color: var(--primary);
      color: var(--white);
      padding: 15px;
      text-align: left;
    }

    .workshop-table td {
      padding: 15px;
      border-bottom: 1px solid #ddd;
    }

    .workshop-table tr:last-child td {
      border-bottom: none;
    }

    .workshop-table tr:hover {
      background-color: rgba(254, 205, 85, 0.1);
    }

    /* List Styles */
    .company-list {
      list-style-position: inside;
      margin: 20px 0;
      columns: 2;
      column-gap: 30px;
    }

    .company-list li {
      margin-bottom: 10px;
      padding-left: 15px;
      position: relative;
    }

    .company-list li::before {
      content: "";
      position: absolute;
      left: 0;
      top: 10px;
      width: 6px;
      height: 6px;
      border-radius: 50%;
      background-color: var(--primary);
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

    /* Animation delays for staggered effect */
    .event-card:nth-child(2) {
      animation-delay: 0.1s;
    }
    .event-card:nth-child(3) {
      animation-delay: 0.2s;
    }
    .event-card:nth-child(4) {
      animation-delay: 0.3s;
    }

    /* Responsive Styles */
    @media (max-width: 768px) {
      .navigation ul {
        flex-direction: column;
        align-items: center;
      }
    /*      section {*/
    /*  padding-top: 260px;*/
    /*}*/

      .company-list {
        columns: 1;
      }

      .stats-container {
        flex-direction: column;
        align-items: center;
      }

      .stat-item {
        width: 100%;
        max-width: 300px;
      }
      
      .workshop-table {
        font-size: 0.4rem;
      }
      
      .workshop-table th, 
      .workshop-table td {
        padding: 10px;
      }
    }
  </style>
        <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
</head>

<body>
    <?php $this->load->view('home/inner/components/header1.php'); ?>
    
  <div class="navigation">
    <ul>
      <li><a href="#overview">Overview</a></li>
      <li><a href="#events">Major Events</a></li>
      <li><a href="#seminars">Seminars</a></li>
      <li><a href="#competitions">Competitions</a></li>
      <li><a href="#workshops">Technical Workshops</a></li>
    </ul>
  </div>

  <section id="overview">
    <div class="container">
      <h2>Events and Workshops</h2>
      <p class="intro-text">
        SITM organizes various events, workshops, seminars, and competitions to enhance students' professional development and industry exposure. These activities provide students with opportunities to develop technical skills, soft skills, and industry connections.
      </p>
      <p class="intro-text">
        <strong>Note:</strong> For papers published by faculty, please refer to the R&D section.
      </p>

      <div class="stats-container">
        <div class="stat-item">
          <div class="stat-number" id="companies-count">40+</div>
          <div class="stat-label">Participating Companies</div>
        </div>
        <div class="stat-item">
          <div class="stat-number" id="events-count">15+</div>
          <div class="stat-label">Major Events</div>
        </div>
        <div class="stat-item">
          <div class="stat-number" id="workshops-count">10+</div>
          <div class="stat-label">Technical Workshops</div>
        </div>
      </div>
    </div>
  </section>

  <section id="events">
    <div class="container">
      <h2>Major Events</h2>
      <div class="event-cards">
        <div class="event-card">
          <h4>Mega Job Fair - Rojgar Mela 2014</h4>
          <p>S(PG) ITM organized a mega job fair "Rojgar Mela-2014", where more than 23 companies participated for the placement of 500 students.</p>
          <p class="event-date">February 12, 2014</p>
        </div>
        
        <div class="event-card">
          <h4>Convocation Function</h4>
          <p>A convocation function was organized on campus with Mr. A.K. Raghav (Director AMITY University) as the chief guest of the event.</p>
          <p class="event-date">April 17, 2014</p>
        </div>
        
        <div class="event-card">
          <h4>Scholarship Test in Nangal Chaudhary</h4>
          <p>SITM organized a scholarship test at Modi ji ki Dharamshala. Results were discussed with participants over phone.</p>
          <p class="event-date">March 29, 2014 (10:00 AM to 5:00 PM)</p>
        </div>
        
        <div class="event-card">
          <h4>Indian Army Campus Recruitment</h4>
          <p>Indian Army visited the campus for recruitment. 30 students were selected from the campus.</p>
          <p class="event-date">November 6-7, 2013</p>
        </div>
        
        <div class="event-card">
          <h4>Phoenix Services Pvt. Ltd. Selection</h4>
          <p>Congratulations to all 15 students selected by Phoenix Services Pvt. Ltd. Nagpur from SITM Campus.</p>
        </div>
        
        <div class="event-card">
          <h4>National Conference on Emerging Trends in Computing and Communication</h4>
          <p>Conference focused on innovations in computation and communication technologies.</p>
          <p class="event-date">October 19, 2013</p>
        </div>
        
        <div class="event-card">
          <h4>National Conference on Mechanical Engineering</h4>
          <p>Conference on emerging trends and advances in mechanical engineering and green print pack.</p>
          <p class="event-date">November 30, 2013</p>
        </div>
      </div>
    </div>
  </section>

  <section id="seminars" class="competitions-section">
    <div class="container">
      <h2>Seminars</h2>
      <h3>List of Companies that Conducted Seminars at SITM:</h3>
      <ol class="company-list">
        <li>Prolific PVT. Ltd., Gurgaon</li>
        <li>Redefine Dimensions Consulting Pvt. Ltd., New Delhi</li>
        <li>Aroma Technology, Delhi</li>
        <li>Varun Technology, Gurgaon</li>
        <li>Intec Infonet Pvt. Ltd., New Delhi</li>
        <li>Igniva Eduvent Pvt. Ltd., Gurgaon</li>
        <li>Eduladder Consulting, Faridabad</li>
        <li>Silicon Electronics Pvt. Ltd., New Delhi</li>
        <li>Sofcon India Pvt. Ltd., Gurgaon</li>
        <li>Trident Techlabs Pvt. Ltd., New Delhi</li>
        <li>Robolac Mechatronics Advance Technical Training Institute, Gurgaon</li>
        <li>Divergent Infosoft Technologies Pvt. Ltd., New Delhi</li>
        <li>Armbedded Electronics Pvt. Ltd., Rohtak</li>
        <li>GateForum, Gurgaon</li>
        <li>KIKI Centre For Technology, Gurgaon</li>
        <li>Networkers Guru, Gurgaon</li>
        <li>New Imminent Technology, Gurgaon</li>
      </ol>
    </div>
  </section>

  <section id="competitions">
    <div class="container">
      <h2>Student Competitions</h2>
      <div class="event-cards">
        <div class="event-card">
          <h4>Painting Competition</h4>
          <p><strong>Topics:</strong> Save Girl Child, Technical Pollution</p>
          <p><strong>Participants:</strong> 25 students</p>
          <p><strong>Awards:</strong> First Prize given</p>
          <p class="event-date">April 5, 2012</p>
        </div>
        
        <div class="event-card">
          <h4>Debate Competition</h4>
          <p><strong>Topic:</strong> Reservation of SC/ST Quotas in job</p>
          <p><strong>Participants:</strong> 40 students</p>
          <p><strong>Winner:</strong> Ms. Sukerti, CSE 8th Semester</p>
          <p class="event-date">March 20, 2012</p>
        </div>
        
        <div class="event-card">
          <h4>Essay Competition</h4>
          <p><strong>Topics:</strong></p>
          <ul>
            <li>Corruption</li>
            <li>How science changed our life</li>
            <li>Problem of rising price in India</li>
            <li>Left to education for the left to job</li>
          </ul>
          <p><strong>Participants:</strong> 25 students</p>
          <p class="event-date">March 14, 2012</p>
        </div>
        
        <div class="event-card">
          <h4>Group Discussion</h4>
          <p><strong>Topics:</strong></p>
          <ul>
            <li>Collapse of Kingfisher Airlines</li>
            <li>Should English be the national language of India?</li>
            <li>Does hike in prices affect the people?</li>
          </ul>
          <p><strong>Participants:</strong> 38 students</p>
          <p class="event-date">March 2, 2012</p>
        </div>
        
        <div class="event-card">
          <h4>Quiz Competition</h4>
          <p><strong>Participants:</strong> 45 students</p>
          <p class="event-date">November 17, 2011</p>
        </div>
        
        <div class="event-card">
          <h4>Mehndi Competition</h4>
          <p><strong>Participants:</strong> 32 students</p>
          <p class="event-date">October 14, 2011</p>
        </div>
      </div>
    </div>
  </section>

  <section id="workshops" class="competitions-section">
    <div class="container">
      <h2>Technical Workshops for Students</h2>
      <div class="table-responsive">
        <table class="workshop-table">
          <thead>
            <tr>
              <th>S.No</th>
              <th>Company Name</th>
              <th>Department</th>
              <th>Topic</th>
              <th>Date</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>1</td>
              <td>IGNITE SOLUTIONS PVT. LTD</td>
              <td>ECE</td>
              <td>EMBEDDED SYSTEM DESIGN</td>
              <td>22/01/2012</td>
            </tr>
            <tr>
              <td>2</td>
              <td>REMIEL SOFTTECH SOLUTION PVT LTD.</td>
              <td>CSE/IT</td>
              <td>JAVA</td>
              <td>14/03/2012</td>
            </tr>
            <tr>
              <td>3</td>
              <td>MAX ACADEMY PVT LTD</td>
              <td>MECH.</td>
              <td>AUTOCAD</td>
              <td>16/03/2012</td>
            </tr>
            <tr>
              <td>4</td>
              <td>EXTEND CODE SOFTWARE SYSTEM INDIA</td>
              <td>CSE/IT</td>
              <td>TESTING</td>
              <td>19/03/2012</td>
            </tr>
            <tr>
              <td>5</td>
              <td>TVS MOTORS PVT. LTD</td>
              <td>ALL STREAMS</td>
              <td>REGARDING FUTURE</td>
              <td>25/03/2012</td>
            </tr>
            <tr>
              <td>6</td>
              <td>CMC PVT.LTD</td>
              <td>ECE/CSE/IT</td>
              <td>EMBEDDED SYSTEM DESIGN/JAVA</td>
              <td>28/03/2012</td>
            </tr>
            <tr>
              <td>7</td>
              <td>DUCAT PVT. LTD</td>
              <td>ALL STREAMS</td>
              <td>EMBEDDED SYSTEM DESIGN/JAVA/AUTOCAD</td>
              <td>30/03/2012</td>
            </tr>
            <tr>
              <td>8</td>
              <td>UNICO TRAINERS PVT. LTD</td>
              <td>ALL STREAMS</td>
              <td>PDP</td>
              <td>03/04/2012</td>
            </tr>
            <tr>
              <td>9</td>
              <td>L'AVENIR WEBTECH & KNOWLEDGE PVT.LTD</td>
              <td>CSE/IT</td>
              <td>JAVA/.NET</td>
              <td>04/02/2012</td>
            </tr>
            <tr>
              <td>10</td>
              <td>SAI IDEAL SOFTWARE PVT.LTD</td>
              <td>CSE/IT</td>
              <td>AUTOMATIC TESTING</td>
              <td>26/04/2012</td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>
  </section>  

  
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
      const animatedElements = document.querySelectorAll(".event-card");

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
      document
        .querySelectorAll(".navigation a")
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
              const statElements = document.querySelectorAll(".stat-number");
              statElements.forEach((stat) => {
                const finalValue =
                  stat.id === "companies-count"
                    ? "40+"
                    : stat.id === "events-count"
                    ? "15+"
                    : stat.id === "workshops-count"
                    ? "10+"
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

      const statsContainer = document.querySelector(".stats-container");
      if (statsContainer) {
        statsObserver.observe(statsContainer);
      }
    });
  </script>
</body>

</html>