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
        background-image: url("<?= base_url('public/home/')?>assets/images/courses/coding.webp");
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
            <h1>B Tech Computer Science Engineering</h1>
            <p class="subtitle">
              Empowering students with Cutting-edge Computer Science Knowledge
            </p>
            <div class="course-details">
              <div class="detail animate-on-scroll fade-in" data-delay="0.8">
                <strong><i class="fas fa-check-circle"></i></strong
                ><strong>Eligibility:</strong> 10+2 with mathematics/computers &
                50% or Plus from a recognized board
              </div>
              <div class="detail animate-on-scroll fade-in" data-delay="0.9">
                <strong><i class="fas fa-clock"></i></strong
                ><strong>Duration:</strong> 4 Years (8 Semesters)
              </div>
              <div class="detail animate-on-scroll fade-in" data-delay="1.1">
                <strong><i class="fas fa-book"></i></strong
                ><strong>Curriculum:</strong> Industry aligned with focus on
                emerging technologies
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
                Comprehensive curriculum with focus on latest technologies and
                industry requirements
              </li>
              <li>Faculty of Excellence in Computer Science and Technology</li>
              <li>Laboratories equipped with advanced computing facilities</li>
              <li>Industry-relevant projects and internships</li>
              <li>
                Special focus on emerging technologies like AI, ML, and Data
                Science
              </li>
              <li>Regular guest lectures and workshops by industry experts</li>
              <li>
                Opportunity to participate in hackathons and coding competitions
              </li>
              <li>Placement cell for career guidance and job placement</li>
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
            <i class="fas fa-check-circle"></i> Modern, industry-aligned
            curriculum
          </li>
          <li><i class="fas fa-check-circle"></i> Specialized labs</li>
          <li>
            <i class="fas fa-check-circle"></i> Internship opportunities with
            top-tier companies
          </li>
          <li>
            <i class="fas fa-check-circle"></i> Project-based learning
            methodology
          </li>
          <li>
            <i class="fas fa-check-circle"></i> Application-oriented course
            content
          </li>
          <li>
            <i class="fas fa-check-circle"></i> Research opportunities for
            students
          </li>
        </ul>
      </div>
    </section>

    <section
      class="career-opportunities section-padding bg-white animate-on-scroll fade-in-up"
    >
      <div class="container">
        <h2 class="section-title animate-on-scroll">
          B Tech Computer Science Engineering Career Opportunities
        </h2>
        <ul
          class="career-list animate-on-scroll animate-on-scroll-children"
          data-delay="0.2"
        >
          <li><span class="emoji">🌐</span> Web Developer</li>
          <li><span class="emoji">✨</span> Full Stack Developer</li>
          <li><span class="emoji">🧠</span> AI/ML Engineer</li>
          <li><span class="emoji">📊</span> Data Scientist</li>
          <li><span class="emoji">📈</span> Business Intelligence Developer</li>
          <li><span class="emoji">🔬</span> Computer Scientist</li>
          <li><span class="emoji">🛠️</span> DevOps Engineer</li>
          <li><span class="emoji">🔍</span> Systems Analyst</li>
          <li><span class="emoji">🗄️</span> Database Administrator</li>
          <li><span class="emoji">🔒</span> Information Security Analyst</li>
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
                src="https://placehold.co/100x100/D3AF35/FFFFFF?text=K"
                alt="Student Kritika"
                onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
              />
              <h3>Kritika</h3>
              <p>
                "The opportunities to excel in my chosen field are incredible
                here. The faculty mentorship is exceptional."
              </p>
            </div>
            <div class="testimonial">
              <img
                src="https://placehold.co/100x100/D3AF35/FFFFFF?text=R"
                alt="Student Rajneesh Gupta"
                onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
              />
              <h3>Rajneesh Gupta</h3>
              <p>
                "The hands-on experience with cutting-edge technologies prepared
                me well for my job at Amazon."
              </p>
            </div>
            <div class="testimonial">
              <img
                src="https://placehold.co/100x100/D3AF35/FFFFFF?text=S"
                alt="Student Shivani Bhargava"
                onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
              />
              <h3>Shivani Bhargava</h3>
              <p>
                "The industry connections helped me secure an internship that
                turned into a full-time role."
              </p>
            </div>
            <div class="testimonial">
              <img
                src="https://placehold.co/100x100/D3AF35/FFFFFF?text=K"
                alt="Student Karan Sharma"
                onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
              />
              <h3>Karan Sharma</h3>
              <p>
                "Amazing infrastructure and research opportunities. SITM has
                transformed my career prospects."
              </p>
            </div>
            <div class="testimonial">
              <img
                src="https://placehold.co/100x100/D3AF35/FFFFFF?text=A"
                alt="Student Anjali Singh"
                onerror="this.onerror=null;this.src='https://placehold.co/100x100/CCCCCC/333?text=Error';"
              />
              <h3>Anjali Singh</h3>
              <p>
                "The focus on practical learning and industry projects is a
                major plus."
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
          graduates are:
        </p>
        <div
          class="recruiters-grid animate-on-scroll animate-on-scroll-children"
          data-delay="0.2"
        >
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=TCS"
              alt="TCS"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=Infosys"
              alt="Infosys"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=Wipro"
              alt="Wipro"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=Amazon"
              alt="Amazon"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=Microsoft"
              alt="Microsoft"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=IBM"
              alt="IBM"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=Tech+Mahindra"
              alt="Tech Mahindra"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=Cognizant"
              alt="Cognizant"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=Accenture"
              alt="Accenture"
              onerror="this.onerror=null;this.src='https://placehold.co/120x60/CCCCCC/333?text=Error';"
            />
          </div>
          <div class="recruiter">
            <img
              src="https://placehold.co/120x60/EAEAEA/333?text=HCL"
              alt="HCL"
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
              Why choose B Tech Computer Science Engineering at Somany
              Institute?<i class="fas fa-chevron-down"></i>
            </h3>
            <div class="faq-answer">
              <p>
                SITM offers a cutting-edge curriculum with emerging technologies
                like AI, ML, and Data Science. Our industry partnerships,
                state-of-the-art laboratories, and experienced faculty ensure
                students receive practical, industry-relevant education.
              </p>
            </div>
          </div>
          <div class="faq">
            <h3>
              Tell me about the curriculum for B Tech Computer Science
              Engineering at Somany Institute?<i
                class="fas fa-chevron-down"
              ></i>
            </h3>
            <div class="faq-answer">
              <p>
                Our curriculum covers core computer science subjects along with
                specialized courses in emerging technologies. It includes
                programming languages, data structures, algorithms, database
                management, networking, AI, ML, and more with a strong focus on
                practical applications.
              </p>
            </div>
          </div>
          <div class="faq">
            <h3>
              What are the career opportunities after completing B Tech Computer
              Science Engineering at Somany Institute?<i
                class="fas fa-chevron-down"
              ></i>
            </h3>
            <div class="faq-answer">
              <p>
                Graduates can pursue careers as Software Developers, Data
                Scientists, ML Engineers, Cloud Specialists, System Architects,
                and more. Many of our alumni work at top tech companies like
                TCS, Infosys, Microsoft, and Amazon.
              </p>
            </div>
          </div>
          <div class="faq">
            <h3>
              What are the placement opportunities available for students who
              have successfully completed B Tech Computer Science Engineering at
              Somany Institute?<i class="fas fa-chevron-down"></i>
            </h3>
            <div class="faq-answer">
              <p>
                Our placement cell works year-round to connect students with top
                employers. Top recruiters include TCS, Infosys, Wipro, Amazon,
                Microsoft, and many other tech giants.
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
          have about the B Tech Computer Science Engineering program or the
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
        <h2>Syllabus Overview - B.Tech CSE</h2>
        <p class="intro">
          This is a brief overview of the B.Tech Computer Science Engineering
          syllabus. The full curriculum is designed to be comprehensive and
          industry-relevant.
        </p>
        <h4>Semester 1 & 2: Foundational Courses</h4>
        <ul>
          <li>Mathematics I & II</li>
          <li>Physics / Chemistry</li>
          <li>Basic Electrical Engineering / Basic Electronics</li>
          <li>Programming for Problem Solving (C Language)</li>
          <li>Engineering Graphics & Design</li>
          <li>Communication Skills</li>
        </ul>
        <h4>Semester 3 & 4: Core CSE Subjects</h4>
        <ul>
          <li>Data Structures & Algorithms</li>
          <li>Object-Oriented Programming (Java/C++)</li>
          <li>Discrete Mathematics</li>
          <li>Computer Organization & Architecture</li>
          <li>Operating Systems</li>
          <li>Database Management Systems</li>
        </ul>
        <h4>Semester 5 & 6: Advanced CSE & Specializations</h4>
        <ul>
          <li>Design & Analysis of Algorithms</li>
          <li>Computer Networks</li>
          <li>Software Engineering</li>
          <li>Theory of Computation</li>
          <li>Compiler Design</li>
          <li>Elective I (e.g., AI, ML, Data Science, Web Tech)</li>
        </ul>
        <h4>Semester 7 & 8: Project Work & Advanced Electives</h4>
        <ul>
          <li>Elective II & III</li>
          <li>Open Elective</li>
          <li>Project Work Phase I & II</li>
          <li>Internship / Industrial Training</li>
          <li>Professional Ethics & Human Values</li>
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