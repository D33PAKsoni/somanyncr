<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>B Tech CSE | Somany Institute of Technology and Management</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"
    />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"
      rel="stylesheet"
    />
    <link rel="icon" type="image/png" href="<?= base_url('public/home/')?>assets/images/landings/fav.png">

    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/header1.css">
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/courses.css">
        <style>
        .hero {
        background-image: url("<?= base_url('public/home/')?>assets/images/courses/ece.webp");
      }
    </style>
    <link rel="stylesheet" href="<?= base_url('public/home/')?>assets/css/componentscss/footer.css">
</head>

<body>

        <?php $this->load->view('home/inner/components/header1.php'); ?>
        
        
<section class="hero">
  <div class="container">
    <div class="hero-content-wrapper">
      <div class="course-info animate-on-scroll fade-in" data-delay="0.2">
        <h1>B.Tech Electronics and Communication Engineering</h1>
        <p class="subtitle">
          Shaping the future of electronics and communication at SITM
        </p>
        <div class="course-details">
          <div class="detail animate-on-scroll fade-in" data-delay="0.8">
            <strong><i class="fas fa-check-circle"></i></strong
            ><strong>Eligibility:</strong> 10+2 with Physics and Mathematics as compulsory subjects with minimum 45-50% marks from a recognized board.
          </div>
          <div class="detail animate-on-scroll fade-in" data-delay="0.9">
            <strong><i class="fas fa-clock"></i></strong
            ><strong>Duration:</strong> 4 Years (8 Semesters)
          </div>
          <div class="detail animate-on-scroll fade-in" data-delay="1.1">
            <strong><i class="fas fa-book"></i></strong
            ><strong>Curriculum:</strong> Industry-aligned syllabus covering core electronics, communication, and emerging technologies
          </div>
        </div>
        <div class="cta-buttons animate-on-scroll fade-in" data-delay="1.4">
          <a href="#" class="btn btn-primary">Apply Now</a>
          <button id="syllabusBtn" class="btn btn-secondary">
            Curriculum Overview
          </button>
        </div>
      </div>
    </div>
  </div>
</section>

<section
  class="program-details section-padding bg-white animate-on-scroll fade-in-up"
>
  <div class="container">
    <h2 class="section-title animate-on-scroll">Program Details</h2>
    <div class="details-container">
      <div class="details-content">
        <ul
          class="animate-on-scroll animate-on-scroll-children"
          data-delay="0.2"
        >
          <li>
            Comprehensive curriculum as per MDU standards with a focus on Electronics and Communication Engineering.
          </li>
          <li>Experienced faculty with expertise in diverse ECE domains at SITM.</li>
          <li>Well-equipped laboratories including Analog Electronics, Digital Electronics, Communication Systems, Microprocessor, and VLSI labs.</li>
          <li>Opportunities for industry training and real-time projects.</li>
          <li>
            Strong theoretical foundation coupled with practical application in areas like signal processing, VLSI design, and communication systems.
          </li>
          <li>Regular interaction with industry experts through guest lectures and workshops.</li>
          <li>
            Focus on developing problem-solving and technical skills essential for the ECE industry.
          </li>
          <li>Placement support through SITM's dedicated Training and Placement Cell.</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section
  class="key-highlights section-padding bg-gray-100 animate-on-scroll fade-in-up"
>
  <div class="container">
    <h2 class="section-title animate-on-scroll">Key Highlights</h2>
    <ul
      class="animate-on-scroll animate-on-scroll-children"
      data-delay="0.2"
    >
      <li>
        <i class="fas fa-check-circle"></i> MDU affiliated curriculum for B.Tech ECE
      </li>
      <li><i class="fas fa-check-circle"></i> Advanced Electronics and Communication Labs at SITM</li>
      <li>
        <i class="fas fa-check-circle"></i> Practical exposure and industrial training
      </li>
      <li>
        <i class="fas fa-check-circle"></i> Strong emphasis on core ECE concepts
      </li>
      <li>
        <i class="fas fa-check-circle"></i> Skill development for the fast-evolving tech industry
      </li>
      <li>
        <i class="fas fa-check-circle"></i> Dedicated placement assistance
      </li>
    </ul>
  </div>
</section>

<section
  class="career-opportunities section-padding bg-white animate-on-scroll fade-in-up"
>
  <div class="container">
    <h2 class="section-title animate-on-scroll">
      B.Tech Electronics and Communication Engineering Career Opportunities
    </h2>
    <ul
      class="career-list animate-on-scroll animate-on-scroll-children"
      data-delay="0.2"
    >
      <li><span class="emoji">📡</span> Communication Engineer</li>
      <li><span class="emoji">💡</span> Electronics Engineer</li>
      <li><span class="emoji">🖥️</span> Hardware Design Engineer</li>
      <li><span class="emoji">📱</span> Telecom Engineer</li>
      <li><span class="emoji">🔌</span> Network Engineer</li>
      <li><span class="emoji"></span> Embedded Systems Engineer</li>
      <li><span class="emoji"></span> VLSI Design Engineer</li>
      <li><span class="emoji">📶</span> RF Engineer</li>
      <li><span class="emoji">📊</span> Signal Processing Engineer</li>
      <li><span class="emoji">☁️</span> Cloud Computing (relevant roles)</li>
       <li><span class="emoji">🤖</span> Robotics Engineer</li>
    </ul>
  </div>
</section>

<section
  class="student-voices section-padding bg-gray-100 animate-on-scroll fade-in-up"
>
  <div class="container">
    <h2 class="section-title animate-on-scroll">Student Voices</h2>
    <div
      class="carousel-container animate-on-scroll scale-up"
      data-delay="0.2"
    >
      <div class="carousel-inner">
        <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=R"
            alt="Student Ravi Kumar"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Ravi Kumar</h3>
          <p>
            "The ECE program at SITM provides a strong foundation in core
            concepts and the labs are excellent for practical learning."
          </p>
        </div>
        <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=A"
            alt="Student Aarti Singh"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Aarti Singh</h3>
          <p>
            "The faculty's expertise in communication systems and digital
            electronics made complex topics easy to understand."
          </p>
        </div>
        <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=S"
            alt="Student Sandeep Yadav"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Sandeep Yadav</h3>
          <p>
            "Hands-on experience in the VLSI lab was invaluable and sparked my
            interest in chip design."
          </p>
        </div>
         <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=M"
            alt="Student Meenakshi Gupta"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Meenakshi Gupta</h3>
          <p>
            "The curriculum is well-updated to include emerging areas in
            electronics, preparing us for future industry demands."
          </p>
        </div>
         <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=P"
            alt="Student Pankaj Sharma"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Pankaj Sharma</h3>
          <p>
            "The placement cell actively works to connect us with relevant
            companies in the ECE sector."
          </p>
        </div>
      </div>
      <button
        class="carousel-control carousel-prev"
        aria-label="Previous Testimonial"
      >
        <i class="fas fa-chevron-left"></i>
      </button>
      <button
        class="carousel-control carousel-next"
        aria-label="Next Testimonial"
      >
        <i class="fas fa-chevron-right"></i>
      </button>
    </div>
  </div>
</section>

<section
  class="top-recruiters section-padding bg-white animate-on-scroll fade-in-up"
>
  <div class="container">
    <h2 class="section-title animate-on-scroll">Top Campus Recruiters</h2>
    <p class="text-center text-gray-700 mb-10">
      Some of the major companies from the IT, core electronics, and
      telecommunication sectors that recruit our graduates include:
    </p>
    <div
      class="recruiters-grid animate-on-scroll animate-on-scroll-children"
      data-delay="0.2"
    >
      <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=IT+Company+1"
          alt="IT Company 1"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
      <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Electronics+Firm+1"
          alt="Electronics Firm 1"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
      <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Telecom+Company+1"
          alt="Telecom Company 1"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
       <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=IT+Company+2"
          alt="IT Company 2"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
      <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Electronics+Firm+2"
          alt="Electronics Firm 2"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
      <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Telecom+Company+2"
          alt="Telecom Company 2"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
      </div>
  </div>
</section>

<section
  class="faqs section-padding bg-gray-100 animate-on-scroll fade-in-up"
>
  <div class="container">
    <h2 class="section-title animate-on-scroll">
      Frequently Asked Questions
    </h2>
    <div
      class="faq-container animate-on-scroll animate-on-scroll-children"
      data-delay="0.2"
    >
      <div class="faq">
        <h3>
          Why choose B.Tech Electronics and Communication Engineering at SITM?<i class="fas fa-chevron-down"></i>
        </h3>
        <div class="faq-answer">
          <p>
            Choosing B.Tech ECE at SITM, affiliated to MDU, provides you with
            an MDU-recognized degree coupled with SITM's focus on practical learning,
            well-equipped labs, experienced faculty, and dedicated placement support
            in the field of Electronics and Communication Engineering.
          </p>
        </div>
      </div>
      <div class="faq">
        <h3>
          Tell me about the curriculum for B.Tech Electronics and Communication
          Engineering at SITM?<i
            class="fas fa-chevron-down"
          ></i>
        </h3>
        <div class="faq-answer">
          <p>
            The curriculum follows the MDU scheme and covers foundational engineering
            subjects in the initial semesters, followed by core ECE subjects like
            Analog and Digital Electronics, Communication Systems (Analog and Digital),
            Microprocessors, VLSI Design, Signal Processing, Control Systems, and
            electives in specialized areas. It includes significant laboratory work
            and practical training.
          </p>
        </div>
      </div>
      <div class="faq">
        <h3>
          What are the career opportunities after completing B.Tech Electronics
          and Communication Engineering from SITM?<i
            class="fas fa-chevron-down"
          ></i>
        </h3>
        <div class="faq-answer">
          <p>
            Graduates have diverse career opportunities in sectors like
            telecommunications, electronics manufacturing, IT, software development,
            VLSI design, embedded systems, and more. Roles include Electronics Engineer,
            Communication Engineer, Hardware Engineer, Design Engineer, and System Analyst.
          </p>
        </div>
      </div>
      <div class="faq">
        <h3>
          What are the placement opportunities available for B.Tech Electronics
          and Communication Engineering students at SITM?<i class="fas fa-chevron-down"></i>
        </h3>
        <div class="faq-answer">
          <p>
            SITM has a Training and Placement Cell that assists ECE graduates in
            finding suitable employment opportunities. Recruiters from IT companies,
            electronics firms, and telecommunication sectors participate in campus
            placement activities.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="contact-cta section-padding animate-on-scroll fade-in">
  <div class="container">
    <h2 class="section-title text-white animate-on-scroll">
      Still have Queries? Contact Us
    </h2>
    <p class="animate-on-scroll fade-in" data-delay="0.2">
      Our admission team at SITM is available to help you with any questions you may
      have about the B.Tech Electronics and Communication Engineering program
      or the admission process. Reach out to us today for personalized guidance.
    </p>
    <a href="#" class="btn animate-on-scroll fade-in" data-delay="0.4"
      >Contact Admissions</a
    >
  </div>
</section>

<div id="syllabusOverlay" class="syllabus-overlay">
  <div class="syllabus-overlay-content">
    <span id="closeSyllabusOverlay" class="close-btn">&times;</span>
    <h2>Syllabus Overview - B.Tech ECE (MDU)</h2>
    <p class="intro">
      This is a brief overview of the B.Tech Electronics and Communication Engineering
      syllabus as per MDU standards. The full curriculum is designed to be comprehensive
      and industry-relevant. Specific subjects and their order may vary slightly
      based on the prevailing university scheme.
    </p>
    <h4>Semester 1 & 2: Foundational Courses (Common with other branches)</h4>
    <ul>
      <li>Mathematics I & II</li>
      <li>Physics / Chemistry</li>
      <li>Basic Electrical Engineering / Basic Electronics</li>
      <li>Programming for Problem Solving</li>
      <li>Engineering Graphics & Design</li>
      <li>Workshop Practice</li>
      <li>Environmental Studies</li>
      <li>Communication Skills</li>
    </ul>
    <h4>Semester 3 & 4: Core ECE and Engineering Science Subjects</h4>
    <ul>
      <li>Electronic Devices and Circuits</li>
      <li>Digital Electronics</li>
      <li>Network Theory</li>
      <li>Analog Communication Systems</li>
      <li>Electromagnetic Waves</li>
      <li>Computer Organization & Architecture</li>
      <li>Mathematics III</li>
       <li>Signals and Systems</li>
    </ul>
    <h4>Semester 5 & 6: Advanced Core Subjects and Electives</h4>
    <ul>
      <li>Analog Electronic Circuits</li>
      <li>Digital Communication Systems</li>
      <li>Microprocessors and Interfacing</li>
      <li>Control Systems</li>
      <li>Antenna and Wave Propagation</li>
      <li>Electronic Measurement and Instrumentation</li>
      <li>VLSI Design</li>
      <li>Electives (e.g., Digital Signal Processing, Linear Integrated Circuits, etc.)</li>
    </ul>
    <h4>Semester 7 & 8: Specialization, Project Work & Practical Training</h4>
    <ul>
      <li>Wireless Communication</li>
      <li>Satellite Communication</li>
      <li>Microwave Theory and Techniques</li>
      <li>Optical Communication Systems</li>
      <li>Open and Departmental Electives</li>
      <li>Project Work Phase I & II</li>
      <li>Practical Training / Industrial Training</li>
      <li>Professional Ethics / Industrial Management</li>
    </ul>
  </div>
</div>
        
        
        
        
        
        
        <?php $this->load->view('home/inner/components/footer.php'); ?>
  
      <script>
      document.addEventListener("DOMContentLoaded", function () {
        const faqs = document.querySelectorAll(".faq");
        if (faqs.length > 0) {
          faqs.forEach((faq) => {
            const question = faq.querySelector("h3");
            const icon = question.querySelector("i");
            if (question && icon) {
              question.addEventListener("click", () => {
                faq.classList.toggle("active");
                icon.classList.toggle("fa-chevron-down");
                icon.classList.toggle("fa-chevron-up");
              });
            }
          });
        }

        const syllabusBtn = document.getElementById("syllabusBtn");
        const syllabusOverlay = document.getElementById("syllabusOverlay");
        const closeSyllabusOverlayBtn = document.getElementById(
          "closeSyllabusOverlay"
        );
        if (syllabusBtn && syllabusOverlay && closeSyllabusOverlayBtn) {
          syllabusBtn.addEventListener("click", (event) => {
            event.preventDefault();
            syllabusOverlay.classList.add("visible");
            document.body.style.overflow = "hidden";
          });
          const closeOverlay = () => {
            syllabusOverlay.classList.remove("visible");
            document.body.style.overflow = "";
          };
          closeSyllabusOverlayBtn.addEventListener("click", closeOverlay);
          syllabusOverlay.addEventListener("click", (event) => {
            if (event.target === syllabusOverlay) closeOverlay();
          });
        }

        const observerOptions = {
          root: null,
          rootMargin: "0px",
          threshold: 0.1,
        };
        const observerCallback = (entries, observerInstance) => {
          entries.forEach((entry) => {
            if (entry.isIntersecting) {
              const target = entry.target;
              const parentDelay = parseFloat(target.dataset.delay) || 0;

              if (!target.classList.contains("animate-on-scroll-children")) {
                target.style.transitionDelay = `${parentDelay}s`;
              }
              target.classList.add("is-visible");

              if (target.classList.contains("animate-on-scroll-children")) {
                const children = target.querySelectorAll(":scope > *");
                let staggerItemDelay = 0;
                const baseStaggerIncrement = 0.1;

                children.forEach((child) => {
                  child.style.transition = `opacity 0.5s ease-out ${
                    parentDelay + staggerItemDelay
                  }s, transform 0.5s ease-out ${
                    parentDelay + staggerItemDelay
                  }s`;
                  setTimeout(() => {
                    child.style.opacity = "1";
                    child.style.transform = "translateY(0)";
                  }, 20);
                  staggerItemDelay += baseStaggerIncrement;
                });
              }
              observerInstance.unobserve(target);
            }
          });
        };
        const intersectionObserver = new IntersectionObserver(
          observerCallback,
          observerOptions
        );
        document
          .querySelectorAll(".animate-on-scroll")
          .forEach((el) => intersectionObserver.observe(el));

        const carouselContainer = document.querySelector(".carousel-container");
        if (carouselContainer) {
          const carouselInner =
            carouselContainer.querySelector(".carousel-inner");
          const testimonials = carouselInner
            ? Array.from(carouselInner.querySelectorAll(".testimonial"))
            : [];
          const prevBtn = carouselContainer.querySelector(".carousel-prev");
          const nextBtn = carouselContainer.querySelector(".carousel-next");
          let currentIndex = 0;
          let itemsPerSlide = 1;

          const updateItemsPerSlide = () => {
            if (testimonials.length === 0) return;
            const screenWidth = window.innerWidth;
            if (screenWidth >= 1024) itemsPerSlide = 3;
            else if (screenWidth >= 768) itemsPerSlide = 2;
            else itemsPerSlide = 1;

            testimonials.forEach((testimonial) => {
              let margin = itemsPerSlide > 1 ? "5px" : "0px";
              testimonial.style.flex = `0 0 calc(${100 / itemsPerSlide}% - ${
                itemsPerSlide > 1 ? "10px" : "0px"
              })`;
              testimonial.style.marginLeft = margin;
              testimonial.style.marginRight = margin;
            });

            if (currentIndex > testimonials.length - itemsPerSlide) {
              currentIndex = Math.max(0, testimonials.length - itemsPerSlide);
            }
            updateCarousel();
          };

          const updateCarousel = () => {
            if (!carouselInner || testimonials.length === 0) return;
            const itemWidthPercentageForTransform = 100 / itemsPerSlide;
            const offset = -currentIndex * itemWidthPercentageForTransform;
            carouselInner.style.transform = `translateX(${offset}%)`;

            if (prevBtn) prevBtn.disabled = currentIndex === 0;
            if (nextBtn)
              nextBtn.disabled =
                currentIndex >=
                Math.max(0, testimonials.length - itemsPerSlide);
          };

          const moveCarousel = (direction) => {
            if (testimonials.length === 0) return;
            const newIndex = currentIndex + direction;
            const maxIndex = Math.max(0, testimonials.length - itemsPerSlide);

            if (newIndex >= 0 && newIndex <= maxIndex) {
              currentIndex = newIndex;
            }
            updateCarousel();
          };

          if (prevBtn && nextBtn && carouselInner && testimonials.length > 0) {
            prevBtn.addEventListener("click", () => moveCarousel(-1));
            nextBtn.addEventListener("click", () => moveCarousel(1));
            window.addEventListener("resize", updateItemsPerSlide);
            updateItemsPerSlide();
          }
        }
      });
    </script>
    <script src="<?= base_url('public/home/')?>assets/js/navbar.js"></script>
</body>

</html>