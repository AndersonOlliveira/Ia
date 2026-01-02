<?php
require_once __DIR__ . '/Env.php';

// ini_set('max_execution_time', 0);
Env::load(__DIR__ . '/.env');

// $apiKey = getenv('API_KEYY');

// $url = 'http://192.168.15.26:11434/api/chat';


// $payload = [
//     "model" => "llama3.1",
//     "messages" => [
//         [
//             "role" => "system",
//             "content" => "Simplificar "
//         ],
//         [
//             "role" => "user",
//             "content" => "com base nas informações contidas a seguir, faça um resumo com as informações deste CPF, incluindo no final uma conclusão a respeito da reputação do portador do CPF apresentando um score com suas informações: \r\n                            01 - CPF/CNPJ 35716580866 \r\n\r\n                            Nome Base proScore\r\n                            Nome Encontrado\tRENATO SILVEIRA DE MOURA\r\n\r\n                            Nome da Mãe\r\n                            Nome da Mãe\r\n                            MARIA INEZ SILVEIRA DE MOURA\r\n\r\n                            Telefone - Telefones Capturados\r\n                            Telefones Capturados\tAssinante\r\n                            019-98168-0348\r\n                            019-99695-3812\r\n                            011-98212-1812\r\n                            019-99999-9999\r\n                            019-98170-7851\r\n                            019-98181-8181\r\n                            019-98282-8811\r\n                            019-98842-3064\r\n                            019-98160-7158\r\n                            011-0000-0000\r\n                            019-99220-2831\r\n                            019-3937-7064\r\n                            019-97180-9662\r\n                            019-3808-3208\r\n                            ROBERTO APARECIDO MARCELINO\r\n                            019-3834-2471\r\n                            JOSE ANTONIO LOPES\r\n                            019-3837-3780\r\n                            BENEDICTO VICTORIANO DE MOURA\r\n                            019-98228-0923\r\n\r\n                            Telefone - Telefones Celulares para o CPF/CNPJ\r\n                            Número do Celular\tNome do Assinante\tData de Atualização\r\n                            (019) 98160-7158\r\n                            RENATO SILVEIRA DE MOURA\r\n                            05/02/2025\r\n                            (019) 98168-0348\r\n                            RENATO SILVEIRA DE MOURA\r\n                            27/01/2025\r\n\r\n                            Data de Nascimento e Idade\r\n                            Data de Nascimento\tIdade\r\n                            12/02/1987\r\n                            38\r\n\r\n                            Renda Presumida\r\n                            Código da Faixa Salarial\tValor da Renda Presumida\tDescrição da Faixa\r\n                            5\r\n                            739.89\r\n                            de 01 a 02 salarios minimos\r\n\r\n                            E-mails para o Documento consultado\r\n                            E-mail\tData de Cadastro\r\n                            rsilvem@gmail.com\r\n                            22/01/2019\r\n                            renato@proscore.com.br\r\n                            23/05/2018\r\n                            renatosdemoura@yahoo.com.br\r\n                            22/11/2017\r\n                            renatosdem@hotmail.com\r\n                            22/11/2017\r\n                            renatosdem@bol.com.br\r\n                            16/10/2014\r\n\r\n                            Síntese Cadastral Pessoa Física com Data\r\n                            Rua\tRUA ELISA SEMEGHINI POLTRONIERI\r\n                            Número\t131 - CASA\r\n                            Bairro\tNOVA JAGUARIUNA III\r\n                            Cidade\tJAGUARIUNA\r\n                            Estado\tSP\r\n                            CEP\t13919-476\r\n                            Telefone\t-\r\n                            Celular\t--\r\n                            Telefone Comercial\t-\r\n                            E-mail\t\r\n                            Data de Atualização\t14/11/2020\"\r\n              "
//         ],

//     ],

//     "stream" => false,
//     "keep_alive" => "1h",
//     "options" => [
//         "num_ctx" => 2048
//     ]
// ];

// $ch = curl_init($url);
// curl_setopt($ch, CURLOPT_POST, true);
// curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
// curl_setopt($ch, CURLOPT_HTTPHEADER, [
//     'Content-Type: application/json'
// ]);
// curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
// curl_setopt($ch, CURLOPT_TIMEOUT, 5000);

// $response = curl_exec($ch);

// if ($response == false) {
//     die('Erro cURL: ' . curl_error($ch));
// }

// curl_close($ch);

// $result = json_decode($response, true);
// echo "<pre>";
// // echo $result['message']['content'];

// print_r($result);
// echo 'meu response ' . $result['response'];


$texto = 'com base nas informações contidas a seguir, faça um resumo com as informações deste CPF, incluindo no final uma conclusão a respeito da reputação do portador do CPF apresentando um score com suas informações: \r\n                            01 - CPF/CNPJ 35716580866 \r\n\r\n                            Nome Base proScore\r\n                            Nome Encontrado\tRENATO SILVEIRA DE MOURA\r\n\r\n                            Nome da Mãe\r\n                            Nome da Mãe\r\n                            MARIA INEZ SILVEIRA DE MOURA\r\n\r\n                            Telefone - Telefones Capturados\r\n                            Telefones Capturados\tAssinante\r\n                            019-98168-0348\r\n                            019-99695-3812\r\n                            011-98212-1812\r\n                            019-99999-9999\r\n                            019-98170-7851\r\n                            019-98181-8181\r\n                            019-98282-8811\r\n                            019-98842-3064\r\n                            019-98160-7158\r\n                            011-0000-0000\r\n                            019-99220-2831\r\n                            019-3937-7064\r\n                            019-97180-9662\r\n                            019-3808-3208\r\n                            ROBERTO APARECIDO MARCELINO\r\n                            019-3834-2471\r\n                            JOSE ANTONIO LOPES\r\n                            019-3837-3780\r\n                            BENEDICTO VICTORIANO DE MOURA\r\n                            019-98228-0923\r\n\r\n                            Telefone - Telefones Celulares para o CPF/CNPJ\r\n                            Número do Celular\tNome do Assinante\tData de Atualização\r\n                            (019) 98160-7158\r\n                            RENATO SILVEIRA DE MOURA\r\n                            05/02/2025\r\n                            (019) 98168-0348\r\n                            RENATO SILVEIRA DE MOURA\r\n                            27/01/2025\r\n\r\n                            Data de Nascimento e Idade\r\n                            Data de Nascimento\tIdade\r\n                            12/02/1987\r\n                            38\r\n\r\n                            Renda Presumida\r\n                            Código da Faixa Salarial\tValor da Renda Presumida\tDescrição da Faixa\r\n                            5\r\n                            739.89\r\n                            de 01 a 02 salarios minimos\r\n\r\n                            E-mails para o Documento consultado\r\n                            E-mail\tData de Cadastro\r\n                            rsilvem@gmail.com\r\n                            22/01/2019\r\n                            renato@proscore.com.br\r\n                            23/05/2018\r\n                            renatosdemoura@yahoo.com.br\r\n                            22/11/2017\r\n                            renatosdem@hotmail.com\r\n                            22/11/2017\r\n                            renatosdem@bol.com.br\r\n                            16/10/2014\r\n\r\n                            Síntese Cadastral Pessoa Física com Data\r\n                            Rua\tRUA ELISA SEMEGHINI POLTRONIERI\r\n                            Número\t131 - CASA\r\n                            Bairro\tNOVA JAGUARIUNA III\r\n                            Cidade\tJAGUARIUNA\r\n                            Estado\tSP\r\n                            CEP\t13919-476\r\n                            Telefone\t-\r\n                            Celular\t--\r\n                            Telefone Comercial\t-\r\n                            E-mail\t\r\n                            Data de Atualização\t14/11/2020\"\r\n                }\r\n            ]\r\n        }\r\n    ]\r\n}';

$gen_ScoreAi = getEnv('API_KEY_MINISTRAL_agente');

$payLoad = [
    "model" => "mistral-large-latest",
    'agent_id' => 'ag_019b6f3ad3d974269b0fdc9cab5e363a',
    'inputs' => "Resuma este conteúdo:\n\n" . $texto
];

$ch = curl_init('https://api.mistral.ai/v1/conversations');

curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER  => [
        "Content-Type: application/json",
        "X-API-KEY: " . $gen_ScoreAi
    ],
    CURLOPT_POSTFIELDS => json_encode($payload),
]);

$response = curl_exec($ch);
curl_close($ch);



$data = json_decode($response, true);
echo "<pre>";

print_R($data);
$resumo = $data['outputs'][0]['content'][0]['text'];

echo $resumo;
