<?php

require_once __DIR__ . '/Env.php';

// ini_set('max_execution_time', 0);
Env::load(__DIR__ . '/.env');
/**
 * Resumir um texto usando a API de Chat Completion da OpenAI (ou Groq).
 *
 * @param string $texto          Texto completo que será resumido.
 * @param string $apiKey         Sua chave da API (ex.: "sk-...")
 * @param string $model          Modelo a ser usado (padrão: gpt-3.5-turbo)
 * @param int    $maxTokens      Máximo de tokens na resposta (padrão: 150)
 * @return string|false          Resumo gerado ou false em caso de erro.
 */
function resumirTexto($texto, $apiKey, $model = 'gpt-3.5-turbo', $maxTokens = 150)
{

    // 1️⃣ Monta o payload em PHP (array) -------------------------------------------------
    $payload = array(
        'model' => $model,
        'messages' => array(
            array(
                'role' => 'system',
                'content' => 'Você é um assistente que resume textos em português, mantendo as ideias principais e usando linguagem clara.'
            ),
            array(
                'role' => 'user',
                'content' => 'RESUMIR: ' . $texto
            )
        ),
        'temperature' => 0.5,
        'max_tokens' => $maxTokens
    );


    // 2️⃣ Converte para JSON -------------------------------------------------------------
    $jsonPayload = json_encode($payload);
    if ($jsonPayload === false) {
        // Falha na codificação JSON (pouco provável aqui)
        return false;
    }

    // 3️⃣ Configura o cURL ---------------------------------------------------------------
    $ch = curl_init('https://api.openai.com/v1/chat/completions');

    // Cabeçalhos necessários
    $headers = array(
        'Content-Type: application/json',
        'Authorization: Bearer ' . $apiKey
    );

    // Opções do cURL
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonPayload);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    // Opcional: debug da request/response (descomente se precisar)
    curl_setopt($ch, CURLOPT_VERBOSE, true);

    // Se o seu servidor tem problemas de verificação de certificado, pode usar:
    // curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false); // NÃO RECOMENDADO em produção

    // 4️⃣ Executa a chamada --------------------------------------------------------------
    $rawResponse = curl_exec($ch);
    $httpCode    = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $curlErrNo   = curl_errno($ch);
    $curlError   = curl_error($ch);
    curl_close($ch);

    // 5️⃣ Tratamento de erros ------------------------------------------------------------
    if ($curlErrNo) {
        // Erro na camada cURL (conexão, DNS, SSL, etc.)
        error_log('cURL error (' . $curlErrNo . '): ' . $curlError);
        return false;
    }

    echo "<pre>";
    echo "rawResponse";

    print_R($rawResponse);

    if ($httpCode !== 200) {
        // API retornou algo diferente de 200 OK
        error_log('API error (HTTP ' . $httpCode . '): ' . $rawResponse);
        return false;
    }

    // 6️⃣ Decodifica JSON da resposta ----------------------------------------------------
    $response = json_decode($rawResponse, true); // true → array associativo'


    if ($response === null) {
        error_log('JSON decode error: ' . json_last_error_msg());
        return false;
    }

    // 7️⃣ Extrai o texto resumido --------------------------------------------------------
    if (isset($response['choices'][0]['message']['content'])) {
        // Remove quebras de linha extras e espaços no início/fim
        $resumo = trim($response['choices'][0]['message']['content']);
        return $resumo;
    }

    // Caso a estrutura não seja a esperada
    error_log('Resposta inesperada da API: ' . $rawResponse);
    return false;
}

/* ---------------------------------------------------------------------------
   EXEMPLO DE USO
   --------------------------------------------------------------------------- */
$apiKey = getEnv('API_KEY_openAi');
$textoOriginal = <<<TXT
Lorem ipsum dolor sit amet, consectetur adipiscing elit. 
Suspendisse varius enim in eros elementum tristique. 
Duis cursus, mi quis viverra ornare, eros dolor interdum nulla, 
ut commodo diam libero vitae erat. Aenean faucibus nibh et justo 
cursus id rutrum lorem imperdiet. Nunc ut sem vitae risus tristique 
posuere.
TXT;

$resumo = resumirTexto($textoOriginal, $apiKey);

echo "<pre>";

print_r($resumo);

if ($resumo !== false) {
    echo "✅ Resumo gerado:\n\n$resumo\n";
} else {
    echo "❌ Falha ao gerar o resumo. Verifique o log de erros.\n";
}
