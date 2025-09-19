
// Initialize cURL session
$ch = curl_init('https://www.mypancard.in/paytm/create');
$data = [
    'api_key'         => 'api_key',
    'txn_amount'      => '10',
    'redirectUrl'     => 'https://www.apizone.info/',
    'order_id'        => 'order_id',
    'txn_note'        => 'Add Note',
    'txn_note2'       => 'Add Note2',
    'txn_note3'       => 'Add Note3',
    'txn_note4'       => 'Add Note4',
    'customer_name'   => 'Ujjwal Prakash',
    'customer_mobile' => '0000000000',
    'customer_email'  => 'demo@gmail.com',
];
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_POST           => true,
    CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
    CURLOPT_POSTFIELDS     => json_encode($data),
    CURLOPT_FOLLOWLOCATION => true,
]);
$response = curl_exec($ch);
curl_close($ch);
echo $response;
