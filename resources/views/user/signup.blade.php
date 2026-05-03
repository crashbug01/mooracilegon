<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Sign Up Page</title>
    <!-- bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous" />

    <!-- font family poppins -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Roboto+Slab:wght@100..900&display=swap"
        rel="stylesheet" />

    <!-- link to favicon -->
    <link rel="icon" href="{{ asset('assetadmin/asset/Lambang_Kota_Cilegon-removebg-preview.png') }}"
        type="image/x-icon" />

    <!-- css -->
    <style>
        html,
        body {
            font-family: "Poppins", serif;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            margin: 0;
        }

        #content {
            flex: 1;
            display: flex;
            align-items: center;
            /* Center content vertically */
            justify-content: center;
            /* Center content horizontally */
        }

        .contentWrapper {
            margin-top: 3rem;
            margin-bottom: 3rem;
            /* height: 30rem; */
            width: 60rem;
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

        #logoKotaCilegon {
            width: 20em;
            height: 20em;
        }

        #textContent {
            margin-top: 1.5rem;
            padding: 0 8rem;
            font-weight: 700;
            text-align: center;
        }

        #formSignUp-label {
            text-align: center;
        }

        #formSignUp-textSignUp {
            text-align: center;
        }

        .nav-link:hover {
            color: rgba(65, 188, 197, 1) !important;
        }

        #logo-dindikbud {
            width: 9rem;
            /* height: 2rem; */
        }

        @media (max-width: 1000px) {
            #navbar-imgWrapper {
                text-align: end;
            }

            #navbar {
                background-color: white;
            }

            /* #content { */
            /* margin-top: 1rem; */
            /* } */
            .contentWrapper {
                margin-top: 3rem;
                margin-bottom: 3rem;
                /* height: 30rem; */
                width: 21rem;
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

            #logoKotaCilegon {
                height: 8rem;
                width: 10rem;
                margin-top: 0;
            }

            #textContent {
                padding: 1rem;
                font-size: 1rem;
                margin-top: 0;
                margin-bottom: 0;
                font-weight: 700;
                text-align: center;

            }

            #logoKotaCilegonWrapper {
                margin-top: 0;
            }

            #content-contentss {
                padding: 0 1rem;
            }

            #footer-content-title {
                padding: 0 1rem;
            }

            #formSignUp-label {
                font-size: 1.3rem;
                font-weight: 700;
                margin-top: 0;
            }

            .form-floating {
                padding: 0 1rem;
            }

            #schoolName {
                margin-left: 1rem;
            }

            #email {
                margin-left: 1rem;
            }

            #password {
                margin-left: 1rem;
            }

            #formSignUp-buttonSignUp {
                margin-top: 1rem;
                justify-content: center;
            }

            #formSignUp-buttonSignUp-signUp {
                width: 50%;
            }
        }
    </style>
</head>

<body>
    <section id="navbar">
        <nav class="navbar navbar-expand-lg navbar-light" style="margin-top: 0">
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
                        <a class="nav-link active" href="/contact" style="font-weight: 500">KONTAK KAMI</a>
                    </li>
                    <li id="navbar-menusWrapper-masuk" class="nav-item">
                        <a class="nav-link active" href="/login" style="font-weight: 500">MASUK</a>
                    </li>
                    <li id="navbar-menusWrapper-daftar" class="nav-item">
                        <a class="nav-link active" href="/signup"
                            style="font-weight: 500; color: rgba(65, 188, 197, 1)">DAFTAR</a>
                    </li>
                </ul>
                <!-- </div> -->
            </div>
        </nav>
        <hr style="height: 5px; background-color: #ff4000; opacity: 0.75; margin-top: 0; margin-bottom: 0" />
    </section>
    <!-- <section id="content"> -->
    <section id="content"
        style="background-image: url('/landmark\ cilegon\ ke3.jpg'); background-repeat: no-repeat; background-position: center center; background-size: 100% 100%">
        <div class="container contentWrapper">
            <div class="row">
                <div class="col-md-6 d-flex flex-column align-items-center justify-content-center">
                    <div id="logoKotaCilegonWrapper" class="row">
                        <img id="logoKotaCilegon"
                            src="{{ asset('assetadmin/asset/Lambang_Kota_Cilegon-removebg-preview.png') }}"
                            alt="logoKotaCilegon" />
                    </div>
                    <div class="row">
                        <p id="textContent">DINAS PENDIDIKAN DAN KEBUDAYAAN KOTA CILEGON</p>
                    </div>
                </div>
                <div class="col-md-2"></div>
                <div id="formSignUp" class="col-md">
                    <div class="row">
                        <h2 id="formSignUp-label">DAFTAR</h2>
                    </div>
                    <div class="form-floating mt-3 mb-3 row">
                        <input type="text" class="form-control" id="floatingSchoolName"
                            placeholder="name@example.com" />
                        <label id="schoolName" for="floatingInput" style="color: black">Nama Sekolah</label>
                    </div>
                    <div class="form-floating mb-3 row">
                        <input type="email" class="form-control" id="floatingInput" placeholder="name@example.com" />
                        <label id="email" for="floatingInput" style="color: black">Email</label>
                    </div>
                    <div class="form-floating mb-4 row">
                        <input type="password" class="form-control" id="floatingPassword" placeholder="Password" />
                        <label id="password" for="floatingPassword" style="color: black">Password</label>
                    </div>
                    <div id="formSignUp-buttonSignUp" class="row" style="margin-top: 1rem">
                        <button id="formSignUp-buttonSignUp-signUp" type="button" class="btn btn-secondary">
                            <strong>Daftar</strong>
                        </button>
                    </div>
                    <div id="formSignUp-textSignUp" class="row" style="margin-top: 1rem">
                        <p>Sudah punya akun? <a href="/login">Masuk</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
        crossorigin="anonymous"></script>
    <script>
        document.getElementById('formSignUp-buttonSignUp-signUp').addEventListener('click', function () {
            window.location.href = '/2. loginPage/2. after layout/2. button login/loginPage.html';
            alert('akun anda berhasil dibuat')
        });
    </script>
</body>

</html>