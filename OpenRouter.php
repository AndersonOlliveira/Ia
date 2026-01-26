<?php

require_once __DIR__ . '/Env.php';
require_once __DIR__ . '/dompdf/autoload.inc.php';

ini_set('memory_limit', '128M');

use Dompdf\Dompdf;

$dompdf = new Dompdf();



# 
Env::load(__DIR__ . '/.env');
/**
 * Resumir um texto usando a API de Chat api ollama.
 *
 * @param string $texto          Texto completo que será resumido.
 * @param string $apiKey         Sua chave da API (ex.: "aB...")
 * @param string $model          Modelo a ser usado (gpt-oss:120b)
 * @param int    $maxTokens      Máximo de tokens na resposta (padrão: 150)
 * @return string|false          Resumo gerado ou false em caso de erro.
 */
# 150 ou 500 
// function resumirTexto($texto, $apiKey, $model = 'groq/compound', $maxTokens = 8192)
// function resumirTexto($texto, $apiKey, $model = 'arcee-ai/trinity-mini:free', $maxTokens = 2000)
function resumirTexto($texto, $apiKey, $model = 'xiaomi/mimo-v2-flash:free', $maxTokens = 1027)
{
    ini_set('max_execution_time', 0);
    //Monta o payload em PHP []
    $payload = [
        'model' => $model,
        'stream' => false,
        // "effort" => "high",
        'messages' => [
            [
                'role' => 'system',
                'content' => 'Você é um assistente que resume textos em português, mantendo as ideias principais e usando linguagem clara.'
            ],
            [
                'role' => 'user',
                'content' => 'Gerar um texto resumido com estas informações que seja claro e objetivo separado por topicos: de uma forma mas criatiava e ter uma apresentação melhor remover estes icones ' . $texto
            ]
        ],
        'temperature' => 1,


        'max_tokens' => $maxTokens,
    ];


    //Converte para JSON 
    $jsonPayload = json_encode($payload);
    if ($jsonPayload === false) {

        return false;
    }

    //Configura o cURL
    $ch = curl_init('https://openrouter.ai/api/v1/chat/completions');

    // Cabeçalhos necessários
    $headers = [
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    ];

    //cURL
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_VERBOSE, true);

    //  --------------------------------------------------------------
    $rawResponse = curl_exec($ch);
    $httpCode    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErrNo   = curl_errno($ch);
    $curlError   = curl_error($ch);
    curl_close($ch);



    #------------------------------------------------------------
    if ($curlErrNo) {

        error_log('cURL error (' . $curlErrNo . '): ' . $curlError);
        return false;
    }
    if ($httpCode !== 200) {
        error_log('API error (HTTP ' . $httpCode . '): ' . $rawResponse);
        return false;
    }

    // $linhas = explode("\n", trim($rawResponse));
    // $resumo = '';

    // foreach ($linhas as $linha) {
    //     $json = json_decode($linha, true);
    //     if (isset($json['message']['content'])) {
    //         $resumo .= $json['message']['content'];
    //     }
    // }

    // return trim($resumo);

    //JSON da resposta 
    // echo "<pre>";
    // print_r($rawResponse);

    $response = json_decode($rawResponse, true); /// 
    if ($response === null) {
        error_log('JSON decode error: ' . json_last_error_msg());
        return false;
    }


    // if (isset($response['choices'][0]['message']['content'])) {
    //     // Remove quebras de linha extras e espaços no início/fim
    //     $resumo = trim($response['choices'][0]['message']['content']);
    //     return $resumo;
    // }
    if (isset($response)) {
        return trim($response['choices'][0]['message']['content']);
    }

    // Caso a estrutura não seja a esperada
    error_log('Resposta inesperada da API: ' . $rawResponse);
    return false;
}

$apiKey = getEnv('API_KEY_OPEN_ROUTER');
$textoOriginal = " com base nas informações contidas a seguir, faça um resumo com as informações deste CPF, incluindo no final uma conclusão a respeito da reputação do portador do CPF apresentando um score com suas informações: \r\n 01 - CPF/CNPJ 35716580866 \r\n\r\n Nome Base proScore\r\n Nome Encontrado\tRENATO SILVEIRA DE MOURA\r\n\r\n Nome da Mãe\r\n Nome da Mãe\r\n MARIA INEZ SILVEIRA DE MOURA\r\n\r\n Telefone - Telefones Capturados\r\n Telefones Capturados\tAssinante\r\n 019-98168-0348\r\n 019-99695-3812\r\n 011-98212-1812\r\n 019-99999-9999\r\n 019-98170-7851\r\n 019-98181-8181\r\n 019-98282-8811\r\n 019-98842-3064\r\n 019-98160-7158\r\n 011-0000-0000\r\n 019-99220-2831\r\n 019-3937-7064\r\n 019-97180-9662\r\n 019-3808-3208\r\n ROBERTO APARECIDO MARCELINO\r\n 019-3834-2471\r\n JOSE ANTONIO LOPES\r\n 019-3837-3780\r\n BENEDICTO VICTORIANO DE MOURA\r\n 019-98228-0923\r\n\r\n Telefone - Telefones Celulares para o CPF/CNPJ\r\n Número do Celular\tNome do Assinante\tData de Atualização\r\n (019) 98160-7158\r\n RENATO SILVEIRA DE MOURA\r\n 05/02/2025\r\n (019) 98168-0348\r\n RENATO SILVEIRA DE MOURA\r\n 27/01/2025\r\n\r\n Data de Nascimento e Idade\r\n Data de Nascimento\tIdade\r\n 12/02/1987\r\n 38\r\n\r\n Renda Presumida\r\n Código da Faixa Salarial\tValor da Renda Presumida\tDescrição da Faixa\r\n 5\r\n 739.89\r\n de 01 a 02 salarios minimos\r\n\r\n E-mails para o Documento consultado\r\n E-mail\tData de Cadastro\r\n rsilvem@gmail.com\r\n 22/01/2019\r\n renato@proscore.com.br\r\n 23/05/2018\r\n renatosdemoura@yahoo.com.br\r\n 22/11/2017\r\n renatosdem@hotmail.com\r\n 22/11/2017\r\n renatosdem@bol.com.br\r\n 16/10/2014\r\n\r\n Síntese Cadastral Pessoa Física com Data\r\n Rua\tRUA ELISA SEMEGHINI POLTRONIERI\r\n Número\t131 - CASA\r\n Bairro\tNOVA JAGUARIUNA III\r\n Cidade\tJAGUARIUNA\r\n Estado\tSP\r\n CEP\t13919-476\r\n Telefone\t-\r\n Celular\t--\r\n Telefone Comercial\t-\r\n E-mail\t\r\n Data de Atualização\t14/11/2020\"";



// $url = 'https://proscore.com.br/cns/json.chp?progestor_prc=24&rde=2620&rdelja=134387&ctr=417039&srvcns=1&tcnscod=262936&tlidersinistrocrmmed=40139&tpsqnom=&tlidersinistroufmed=';
$url = 'https://proscore.com.br/cns/json.chp?progestor_prc=414&rde=2620&rdelja=134387&ctr=417039&srvcns=1&tcnscod=283091&tdatabase=&tdatnsc=&tcpfcnpj=00700009213';
$ch = curl_init($url); // Inicia a sessão cURL

curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);

if (curl_errno($ch)) {
    echo 'Erro cURL: ' . curl_error($ch);
} else {
    $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    if ($http_code == 200) {

        $dados = json_decode($response, true);

        // print_r($dados['registro']); 
    } else {
        echo "Erro na API: Código HTTP " . $http_code . "\n";
        echo "Resposta: " . $response . "\n";
    }
}
curl_close($ch);

$conteudo = '';
foreach ($dados['registro'] as $i => $texto) {
    foreach ($texto as $k => $j) {
        $conteudo .= $k . ": " . $j;
    }
}


$resumo = resumirTexto($conteudo, $apiKey);

// echo "<pre>";

// print_R($resumo);

if ($resumo !== false) {
    // echo " Resumo gerado: \n\n$resumo\n";
    $dompdf->loadHtml($resumo);
    $dompdf->setPaper('A4', 'landscape');
    $dompdf->render();
    $dompdf->stream();
} else {
    echo "Falha ao gerar o resumo. Verifique o log de erros.\n";
}
