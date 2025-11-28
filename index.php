<?php
// index.php – Ryan International Academy Hyderabad Admissions Landing Page

// Simple success message after form submit (no database/email yet)
$successMessage = "";
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $successMessage = "Thank you for your enquiry. Our admissions team will contact you soon.";
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Ryan International Academy – Hyderabad Admissions & Facilities</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- External CSS -->
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <!-- HEADER -->
    <header class="ria-header">
        <div class="ria-topbar">
            <div class="ria-logo-wrapper">
                <img src="image/logo.png" alt="Ryan School Logo" class="ria-logo-img">

                <div class="ria-logo-text">
                    Ryan International Academy
                    <span>Hyderabad – Kompally | Kondapur | Gandi Maisamma</span>
                </div>
            </div>

            <div class="ria-topbar-right">
                <a href="#lead-form">Admissions Enquiry</a>
                <a href="https://www.ryangroup.org/ria/hyderabad/ryan-international-school-kondapur/academic/facilities" target="_blank">
                    Facilities
                </a>
            </div>
        </div>
        <div class="ria-mainnav">
            <div class="ria-mainnav-inner">
                <div class="ria-logo">
                    Ryan International Academy
                    <span>Hyderabad – Kompally | Kondapur | Gandi Maisamma</span>
                </div>
                <nav class="ria-nav-links">
                    <a href="#why-ryan">Why Ryan</a>
                    <a href="#highlights">Campus Highlights</a>
                    <a href="#facilities-gallery">Facilities</a>
                    <a href="#admissions">Admission Process</a>
                    <a href="#fees">Fee Info</a>
                    <a href="#faqs">FAQs</a>
                    <a href="#contact">Contact</a>
                </nav>
            </div>
        </div>
    </header>

    <div class="ria-page-wrap">

        <!-- HERO SECTION WITH LEAD FORM -->
        <section class="ria-hero" id="top">
            <!-- LEFT: hero banner image -->
            <div class="ria-hero-banner">
                <!-- <img src="image/cover.jpg" alt="Our Future, Our Success at Ryan School"> -->
            </div>

            <!-- RIGHT: Lead Form on Banner -->
            <div class="ria-form-card" id="lead-form">
                <?php if (!empty($successMessage)): ?>
                    <div class="ria-success"><?php echo htmlspecialchars($successMessage); ?></div>
                <?php endif; ?>

                <div class="ria-form-label">Admissions 2025–26 • Hyderabad Campuses</div>

                <h2 class="ria-form-title">Submit Your Enquiry</h2>
                <p class="ria-form-subtitle">
                    Fill in your details and our admissions team will reach out with campus and fee information.
                </p>

                <form method="post" action="#lead-form">
                    <div class="ria-form-grid">
                        <!-- Parent Name -->
                        <div>
                            <label for="parent_name">Parent Name</label>
                            <input type="text" id="parent_name" name="parent_name" placeholder="Enter parent/guardian name" required>
                        </div>

                        <!-- Email + Mobile -->
                        <div class="ria-form-row-two">
                            <div>
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" placeholder="name@example.com" required>
                            </div>
                            <div>
                                <label for="mobile">Mobile</label>
                                <input type="tel" id="mobile" name="mobile" placeholder="10-digit mobile number" required>
                            </div>
                        </div>

                        <!-- Preferred Campus -->
                        <div>
                            <label for="campus">Preferred Campus</label>
                            <select id="campus" name="campus" required>
                                <option value="">Select Campus</option>
                                <option value="Kompally">Kompally</option>
                                <option value="Kondapur">Kondapur</option>
                                <option value="Gandi Maisamma">Gandi Maisamma</option>
                            </select>
                        </div>

                        <!-- Child Name + Grade -->
                        <div class="ria-form-row-two">
                            <div>
                                <label for="child_name">Child’s Name</label>
                                <input type="text" id="child_name" name="child_name" placeholder="Enter child's name" required>
                            </div>
                            <div>
                                <label for="grade">Grade</label>
                                <input type="text" id="grade" name="grade" placeholder="e.g. Nursery, Grade 3" required>
                            </div>
                        </div>
                    </div>

                    <!-- CTA Button -->
                    <button type="submit" class="ria-btn-primary">
                        Submit Enquiry
                        <span>➜</span>
                    </button>

                    <div class="ria-form-note">
                        By submitting, you agree to be contacted by the Ryan admissions team for admission-related information.
                    </div>
                </form>
            </div>
        </section>


        <!-- STATS BANNER -->
        <section class="ria-stats-banner">
            <img src="image/stats-banner.png" alt="Setting benchmarks in quality education since 1976">
        </section>

        <!-- WHY CHOOSE RYAN -->
        <section id="why-ryan">
            <div class="ria-section-label">Why Choose Ryan International Academy?</div>
            <h2 class="ria-section-title">Empowering Future Leaders Through Every First</h2>

            <p class="ria-pill-para">
                At <span>Ryan International Academy</span>, we believe the first experience matters. From the first question
                to the first collaboration, we nurture curiosity, character, and confidence.
            </p>
            <p class="ria-section-subtitle">
                Our learning environment is designed around holistic development so that students are prepared not only for exams,
                but for life in a rapidly changing world.
            </p>

            <!-- 5 HIGHLIGHT CARDS WITH IMAGES – 2x3 STYLE -->
            <div class="ria-diff-grid">
                <!-- 1. Academic Excellence -->
                <div class="ria-diff-card">
                    <div class="ria-diff-img-wrap">
                        <img src="image/accadamicExcellence.jpg" alt="Academic Excellence">
                    </div>
                    <h3 class="ria-diff-title">Academic Excellence</h3>
                    <p class="ria-diff-text">
                        Strong CBSE foundation with innovative teaching methods for conceptual clarity and exam readiness.
                    </p>
                </div>

                <!-- 2. Future-Ready Skills -->
                <div class="ria-diff-card">
                    <div class="ria-diff-img-wrap">
                        <img src="image/featureready.jpg" alt="Future-Ready Skills">
                    </div>
                    <h3 class="ria-diff-title">Future-Ready Skills</h3>
                    <p class="ria-diff-text">
                        Coding, STEM, leadership and digital literacy to prepare students for tomorrow’s opportunities.
                    </p>
                </div>

                <!-- 3. All-Round Development -->
                <div class="ria-diff-card">
                    <div class="ria-diff-img-wrap">
                        <img src="image/allrounddevelopment.jpg" alt="All-Round Development">
                    </div>
                    <h3 class="ria-diff-title">All-Round Development</h3>
                    <p class="ria-diff-text">
                        Sports, arts and community engagement ensure a balance of academics, creativity and fitness.
                    </p>
                </div>

                <!-- 4. Safe & Supportive Environment -->
                <div class="ria-diff-card">
                    <div class="ria-diff-img-wrap">
                        <!-- better to rename file to supportive-environment.jpg (no space) -->
                        <img src="image/supportive environment.jpg" alt="Safe &amp; Supportive Environment">
                    </div>
                    <h3 class="ria-diff-title">Safe &amp; Supportive</h3>
                    <p class="ria-diff-text">
                        Child-friendly infrastructure, CCTV, trained staff and clear safety protocols for peace of mind.
                    </p>
                </div>

                <!-- 5. Value-Based Education -->
                <div class="ria-diff-card">
                    <div class="ria-diff-img-wrap">
                        <img src="image/valueBased.jpg" alt="Value-Based Education">
                    </div>
                    <h3 class="ria-diff-title">Value-Based Education</h3>
                    <p class="ria-diff-text">
                        Guided by KASSM – Knowledge, Attitude, Skills, Social &amp; Moral Values – to build strong character.
                    </p>
                </div>
            </div>
        </section>


        <section id="recognitions" class="ria-recog-section">
            <h2 class="ria-recog-heading">RECOGNITIONS &amp; RANKINGS</h2>

            <div class="ria-recog-strip">
                <button class="ria-recog-arrow ria-recog-arrow-left" type="button" onclick="scrollRecog(-1)">
                    &#8592;
                </button>

                <div class="ria-recog-track" id="riaRecogTrack">
                    <!-- Logo 1 -->
                    <div class="ria-recog-item">
                        <img src="image/awards4.jpg" alt="Recognition 1">
                    </div>
                    <!-- Logo 2 -->
                    <div class="ria-recog-item">
                        <img src="image/award5.jpg" alt="Recognition 2">
                    </div>
                    <!-- Logo 3 -->
                    <div class="ria-recog-item">
                        <img src="image/award6.jpg" alt="Recognition 3">
                    </div>
                    <!-- Logo 4 -->
                    <div class="ria-recog-item">
                        <img src="image/award7.jpg" alt="Recognition 4">
                    </div>
                    <!-- Logo 5 -->
                    <div class="ria-recog-item">
                        <img src="image/award8.jpg" alt="Recognition 5">
                    </div>
                    <!-- Logo 6 -->
                    <div class="ria-recog-item">
                        <img src="image/award9.jpg" alt="Recognition 6">
                    </div>
                    <div class="ria-recog-item">
                        <img src="image/award10.jpg" alt="Recognition 7">
                    </div>
                    <div class="ria-recog-item">
                        <img src="image/award11.jpg" alt="Recognition 8">
                    </div>
                    <div class="ria-recog-item">
                        <img src="image/award12.jpg" alt="Recognition 9">
                    </div>
                    <div class="ria-recog-item">
                        <img src="image/award13.jpg" alt="Recognition 10">
                    </div>
                    <div class="ria-recog-item">
                        <img src="image/award14.jpg" alt="Recognition 11">
                    </div>
                    <!-- add/remove items as you need -->
                </div>

                <button class="ria-recog-arrow ria-recog-arrow-right" type="button" onclick="scrollRecog(1)">
                    &#8594;
                </button>
            </div>
        </section>

        <!-- CAMPUS HIGHLIGHTS + FACILITIES + TESTIMONIALS LINKS -->
        <section id="highlights" class="ria-highlights-section">
            <div class="ria-highlights-header">
                <div class="ria-section-label">Campus Highlights</div>
                <h2 class="ria-section-title">Kompally | Kondapur | Gandi Maisamma</h2>
                <p class="ria-section-subtitle">
                    Our campuses offer modern academic, sports, technology and creative spaces for holistic development.
                </p>
            </div>

            <div class="ria-highlights-slider-wrap">
                <!-- Left arrow -->
                <button
                    class="ria-highlights-arrow ria-highlights-arrow-left"
                    type="button"
                    onclick="scrollHighlights(-1)">
                    &#8592;
                </button>

                <!-- Track -->
                <div class="ria-highlights-track" id="riaHighlightsTrack">
                    <!-- Card 1 -->
                    <article class="ria-highlight-card">
                        <div class="ria-highlight-img-wrap">
                            <img src="image/1.jpg" alt="Modern Smart Classrooms">
                        </div>
                        <h3 class="ria-highlight-title">Modern Smart Classrooms</h3>
                    </article>

                    <!-- Card 2 -->
                    <article class="ria-highlight-card">
                        <div class="ria-highlight-img-wrap">
                            <img src="image/2.jpg" alt="Digital Learning Studio">
                        </div>
                        <h3 class="ria-highlight-title">Digital Learning Studio</h3>
                    </article>

                    <!-- Card 3 -->
                    <article class="ria-highlight-card">
                        <div class="ria-highlight-img-wrap">
                            <img src="image/3.jpg" alt="STEM & Innovation Lab">
                        </div>
                        <h3 class="ria-highlight-title">STEM &amp; Innovation Lab</h3>
                    </article>

                    <!-- Card 4 -->
                    <article class="ria-highlight-card">
                        <div class="ria-highlight-img-wrap">
                            <img src="image/4.jpg" alt="Sports Arena & Playground">
                        </div>
                        <h3 class="ria-highlight-title">Sports Arena &amp; Playground</h3>
                    </article>

                    <!-- Card 5 -->
                    <article class="ria-highlight-card">
                        <div class="ria-highlight-img-wrap">
                            <img src="image/5.jpg" alt="Performing Arts Studio">
                        </div>
                        <h3 class="ria-highlight-title">Performing Arts Studio</h3>
                    </article>
                    <!-- Card 6 -->
                    <article class="ria-highlight-card">
                        <div class="ria-highlight-img-wrap">
                            <img src="image/6.jpg" alt="Performing Arts Studio">
                        </div>
                        <h3 class="ria-highlight-title">Performing Arts Studio</h3>
                    </article>
                </div>

                <!-- Right arrow -->
                <button
                    class="ria-highlights-arrow ria-highlights-arrow-right"
                    type="button"
                    onclick="scrollHighlights(1)">
                    &#8594;
                </button>
            </div>

            <!-- dots (just for layout like preview) -->
            <div class="ria-highlights-dots">
                <span class="dot active"></span>
                <span class="dot"></span>
                <span class="dot"></span>
            </div>
        </section>



        <!-- FACILITIES IMAGE GALLERY -->
        <section id="facilities-gallery" class="ria-facilities-gallery">
            <div class="ria-section-label">Facilities</div>
            <h2 class="ria-section-title">State of the Art School Facilities</h2>
            <p class="ria-section-subtitle">
                Our campus offers thoughtfully designed spaces for academics, sports, creativity and collaboration.
            </p>

            <div class="ria-facilities-gallery-grid">
                <!-- Card 1 -->
                <div class="ria-facility-card-img">
                    <img src="image/school.png" alt="School Building">
                    <div class="ria-facility-caption">School Building</div>
                </div>

                <!-- Card 2 -->
                <div class="ria-facility-card-img">
                    <img src="image/batminton.png" alt="Badminton Room">
                    <div class="ria-facility-caption">Badminton Room</div>
                </div>

                <!-- Card 3 -->
                <div class="ria-facility-card-img">
                    <img src="image/danceroom.png" alt="Dance Room">
                    <div class="ria-facility-caption">Dance Room</div>
                </div>

                <!-- Card 4 -->
                <div class="ria-facility-card-img">
                    <img src="image/musicroom.png" alt="Music Room">
                    <div class="ria-facility-caption">Music Room</div>
                </div>

                <!-- Card 5 -->
                <div class="ria-facility-card-img">
                    <img src="image/computerlab.png" alt="Computer Lab">
                    <div class="ria-facility-caption">Computer Lab</div>
                </div>

                <!-- Card 6 -->
                <div class="ria-facility-card-img">
                    <img src="image/amphitheater.php" alt="Amphi Theatre">
                    <div class="ria-facility-caption">Amphi Theatre</div>
                </div>
            </div>
        </section>



        <!-- FACILITIES SUMMARY -->
        <section id="facilities">
            <div class="ria-section-label">Facilities</div>
            <h2 class="ria-section-title">State of the Art School Facilities</h2>
            <p class="ria-section-subtitle">
                Our facilities support every aspect of a child’s development – from academics and innovation to sports and performing arts.
            </p>

            <div class="ria-facilities-summary">
                <div class="ria-facilities-summary-label">
                    Key facilities include:
                </div>
                <ul class="ria-bullet-list ria-bullet-list-wide">
                    <li>Classroom, Badminton Room, Dance Room, Music Room</li>
                    <li>Studio Room, Seminar Room, Reception Area, Play Area</li>
                    <li>Activity Room, Composite Lab, Computer Lab, Innovation Lab</li>
                    <li>Junior Library, Maths Lab, Visual Lab, School Building</li>
                </ul>
                <div class="ria-link-row" style="margin-top:16px;">
                    <a
                        class="ria-link-button"
                        href="https://www.ryangroup.org/ria/hyderabad/ryan-international-school-kondapur/academic/facilities"
                        target="_blank">
                        View Full Facilities List
                    </a>
                </div>
            </div>
        </section>

        <!-- ADMISSION PROCESS -->
        <section id="admissions">
            <div class="ria-section-label">Admission Process</div>
            <h2 class="ria-section-title">Simple &amp; Guided Admission Journey</h2>
            <p class="ria-section-subtitle">
                Our admissions team supports you at every step – from enquiry and counselling to campus tour and registration.
            </p>

            <div class="ria-steps-grid">

                <div class="ria-step-card">
                    <div class="ria-step-number">1</div>
                    <div class="ria-step-title">Fill out the inquiry form</div>
                    <div class="ria-step-text">
                        Share your details, preferred campus and grade using the enquiry form on this page.
                    </div>
                </div>

                <div class="ria-step-card">
                    <div class="ria-step-number">2</div>
                    <div class="ria-step-title">Schedule a personal tour</div>
                    <div class="ria-step-text">
                        Visit the campus or book a virtual session for an academic and facilities overview.
                    </div>
                </div>

                <div class="ria-step-card">
                    <div class="ria-step-number">3</div>
                    <div class="ria-step-title">Complete registration</div>
                    <div class="ria-step-text">
                        Submit documents and complete admission with support from our counsellor.
                    </div>
                </div>

            </div>

        </section>

        <!-- FEE INFO -->
        <section id="fees">
            <div class="ria-section-label">Fee Info</div>

            <div class="ria-fee-card">
                <div class="ria-fee-left">
                    <div class="ria-fee-title">Know More About Fees</div>
                    <div class="ria-fee-text">
                        Fee information depends on the campus, grade and transport requirements. To ensure accurate and updated
                        details, fee structures are shared personally by our admissions counsellors.
                    </div>
                    <div class="ria-fee-blur">
                        Fee info is blurred here intentionally – click below and submit your enquiry to receive a personalized fee
                        breakdown for your child.
                    </div>
                </div>
                <div class="ria-fee-right">
                    <a href="#lead-form" class="ria-btn-outline-light">
                        Know More About Fees
                        <span>➜</span>
                    </a>
                </div>
            </div>
        </section>

        <!-- FAQs -->
        <section id="faqs">
            <div class="ria-section-label">FAQs</div>
            <h2 class="ria-section-title">Frequently Asked Questions</h2>
            <p class="ria-section-subtitle">
                Find answers to the most common questions about curriculum, grades, admissions, safety and fees.
            </p>

            <div class="ria-faq-wrap">
                <details open>
                    <summary>
                        <span>1. What curriculum does Ryan International Academy follow?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        Ryan International Academy offers a CBSE curriculum designed to provide a strong academic foundation
                        while integrating 21st-century skills like coding, STEM and leadership development.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>2. Which grades are available at Ryan International Academy Hyderabad campuses?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        Admissions are open for Nursery to Grade 10 across all three campuses – Kompally, Kondapur and Gandi Maisamma.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>3. How does Ryan prepare students to be future-ready?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        Through the KASSM framework (Knowledge, Attitude, Skills, Social Values, Moral Values), we nurture
                        academic excellence, digital literacy, leadership and empathy. Students experience coding, STEM projects,
                        sports and performing arts to develop holistic skills.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>4. What facilities are available at Ryan campuses in Hyderabad?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        Each campus offers smart classrooms with digital learning tools, STEM and computer labs for hands-on learning,
                        sports arenas for physical development, performing arts spaces for creativity and a secure environment with
                        CCTV and child safety protocols.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>5. Is transportation available for students?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        Yes, Ryan provides safe and reliable transportation with GPS-enabled buses and trained staff to ensure
                        your child’s safety.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>6. How do I apply for admission?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        Simply fill out the inquiry form on this page, choose your preferred campus, and our admissions team will
                        guide you through the next steps, including scheduling a personal tour or virtual visit.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>7. What is the admission process at Ryan International Academy in Hyderabad?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        The admission process includes three simple steps: submit the inquiry form, schedule a campus visit or
                        virtual tour, and complete registration with assistance from our admissions team.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>8. When do admissions close for the academic year?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        Admissions are currently open for the upcoming academic session. Seats are limited, so we recommend
                        applying early to secure your child’s place.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>9. What safety measures are in place at Ryan campuses?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        We prioritize child safety with CCTV surveillance across campus, verified staff and security personnel,
                        clear emergency protocols and access to medical support on campus.
                    </div>
                </details>

                <details>
                    <summary>
                        <span>10. How can I know the fee structure?</span>
                        <span class="ria-faq-icon">+</span>
                    </summary>
                    <div class="ria-faq-answer">
                        Click “Know More About Fees” on this page and fill out the form. Our team will provide detailed fee
                        information and guide you through payment options based on your chosen campus and grade.
                    </div>
                </details>
            </div>
        </section>

        <!-- FINAL CTA + BRANCH ADDRESSES -->
        <section id="contact">
            <div class="ria-cta">
                <div>
                    <div class="ria-cta-heading">Every First Matters. Start Your Child’s Journey Today.</div>
                    <div class="ria-cta-text">
                        Choose from our Hyderabad campuses – Kompally, Kondapur and Gandi Maisamma – and take the first step
                        towards a future-ready education for your child.
                    </div>

                    <div class="ria-cta-branches">
                        <strong>Locations &amp; Contact:</strong>
                        <div class="ria-branch">
                            <div class="ria-branch-title">Ryan International School – Kondapur, Hyderabad (CBSE)</div>
                            <div>Address: Add full Kondapur campus address here.</div>
                        </div>
                        <div class="ria-branch">
                            <div class="ria-branch-title">Ryan International School – Kompally, Hyderabad (CBSE)</div>
                            <div>Address: Add full Kompally campus address here.</div>
                        </div>
                        <div class="ria-branch">
                            <div class="ria-branch-title">Ryan International School – Gandi Maisamma, Hyderabad (CBSE)</div>
                            <div>Address: Add full Gandi Maisamma campus address here.</div>
                        </div>
                        <div class="ria-branch-link">
                            Full branch list:
                            <a
                                href="https://www.ryangroup.org/search-result/cbse-icse/Hyderabad"
                                target="_blank">
                                Ryan Hyderabad CBSE Schools
                            </a>
                        </div>
                    </div>
                </div>

                <div class="ria-cta-actions">
                    <button
                        class="ria-btn-cta"
                        onclick="document.getElementById('lead-form').scrollIntoView({behavior:'smooth'})">
                        Enquiry Now
                        <span>➜</span>
                    </button>
                    <div class="ria-cta-phone">
                        For assistance, call our Hyderabad helpline: <strong>+91 76008 00500</strong>
                        or submit your enquiry and we will call you back.
                    </div>
                </div>
            </div>
        </section>

    </div>
    <script>
        (function() {
            const track = document.getElementById("riaRecogTrack");
            if (!track) return;

            const GAP = 24; // must match CSS gap
            let autoDirection = 1; // 1 = right, -1 = left
            let isPaused = false;
            let autoScrollInterval;

            /* -----------------------------------
               STEP CALCULATION
            ----------------------------------- */
            function getStep() {
                const item = track.querySelector(".ria-recog-item");
                return item ? item.offsetWidth + GAP : 180;
            }

            /* -----------------------------------
               SCROLL FUNCTION
            ----------------------------------- */
            function scrollRecog(direction) {
                const step = getStep();
                const maxScroll = track.scrollWidth - track.clientWidth;

                let target = track.scrollLeft + direction * step;

                // Prevent over-scroll
                if (target < 0) target = 0;
                if (target > maxScroll) target = maxScroll;

                track.scrollTo({
                    left: target,
                    behavior: "smooth"
                });
            }

            // Make available globally for arrow buttons
            window.scrollRecog = scrollRecog;

            /* -----------------------------------
               AUTO SCROLL FUNCTION
            ----------------------------------- */
            function startAutoScroll() {
                clearInterval(autoScrollInterval);

                autoScrollInterval = setInterval(() => {
                    if (isPaused) return;

                    const maxScroll = track.scrollWidth - track.clientWidth;

                    // Change direction at edges
                    if (track.scrollLeft >= maxScroll - 10) {
                        autoDirection = -1;
                    } else if (track.scrollLeft <= 10) {
                        autoDirection = 1;
                    }

                    scrollRecog(autoDirection);
                }, 2600); // adjust speed here
            }

            /* -----------------------------------
               EVENTS TO PAUSE AUTO SCROLL
            ----------------------------------- */
            function pause() {
                isPaused = true;
            }

            function resume() {
                isPaused = false;
            }

            // Desktop hover
            track.addEventListener("mouseenter", pause);
            track.addEventListener("mouseleave", resume);

            // Mobile touch
            track.addEventListener("touchstart", pause, {
                passive: true
            });
            track.addEventListener("touchend", resume, {
                passive: true
            });

            /* -----------------------------------
               RESUME AUTO SCROLL
            ----------------------------------- */
            startAutoScroll();
        })();
    </script>




</body>

</html>