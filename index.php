<?php
$caminho = __DIR__ . "/contas_a_pagar.csv";



$dados = [];

if (($handle = fopen($caminho, "r")) !== FALSE) {

    
    $header = fgetcsv($handle, 1000, ";");

    while (($data = fgetcsv($handle, 1000, ";")) !== FALSE) {
        
   
   
    $dados[] = [
            'dataven' => $data[3],
        ];

    }

    fclose($handle);

    echo "<pre>";

    foreach ($dados as $dado) {
       

       
        $dataven = $dado['dataven'];

        $datavenObj = new DateTime($dataven);
        // $dataFormatada2 = $datavenObj->format("d/m/Y");

        // if ( $dado['datapag'] >= $dado['dataven'] )  {
        //     echo "Falta pagar!";
        // }else{
        //     echo "Pagamento OK!";
        // }
        // echo "<pre>";
        print_r($datavenObj);
        exit;
    }


}

 
             // // Tratar campos NULL ou vazios
        // if ($datapag == '\N' || empty($datapag)) {
        //     $datapag = date("Y-m-d"); // usar a data atual se não pago
        // }

        // // Converter datas para timestamp
        // $ts_dataven = strtotime($dataven);
        // $ts_datapag = strtotime($datapag);

        // // Verificar se está em atraso
        // if ($ts_datapag > $ts_dataven) {
        //     $dias_atraso = ceil(($ts_datapag - $ts_dataven) / (60 * 60 * 24));

        //     echo "($numedoc) [$codifor - $nomefor] | [$valorve] - [$dias_atraso dias em atraso]<br>";
        // }

?>
 