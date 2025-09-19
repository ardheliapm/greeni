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
    <link href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <style>
        .team-photo img {
        width: 100%;
        max-width: 250px;
        border-radius: 50%;
        border: 5px solid white;
        }

        .team-member {
        padding: 40px 20px;
        border-radius: 12px;
        margin-bottom: 30px;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .team-member:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }

        .team-info ul {
        padding-left: 1.2rem;
        }

        .team-info ul li {
        margin-bottom: 5px;
        }

        @media (max-width: 768px) {
        .text-md-end {
            text-align: center !important;
        }
        }
    </style>
</head>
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
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="/">About Us</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="/">Our Business</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="/">Portfolio</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="/">Experience</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="/team.php">Our Team</a></li>
                        <li class="nav-item"><a class="nav-link text-dark hind lh-lg" href="/">Contacts</a></li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="container py-5">
    <h1 class="text-center mb-5">Meet Our Team </h1>

    <?php
    $team1 = [
        [
        "nama" => "Seno Apriyanto Cahyadi, S.P, M.P.",
        "posisi" => "Managing Director",
        "img" => "assets/team/seno.jpg",
        "pendidikan" => [
            "Magister Pertanian di Universitas Brawijaya Malang",
            "Sarjana Pertanian di Universitas Brawijaya Malang"
        ],
        "pengalaman" => [
            "PT. Mondelez International (2020-2024)",
            "HM Sampoerna (2013-2019)",
            "East west, Dupon and Bohan Food (2005-2012)"
        ]
        ],
        [
        "nama" => "Bhima A Diyanto. SIP, MIP",
        "posisi" => "Business Development Director",
        "img" => "assets/team/bhima.jpg",
        "pendidikan" => [
            "Magister Ilmu politik di Universitas Airlangga",
            "Sarjana Ilmu politik di Universitas Airlangga"
        ],
        "pengalaman" => [
            "CEO Reciki August (2019-Present)",
            "Commissioner PT. Oriplas Jaya Perkasa (2020-2024)",
            "County Director Common Seas (2019-2021)"
        ]
        ],
        [
        "nama" => "Gerry Umboh, S.E, M.B.A.",
        "posisi" => "Operational & Commercial Director",
        "img" => "assets/team/gerry.jpg",
        "pendidikan" => [
            "Master Of Business Administration di Nexford University USA",
            "Sarjana Ekonomi di Ciputra University Surabaya"
        ],
        "pengalaman" => [
            "PT GOTO Financial - Gojek Tokopedia (2022)",
            "HM Sampoerna (2013-2019)",
            "Pepsi Cola - 2012-2013"
        ]
        ],
        [
        "nama" => "Yuda Wasisto S.E.",
        "posisi" => "Senior Manager Operation",
        "img" => "assets/team/yuda.jpg",
        "pendidikan" => [
            "Bachelor degree of Economic Management (2003)"
        ],
        "pengalaman" => [
            "Farm Ops Manager - PT Mid Duta International (2023 - 2025)",
            "PPIC Leader  - YSQ International Pte Ltd (2019 - 2022)",
            "Agro Sustainability Program  - Philip Morris Indonesia (2013 - 2018)",
            "Planner - PT HM Sampoerna Tbk. (1995 - 2012)"
        ]
        ] ];

        foreach ($team1 as $index => $member) {
        $isOdd = $index % 2 === 0;
        $bgClass = $isOdd ? 'bg-success bg-opacity-75' : 'bg-light';
        $textClass = $isOdd ? 'text-white' : 'text-dark';
        $aos = $isOdd ? 'fade-right' : 'fade-left';
    
        echo "<div class='row align-items-center team-member rounded-4 p-4 mb-4 $bgClass' data-aos='$aos'>";
    
        echo "  <div class='col-md-4 text-center mb-3 mb-md-0'>";
        echo "    <img src='{$member['img']}' alt='{$member['nama']}' class='img-fluid rounded shadow' style='max-height: 250px;'>";
        echo "  </div>";
    
        echo "  <div class='col-md-8 $textClass'>";
        echo "    <h3 class='fw-bold $textClass'>{$member['nama']}</h3>";
        echo "    <p class='mb-1 $textClass'><strong>{$member['posisi']}</strong></p>";
    
        echo "    <p class='mb-1 $textClass'><strong>Education:</strong></p><ul>";
        foreach ($member['pendidikan'] as $edu) {
            echo "<li class='$textClass'>$edu</li>";
        }
        echo "</ul>";
    
        echo "    <p class='mb-1 $textClass'><strong>Experience:</strong></p><ul>";
        foreach ($member['pengalaman'] as $exp) {
            echo "<li class='$textClass'>$exp</li>";
        }
        echo "</ul>";
    
        echo "  </div>";
        echo "</div>";
    }

    ?>

<!-- 🔽 Judul dipasang di tengah -->
    <h2 class="text-center my-5 fw-bold text-success">Our Expertise</h2>

<?php
//Bagian Expertise
$team2 = [

        [
        "nama" => "Dr. Febria cahya indriani, SP, MP",
        "posisi" => "Breeding Expert",
        "img" => "assets/team/febri.jpg",
        "pendidikan" => [
            "Bachelor's Degree in Agronomy - Universitas Widya Gama, Malang, Indonesia (1997)",
            "Master's Degree in Plant Science - Universitas Brawijaya, Malang, Indonesia (2001), specialization in Plant Breeding",
            "Doctorate in Agricultural Sciences - Universitas Brawijaya, Malang, Indonesia (2017), specialization in Plant Breeding and Plant Biotechnology"
        ],
        "pengalaman" => [
            "2019 - Development of superior sweet potato varieties with high sugar, starch, and nutritional value, and resistance to biotic stress (Funding: DIPA)",
            "2020 - Development of superior varieties and cultivation technologies to improve sweet potato yields (Funding: DIPA)",
            "2021 - Development of superior varieties and cultivation technologies to improve sweet potato yields (Funding: DIPA)"
        ]

        ],
        
   

    [
        "nama" => "Ir. Hamzah Moch Baabud, ST",
        "posisi" => "Aquaculture Expertise",
        "img" => "assets/team/hamzah.png",
        "pendidikan" => [
            "Bachelor’s Degree in Mechanical Engineering – Universitas Merdeka Malang (1992–1996)"
        ],
        "pengalaman" => [
            "1996 – PT. Sanyo Cimanggis Jakarta (Engineer)",
            "1996–1997 – PT. Gramer Lampung (Engineer)",
            "1998–2000 – Rekanan PT. PAL Surabaya (Chief Division Project)",
            "2001–2002 – Project Manager, RS Islam II Surabaya",
            "2002–2007 – Director, PT. BSA Bogor",
            "2008–2012 – Leader & Researcher in Renewable Energy, Yayasan Kreasi Madani",
            "Speaker at seminars in Indonesia & Malaysia",
            "Expert Staff, Ministry of Environment (Renewable Energy & Sustainability)",
            "Consultant in Biogas, Water Fuel, Eco-Friendly Energy",
            "Expert in seaweed cultivation & processing (with Sucofindo)",
            "2012–Present – President Director, PT. Kappa Carrageenan Nusantara",
            "Advisor for Ministry of Industry (Seaweed processing sector)",
            "Advisor for Ministry of Maritime Affairs and Fisheries (Seaweed cultivation & processing)"
        ]
    ],
    [
        "nama" => "Dr. Catur Hermanto, SP, M.Sc, Ph.D",
        "posisi" => "Agriculture Expertise",
        "img" => "assets/team/catur.jpg",
        "pendidikan" => [
            "Ph.D. in Plant Pathology – University of the Philippines Los Baños",
            "Master’s in Plant Protection – Universitas Andalas, Padang",
            "Bachelor’s in Agronomy – Universitas Muhammadiyah Malang"
        ],
        "pengalaman" => [
            "1995–2022 – Researcher, Indonesian Agency for Agricultural Research and Development (IAARD)",
            "2006–2010 – Coordinator of Research, Balai Penelitian Tanaman Buah Tropika",
            "2006–2013 – Coordinator, International Research Collaborations",
            "2010–2013 – Head of Balai Penelitian Tanaman Buah Tropika",
            "2013–2016 – Head of BPTP Sumatera Utara",
            "2016–2020 – Head of Balai Penelitian Tanaman Sayuran",
            "2020–2022 – Head of BPTP Jawa Timur",
            "2022–Present – Principal Researcher, Research Center for Horticulture, BRIN",
            "115 papers, 89 cultivars & varieties, 19 patents & IPR"
        ]
        ],
        [
        "nama" => "Lali Rachmawati S.Si",
    "posisi" => "Information Systems & Business Expertise",
    "img" => "assets/team/laili.jpg",
    "pendidikan" => [
        "Bachelor of Science (Information Systems) – Institut Teknologi Sepuluh Nopember, Surabaya (2009–2013) | Cum Laude Honor; Thesis on Decision Support System & Big Data Analytics; Active in student leadership roles",
        "International Exchange Program (International Business Administration) – Dankook University, South Korea (2013) | Summa Cum Laude Honor; Focus on IT Global Industry and International Business Practices",
        "Professional Certifications (2021): Data Science – University of New Mexico; Human Rights, Poverty & Social Exclusion – Middlesex University; Supply Chain Technology & Systems – MIT"
    ],
    "pengalaman" => [
        "2025–Present – Co-Founder & CPO, Goodpass | Building transparent credit scoring solutions for underbanked populations in Southeast Asia",
        "2023–Present – Head of Operations PMO, Centratama Group | Leading Integrated Business Planning (IBP) and project portfolio management",
        "2022–2023 – Manager, Strategy & Planning, Grab | Oversaw business strategy and planning functions in South Jakarta",
        "2019–2022 – Philip Morris International | Senior Project Lead (Managed large-scale transformation projects in Asia); Senior Sustainability Lead (Led global sustainability projects globally); Sustainability Manager (Drove sustainability initiatives in Asia and Indonesia)",
        "2013–2017 – PT HM Sampoerna Tbk. | Coordinator, Sustainability Governance; Project Leader; Planning & Reporting Analyst",
        "2010–2012 – Earlier Roles & Internships"
    ]
    ],
];





    foreach ($team2 as $index => $member) {
        $isOdd = $index % 2 === 0;
        $bgClass = $isOdd ? 'bg-success bg-opacity-75' : 'bg-light';
        $textClass = $isOdd ? 'text-white' : 'text-dark';
        $aos = $isOdd ? 'fade-right' : 'fade-left';
    
        echo "<div class='row align-items-center team-member rounded-4 p-4 mb-4 $bgClass' data-aos='$aos'>";
    
        echo "  <div class='col-md-4 text-center mb-3 mb-md-0'>";
        echo "    <img src='{$member['img']}' alt='{$member['nama']}' class='img-fluid rounded shadow' style='max-height: 250px;'>";
        echo "  </div>";
    
        echo "  <div class='col-md-8 $textClass'>";
        echo "    <h3 class='fw-bold $textClass'>{$member['nama']}</h3>";
        echo "    <p class='mb-1 $textClass'><strong>{$member['posisi']}</strong></p>";
    
        echo "    <p class='mb-1 $textClass'><strong>Education:</strong></p><ul>";
        foreach ($member['pendidikan'] as $edu) {
            echo "<li class='$textClass'>$edu</li>";
        }
        echo "</ul>";
    
        echo "    <p class='mb-1 $textClass'><strong>Experience:</strong></p><ul>";
        foreach ($member['pengalaman'] as $exp) {
            echo "<li class='$textClass'>$exp</li>";
        }
        echo "</ul>";
    
        echo "  </div>";
        echo "</div>";
    }
    


    ?>
    </div>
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


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    AOS.init();
    </script>
</body>
</html>
