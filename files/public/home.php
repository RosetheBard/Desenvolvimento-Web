<!DOCTYPE html>
<html lang="pt-br">

<head>
    <!-- METADADOS -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Um site demonstrativo, simulando um acervo de cartas, feito por zixxi">


    <!-- LINKS -->
    <link rel="shortcut icon" href="../assets/Selo-btn.svg" type="image/x-icon">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-yEPZ7jP9S0QKiUQ0m3jjsO4ProIW7wvR9gXkI7JOGa2XVsw53Yke2bsdkBbjmmiX" crossorigin="anonymous">

    <link rel="stylesheet" href="../scss/css/main.css">


    <title>Home page</title>
</head>

<body class="container-fluid ">

    <div class="container">
        <header class="row">
            <nav class="navbar">
                <div class="container-fluid">
                    <a class="navbar-brand " href="#">Roseletters</a>
                    <form class="d-none d-md-flex" role="search">
                        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search" />
                        <button class="btn-lacre rounded" type="submit">Search</button>
                    </form>
                </div>
            </nav>
        </header>

        <main class="row text-center">
            <section class="container p-2 p-md-5 pb-3">
                <h1>Novas Cartas todos os dias</h1>
                <p>(esse website é meramente demonstrativo)</p>

                <img src="../assets/banner.svg" class="img-banner" alt="Uma coruja correio, marrom voando por uma região montanhosa">
            </section>
            <hr>
            <section>
                <div class="container p-2 p-md-5">

                    <div class="row d-flex justify-content-center p-2">
                        <div class="card d-flex flex-column flex-md-row letter-sides" style="max-width: 540px;">
                            <img src="../assets/selo.jpg" class="card-img-start d-none d-md-block w-25 object-fit-cover"
                                alt="Selo de cera vermelho-escuro em relevo com desenho de rosa e folhas.">
                            <div class="card-body letter-body">
                                <h4 class="card-title">O lobo da Artesã</h4>
                                <p class="card-text">Meu caro lobo... te dedico essa carta, de sua Artesã...</p>
                                <a href="letter.php" aria-label="Abrir página da carta"><img src="../assets/Selo-btn.svg" class="rounded-circle float-end"
                                        alt="Selo de cera vermelho-escuro em relevo com desenho de um R."></a>
                                <p class="card-text"><small>publicado 30/11/2026</small>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row d-flex justify-content-center p-2">
                        <div class="card d-flex flex-column flex-md-row letter-sides" style="max-width: 540px;">
                            <img src="../assets/selo.jpg" class="card-img-start d-none d-md-block w-25 object-fit-cover"
                                alt="Selo de cera vermelho-escuro em relevo com desenho de rosa e folhas.">
                            <div class="card-body letter-body">
                                <h4 class="card-title">O legado que recebi</h4>
                                <p class="card-text">Desculpe mas eu já escolhi... para minha mãe de sua Artesã</p>
                                <a href="#" aria-label="não funcional"><img src="../assets/Selo-btn.svg" class="rounded-circle float-end"
                                        alt="Selo de cera vermelho-escuro em relevo com desenho de um R."></a>
                                <p class="card-text"><small>publicado ../../..</small>
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="row d-flex justify-content-center p-2">
                        <div class="card d-flex flex-column flex-md-row letter-sides" style="max-width: 540px;">
                            <img src="../assets/selo.jpg" class="card-img-start d-none d-md-block w-25 object-fit-cover"
                                alt="Selo de cera vermelho-escuro em relevo com desenho de rosa e folhas.">
                            <div class="card-body letter-body">
                                <h4 class="card-title">Esse é o meu adeus</h4>
                                <p class="card-text">Da Artesã para quem encontrar essa carta...</p>
                                <a href="#" aria-label="não funcional"><img src="../assets/Selo-btn.svg" class="rounded-circle float-end"
                                        alt="Selo de cera vermelho-escuro em relevo com desenho de um R."></a>
                                <p class="card-text"><small>publicado ../../..</small>
                                </p>
                            </div>
                        </div>
                    </div>

                </div>
            </section>

        </main>

        <footer class="row">
            <small>feito por <a href="https://rosethebard.github.io/Portfolio/" class="link-acervo-claro">Zixxi
                    Dreamer</a></small>
        </footer>
    </div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-WyOxWvTyr1QaMPfiPJSv76iReVthorl5uWlFtZPyK0IEB0hGzo9y5Bp9mYanr8Bu"
        crossorigin="anonymous"></script>
</body>

</html>