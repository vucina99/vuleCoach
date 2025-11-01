@extends("content")

@section("content")

    <!-- Hero Section -->
    <section id="hero" class="hero section light-background">

        <div class="container">
            <div class="row gy-4">
                <div class="col-lg-6 order-2 order-lg-1 d-flex flex-column justify-content-center" data-aos="zoom-out">
                    <h1>Vukasin <span>Vule</span> Keselj</h1>
                    <p>A personal trainer who turns your goals into results, helping you build the body, strength, and confidence you deserve.</p>
                    <div class="d-flex">
                        <a href="#about" class="btn-get-started">About me</a>
                        <a href="#" class="glightbox btn-watch-video d-flex align-items-center"><i class="bi bi-play-circle"></i><span>Watch Video</span></a>
                    </div>
                </div>
            </div>
        </div>

    </section><!-- /Hero Section -->

    <!-- Featured Services Section -->
    <section id="featured-services" class="featured-services section">

        <div class="container">

            <div class="row gy-4">

                <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="100">
                    <div class="service-item position-relative">
                        <div class="icon"><i class="bi bi-heart-pulse"></i></div>
                        <h4><a href="" class="stretched-link">Health</a></h4>
                        <p>Regular training improves heart and lung function, boosts circulation, strengthens the immune system, and reduces stress. Exercise isn’t just about appearance — it’s about living longer and feeling better every day.</p>
                    </div>
                </div><!-- End Service Item -->

                <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="200">
                    <div class="service-item position-relative">
                        <div class="icon"><i class="bi bi-lightning"></i></div>
                        <h4><a href="" class="stretched-link">Better Performance</a></h4>
                        <p>When you train consistently, your body becomes stronger, your reactions quicker, and your focus sharper. The benefits go far beyond the gym — they improve your energy, productivity, and daily life.</p>
                    </div>
                </div><!-- End Service Item -->

                <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="300">
                    <div class="service-item position-relative">
                        <div class="icon"><i class="bi bi-activity icon"></i></div>
                        <h4><a href="" class="stretched-link">Discipline</a></h4>
                        <p>Training shapes both body and mind. Every step forward builds self-confidence and mental strength that carry over into work, relationships, and everyday challenges.</p>
                    </div>
                </div><!-- End Service Item -->

                <div class="col-xl-3 col-md-6 d-flex" data-aos="fade-up" data-aos-delay="400">
                    <div class="service-item position-relative">
                        <div class="icon"><i class="bi bi-trophy"></i></div>
                        <h4><a href="" class="stretched-link">Confidence</a></h4>
                        <p>Training shapes both body and mind. Every step forward builds self-confidence and mental strength that carry over into work, relationships, and everyday challenges.</p>
                    </div>
                </div><!-- End Service Item -->

            </div>

        </div>

    </section><!-- /Featured Services Section -->

    <!-- About Section -->
    <section id="about" class="about section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>About</h2>
            <p><span>Find Out More</span> <span class="description-title">About Me</span></p>
        </div><!-- End Section Title -->

        <div class="container">

            <div class="row gy-3">

                <div class="col-lg-6" data-aos="fade-up" data-aos-delay="100">
                    <img src="{{asset("img/me.jpg")}}" alt="" class="img-fluid">
                </div>

                <div class="col-lg-6 d-flex flex-column justify-content-center" data-aos="fade-up" data-aos-delay="200">
                    <div class="about-content ps-0 ps-lg-3">
                        <h3> I’m <strong>Vukasin Keselj</strong> — a <strong>Master of Science in Kinesiology</strong> and a certified
                            <strong>personal trainer</strong></h3>
                        <p class="text-muted mt-3">
                            I earned my <strong>Master of Science in Kinesiology</strong> from the <strong>University of Wisconsin–Milwaukee</strong>,
                            one of the world’s leading research institutions. Throughout my academic and professional journey,
                            I’ve developed a deep understanding of the importance of physical activity, proper movement,
                            and their impact on health and overall quality of life.
                        </p>

                        <p class="text-muted">
                            As an athlete and former basketball player with over ten years of experience,
                            I’ve learned that <strong>discipline, teamwork, and consistency</strong> are the keys to progress —
                            not only in sports, but in every aspect of life.
                            My passion for human movement led me to work across different areas of fitness, rehabilitation, and performance training.
                        </p>

                        <p class="text-muted">
                            I’ve had the opportunity to work with recreational clients, professional athletes, and children,
                            helping them build strength, flexibility, and confidence through customized training programs.
                            During my time at <strong>Equinox Gym</strong>, <strong>StretchLab</strong>, and <strong>West Loop Soccer Club</strong>,
                            I refined my approach by combining movement science, corrective exercise, and motivation.
                            Every program I design is built on <strong>individualization, proper technique, and consistency</strong>.
                        </p>

                        <p class="text-muted">
                            I believe that training is more than physical activity — it’s a process of personal growth, discipline, and balance.
                            My goal is to help people improve their health, enhance their performance,
                            and build a body they feel strong, capable, and confident in.
                        </p>

                        <div class=" d-flex flex-column flex-sm-row">
                            <div class="pe-3 pt-4">
                                <a href="#contact" title="Vukasin Keselj's contact information" class="btn btn-primary action-button">CONTACT ME  <i class="fa fa-contact-card"></i></a>
                            </div>
                            <div class="pt-4">
                                <a href="tel:+17734103775"  title="Vukasin Keselj's mobile phone number" class="btn btn-secondary  action-button">CALL ME <i class="fa fa-phone-alt"></i></a>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

        </div>

    </section><!-- /About Section -->



    <!-- Stats Section -->
    <section id="stats" class="stats section">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                    <i class="bi bi-emoji-smile-fill"></i>
                    <div class="stats-item">
                        <span data-purecounter-start="0" data-purecounter-end="154" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Happy Clients</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                    <i class="fa-solid fa-person-running"></i>
                    <div class="stats-item">
                        <span data-purecounter-start="0" data-purecounter-end="1234" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Training Sessions</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                    <i class="fa-solid fa-clock"></i>
                    <div class="stats-item">
                        <span data-purecounter-start="0" data-purecounter-end="1463" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Consulting Hours</p>
                    </div>
                </div><!-- End Stats Item -->

                <div class="col-lg-3 col-md-6 d-flex flex-column align-items-center">
                    <i class="bi bi-fork-knife"></i>
                    <div class="stats-item">
                        <span data-purecounter-start="0" data-purecounter-end="301" data-purecounter-duration="1" class="purecounter"></span>
                        <p>Diet Plans</p>
                    </div>
                </div><!-- End Stats Item -->

            </div>

        </div>

    </section><!-- /Stats Section -->

    <!-- Clients Section -->
    <section id="clients" class="clients section light-background bg-primary py-5 my-5">
        <div class="container d-flex justify-content-center align-items-center h-100 nekiCont" >
            <a href="/get-your-plan" title="Get your plan" class="d-flex justify-content-center align-items-center">
                <img src="{{ asset('img/ch.png') }}" class="img-fluid lets" alt="Call to action LET'S GET TO KNOW EACH OTHER">
            </a>
        </div>
    </section>

    <!-- Tabs Section -->
    <section id="tabs" class="tabs section ">
        <div class="container section-title " data-aos="fade-up">

            <h2>W.M.M.D</h2>
            <p class="mb-5"><span>What Makes&nbsp;</span> <span class="description-title">Me Different</span></p>
            <div class="row">
                <!-- Leva strana - Tabovi -->
                <div class="col-lg-6">
                    <ul class="nav nav-tabs flex-column" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link p-0 px-3 active d-flex justify-content-start" data-bs-toggle="tab" data-bs-target="#tab-1" role="tab">
                                <i class="bi bi-1-square"></i>Strong Educational Foundation
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  p-0 px-3  d-flex justify-content-start" data-bs-toggle="tab" data-bs-target="#tab-2" role="tab">
                                <i class="bi bi-2-square"></i>Medical Background Applied to Fitness
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  p-0 px-3  d-flex justify-content-start" data-bs-toggle="tab" data-bs-target="#tab-3" role="tab">
                                <i class="bi bi-3-square"></i>Pain Management &amp; Corrective Exercise
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  p-0 px-3  d-flex justify-content-start" data-bs-toggle="tab" data-bs-target="#tab-4" role="tab">
                                <i class="bi bi-4-square"></i>Stretching &amp; Mobility Expertise
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  p-0 px-3  d-flex justify-content-start" data-bs-toggle="tab" data-bs-target="#tab-5" role="tab">
                                <i class="bi bi-5-square"></i>Athlete’s Perspective
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link  p-0 px-3  d-flex justify-content-start" data-bs-toggle="tab" data-bs-target="#tab-6" role="tab">
                                <i class="bi bi-6-square"></i>Behavioral Change Coaching
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Desna strana - Sadržaj -->
                <div class="col-lg-6 biggest-font">
                    <div class="tab-content  pt-0 mt-0">
                        <div class="tab-pane fade show active" id="tab-1">
                            <h3 class="text-start"><i class="bi bi-1-square text-primary"></i> Strong Educational Foundation</h3>
                            <p class="fw-normal text-start">
                                I hold both a Bachelor’s and Master’s degree in Kinesiology, graduating summa cum laude. My
                                Master’s degree was earned at a top R1 research university, where everything is grounded in
                                evidence-based practice. In addition, I hold 8 professional certifications and bring over 11 years
                                of experience working with clients of all ages and backgrounds. I’m not just a “gym buddy” — I
                                provide expert guidance, tailored programs, and results-driven coaching that goes beyond
                                casual workouts.
                            </p>
                        </div>

                        <div class="tab-pane fade" id="tab-2">
                            <h3 class="text-start"><i class="bi bi-2-square text-primary"></i> Medical Background Applied to Fitness</h3>
                            <p class="fw-normal text-start">
                                My foundation in physical therapy and rehabilitation began in vocational medical high school in
                                Serbia, where I gained valuable hands-on experience through multiple internships. I have
                                worked with older adults, individuals with disabilities, and athletes, applying my medical
                                knowledge to help clients safely improve movement and heal from various conditions. I am also
                                certified as a Physical Activity and Public Health Specialist through ACSM, enabling me to work
                                safely with individuals who have chronic diseases or health conditions.
                            </p>
                        </div>

                        <div class="tab-pane fade" id="tab-3">
                            <h3 class="text-start"><i class="bi bi-3-square text-primary"></i> Pain Management &amp; Corrective Exercise</h3>
                            <p class="fw-normal text-start">
                                I specialize in identifying and addressing movement imbalances. With my NeuroKinetic Therapy
                                (NKT) certification, I help clients correct dysfunctional movement patterns, reduce pain, and
                                restore optimal function. My approach blends corrective exercise with functional training,
                                allowing clients not only to recover but also to perform better long term.
                            </p>
                        </div>

                        <div class="tab-pane fade" id="tab-4">
                            <h3 class="text-start"><i class="bi bi-4-square text-primary"></i> Stretching &amp; Mobility Expertise</h3>
                            <p class="fw-normal text-start">
                                As a certified Flexologist and dedicated yogi, I bring both professional training and personal
                                practice to help clients improve flexibility and mobility. I guide them through assisted and active
                                PNF stretching techniques that restore range of motion, enhance performance, and reduce the
                                risk of injury. PNF stretching is safe and highly effective, designed to maximize each stretch
                                efficiently. My passion for movement ensures every client moves more efficiently, feels
                                balanced, and experiences improved function in daily life and sport.
                            </p>
                        </div>

                        <div class="tab-pane fade" id="tab-5">
                            <h3 class="text-start"><i class="bi bi-5-square text-primary"></i> Athlete’s Perspective</h3>
                            <p class="fw-normal text-start">
                                I come from an athletic background, having played college basketball and trained under some
                                of Serbia’s top strength and conditioning coaches. I was lucky in life to work with the best S&amp;C
                                coaches as an athlete and learn from the highly recognized experts in my field. This unique
                                experience as both an athlete and coach allows me to understand the mental and physical
                                demands of training. I know how to dose training effectively and create sport-specific programs
                                so athletes can move more efficiently during competition and practice. I apply this same
                                approach to help clients reach their full potential, whether in sport, training, or daily
                                performance.
                            </p>
                        </div>

                        <div class="tab-pane fade" id="tab-6">
                            <h3 class="text-start"><i class="bi bi-6-square text-primary"></i> Behavioral Change Coaching</h3>
                            <p class="fw-normal text-start">
                                Sustainable results go beyond workouts — they require lasting behavior change. I use evidence-
                                based strategies such as goal setting, motivation, problem-solving, reinforcement, and self-
                                monitoring. I apply these methods with clients to build healthier habits, reduce sedentary time,
                                and stay consistent with fitness and nutrition goals. My approach helps clients not just
                                transform their bodies, but also reshape their lifestyle for long-term success.
                            </p>
                        </div>
                    </div>
                    <div class="d-flex justify-content-around mt-4">
                        <img src="{{asset("img/education1.png")}}" class="img-fluid" alt="">
                        <img src="{{asset("img/education2.png")}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </section>


    <!-- Testimonials Section -->
    <section id="testimonials" class="testimonials section dark-background">

        <img src="{{asset("/img/rew.png")}}" class="testimonials-bg" alt="">

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="swiper init-swiper">
                <script type="application/json" class="swiper-config">
                    {
                      "loop": true,
                      "speed": 600,
                      "autoplay": {
                        "delay": 5000
                      },
                      "slidesPerView": "auto",
                      "pagination": {
                        "el": ".swiper-pagination",
                        "type": "bullets",
                        "clickable": true
                      }
                    }
                </script>
                <div class="swiper-wrapper">

                    <div class="swiper-slide">
                        <div class="testimonial-item">
                            <img src="{{asset("img/user.png")}}" class="testimonial-img" alt="Testimonial from Robert Juhas">
                            <h3>Robert Juhas</h3>
                            <h4>Client</h4>
                            <div class="stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p>
                                <i class="bi bi-quote quote-icon-left"></i>
                                <span>I've been training with him for three months now, and the results are incredible! He always knows how to motivate me and adjust the workouts to my level. He's professional, patient, and always in a great mood.</span>
                                <i class="bi bi-quote quote-icon-right"></i>
                            </p>
                        </div>
                    </div><!-- End testimonial item -->

                    <div class="swiper-slide">
                        <div class="testimonial-item">
                            <img src="{{asset("img/user.png")}}" class="testimonial-img" alt="Testimonial from Ryan Mitchell">
                            <h3>Ryan Mitchell</h3>
                            <h4>Client</h4>
                            <div class="stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p>
                                <i class="bi bi-quote quote-icon-left"></i>
                                <span>I’ve trained with him for a few months, and honestly, it’s been a game changer. Every session pushes me just enough to get better without feeling overwhelmed. He’s super knowledgeable, motivating, and actually cares about your progress.</span>
                                <i class="bi bi-quote quote-icon-right"></i>
                            </p>
                        </div>
                    </div><!-- End testimonial item -->

                    <div class="swiper-slide">
                        <div class="testimonial-item">
                            <img src="{{asset("img/user.png")}}" class="testimonial-img" alt="Testimonial from Jake Thompson">
                            <h3>Jake Thompson</h3>
                            <h4>Coworkers</h4>
                            <div class="stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p>
                                <i class="bi bi-quote quote-icon-left"></i>
                                <span>I’ve worked with him for a while, and I can honestly say he’s one of the most dedicated trainers I know. Always professional, always learning, and truly passionate about helping people reach their goals. It’s inspiring to see how much effort he puts into every client.</span>
                                <i class="bi bi-quote quote-icon-right"></i>
                            </p>
                        </div>
                    </div><!-- End testimonial item -->

                    <div class="swiper-slide">
                        <div class="testimonial-item">
                            <img src="{{asset("img/user.png")}}" class="testimonial-img" alt="Testimonial from Emily Parker">
                            <h3>Emily Parker</h3>
                            <h4>Client</h4>
                            <div class="stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p>
                                <i class="bi bi-quote quote-icon-left"></i>
                                <span>I started training with him after a back injury, and I was honestly scared to work out again. He created a personalized program that helped me regain strength and confidence step by step. Now my back feels stronger than ever, and I finally enjoy exercising again.</span>
                                <i class="bi bi-quote quote-icon-right"></i>
                            </p>
                        </div>
                    </div><!-- End testimonial item -->

                    <div class="swiper-slide">
                        <div class="testimonial-item">
                            <img src="{{asset("img/user.png")}}" class="testimonial-img" alt="Testimonial from Samantha Reed">
                            <h3>Samantha Reed</h3>
                            <h4>Client</h4>
                            <div class="stars">
                                <i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i><i class="bi bi-star-fill"></i>
                            </div>
                            <p>
                                <i class="bi bi-quote quote-icon-left"></i>
                                <span>I started working with him to prepare for my first fitness competition, and it was the best decision I could’ve made. He pushed me beyond my limits, kept me disciplined, and supported me every step of the way. Thanks to his guidance, I felt confident and in the best shape of my life on stage</span>
                                <i class="bi bi-quote quote-icon-right"></i>
                            </p>
                        </div>
                    </div><!-- End testimonial item -->

                </div>
                <div class="swiper-pagination"></div>
            </div>

        </div>

    </section><!-- /Testimonials Section -->

    <!-- Portfolio Section -->
    <section id="gallery" class="gallery section light-background bg-white">

        <!-- Section Title -->
        <div class="container pb-0 mb-0 section-title " data-aos="fade-up">
            <h2>Gallery</h2>
            <p><span>Explore My&nbsp;</span> <span class="description-title">Gallery</span></p>



            <div class="swiper init-swiper">
                <script type="application/json" class="swiper-config">
                    {
                        "loop": true,
                        "speed": 600,
                        "autoplay": {
                            "delay": 5000
                        },
                        "slidesPerView": "auto",
                        "centeredSlides": true,
                        "pagination": {
                            "el": ".swiper-pagination",
                            "type": "bullets",
                            "clickable": true
                        },
                        "breakpoints": {
                            "320": {
                                "slidesPerView": 1,
                                "spaceBetween": 0
                            },
                            "768": {
                                "slidesPerView": 3,
                                "spaceBetween": 20
                            },
                            "1200": {
                                "slidesPerView": 5,
                                "spaceBetween": 20
                            }
                        }
                    }
                </script>
                <div class="swiper-wrapper align-items-center">
                    <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                                 href="{{asset("img/gallery/gallery-1.jpg")}}"><img
                                src="{{asset("img/gallery/gallery-1.jpg")}}" class="img-fluid"
                                alt="gallery image 1" title="gallery image 1" loading="lazy"></a>
                    </div>
                    <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                                 href="{{asset("img/gallery/gallery-2.jpg")}}"><img
                                src="{{asset("img/gallery/gallery-2.jpg")}}" class="img-fluid"
                                alt="gallery image 2" title="gallery image 2" loading="lazy"></a>
                    </div>
                    <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                                 href="{{asset("img/gallery/gallery-3.jpg")}}"><img
                                src="{{asset("img/gallery/gallery-3.jpg")}}" class="img-fluid"
                                alt="gallery image 3" title="gallery image 3" loading="lazy"></a>
                    </div>
                    <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                                 href="{{asset("img/gallery/gallery-4.jpg")}}"><img
                                src="{{asset("img/gallery/gallery-4.jpg")}}" class="img-fluid"
                                alt="gallery image 4" title="gallery image 4" loading="lazy"></a>
                    </div>

                    <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                                 href="{{asset("img/gallery/gallery-5.jpg")}}"><img
                                src="{{asset("img/gallery/gallery-5.jpg")}}" class="img-fluid"
                                alt="gallery image 5" title="gallery image 5" loading="lazy"></a>
                    </div>
                    <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                                 href="{{asset("img/gallery/gallery-6.jpg")}}"><img
                                src="{{asset("img/gallery/gallery-6.jpg")}}" class="img-fluid"
                                alt="gallery image 6" title="gallery image 6" loading="lazy"></a>
                    </div>
                    <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                                 href="{{asset("img/gallery/gallery-4.jpg")}}"><img
                                src="{{asset("img/gallery/gallery-4.jpg")}}" class="img-fluid"
                                alt="gallery image 4" title="gallery image 4" loading="lazy"></a>
                    </div>
                    <div class="swiper-slide"><a class="glightbox" data-gallery="images-gallery"
                                                 href="{{asset("img/gallery/gallery-5.jpg")}}"><img
                                src="{{asset("img/gallery/gallery-5.jpg")}}" class="img-fluid"
                                alt="gallery image 5" title="gallery image 5" loading="lazy"></a>
                    </div>

                </div>
                <br>
                <div class="swiper-pagination"></div>
            </div>

        </div>

    </section><!-- /Portfolio Section -->


    <!-- Faq Section -->
    <section id="faq" class="faq section light-background">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>F.A.Q</h2>
            <p><span>Frequently Asked</span> <span class="description-title">Questions</span></p>
        </div><!-- End Section Title -->

        <div class="container">

            <div class="row justify-content-center">

                <div class="col-lg-10" data-aos="fade-up" data-aos-delay="100">

                    <div class="faq-container">

                        <div class="faq-item faq-active">
                            <h3>How long does it take to see the first visible results?</h3>
                            <div class="faq-content">
                                <p>The first visible results usually appear after 4 to 6 weeks of consistent training and a balanced diet. Of course, it depends on genetics, workout intensity, and discipline. The most important thing is not to give up — your body remembers every effort.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->

                        <div class="faq-item">
                            <h3>Do you recommend supplementation?</h3>
                            <div class="faq-content">
                                <p>Supplementation can be helpful, but it’s not necessary. If you have a balanced diet and get enough protein, you often don’t need additional products. Still, protein, creatine, or vitamins can be useful for supporting your goals and recovery.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->

                        <div class="faq-item">
                            <h3>What’s best for muscle recovery?</h3>
                            <div class="faq-content">
                                <p>The best muscle recovery comes from a combination of good sleep, enough protein intake, and proper hydration. Light stretching, massages, and rest days between workouts also help your muscles repair and grow.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->

                        <div class="faq-item">
                            <h3>How important is sleep for progress?</h3>
                            <div class="faq-content">
                                <p>Sleep is extremely important because the body recovers and releases growth hormones during rest. Lack of sleep slows muscle recovery and reduces energy levels. For optimal results, aim for 7–9 hours of sleep every night.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->

                        <div class="faq-item">
                            <h3>How often should I work out?</h3>
                            <div class="faq-content">
                                <p>For most people, training 3 to 5 times a week is ideal. This gives your body enough stimulation to progress while still allowing time to recover. It’s important to listen to your body and adjust the intensity to your fitness level.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->

                        <div class="faq-item">
                            <h3>What kind of nutrition do you recommend after a workout?</h3>
                            <div class="faq-content">
                                <p>After a workout, it’s best to have a meal rich in protein and complex carbs — for example, chicken with rice or eggs with oats. This combination helps rebuild muscle tissue and restores the energy you burned during exercise.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->

                        <div class="faq-item">
                            <h3>How can I motivate myself to start working out?</h3>
                            <div class="faq-content">
                                <p>The best way is to set realistic and achievable goals, like feeling better in your body or having more energy. Create a workout plan and track your progress. Surround yourself with supportive people and remind yourself why you started — motivation grows as you see results.</p>
                            </div>
                            <i class="faq-toggle bi bi-chevron-right"></i>
                        </div><!-- End Faq item-->

                    </div>

                </div><!-- End Faq Column-->

            </div>

        </div>

    </section><!-- /Faq Section -->

    <!-- Contact Section -->
    <section id="contact" class="contact section">

        <!-- Section Title -->
        <div class="container section-title" data-aos="fade-up">
            <h2>Contact</h2>
            <p><span>Feel Free To</span> <span class="description-title">Contact Me</span></p>
        </div><!-- End Section Title -->

        <div class="container" data-aos="fade-up" data-aos-delay="100">

            <div class="row gy-4">

                <div class="col-lg-5">

                    <div class="info-wrap">
                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="200">
                            <i class="bi bi-geo-alt flex-shrink-0"></i>
                            <div>
                                <h3>Address</h3>
                                <p>Chicago, IL 60660</p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="300">
                            <i class="bi bi-telephone flex-shrink-0"></i>
                            <div>
                                <h3>Mobile</h3>
                                <p>+1 7734103775</p>
                            </div>
                        </div><!-- End Info Item -->

                        <div class="info-item d-flex" data-aos="fade-up" data-aos-delay="400">
                            <i class="bi bi-envelope flex-shrink-0"></i>
                            <div>
                                <h3>E-mail</h3>
                                <p>vkeselj99@gmail.com</p>
                            </div>
                        </div><!-- End Info Item -->

                        <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d11862.33024802792!2d-87.67386067189118!3d41.98777148895935!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x880fd1997727ce19%3A0x3c347b30bd7092da!2z0KfQuNC60LDQs9C-LCDQmNC70LjQvdC-0LjRgSA2MDY2MCwg0KHRmNC10LTQuNGa0LXQvdC1INCU0YDQttCw0LLQtQ!5e0!3m2!1ssr!2srs!4v1761516119341!5m2!1ssr!2srs" frameborder="0" style="border:0; width: 100%; height: 270px;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                </div>

                <div class="col-lg-7" >
                    <form method="post" action="/contact" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
                        @if(session('success'))
                            <div class="alert alert-success">
                                {{ session('success') }}
                            </div>
                        @endif
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-6">

                                <label for="name-field" class="pb-2">Your Name</label>
                                <input type="text" name="name" id="name-field" class="form-control @error('name') border-1 is-invalid @enderror" >
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-6">
                                <label for="email-field" class="pb-2">Your Email</label>
                                <input type="email" class="form-control  @error('email') border-1 is-invalid @enderror" name="email" id="email-field" >
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="subject-field" class="pb-2">Subject</label>
                                <input type="text" class="form-control @error('subject') border-1 is-invalid @enderror" name="subject" id="subject-field" >
                                @error('subject')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-12">
                                <label for="message-field" class="pb-2">Message</label>
                                <textarea class="form-control @error('message') border-1 is-invalid @enderror" name="message" rows="10" id="message-field" ></textarea>
                                @error('message')
                                <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <div class="col-md-12 pt-3 text-center">
                                <button type="submit" >Send Message <i class="fa-solid fa-paper-plane"></i></button>

                            </div>
                        </div>
                    </form>

                </div><!-- End Contact Form -->

            </div>

        </div>

    </section><!-- /Contact Section -->

@endsection
