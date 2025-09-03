<?php

class Api
{
    private static $CONFIG = [
        'base_url' => 'https://www.transportautoquoter.com/ws/abd/v1/',
        'Api_key' => 'qvrwcqdlscut',
        'Api_pin' => '4876',
        'Referrer_Id' => '8',
        'payment_id' => '2q6G9pq5J5',
        'payment_key' => '2gX73aL5h3k6j8KQ',
    ];

    private static $CALLS = [
        'ymm' => 'ymm/',
        'quote' => 'createQuote/',
        'zip-lookup' => 'ZipLookup/',
        'order' => 'createOrder/',
        'update-order-payment' => 'updateOrderPayment/'
    ];

    private $curl;
    private $settings;

    private function __construct()
    {
        $this->curl = curl_init();
        $this->settings = self::$CONFIG;
    }

    public static final function Instance()
    {
        static $instance = null;

        if ($instance === null) {
            $instance = new Api();
        }

        return $instance;
    }

    public function call($type, $data)
    {
        if (!isset(self::$CALLS[$type])) {
            throw new \Exception('Illegal request');
        }

        $data['Api_key'] = $this->settings['Api_key'];
        $data['Api_pin'] = $this->settings['Api_pin'];
        $data['Referrer_Id'] = $this->settings['Referrer_Id'];

        $file = fopen('./api.log', 'a');
        fwrite($file, json_encode($data) . "\n\n -------------- \n\n");
        fclose($file);

        curl_setopt($this->curl, CURLOPT_URL, $this->settings['base_url'] . self::$CALLS[$type]);
        curl_setopt($this->curl, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($this->curl, CURLOPT_TIMEOUT, '30');
        curl_setopt($this->curl, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($this->curl, CURLOPT_SSLVERSION, CURL_SSLVERSION_TLSv1_2);
        curl_setopt($this->curl, CURLOPT_HTTPHEADER, [
            "Content-Type: application/json",
            "Content-length: " . strlen(json_encode($data)),
        ]);

        curl_setopt($this->curl, CURLOPT_CUSTOMREQUEST, 'POST');
        curl_setopt($this->curl, CURLOPT_POSTFIELDS, json_encode($data));

        $return = curl_exec($this->curl);

        $curlErrorNumber = curl_errno($this->curl);

        if ($curlErrorNumber) {
            throw new \Exception('Request failed with curl error '.$curlErrorNumber);
        }

        // return json_encode($return);
        return $return;
    }
}
