<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">

  <title>Ensino de Genética e Evolução::Cladogramas Plantas</title>
  <meta content="" name="descriptison">
  <meta content="" name="keywords">

  <!-- Favicons -->
  <link href="img/favicon.png" rel="icon">
  <link href="img" rel="apple-touch-icon">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,600,600i,700,700i|Lato:400,300,700,900" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="assets/vendor/animate.css/animate.min.css" rel="stylesheet">
  <link href="assets/vendor/icofont/icofont.min.css" rel="stylesheet">
  <link href="assets/vendor/venobox/venobox.css" rel="stylesheet">

  <!-- Template Main CSS File -->
  <link href="assets/css/style.css" rel="stylesheet">

  <!-- =======================================================
  * Template Name: Amoeba - v2.0.0
  * Template URL: https://bootstrapmade.com/free-one-page-bootstrap-template-amoeba/
  * Author: BootstrapMade.com
  * License: https://bootstrapmade.com/license/
  ======================================================== -->

</head>
  <body>
<main>
    <div class="container-fluid" style="margin-top: 10px;">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th class="text-center">Filo/Apomorfia</th>
                        <th class="text-center" style="width: 10%;">Embrião multicelular</th>
                        <th class="text-center">Cutícula</th>
                        <th class="text-center">Ciclo de vida diplo e haplodiplobionte</th>
                        <th class="text-center">Lignina</th>
                        <th class="text-center" style="width: 15%;">Esporófito dominante com órgãos verdadeiros</th>
                        <th class="text-center">Tubo polínico e grão de pólen</th>
                        <th class="text-center">Xilema e floema secundários</th>
                        <th class="text-center">Óvulo e semente</th>
                        <th class="text-center">Elementos de vaso e do tubo crivado</th>
                        <th class="text-center">Flor com verticilo florais</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Algas</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                    </tr>
                    <tr>
                        <td>Bríofitas</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                    </tr>
                    <tr>
                        <td>Pteridófitas</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                    </tr>
                    <tr>
                        <td>Gimnospermas</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                    </tr>
                    <tr>
                        <td>Angiospermas</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                        <td class="text-center clicavel">0</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="row p-2">
            <div class="col-xl-9 mt-1">
                <canvas id="meu-canvas" class="col-md p-1 border"></canvas>
            </div>
            <div class="col-xl border mt-1">
                <div class="form-group mt-2">
                    <label for="optionSelect" id="optionLabel"></label>
                    <select id="optionSelect" key="" class="form-control"></select>
                </div>
                <hr>
                <div class="row m-2 justify-content-between">
                    <span>Acertos: <strong id="acertos">0</strong></span>
                    <span>Erros: <strong id="erros">0</strong></span>
                </div>
                <hr>
                <div class="alert alert-primary" id="alert" role="alert">
                Escolha uma característica como apomorfia.
                </div>
                <div id="imagens"></div>
            </div>
        </div>
    </div>
</main>
    <!-- ======= Footer =======-->
    <?php require_once "./includes/footer.php";   ?>
  <!-- End #footer -->

  <a href="#" class="back-to-top"><i class="icofont-simple-up"></i></a>
    <!-- JavaScript (Opcional) -->
    <!-- jQuery primeiro, depois Popper.js, depois Bootstrap JS -->
    <script src="assets/vendor/jquery/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.3/umd/popper.min.js" integrity="sha384-ZMP7rVo3mIykV+2+9J3UJ46jBk0WLaUAdn689aCwoqbBJiSnjAK/l8WvCWPIPm49" crossorigin="anonymous"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.1.3/js/bootstrap.min.js" integrity="sha384-ChfqqxuZUCnJSK3+MXmPNIyE6ZbWh2IMqE241rYiqJxyMiZ6OW/JmZQ5stwEULTy" crossorigin="anonymous"></script>
    <script>
        var respostas=[
                    {option: 0, label: "Embrião Multicelular", input: "card1", imgs: [0,1]},
                    {option: 1, label: "Cutícula", input: "card2", imgs: [2]},
                    {option: 2, label: "Ciclo de Vida: Diplobionte e Haplodiplobionte", input: "card3", imgs: [3,4]},
                    {option: 3, label: "Lignina", input: "card4", imgs: [5]},
                    {option: 4, label: "Esporófito Dominante com orgãos verdadeiros", input: "card5", imgs: [6,7]},
                    {option: 5, label: "Tubo polínico e grão de polén", input: "card6", imgs: [8]},
                    {option: 6, label: "Xilema e Floema secundários", input: "card7", imgs: [9]},
                    {option: 7, label: "Óvolo e Semente", input: "card8", imgs: [10,11]},
                    {option: 8, label: "Elementos de vaso e do tubo crivado", input: "card9", imgs: [12]},
                    {option: 9, label: "Flor com verticilos florais", input: "card10", imgs: [13,14]}
                ],
                _url= "./img/cladogramas/plantas",
                _src= _url+"/full.png";

        const positions = {
            blocos : [
                //{x: 0,   y: 10,   altura: 100, largura: 100},
                {x: 266, y: 535, altura: 55, largura: 70},
                {x: 374, y: 465, altura: 42, largura: 55},
                {x: 438, y: 430, altura: 55, largura: 65},
                //{x: 198, y: 2,   altura: 108, largura: 100},
                {x: 510, y: 366, altura: 45, largura: 55},
                {x: 572, y: 338, altura: 38, largura: 48},
                //{x: 353, y: 2,   altura: 108, largura: 100},
                {x: 605, y: 278, altura: 32, largura: 48},
                {x: 655, y: 243, altura: 35, largura: 50},
                {x: 715, y: 210, altura: 40, largura: 45},
                //{x: 602, y: 2,   altura: 108, largura: 100},
                {x: 762, y: 160, altura: 38, largura: 45},
                {x: 820, y: 129,  altura: 38, largura: 45},
                //{x: 808, y: 2,   altura: 100, largura: 95}
            ],
            retangulos : [
                {x: 205, y: 520, altura: 25, largura: 135, blocos: 1},
                {x: 300, y: 448, altura: 25, largura: 135, blocos: 1},
                {x: 380, y: 405, altura: 25, largura: 135, blocos: 1},
                {x: 431, y: 340, altura: 25, largura: 135, blocos: 1},
                {x: 480, y: 313, altura: 25, largura: 135, blocos: 1},
                {x: 535, y: 250, altura: 25, largura: 135, blocos: 1},
                {x: 591, y: 220, altura: 25, largura: 135, blocos: 1},
                {x: 625, y: 190, altura: 25, largura: 135, blocos: 1},
                {x: 707, y: 140, altura: 25, largura: 135, blocos: 1},
                {x: 735, y: 110, altura: 25, largura: 135, blocos: 1},
            ]
        };

    </script>
    <script src="./assets/js/game.js"></script>
</body>
</html>