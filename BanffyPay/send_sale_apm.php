<?php
/**
 * S2S APM SALE — multi-country example with channel_id autofetch 
 */

header('Content-Type: text/html; charset=utf-8');

$PAYMENT_URL = 'https://api.leogcltd.com/post-va';

$CLIENT_KEY = '03983e00-f3bc-11f1-bc1c-724a63ba6170';
//$CLIENT_KEY = '4ed6fd7a-a209-11f1-877a-c291b96363d5';
//$CLIENT_KEY = '5f306ac0-0ff2-11f1-9be0-0a9a38974658';  //Test key
$SECRET     = '78f1e747b31636e872762704e432ed5c';
//$SECRET     = '1ea4b77691384267530a489cfbb8903b';
//$CLIENT_KEY = 'bd059f56-e01a-11f0-835c-42fb5ea66c1c';
//$SECRET     = '24907c0221dd485b8cd6ae936a9c3c01';


$COUNTRIES = [
  'GW' => [
    'country' => 'Guinea-Bissau',
    'countryCode' => 'GW',
    'currency' => 'XOF',
    'payer_country' => 'GW',
    'payment_code' => '104',
    'providers' => [
      'mtn-GW' => '245053456789',
      'orange-GW' => '245053456789',
    ],
  ],
  'CG' => [
    'country' => 'Congo',
    'countryCode' => 'CG',
    'currency' => 'XAF',
    'payer_country' => 'CG',
    'payment_code' => '103',
    'providers' => [
      'mtn-CG' => '242053456789',

      ],
  ],
  'BJ' => [
    'country' => 'Benin',
    'countryCode' => 'BJ',
    'currency' => 'XOF',
    'payer_country' => 'BJ',
    'payment_code' => '101',
    'providers' => [
      'mtn-BJ' => '22951345789',
      'moov-BJ' => '22995345789',
    ],
  ],
  'TG' => [
    'country' => 'Togo',
    'countryCode' => 'TG',
    'currency' => 'XOF',
    'payer_country' => 'TG',
    'payment_code' => '106',
    'providers' => [
      'togo-TG' => '22876543210',
      'moov-TG' => '22876543210',
    ],
  ],
  'SN' => [
    'country' => 'Senegal',
    'countryCode' => 'SN',
    'currency' => 'XOF',
    'payer_country' => 'SN',
    'payment_code' => '201',
    'providers' => [
      'orange-SN' => '773456789',
      //'wave-SN' => '776389999',
      'wave-SN' => '771958713',
      'free-SN' => '766753132',
    ],
  ],
  'CM' => [
    'country' => 'Cameroon',
    'countryCode' => 'CM',
    'currency' => 'XAF',
    'payer_country' => 'CM',
    'payment_code' => '202',
    'providers' => [
      'mtn-CM' => '237653456789',
      'orange-CM' => '237693456789',
    ],
  ],
  'KE' => [
    'country' => 'Kenya',
    'countryCode' => 'KE',
    'currency' => 'KES',
    'payer_country' => 'KE',
    'payment_code' => '203',
    'providers' => [
      //'airtel-kenya' => '',
      'Airtel' => '',
      'equitel-kenya' => '',
      'safaricom-kenya' => '254703456789',
      't-kash-kenya' => '',
      'telkom-kenya' => '',
      'mpesa-KE' => '254703456789',
    ],
  ],
  'CI' => [
    'country' => 'Ivory Coast',
    'countryCode' => 'CI',
    'currency' => 'XOF',
    'payer_country' => 'CI',
    'payment_code' => '112',
    'providers' => [
      'moov-CI' => '',
      'orange-CI' => '2250734567890',
      'wave-CI' => '',
    ],
  ],
  'ML' => [
    'country' => 'Mali',
    'countryCode' => 'ML',
    'currency' => 'XOF',
    'payer_country' => 'ML',
    'payment_code' => '205',
    'providers' => [
      'orange-ML' => '22376123456',
      'moov-ML' => '22376123456',
    ],
  ],
  'BF' => [
    'country' => 'Burkina Faso',
    'countryCode' => 'BF',
    'currency' => 'XOF',
    'payer_country' => 'BF',
    'payment_code' => '206',
    'providers' => [
      'Moov' => '22602345678',
      'Orange' => '22607345678',
    ],
  ],
  'GH' => [
    'country' => 'Ghana',
    'countryCode' => 'GH',
    'currency' => 'GHS',
    'payer_country' => 'GH',
    'payment_code' => '301',
    'providers' => [
      'Mtn' => '233593456789',
      'Zeepay' => '',
      'Vodafone' => '233503456789',
      'Airtel-Tigo' => '233273456789',
    ],
  ],
  'GN' => [
    'country' => 'Guinea',
    'countryCode' => 'GN',
    'currency' => 'GNF',
    'payer_country' => 'GN',
    'payment_code' => '311',
    'providers' => [
      'orange-GN' => '624664567',
      'mtn-GN' => '669735711',
    ],
  ],
  'MW' => [
    'country' => 'Malawi',
    'countryCode' => 'MW',
    'currency' => 'MWK',
    'payer_country' => 'MW',
    'payment_code' => '510',
    'providers' => [
      'airtel-MW' => '265973456789',  
      'tnm-MW' => '265973456789',
    ],
  ],
  'ZM' => [
    'country' => 'Zambia',
    'countryCode' => 'ZM',
    'currency' => 'ZMW',
    'payer_country' => 'ZM',
    'payment_code' => '302',
    'providers' => [
      'airtel-ZM' => '260973456789',
      'mtn-ZM' => '260973456789',
      'zamtel-ZM' => '260973456789',
    ],
  ],
  'NG' => [
    'country' => 'Nigeria',
    'countryCode' => 'NG',
    'currency' => 'NGN',
    'payer_country' => 'NG',
    'payment_code' => '401',
    'providers' => [
      'Sterling Bank' => '',
      'Keystone Bank' => '',
      'FCMB' => '',
      'United Bank for Africa' => '',
      'JAIZ Bank' => '',
      'Fidelity Bank' => '',
      'Polaris Bank' => '',
      'Citi Bank' => '',
      'Ecobank Bank' => '',
      'Unity Bank' => '',
      'StanbicIBTC Bank' => '',
      'GTBank Plc' => '',
      'Access Bank' => '',
      'Zenith Bank Plc' => '',
      'First Bank of Nigeria' => '',
      'Wema Bank' => '',
      'Union Bank' => '',
      'Enterprise Bank' => '',
      'Heritage Bank' => '',
      'StandardChartered' => '',
      'Suntrust Bank' => '',
      'Providus Bank' => '',
      'Rand Merchant Bank' => '',
      'Titan Trust Bank' => '',
      'Taj Bank' => '',
      'Globus Bank' => '',
      'Central Bank of Nigeria' => '',
      'Lotus Bank' => '',
      'Premium Trust Bank' => '',
      'eNaira' => '',
      'Signature Bank' => '',
      'Optimus Bank' => '',
      'Parallex Bank' => '',
      'NEXIM Bank' => '',
      'FEWCHORE FINANCE COMPANY LIMITED' => '',
      'SageGrey Finance Limited' => '',
      'AAA Finance' => '',
      'Branch International Financial Services' => '',
      'Tekla Finance Limited' => '',
    ],
  ],
  'TZ' => [
    'country' => 'Tanzania',
    'countryCode' => 'TZ',
    'currency' => 'TZS',
    'payer_country' => 'TZ',
    'payment_code' => '501',
    'providers' => [
      'orange-TZ' => '0776529739',
      'vodacom-TZ' => '255763456789',
      'airtel-TZ' => '243977117371',
      'tigo-TZ' => '255713456789',
      'halopesa-TZ' => '255623456789',
      'azampesa-TZ' => '',
      'mpesa-TZ' => '',
    ],
  ],
  'RW' => [
    'country' => 'Rwanda',
    'countryCode' => 'RW',
    'currency' => 'RWF',
    'payer_country' => 'RW',
    'payment_code' => '505',
    'providers' => [
      'airtel-RW' => '250733456789',
      'mtn-RW' => '250733456789',
      'tigo-RW' => '',
      'halopesa-RW' => '',
      'azampesa-RW' => '',
      'mpesa-RW' => '',
    ],
  ],
  'SL' => [
    'country' => 'Sierra Leone',
    'countryCode' => 'SL',
    'currency' => 'SLE',
    'payer_country' => 'SL',
    'payment_code' => '601',
    'providers' => [
      'orange-SL' => '',
      'africell-SL' => '',
    ],
  ],
  'LR' => [
    'country' => 'Liberia',
    'countryCode' => 'LR',
    'currency' => 'LRD',
    'payer_country' => 'LR',
    'payment_code' => '701',
    'providers' => [
      'mtn-LR' => '231881052626',
      'Mtn (in USD)' => '',
      'orange-LR' => '0770742484',
      'Orange (in USD)' => '',
    ],
  ],
  'CD' => [
    'country' => 'DRC',
    'countryCode' => 'CD',
    'currency' => 'CDF',
    'payer_country' => 'CD',
    'payment_code' => '801',
    'providers' => [
      'mpesa-CD' => '243813456789',
      'afrimoney-CD' => '243813456789',
      'airtel-CD' => '243973456789',
      'orange-CD' => '243893456789',
    ],
  ],
  'CA' => [
    'country' => 'Canada',
    'countryCode' => 'CA',
    'currency' => 'CAD',
    'payer_country' => 'CA',
    'payment_code' => '901',
    'providers' => [
      'For 901:' => '',
    ],
  ],
  'MZ' => [
    'country' => 'Mozambique',
    'countryCode' => 'MZ',
    'currency' => 'MZN',
    'payer_country' => 'MZ',
    'payment_code' => '514',
    'providers' => [
      'mpesa-MZ' => '258841234567',
      'movitel-MZ' => '258841234567',
    ],
  ],
];

$DEFAULTS = [
  'brand'             => 'leogc-bannf',
  'identifier'        => '111',
  'return_url'        => 'https://google.com',
  'countryCode'       => 'TZ',
  'provider'          => 'airtel-TZ',
  'payment_code'      => '501',
  'amount'            => '200.00',
  'email'             => 'customer@example.com',
  'payer_first_name'  => 'Johné',
  'payer_last_name'   => 'Doe',
];

function h($s){
  return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function pretty($v){
  if (is_string($v)) {
    $d = json_decode($v, true);
    if (json_last_error() === JSON_ERROR_NONE) $v = $d;
    else return h($v);
  }
  return h(json_encode($v, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));
}

function build_sale_hash($identifier, $order_id, $amount, $currency, $secret, &$srcOut = null){
  $src = $identifier . $order_id . $amount . $currency . $secret;
  if ($srcOut !== null) $srcOut = $src;
  return md5(strtoupper(strrev($src)));
}

function build_status_hash($trans_id, $secret, &$srcOut = null){
  $src = strtoupper(strrev($trans_id)) . $secret;
  if ($srcOut !== null) $srcOut = $src;
  return md5($src);
}

$requestMethod = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$formAction = $_POST['form_action'] ?? 'SALE';
$isSaleRequest = $requestMethod === 'POST' && $formAction === 'SALE';
$isStatusRequest = $requestMethod === 'POST' && $formAction === 'GET_STATUS';

$selectedCountryCode = $DEFAULTS['countryCode'];
$selectedCountry     = $COUNTRIES[$selectedCountryCode];
$provider            = $DEFAULTS['provider'];
$payer_phone         = $selectedCountry['providers'][$provider];
$order_amt           = $DEFAULTS['amount'];
$payment_code        = $selectedCountry['payment_code'] ?? $DEFAULTS['payment_code'];

$debug = [];
$responseBlocks = ['bodyRaw' => '', 'json' => null];
$errors = [];

if ($isSaleRequest) {
  $selectedCountryCode = $_POST['countryCode'] ?? $DEFAULTS['countryCode'];

  if (!isset($COUNTRIES[$selectedCountryCode])) {
    $errors[] = 'Invalid country.';
    $selectedCountryCode = $DEFAULTS['countryCode'];
  }

  $selectedCountry = $COUNTRIES[$selectedCountryCode];

  $provider = $_POST['provider'] ?? ($DEFAULTS['provider'] ?? '');

  if (!isset($selectedCountry['providers'][$provider])) {
    $errors[] = 'Invalid provider for selected country.';
    $provider = array_key_first($selectedCountry['providers']);
  }

  $payer_phone = preg_replace('/\s+/', '', $_POST['phone'] ?? '');
  $payer_phone = ltrim($payer_phone, '+');

  //$rawAmt = preg_replace('/[^0-9.]/', '', $_POST['amount'] ?? '');
  // $order_amt = number_format((float)$rawAmt, 2, '.', '');
  $order_amt = trim($_POST['amount'] ?? '');

  $payment_code = trim($_POST['payment_code'] ?? '');
  if ($payment_code === '') {
    $payment_code = $selectedCountry['payment_code'] ?? $DEFAULTS['payment_code'];
  }

  if ($payer_phone === '') {
    $errors[] = 'Phone / MSISDN is required.';
  }

  if (!is_numeric($order_amt) || (float)$order_amt <= 0) {
    $errors[] = 'Amount must be a positive number.';
  }

  if (!$errors) {
    $order_id   = $selectedCountryCode . '_ORDER_' . time();
    $order_desc = ' ' . $selectedCountry['country'] . ' APM payment';
    $payer_ip   = $_SERVER['REMOTE_ADDR'] ?? '127.0.0.1';

    $hash_src_dbg = '';
    $hash = build_sale_hash(
      $DEFAULTS['identifier'],
      $order_id,
      $order_amt,
      $selectedCountry['currency'],
      $SECRET,
      $hash_src_dbg
    );

    $form = [
      'action'            => 'SALE',
      'client_key'        => $CLIENT_KEY,
      'brand'             => $DEFAULTS['brand'],

      'order_id'          => $order_id,
      'order_amount'      => $order_amt,
      'order_currency'    => $selectedCountry['currency'],
      'order_description' => $order_desc,

      'identifier'        => $DEFAULTS['identifier'],
      'payer_ip'          => $payer_ip,
      'return_url'        => $DEFAULTS['return_url'],

      'country'           => $selectedCountry['country'],
      'countryCode'       => $selectedCountry['countryCode'],
      //'paymentProvider'   => $provider,
      //'payment_code'      => $payment_code,

      'payer_phone'       => $payer_phone,
      'payer_country'     => $selectedCountry['payer_country'],
      'payer_email'       => $DEFAULTS['email'],
      'payer_first_name'  => $DEFAULTS['payer_first_name'],
      'payer_last_name'   => $DEFAULTS['payer_last_name'],
      'parameters[subMerchantLegalName]' => '-=LEOGC LTD=-',
      'parameters[subMerchantSegment]' => 'ECOMMERCE',
      'parameters[subMerchantCode]' => '987654',
      'parameters[redirect_url]' => 'https://google.com/redirect',
      'parameters[cancel_url]' => 'https://google.com/cancel',
      'hash'              => $hash,

      
    ];

    // For Nigeria, channel_id must NOT be sent.
    // For all other countries, channel_id defines MID/provider routing.
    if ($selectedCountryCode !== 'NG') {
      $form['channel_id'] = $provider;
    }

    // Build cURL command for debug / copy-paste
    $curlCommand = "curl --location '" . $PAYMENT_URL . "' \\\n";
    $curlCommand .= "--header 'Content-Type: application/x-www-form-urlencoded' \\\n";

    foreach ($form as $key => $value) {
      $curlCommand .= "--data-urlencode '" . $key . "=" . str_replace("'", "\\'", (string)$value) . "' \\\n";
    }

    $debug = [
      'endpoint' => $PAYMENT_URL,
      'form'     => $form,
      'hash_src' => $hash_src_dbg,
      'hash'     => $hash,
      'curl'     => rtrim($curlCommand, " \\\n"),
    ];

    $ch = curl_init($PAYMENT_URL);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST           => true,
      CURLOPT_POSTFIELDS     => http_build_query($form),
      CURLOPT_HTTPHEADER     => [
        'Content-Type: application/x-www-form-urlencoded',
        'Accept: application/json',
      ],
      CURLOPT_CONNECTTIMEOUT => 15,
      CURLOPT_TIMEOUT        => 60,
      CURLOPT_FOLLOWLOCATION => true,
    ]);

    $raw = curl_exec($ch);
    $info = curl_getinfo($ch);
    $errno = curl_errno($ch);
    $err = $errno ? curl_error($ch) : '';
    curl_close($ch);

    $debug['http_code'] = (int)($info['http_code'] ?? 0);
    $debug['curl_errno'] = $errno;
    $debug['curl_error'] = $err;
    $debug['response_bytes'] = is_string($raw) ? strlen($raw) : 0;

    if ($raw === false) {
      $responseBlocks['bodyRaw'] = 'cURL error #' . $errno . ': ' . $err;
    } elseif ($raw === '') {
      $responseBlocks['bodyRaw'] = 'Empty response body. HTTP code: ' . $debug['http_code'];
    } else {
      $responseBlocks['bodyRaw'] = $raw;
    }
    $json = json_decode($responseBlocks['bodyRaw'], true);
    if (json_last_error() === JSON_ERROR_NONE) {
      $responseBlocks['json'] = $json;
    }
  }
} elseif ($isStatusRequest) {
  $trans_id = trim($_POST['trans_id'] ?? '');

  if ($trans_id === '') {
    $errors[] = 'Transaction ID is required.';
  }

  if (!$errors) {
    $hash_src_dbg = '';
    $hash = build_status_hash($trans_id, $SECRET, $hash_src_dbg);

    $form = [
      'action'     => 'GET_TRANS_STATUS',
      'client_key' => $CLIENT_KEY,
      'trans_id'   => $trans_id,
      'hash'       => $hash,
    ];

    $curlCommand = "curl --location '" . $PAYMENT_URL . "' \
";
    $curlCommand .= "--header 'Content-Type: application/x-www-form-urlencoded' \
";

    foreach ($form as $key => $value) {
      $curlCommand .= "--data-urlencode '" . $key . "=" . str_replace("'", "\\'", (string)$value) . "' \
";
    }

    $debug = [
      'endpoint' => $PAYMENT_URL,
      'form'     => $form,
      'hash_src' => $hash_src_dbg,
      'hash'     => $hash,
      'curl'     => rtrim($curlCommand, " \
"),
    ];

    $ch = curl_init($PAYMENT_URL);
    curl_setopt_array($ch, [
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_POST           => true,
      CURLOPT_POSTFIELDS     => http_build_query($form),
      CURLOPT_HTTPHEADER     => [
        'Content-Type: application/x-www-form-urlencoded',
        'Accept: application/json',
      ],
      CURLOPT_CONNECTTIMEOUT => 15,
      CURLOPT_TIMEOUT        => 60,
      CURLOPT_FOLLOWLOCATION => true,
    ]);

    $raw = curl_exec($ch);
    $info = curl_getinfo($ch);
    $errno = curl_errno($ch);
    $err = $errno ? curl_error($ch) : '';
    curl_close($ch);

    $debug['http_code'] = (int)($info['http_code'] ?? 0);
    $debug['curl_errno'] = $errno;
    $debug['curl_error'] = $err;
    $debug['response_bytes'] = is_string($raw) ? strlen($raw) : 0;

    if ($raw === false) {
      $responseBlocks['bodyRaw'] = 'cURL error #' . $errno . ': ' . $err;
    } elseif ($raw === '') {
      $responseBlocks['bodyRaw'] = 'Empty response body. HTTP code: ' . $debug['http_code'];
    } else {
      $responseBlocks['bodyRaw'] = $raw;
    }

    $json = json_decode($responseBlocks['bodyRaw'], true);
    if (json_last_error() === JSON_ERROR_NONE) {
      $responseBlocks['json'] = $json;
    }
  }
}

?>
<!doctype html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>BanffyPay SALE</title>
<style>
body{background:#0f1115;color:#e6e6e6;font:14px/1.45 monospace;margin:0}
.wrap{padding:22px;max-width:1100px;margin:0 auto}
.panel{background:#171923;border:1px solid #2a2f3a;border-radius:12px;padding:14px 16px;margin:14px 0}
pre{background:#11131a;padding:12px;border-radius:10px;border:1px solid #232635;white-space:pre-wrap}
input,select{padding:8px 10px;border-radius:8px;background:#11131a;color:#e6e6e6;border:1px solid #2a2f3a}
label{display:inline-block;min-width:140px}
button{padding:10px 14px;border-radius:10px;background:#2b7cff;color:#fff;border:0}
.error{color:#ff8080}
</style>
</head>
<body>
<div class="wrap">

<div class="panel">
  <h3>Create SALE — BanffyPay</h3>

  <?php if (!empty($errors)): ?>
    <div class="error">
      <pre><?=pretty($errors)?></pre>
    </div>
  <?php endif; ?>

  <form method="post">
    <input type="hidden" name="form_action" value="SALE">
    <div>
      <label>Country:</label>
      <select name="countryCode" id="countryCode">
        <?php foreach ($COUNTRIES as $code => $c): ?>
          <option value="<?=h($code)?>" <?=($selectedCountryCode === $code ? 'selected' : '')?>>
            <?=h($c['country'])?> / <?=h($code)?> / <?=h($c['currency'])?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>

    <br>

    <div>
      <label>Provider:</label>
      <select name="provider" id="provider"></select>
    </div>

    <br>

    <div>
      <label>Phone / MSISDN:</label>
      <input type="text" name="phone" id="phone" value="<?=h($payer_phone)?>">
    </div>

    <br>

    <div>
      <label>Amount:</label>
      <input type="text" name="amount" value="<?=h($order_amt)?>">
    </div>

    <br>

    <div>
      <label>Payment Code:</label>
      <input type="text" name="payment_code" id="payment_code" value="<?=h($payment_code)?>">
    </div>

    <br>

    <button type="submit">Send SALE</button>
  </form>
</div>

<?php if (!empty($debug)): ?>
<div class="panel">
  <h3>Sent form-data</h3>
  <pre><?=pretty($debug['form'])?></pre>
</div>

<div class="panel">
  <h3>Hash</h3>
  <pre><?=h($debug['hash_src'])?></pre>
  <pre><?=h($debug['hash'])?></pre>
</div>

<div class="panel">
  <h3>cURL Request</h3>
  <pre><?=h($debug['curl'] ?? '')?></pre>
</div>

<div class="panel">
  <h3>HTTP / cURL diagnostics</h3>
  <pre><?=pretty([
    'http_code' => $debug['http_code'] ?? null,
    'curl_errno' => $debug['curl_errno'] ?? null,
    'curl_error' => $debug['curl_error'] ?? null,
    'response_bytes' => $debug['response_bytes'] ?? null,
  ])?></pre>
</div>

<div class="panel">
  <h3>Response</h3>
  <pre><?=pretty($responseBlocks['bodyRaw'])?></pre>
</div>

<?php
$transId = '';
if (is_array($responseBlocks['json'])) {
  $transId = (string)(
    $responseBlocks['json']['response']['trans_id']
    ?? $responseBlocks['json']['trans_id']
    ?? ''
  );
}
?>

<?php if ($isSaleRequest && $transId !== ''): ?>
<div class="panel">
  <h3>Transaction status</h3>
  <p>Transaction ID: <strong><?=h($transId)?></strong></p>
  <form method="post">
    <input type="hidden" name="form_action" value="GET_STATUS">
    <input type="hidden" name="trans_id" value="<?=h($transId)?>">
    <button type="submit">GET_TRANS_STATUS</button>
  </form>
</div>
<?php endif; ?>
<?php endif; ?>

</div>

<script>
const countries = <?=json_encode($COUNTRIES, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)?>;
const selectedProvider = <?=json_encode($provider)?>;

function refreshProviders() {
  const countryCode = document.getElementById('countryCode').value;
  const providerSelect = document.getElementById('provider');
  const phoneInput = document.getElementById('phone');
  const paymentCodeInput = document.getElementById('payment_code');

  providerSelect.innerHTML = '';

  const providers = countries[countryCode].providers;
  Object.keys(providers).forEach(function(provider) {
    const option = document.createElement('option');
    option.value = provider;
    option.textContent = provider;

    if (provider === selectedProvider) {
      option.selected = true;
    }

    providerSelect.appendChild(option);
  });

  if (!providers[providerSelect.value]) {
    providerSelect.selectedIndex = 0;
  }

  phoneInput.value = providers[providerSelect.value] || '';
  paymentCodeInput.value = countries[countryCode].payment_code || '';
}

document.getElementById('countryCode').addEventListener('change', refreshProviders);

document.getElementById('provider').addEventListener('change', function() {
  const countryCode = document.getElementById('countryCode').value;
  document.getElementById('phone').value = countries[countryCode].providers[this.value] || '';
});

refreshProviders();
</script>

</body>
</html>