<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Shaum Shiyan - Portfolio</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: system-ui, -apple-system, sans-serif;
            background: #0f0f17;
            color: #e0e0ff;
            line-height: 1.6;
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 0 20px;
        }

        header {
            height: 100vh;
            min-height: 680px;
            display: flex;
            align-items: center;
            background: linear-gradient(135deg, #0f0f17 0%, #1a1a2e 100%);
        }

        .hero {
            text-align: center;
        }

        .foto {
            width: 180px;
            height: 180px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #6366f1;
            margin-bottom: 1.5rem;
            box-shadow: 0 0 30px rgba(99, 102, 241, 0.3);
        }

        h1 {
            font-size: 3.5rem;
            margin-bottom: 0.5rem;
            background: linear-gradient(90deg, #a78bfa, #6366f1);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .tagline {
            font-size: 1.4rem;
            color: #a0a0ff;
            margin-bottom: 2rem;
        }

        .social a {
            color: #e0e0ff;
            font-size: 1.8rem;
            margin: 0 10px;
            transition: all 0.3s;
            display: inline-block;
        }

        .social a:hover {
            color: #6366f1;
            transform: translateY(-4px);
        }

        section {
            padding: 100px 0;
        }

        h2 {
            text-align: center;
            font-size: 2.8rem;
            margin-bottom: 3rem;
            color: #c4c4ff;
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));
            gap: 2rem;
        }

        .card {
            background: #1a1a2e;
            padding: 2rem;
            border-radius: 16px;
            border: 1px solid #2a2a40;
            transition: all 0.3s;
        }

        .card:hover {
            transform: translateY(-8px);
            border-color: #6366f1;
            box-shadow: 0 20px 40px rgba(99, 102, 241, 0.12);
        }

        .card h3 {
            color: #a78bfa;
            margin-bottom: 1rem;
        }

        footer {
            text-align: center;
            padding: 3rem 0;
            color: #606080;
            border-top: 1px solid #2a2a40;
        }

        @media (max-width: 640px) {
            h1 {
                font-size: 2.8rem;
            }

            .foto {
                width: 140px;
                height: 140px;
            }
        }
    </style>
</head>

<body>

    <header>
        <div class="container hero">
            <img src="https://farmasi.mipa.unsri.ac.id/wp-content/uploads/2025/09/Shaum-Shiyan_2025-819x1024.jpeg" alt="Foto kamu" class="foto">
            <h1>Shaum Shiyan</h1>
            <div class="tagline">Pharmaceutical Sciences • Pharmaceutical Biology</div>

            <div class="social">
                <a href="https://www.instagram.com/alfarmis" target="_blank"><i class="fab fa-instagram"></i></a>
                <a href="https://scholar.google.com/citations?user=EqMyfKYAAAAJ&hl=id" target="_blank"><i class="fas fa-graduation-cap"></i></a>
                <a href="mailto:andi@example.com"><i class="fas fa-envelope"></i></a>
                <a href="https://www.scopus.com/authid/detail.uri?authorId=57204864081" target="_blank"><i class="fas fa-book"></i></a>
                <a href="https://orcid.org/0000-0002-8817-0658" target="_blank"><i class="ai ai-orcid"></i></a>
            </div>
        </div>
    </header>

    <section id="tentang">
        <div class="container" style="text-align: justify;">
            <h2>About Me</h2>
            <div class=" grid">
                <div class="card">
                    <h3>Education</h3>
                    <p>Obtained academic and professional training in Pharmacy from Universitas Gadjah Mada, including a Bachelor’s degree (2008), Apothecary Professional certification (2009), Master’s degree (2011), and Doctoral degree. </p>
                </div>
                <div class="card">
                    <h3>Research Interest</h3>
                    <p text-align="justify">Phytopharmaceutical, Pharmaceutical Biology, Phytochemical, Medical and Health Science, Drug Delivery for Natural Product.</p>
                </div>
                <div class="card">
                    <h3>Publication</h3>
                    <p text-align="justify">Has authored and co-authored more than 25 scientific publications in international and national peer-reviewed journals, focusing on phytopharmaceutical development, nanotechnology-based drug delivery systems, chemometrics analysis, and pharmaceutical formulation.</p>
                </div>
            </div>
        </div>
    </section>

    <footer>
        <p>© 2026 Shaum Shiyan</p>
    </footer>

</body>

</html>