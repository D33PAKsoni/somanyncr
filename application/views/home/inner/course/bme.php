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
        background-image: url("<?= base_url('public/home/')?>assets/images/courses/gear.webp");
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
        <h1>B.Tech Mechanical Engineering</h1>
        <p class="subtitle">
          Building a strong foundation in Mechanical Engineering principles and applications
        </p>
        <div class="course-details">
          <div class="detail animate-on-scroll fade-in" data-delay="0.8">
            <strong><i class="fas fa-check-circle"></i></strong
            ><strong>Eligibility:</strong> 10+2 with Physics, Chemistry, and Mathematics (PCM) with 50% or
            Plus from a recognized board (45% for reserved categories)
          </div>
          <div class="detail animate-on-scroll fade-in" data-delay="0.9">
            <strong><i class="fas fa-clock"></i></strong
            ><strong>Duration:</strong> 4 Years (8 Semesters)
          </div>
          <div class="detail animate-on-scroll fade-in" data-delay="1.1">
            <strong><i class="fas fa-book"></i></strong
            ><strong>Curriculum:</strong> Comprehensive coverage of core Mechanical Engineering subjects and practical applications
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
            Comprehensive curriculum covering fundamental and advanced Mechanical Engineering subjects.
          </li>
          <li>Experienced Faculty with expertise in various Mechanical Engineering domains.</li>
          <li>Well-equipped Laboratories for hands-on practical learning and experimentation.</li>
          <li>Industry-relevant projects and practical training opportunities.</li>
          <li>
            Focus on core areas like Thermodynamics, Fluid Mechanics, Machine Design, Manufacturing, and Heat Transfer.
          </li>
          <li>Guest lectures and workshops by industry professionals.</li>
          <li>
            Opportunities for involvement in technical projects and competitions.
          </li>
          <li>Placement assistance for career guidance and job opportunities in core and allied industries.</li>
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
        <i class="fas fa-check-circle"></i> Strong foundation in Mechanical Engineering principles
      </li>
      <li><i class="fas fa-check-circle"></i> State-of-the-art laboratories and workshops</li>
      <li>
        <i class="fas fa-check-circle"></i> Practical training and internship opportunities
      </li>
      <li>
        <i class="fas fa-check-circle"></i> Project-based learning approach
      </li>
      <li>
        <i class="fas fa-check-circle"></i> Application-oriented course content
      </li>
      <li>
        <i class="fas fa-check-circle"></i> Encouragement for innovation and research in mechanical fields
      </li>
    </ul>
  </div>
</section>

<section
  class="career-opportunities section-padding bg-white animate-on-scroll fade-in-up"
>
  <div class="container">
    <h2 class="section-title animate-on-scroll">
      B.Tech Mechanical Engineering Career Opportunities
    </h2>
    <ul
      class="career-list animate-on-scroll animate-on-scroll-children"
      data-delay="0.2"
    >
      <li><span class="emoji">⚙️</span> Mechanical Engineer</li>
      <li><span class="emoji">🔧</span> Design Engineer</li>
      <li><span class="emoji">🏭</span> Production Engineer</li>
      <li><span class="emoji">📊</span> Quality Control Engineer</li>
      <li><span class="emoji">🚗</span> Automotive Engineer</li>
      <li><span class="emoji">🔬</span> Research and Development Engineer</li>
      <li><span class="emoji">🛠️</span> Manufacturing Engineer</li>
      <li><span class="emoji">💡</span> Thermal Engineer</li>
      <li><span class="emoji">💧</span> Fluid Mechanics Engineer</li>
      <li><span class="emoji">📈</span> Sales and Technical Marketing Engineer</li>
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
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=A"
            alt="Student Ankit"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Ankit</h3>
          <p>
            "The practical exposure in the labs is excellent and the faculty are
            very supportive in clarifying concepts."
          </p>
        </div>
        <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=P"
            alt="Student Priya Sharma"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Priya Sharma</h3>
          <p>
            "The workshop facilities are top-notch, providing valuable hands-on
            experience in manufacturing processes."
          </p>
        </div>
        <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=V"
            alt="Student Vikas Yadav"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Vikas Yadav</h3>
          <p>
            "The curriculum is well-structured, covering both theoretical
            knowledge and practical applications in Mechanical Engineering."
          </p>
        </div>
         <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=S"
            alt="Student Suman Devi"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Suman Devi</h3>
          <p>
            "Project work in later semesters allowed me to apply learned
            concepts to real-world mechanical problems."
          </p>
        </div>
         <div class="testimonial">
          <img
            src="https://placehold.co/100x100/D3AF35/FFFFFF?text=R"
            alt="Student Rohit Kumar"
            onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
          />
          <h3>Rohit Kumar</h3>
          <p>
            "The industry interactions and guest lectures provided great insights
            into the mechanical engineering field."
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
      Some of the major companies that visit our campus and hire our
      graduates across various engineering disciplines include:
    </p>
    <div
      class="recruiters-grid animate-on-scroll animate-on-scroll-children"
      data-delay="0.2"
    >
       <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Manufacturing+Co"
          alt="Manufacturing Company"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
      <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Automotive+Co"
          alt="Automotive Company"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
      <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Core+Engg+Firm"
          alt="Core Engineering Firm"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
       <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Energy+Sector"
          alt="Energy Sector Company"
          onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
        />
      </div>
       <div class="recruiter">
        <img
          src="https://placehold.co/120x60/EAEAEA/333?text=Consulting+Firm"
          alt="Consulting Firm"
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
          Why choose B.Tech Mechanical Engineering at SITM?<i class="fas fa-chevron-down"></i>
        </h3>
        <div class="faq-answer">
          <p>
            SITM offers a well-established B.Tech Mechanical Engineering program
            with a comprehensive curriculum, experienced faculty, and
            well-equipped laboratories focusing on practical learning and
            industry relevance.
          </p>
        </div>
      </div>
      <div class="faq">
        <h3>
          Tell me about the curriculum for B.Tech Mechanical Engineering at SITM?<i
            class="fas fa-chevron-down"
          ></i>
        </h3>
        <div class="faq-answer">
          <p>
            The curriculum covers core Mechanical Engineering subjects such as
            Thermodynamics, Fluid Mechanics, Solid Mechanics, Manufacturing Processes,
            Machine Design, Heat Transfer, and more. It includes theoretical coursework,
            laboratory sessions, workshops, practical training, and project work
            to provide a strong foundation and practical skills.
          </p>
        </div>
      </div>
      <div class="faq">
        <h3>
          What are the career opportunities after completing B.Tech Mechanical
          Engineering from SITM?<i
            class="fas fa-chevron-down"
          ></i>
        </h3>
        <div class="faq-answer">
          <p>
            Graduates can pursue diverse careers in manufacturing, automotive,
            energy, aerospace, consulting, and other core engineering sectors
            as Mechanical Engineers, Design Engineers, Production Engineers,
            Quality Control Engineers, and more.
          </p>
        </div>
      </div>
      <div class="faq">
        <h3>
          What are the placement opportunities available for B.Tech Mechanical
          Engineering students at SITM?<i class="fas fa-chevron-down"></i>
        </h3>
        <div class="faq-answer">
          <p>
            The placement cell assists students in securing
            placement opportunities. Companies from various sectors, including
            manufacturing, automotive, and core engineering, participate in
            campus recruitment.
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
      Our admission team is available to help you with any questions you may
      have about the B.Tech Mechanical Engineering program at SITM or the
      admission process. Reach out to us today for personalized guidance.
    </p>
    <a href="#" class="btn animate-on-scroll fade-in" data-delay="0.4"
      >Contact Admissions</a
    >
  </div>
</section>

<div id="syllabusOverlay" class="syllabus-overlay">
  <div class="syllabus-overlay-content">
    <span id="closeSyllabusOverlay" class="close-btn">&times;</span>
    <h2>Syllabus Overview - B.Tech ME (SITM)</h2>
    <p class="intro">
      This is a brief overview of the B.Tech Mechanical Engineering syllabus
      at SITM. The full curriculum is designed to be comprehensive and
      industry-relevant. Specific subjects and their order may vary slightly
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
    <h4>Semester 3 & 4: Core and Engineering Science Subjects</h4>
    <ul>
      <li>Thermodynamics</li>
      <li>Engineering Mechanics</li>
      <li>Strength of Materials</li>
      <li>Material Science</li>
      <li>Manufacturing Processes</li>
      <li>Machine Drawing</li>
      <li>Mathematics III</li>
      <li>Fluid Mechanics</li>
    </ul>
    <h4>Semester 5 & 6: Advanced Core Subjects and Electives</h4>
    <ul>
      <li>Kinematics of Machines</li>
      <li>Heat Transfer</li>
      <li>Machine Design I</li>
      <li>Dynamics of Machines</li>
      <li>Internal Combustion Engines & Gas Turbines</li>
      <li>Manufacturing Science</li>
      <li>Fluid Machines</li>
      <li>Electives (e.g., CAD/CAM, Operations Research, etc.)</li>
    </ul>
    <h4>Semester 7 & 8: Specialization, Project Work & Practical Training</h4>
    <ul>
      <li>Machine Design II</li>
      <li>Computer Aided Design & Manufacturing (CAD/CAM)</li>
      <li>Power Plant Engineering</li>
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