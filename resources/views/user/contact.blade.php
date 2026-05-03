<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Contact Us Page</title>
    <!-- link bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <!-- icon bootstrap -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" />

    <!-- font family roboto slab -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Slab:wght@100..900&display=swap" rel="stylesheet" />

    <!-- font family poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Slab:wght@100..900&display=swap"
        rel="stylesheet" />

    <!-- link to favicon -->
    <link rel="icon" href="{{ asset('assetadmin/asset/Lambang_Kota_Cilegon-removebg-preview.png') }}"
        type="image/x-icon" />

    <!-- CSS -->
    <style>
        html,
        body {
            height: 100%;
            margin: 0;
            font-family: "Poppins", serif;
        }

        body {
            display: flex;
            flex-direction: column;
        }

        #navbar {
            background-color: white;
        }

        #content {
            flex: 1;
            /* margin-top: 7rem; */
            /* style="text-align: center; margin-top: 5rem;" */
            text-align: center;
            /* margin-top: 5rem; */
        }

        .contentWrapper {
            margin-top: 3rem;
            margin-bottom: 3rem;
            /* height: 30rem; */
            width: 500rem;
            /* width: 30rem; */
            background: transparent;
            border: 2px solid rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(20px);
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
            color: #fff;
            /* color: black; */
            border-radius: 10px;
            padding: 30px 40px;
            background-size: cover;
            background-position: center;
        }

        #content-title {
            font-size: 2em;
            margin-bottom: 1em;
            /* margin-top: 0; */
        }

        #content-title-subMain {
            font-size: 1rem;
            color: white;
        }

        #content-contents-address-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        #content-contents-address-text {
            font-size: 1rem;
        }

        #content-contents-address-detail {
            font-size: 0.75rem;
            padding: 0 3rem;
        }

        #content-contents-contact-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        #content-contents-contact-text {
            font-size: 1rem;
        }

        #content-contents-contact-detail1 {
            font-size: 0.75rem;
            margin-bottom: 0.75rem;
        }

        #content-contents-contact-detail2 {
            font-size: 0.75rem;
        }

        #content-contents-email-icon {
            font-size: 2.5rem;
            margin-bottom: 1rem;
        }

        #content-contents-email-text {
            font-size: 1rem;
        }

        #content-contents-email-detail1 {
            font-size: 0.75rem;
            margin-bottom: 0.75rem;
        }

        #content-contents-email-detail2 {
            font-size: 0.75rem;
        }

        /* #content-contents {
        padding: 0 12rem;
        margin-bottom: 1.50em;
      } */
        #content-contents-imgWrapper {
            padding-left: 2.5rem;
            padding-right: 1rem;
        }

        #content-contents-detailWrapper {
            padding-left: 2.5rem;
            padding-right: 2.5rem;
        }

        #imgLogo {
            height: 200px;
            width: 200px;
        }

        #content-button-button {
            border: none;
            border-radius: 20px;
            width: 10em;
            padding: 0.25em;
        }

        #footer {
            font-weight: 700;
        }

        #footer-content {
            background-color: black;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            /* Centers items vertically */
            text-align: center;
            /* Centers text within flex items */
            padding: 1rem 0;
            /* Optional padding for spacing */
        }

        #footer-content-title {
            padding: 0 32rem;
        }

        #footer-content-image-logo,
        #footer-content-title {
            color: white;
            margin: 0.5rem 0;
            /* Optional spacing between items */
            width: 100%;
            /* Ensure the elements take full width */
        }

        .nav-link:hover {
            color: rgba(65, 188, 197, 1) !important;
        }

        #logo-dindikbud {
            width: 9rem;
            /* height: 2rem; */
        }

        @media (max-width: 414px) {
            #navbar-imgWrapper {
                text-align: end;
            }

            /* #content { */
            /* margin-top: 2rem; */
            /* } */
            .contentWrapper {
                margin-top: 3rem;
                margin-bottom: 3rem;
                /* height: 30rem; */
                width: 20rem;
                /* width: 30rem; */
                background: transparent;
                border: 2px solid rgba(255, 255, 255, 0.2);
                backdrop-filter: blur(20px);
                box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
                color: #fff;
                /* color: black; */
                border-radius: 10px;
                padding: 30px 40px;
                background-size: cover;
                background-position: center;
            }

            #content-title {
                margin-top: 0;
                margin-bottom: 0.5em;
            }

            #content-title-subMain {
                padding: 0 1rem;
            }

            #content-contentss {
                padding: 0 1rem;
            }

            #content-contents-address-iconWrapper {
                border: none;
                border-radius: 50%;
            }

            #content-contents-address-icon {
                margin-bottom: 0.25rem;
            }

            #content-contents-contact-icon {
                margin-bottom: 0.25rem;
            }

            #content-contents-email-icon {
                margin-bottom: 0.25rem;
            }

            #content-contents-imgWrapper {
                padding-left: 0;
                padding-right: 0;
            }

            #content-contents-detailWrapper {
                margin-top: 1.5rem;
            }

            #imgLogo {
                text-align: center;
                height: 200px;
                width: 200px;
            }

            #footer-content-title {
                padding: 0 1rem;
            }

            /* #footer { */
            /* style="margin-top: 2rem;" */
            /* margin-top: 2rem; */
            /* } */
        }
    </style>
</head>

<body>
    <section id="navbar">
        <nav class="navbar navbar-expand-lg navbar-light">
            <div class="container">
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse"
                    data-bs-target="#navbarTogglerDemo02" aria-controls="navbarTogglerDemo02" aria-expanded="false"
                    aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div id="navbar-imgWrapper" class="col">
                    <a class="navbar-brand" href="#">
                        <img id="logo-dindikbud"
                            src="{{ asset('assetadmin/asset/logo_dindikbud-removebg-preview.png') }}" alt="Logo"
                            class="d-inline-block align-text-top" />
                    </a>
                </div>
                <!-- <div id="navbar-menusWrapper" class="col"> -->
                <ul class="nav justify-content-end navbar-nav collapse navbar-collapse" id="navbarTogglerDemo02">
                    <li id="navbar-menusWrapper-beranda" class="nav-item">
                        <a class="nav-link active" aria-current="page" href="/" style="font-weight: 500">BERANDA</a>
                    </li>
                    <li id="navbar-menusWrapper-informasi" class="nav-item">
                        <a class="nav-link active" href="/information" style="font-weight: 500">INFORMASI</a>
                    </li>
                    <li id="navbar-menusWrapper-kontakKami" class="nav-item">
                        <a class="nav-link active" href="/contact"
                            style="font-weight: 500; color: rgba(65, 188, 197, 1)">KONTAK KAMI</a>
                    </li>
                </ul>
                <!-- </div> -->
            </div>
        </nav>
        <hr style="height: 5px; background-color: #ff4000; opacity: 0.75; margin-top: 0; margin-bottom: 0" />
    </section>
    <section id="content"
        style="background-image: url('/landmark\ cilegon\ ke3.jpg'); background-size: 100% 100%; background-position: center center; background-repeat: no-repeat text-align: center; margin-top: 8rem;">
        <div class="container">
            <div class="row">
                <div id="content-title" class="col">
                    <div class="row">
                        <h2 id="content-title-main">
                            <strong> KONTAK KAMI </strong>
                        </h2>
                    </div>
                    <div class="row">
                        <p id="content-title-subMain">Hubungi kami dan beri tahu kami apa yang bisa kami bantu</p>
                    </div>
                </div>
            </div>
            <div id="content-contents" class="row">
                <div id="content-contents-address" class="col-md">
                    <div class="row">
                        <i id="content-contents-address-icon" class="bi bi-geo-alt-fill"></i>
                    </div>
                    <div class="row">
                        <h6 id="content-contents-address-text">ALAMAT</h6>
                    </div>
                    <div class="row">
                        <p id="content-contents-address-detail">Jl. Raya Bojonegara No.41, Jombang Wetan, Kec. Jombang,
                            Kota Cilegon, Banten 42411</p>
                    </div>
                </div>
                <div id="content-contents-contact" class="col-md">
                    <div class="row">
                        <i id="content-contents-contact-icon" class="bi bi-telephone-fill"></i>
                    </div>
                    <div class="row">
                        <h6 id="content-contents-contact-text">KONTAK</h6>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="row" style="margin-bottom: 0">
                                <p id="content-contents-contact-detail1">(0254) 374273</p>
                            </div>
                            <div class="row" style="margin-top: 0">
                                <p id="content-contents-contact-detail2">+62 81234 5678</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="content-contents-email" class="col-md">
                    <div class="row">
                        <i id="content-contents-email-icon" class="bi bi-envelope-fill"></i>
                    </div>
                    <div class="row">
                        <h6 id="content-contents-email-text">EMAIL</h6>
                    </div>
                    <div class="row">
                        <div class="col">
                            <div class="row" style="margin-bottom: 0">
                                <p id="content-contents-email-detail1">dindikbudCilegon@gmail.com</p>
                            </div>
                            <!-- <div class="row" style="margin-top: 0;">
                  <p id="content-contents-email-detail2">
                    +62 81234 5678
                  </p>
                </div> -->
                        </div>
                    </div>
                </div>
                <!-- <div id="content-contents-imgWrapper" class="col-md-2">
            <img id="imgLogo" src="/Lambang_Kota_Cilegon-removebg-preview.png"  alt="">
          </div>
          <div id="content-contents-detailWrapper" class="col-md-10">
            <p style="text-align: justify;">
              Pemetaan kebutuhan sarana dan prasarana pada SD dan SMP di Kota Cilegon bertujuan untuk memastikan kualitas pendidikan yang optimal. Langkah pertama adalah mengumpulkan data dari semua sekolah, termasuk jumlah siswa, jumlah kelas, dan kondisi fasilitas yang ada. Analisis kebutuhan dilakukan dengan menghitung rasio siswa per kelas dan mengidentifikasi kebutuhan khusus seperti laboratorium, fasilitas IT, dan aksesibilitas bagi siswa berkebutuhan khusus, sambil memastikan semua fasilitas memenuhi standar pemerintah. Selanjutnya, rencanakan dan anggarkan prioritas kebutuhan berdasarkan urgensi dan dampaknya. Estimasi biaya mencakup pembangunan, perbaikan, dan perawatan, dengan sumber dana dari APBD, bantuan pemerintah pusat, atau swasta. Implementasi melibatkan pengadaan dan pembangunan fasilitas sesuai rencana, dengan pengawasan berkala untuk memastikan kualitas dan kemajuan.
            </p>
          </div> -->
            </div>
        </div>
    </section>
    <section id="footer">
        <div class="container-fluid">
            <div id="footer-content" class="row">
                <div class="col text-center">
                    <div id="footer-content-image-logo">
                        <img src="{{ asset('assetadmin/asset/Lambang_Kota_Cilegon-removebg-preview.png') }}"
                            alt="kota cilegon" height="50" />
                    </div>
                    <div id="footer-content-title">DINAS PENDIDIKAN DAN KEBUDAYAAN KOTA CILEGON</div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
</body>

</html>