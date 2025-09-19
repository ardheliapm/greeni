<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Greeni Agro Konsultan</title>
    <link rel="icon" href="assets/logos/logo_sm.jpg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Hind:wght@300;400;500;600;700&family=Montserrat:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
</head>

<!-- Floating Social Icons -->
<div class="floating-icons">
  <a href="https://wa.me/6281233444135" target="_blank" class="whatsapp">
    <i class="bi bi-whatsapp"></i>
  </a>
  <a href="https://www.instagram.com/greeni.agro?igsh=MzAycXNvbTdlaWZz&utm_source=qr" target="_blank" class="instagram">
    <i class="bi bi-instagram"></i>
  </a>
</div>

<style>
  .floating-icons {
    position: fixed;
    bottom: 20px;
    right: 20px;
    display: flex;
    flex-direction: column;
    gap: 12px;
    z-index: 9999;
  }

  .floating-icons a {
    width: 50px;
    height: 50px;
    background-color: #25D366; /* default WA color */
    color: white;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 24px;
    box-shadow: 0 3px 8px rgba(0,0,0,0.3);
    transition: transform 0.2s ease, opacity 0.2s ease;
    text-decoration: none;
  }

  .floating-icons a.instagram {
    background-color: #E1306C; /* Instagram color */
  }

  .floating-icons a:hover {
    transform: scale(1.1);
    opacity: 0.9;
  }
</style>


<body>
    <header class="bg-white border-bottom sticky-top">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">

                <a class="navbar-brand d-flex align-items-center" href="#">
                    <img src="assets/logos/logo_sm.jpg" alt="Greeni Logo" style="width: 50px; height: auto;" class="me-2">
                    <h3 class="h4 mb-0 fw-bold montserrat">Greeni Agro Konsultan</h3>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse justify-content-end" id="navbarNav">
                    <ul class="navbar-nav">
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#profil">About Us</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#service">Our Business</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#portfolio">Portfolio</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#experience">Experience</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="/team.php">Our Team</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="#contacts">Contacts</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <main class="container my-3">
        <section id="slideshow" class="mb-5 p-2 text-white bg-opacity-75">
            <div id="carouselAuto" class="carousel slide" data-bs-ride="carousel">
                <div class="carousel-inner">
                    <div class="carousel-item active">
                    <img src="assets/carousel/crsl1.jpg" class="d-block w-100 mx-auto" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="assets/carousel/crsl2.jpg" class="d-block w-100 mx-auto" alt="...">
                    </div>
                    <div class="carousel-item">
                    <img src="assets/carousel/crsl3.jpg" class="d-block w-100 mx-auto" alt="...">
                    </div>
                </div>
                <button class="carousel-control-prev" type="button" data-bs-target="#carouselAuto" data-bs-slide="prev">
                    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Previous</span>
                </button>
                <button class="carousel-control-next" type="button" data-bs-target="#carouselAuto" data-bs-slide="next">
                    <span class="carousel-control-next-icon" aria-hidden="true"></span>
                    <span class="visually-hidden">Next</span>
                </button>
            </div>
        </section>

        <!-- <section id="profil" class="mb-5 bg-success p-2 text-white bg-opacity-90 bg-success bg-opacity-75"> -->

        <section id="profil" class="mb-5" data-aos="fade-right">
            <div class="row align-items-center g-4">
                <div class="col-md-9">
                    <h3 class="text-center fw-bold montserrat">About Greeni: Cultivating a Sustainable Future</h3>
                    <p class="custom-justify hind lh-lg">At Greeni, we believe that farming is more than just cultivation—it’s a commitment to the land, 
                        the environment, and future generations. Our mission is to create a world where agriculture thrives in perfect harmony with nature, 
                        ensuring that every seed planted today contributes to a healthier, more sustainable tomorrow.
                        As a forward-thinking agricultural solutions provider, we partner with farmers, agribusinesses, 
                        and community organizations to implement eco-friendly, innovative, and effective farming practices. 
                        Our expertise lies in developing sustainable strategies that not only enhance productivity but also preserve natural resources, 
                        protect biodiversity, and reduce environmental impact.</p>
                </div>
                <div class="col-md-3 d-flex justify-content-center align-items-center">
                    <img src="assets/logos/logo_sm.jpg" alt="sustain" class="p-2 shadow-sm" style="width: 180px; height: auto;">
                </div>
            </div>
        </section>

        <section id="commit" class="mb-5 bg-success text-white bg-opacity-75 p-4" data-aos="fade-left">
            <div class="row align-items-center g-4">
                <div class="col-md-4 text-center">
                    <img src="assets/bussiness/sustain.jpg" alt="sustain" class="img-fluid rounded shadow" style="max-width: 100%;">
                </div>
                <div class="col-md-8">
                    <h3 class="text-center fw-bold montserrat mb-3">Our Commitment: Transforming Agriculture with Innovation</h3>
                    <p class="lh-lg hind text-white">At Greeni, we don’t just offer services—we deliver impactful solutions designed for long-term success. 
                    Whether it’s:</p>
                    <ul class="lh-lg hind text-white">
                        <li class="text-white">Sustainable Farming Techniques – Enhancing soil health, reducing waste, and promoting regenerative agriculture.</li>
                        <li class="text-white">Eco-Conscious Solutions – Implementing water conservation strategies, organic farming methods, and renewable energy alternatives.</li>
                        <li class="text-white">Expert Consultancy – Providing industry-leading expertise and proof-of-concept validation for innovative agricultural projects.</li>
                    </ul>
                    <p class="lh-lg hind text-white">With a team of professional consultants and industry experts, we ensure that every idea is carefully analyzed, tested, and developed into a viable, 
                    results-driven project. At Greeni, we believe that every agricultural idea is a work of art—a vision that, when nurtured, has the power to transform the industry.</p>
                </div>
            </div>
        </section>

        <section id="commit2" class="mb-5" data-aos="zoom-in-up">
            <div class="row">
                <div class="col-md-12">
                    <h3 class="text-center fw-bold montserrat">A Greener tomorrow, built today</h3>
                    <p class="custom-justify hind lh-lg">Agriculture is the foundation of life, and at Greeni, we take pride in shaping a future where it not only sustains us 
                        but also protects, enriches, and restores the planet. We are dedicated to redefining modern farming, 
                        bridging the gap between innovation and sustainability, and creating a world where agriculture is as resilient as it is productive.
                        Join us in cultivating a better future—one where farming, technology, and sustainability go hand in hand. Let’s grow together</p>
                </div>
            </div>
        </section>

        <section id="service" class="mb-5 bg-success text-white bg-opacity-75 p-4" data-aos="fade-up">
            <h3 class="mb-4 text-center fw-bold montserrat text-white">Our Business</h3>
            <div class="row row-cols-1 row-cols-sm-2 row-cols-md-4 g-4">
                <div class="col" data-aos="zoom-in">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="assets/bussiness/conslt.jpg" class="card-img-top rounded-top" alt="Consulting Service">
                    <div class="card-body text-center">
                    <p class="card-text hind text-success fw-semibold">Consulting Service</p>
                    </div>
                </div>
                </div>
                <div class="col" data-aos="zoom-in" data-aos-delay="100">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="assets/bussiness/coco.jpg" class="card-img-top rounded-top" alt="Agriculture Product">
                    <div class="card-body text-center">
                    <p class="card-text hind text-success fw-semibold">Agriculture Product</p>
                    </div>
                </div>
                </div>
                <div class="col" data-aos="zoom-in" data-aos-delay="200">
                <div class="card h-100 border-0 shadow-sm">
                    <img src="assets/bussiness/seeds.jpg" class="card-img-top rounded-top" alt="Heritage Seeds and Plant">
                    <div class="card-body text-center">
                    <p class="card-text hind text-success fw-semibold">Heritage Seeds and Plant</p>
                    </div>
                </div>
                </div>
                <div class="col" data-aos="zoom-in" data-aos-delay="300">
                    <div class="card h-100 border-0 shadow-sm">
                        <img src="assets/bussiness/seeding.jpg" class="card-img-top rounded-top" alt="Sustainability Farming">
                        <div class="card-body text-center">
                        <p class="card-text hind text-success fw-semibold">Sustainability Farming</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="text-center mb-5">
            <a href="/export.php" class="btn btn-outline-success btn-lg export-link" data-aos="fade-up">
                View Our Export Capabilities<i class="bi bi-arrow-right-circle ms-2"></i>
            </a>
        </div>

        <section id="portfolio" class="mb-5" data-aos="fade-up">
            <h3 class="mb-4 text-center fw-bold montserrat">Our Portfolio</h3>
            <div class="row g-4">
                <div class="col-md-6" data-aos="fade-right">
                <div class="card h-100 shadow-sm border-0">
                    <img src="assets/portofolio/ukm.jpg" class="card-img-top" alt="KemenKop UKM and Kemendes">
                    <div class="card-body">
                    <h5 class="card-title montserrat">KemenKop UKM and Kemendes</h5>
                    <p class="card-text hind lh-lg text-justify">
                    Actively engaging with KemenKop UKM and Kemendes 
                    in strategic discussions to develop and strengthen the government's food security program for the next five years, 
                    focusing on sustainable solutions and impactful policies to enhance national food resilience.
                    </p>
                    </div>
                </div>
                </div>
                <div class="col-md-6" data-aos="fade-left">
                <div class="card h-100 shadow-sm border-0">
                    <img src="assets/portofolio/mds1.jpg" class="card-img-top" alt="MDS x Greeni">
                    <div class="card-body">
                    <h5 class="card-title montserrat">MDS x Greeni - Sukabumi</h5>
                    <p class="card-text hind lh-lg text-justify">
                        We have an important milestone ahead in our 2025 journey: 
                        a collaboration with MDS Coop and Garuda Food for sustainability Farming initiative for 
                        cassava and peanut cultivation. Our objective is to secure a supply of cassava and 
                        peanuts on the our proof-of-concept project to increase productivity by 25%, 
                        spanning 30-70 hectares in Sukabumi, West Java. 
                        The Greeni team will take the lead in optimizing our supply chain to align with 
                        the MDS Coop program in Indonesia while also expanding the Garuda Food program for peanuts.
                    </p>
                    </div>
                </div>
                </div>
                <div class="col-md-6 mx-auto" data-aos="zoom-in-up">
                <div class="card h-100 shadow-sm border-0">
                    <img src="assets/portofolio/undp2.jpg" class="card-img-top" alt="Consultancy Program">
                    <div class="card-body">
                    <h5 class="card-title montserrat">Consultancy Program</h5>
                    <p class="card-text hind lh-lg text-justify">
                    Provided consultancy for UNDP on sustainable cocoa farming and expert advisory services for GLG, 
                    Guidepoint, and VisasQ, empowering agriculture with innovative solutions for productivity and sustainability.
                    </p>
                    </div>
                </div>
                </div>
                <div class="col-md-6 mx-auto" data-aos="zoom-in-up">
                <div class="card h-100 shadow-sm border-0">
                    <img src="assets/portofolio/fermentedcocoa.jpg" class="card-img-top" alt="MJS x Greeni Agro Konsultan - Fermented Cocoa Project">
                    <div class="card-body">
                    <h5 class="card-title montserrat">MJS x Greeni Agro Konsultan - Fermented Cocoa Project</h5>
                    <p class="card-text hind lh-lg text-justify">
                Greeni Agro Konsultan is currently collaborating with PT. Mega Jaya Sampoerna (MJS) on a cocoa fermentation project located in Pasuruan, East Java. 
                This initiative aims to develop and implement best practices in cocoa fermentation, ensuring consistent quality and enhancing the overall value of Indonesian cocoa. 
                Through a combination of scientific methods and field-based expertise, the project is delivering premium-grade fermented cocoa with outstanding flavor profiles and high quality standards.
            </p>
        </div>
    </div>
</div>
<div class="col-md-6 mx-auto" data-aos="zoom-in-up">
  <div class="card h-100 shadow-sm border-0">
    <img src="assets/portofolio/ebisu.jpg" class="card-img-top" alt="PT Ebisu x Greeni Agro Konsultan – Combol Island">
    <div class="card-body">
      <h5 class="card-title montserrat">PT Ebisu x Greeni Agro Konsultan – Combol Island</h5>
      <p class="card-text hind lh-lg text-justify">
        Greeni Agro Konsultan is partnering with PT Ebisu to develop a sustainable agricultural initiative on Combol Island. 
        Our role focuses on conducting a feasibility study across 12 hectares of land, including comprehensive land assessments 
        through soil and water sampling. These analyses aim to determine land suitability and guide the selection of optimal crops. 
        As part of our agribusiness consultancy services, we provide commodity projection, agricultural strategy, and market linkage 
        by identifying potential offtakers for the future harvest.
      </p>
    </div>
  </div>
</div>


            </div>
        </section>

        <section id="experience" class="mb-5 bg-success text-white bg-opacity-75 p-4" data-aos="fade-up">
        <h3 class="mb-4 text-center fw-bold montserrat">Our Experience History of The Consultant</h3>
        <div class="row g-4">
            <div class="col-md-6" data-aos="fade-right">
            <div class="card h-100 shadow-sm border-0">
                <img src="assets/experience/pm.jpg" class="card-img-top" alt="Tobacco Industry">
                <div class="card-body">
                <h5 class="card-title montserrat">Tobacco Industry</h5>
                <p class="card-text hind lh-lg">Join a great team advancing sustainable tobacco and clove production through innovation, 
                achieving higher quality, disease-resistant crops, and expanded plantations.</p>
                </div>
            </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
            <div class="card h-100 shadow-sm border-0">
                <img src="assets/experience/beleaf2.jpg" class="card-img-top" alt="Horticulture and Tropical Fruit Industry">
                <div class="card-body">
                <h5 class="card-title montserrat">Horticulture and Tropical Fruit Industry</h5>
                <p class="card-text hind lh-lg">Implemented smart precision farming for horticultural and tropical crops, 
                integrating agroforestry and data modeling to optimize resources, reduce costs, and boost farmers' incomes.</p>
                </div>
            </div>
            </div>
            <div class="col-md-6" data-aos="fade-right">
            <div class="card h-100 shadow-sm border-0">
                <img src="assets/experience/cocoa.jpg" class="card-img-top" alt="Cocoa Industry">
                <div class="card-body">
                <h5 class="card-title montserrat">Cocoa Industry</h5>
                <p class="card-text hind lh-lg">Implemented a technology enabler for scalable precision cocoa farming, integrating optimal genetics, 
                agroforestry, and low-carbon practices to enhance productivity and quality.</p>
                </div>
            </div>
            </div>
            <div class="col-md-6" data-aos="fade-left">
            <div class="card h-100 shadow-sm border-0">
                <img src="assets/experience/hydro.jpg" class="card-img-top" alt="Hydro Crop and Fertigation System">
                <div class="card-body">
                <h5 class="card-title montserrat">Hydro Crop and Fertigation System</h5>
                <p class="card-text hind lh-lg">To evaluate the efficiency of irrigation and fertigation methods that impact yield production in hydroponic 
                            or soil-based greenhouse horticulture and to support an economic assessment, 
                            including recommendations for farmers on return on investment (ROI).</p>
                </div>
            </div>
            </div>
        </div>
        </section>

        <section id="partners" class="py-5 bg-light" data-aos="fade-up">
        <div class="container">
            <h3 class="mb-4 text-center montserrat fw-bold">Our Partners & Stakeholders</h3>


            <div class="row justify-content-center mb-4">
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in">
                    <img src="assets/stackholder/mds_logo.png" alt="MDS Coop" class="img-fluid" style="max-height: 160px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="100">
                    <img src="assets/stackholder/gf.png" alt="Garuda Food" class="img-fluid" style="max-height: 160px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="200">
                    <img src="assets/stackholder/UNDP_logo.png" alt="UNDP" class="img-fluid" style="max-height: 140px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="300">
                    <img src="assets/stackholder/brin.jpg" alt="BRIN" class="img-fluid" style="max-height: 120px;">
                </div>
            </div>

            <div class="row justify-content-center mb-4">
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in">
                    <img src="assets/stackholder/ub.png" alt="UB" class="img-fluid" style="max-height: 120px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="100">
                    <img src="assets/stackholder/ugm.png" alt="UGM" class="img-fluid" style="max-height: 120px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="200">
                    <img src="assets/stackholder/ebisu.png" alt="Ebisu" class="img-fluid" style="max-height: 120px;">
                </div>
               
            </div>


            <div class="row justify-content-center">
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in">
                    <img src="assets/stackholder/ymp.png" alt="Yayasan Merah Putih" class="img-fluid" style="max-height: 120px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="100">
                    <img src="assets/stackholder/agrowana.jpg" alt="Agro Wana Dwipa" class="img-fluid" style="max-height: 120px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="200">
                    <img src="assets/stackholder/reciki.jpg" alt="Reciki" class="img-fluid" style="max-height: 120px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="200">
                    <img src="assets/stackholder/mjs.jpg" alt="MJS" class="img-fluid" style="max-height: 120px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="300">
                    <img src="assets/stackholder/uyekayen.jpg" alt="Uyekayen" class="img-fluid" style="max-height: 120px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="400">
                    <img src="assets/stackholder/hanjaya.png" alt="CV Hanjaya" class="img-fluid" style="max-height: 120px;">
                </div>
                <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3" data-aos="zoom-in" data-aos-delay="400">
                    <img src="assets/stackholder/seasae.jpeg" alt="Sea Sae" class="img-fluid" style="max-height: 120px;">
                </div>

                <!-- Optional future logo -->
                <!-- <div class="col-6 col-md-3 d-flex align-items-center justify-content-center mb-3">
                    <img src="assets/glg.png" alt="GLG" class="img-fluid" style="max-height: 80px;">
            </div> -->
            </div>
        </div>
        </section>


    </main>

 <footer class="bg-success bg-opacity-75 border-top py-2 text-white">
        <div class="container mb-2">
            <section id="contacts">
                <div class="row">
                      <div class="col-md-6 mb-3">
                        <h5 class="fw-bold">Contact Us</h5>
                        <p class="mb-1 text-white"><i class="bi bi-telephone-fill text-white"></i> +62 812-3344-4135</p>
                        <p class="mb-1"><i class="bi bi-whatsapp text-white"></i> 
                            <a href="https://wa.me/6281233444135" class="text-white text-decoration-none"> +62 812-3344-4135</a>
                        </p>
                        <p class="mb-1"><i class="bi bi-envelope-fill text-white"></i>
                            <a href="mailto:admin@greeni.web.id" class="text-white text-decoration-none">admin@greeni.web.id</a> | 
                            <a href="mailto:commercial@greeni.web.id" class="text-white text-decoration-none">commercial@greeni.web.id</a>
                        </p>

                        <p class="mb-0"><i class="bi bi-globe text-white"></i> 
                            <a href="https://www.greeni.web.id" class="text-white text-decoration-none"> www.greeni.web.id</a>
                        </p>
                        <p class="mb-1"><i class="bi bi-linkedin text-white"></i> 
                            <a href="https://www.linkedin.com/company/pt-greeni-agro-konsultan" class="text-white text-decoration-none" target="_blank"> PT Greeni Agro Konsultan</a>
                        </p>
                        <p class="mb-1"><i class="bi bi-instagram text-white"></i> 
                            <a href="https://www.instagram.com/greeni.agro" class="text-white text-decoration-none" target="_blank"> @greeni.agro</a>
                        </p>
                        
                    </div>
                    <div class="col-md-6">
                        <h5 class="fw-bold">Offices</h5>
                        <p class="mb-0 text-white"><i class="bi bi-geo-alt-fill text-white"></i>Royal 55 Building, Sumur Welut, Kec. Lakarsantri, Surabaya, Jawa Timur 60215</p>
                    </div>
                </div>
                <div class="text-center mt-3">
                    <p class="mb-0 text-white">Copyright &copy; 2025 Greeni Agro Konsultan. All rights reserved.</p>
                </div>
            </section>
        </div>
    </footer>

   <!-- Floating Social Icons -->
<div class="floating-icons">
  <a href="https://wa.me/6281233444135" target="_blank" class="whatsapp">
    <i class="bi bi-whatsapp"></i>
  </a>
  <a href="https://www.instagram.com/greeni.agro" target="_blank" class="instagram">
    <i class="bi bi-instagram"></i>
  </a>
</div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
<script>
  AOS.init();
</script>
</body>
</html>
