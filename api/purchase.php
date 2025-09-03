<?php
session_start();
require_once('./Api.php');
require_once('./ApiHelper.php');
require_once('./CreditCard.php');

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

// header('Access-Control-Allow-Origin: ' . $_SERVER['HTTP_ORIGIN']);
header('Access-Control-Allow-Methods: GET, PUT, POST, DELETE, OPTIONS');
header('Access-Control-Max-Age: 1000');
header('Access-Control-Allow-Headers: Content-Type, Authorization, X-Requested-With');
$_POST = json_decode(file_get_contents('php://input'), true);

$env = 'staging';

function validString($value)
{
    return preg_match('/^[a-zA-Z\s]*$/', $value) >= 1;
}

function validStreet($value)
{
    return preg_match('/^[a-zA-Z0-9\s.,"\']*$/', $value) >= 1;
}

function validEmail($value)
{
    return preg_match('/^[^\s@]+@[^\s@]+\.[^\s@]+$/', $value) >= 1;
}

function validPostCode($value)
{
    return preg_match('/^[0-9]{4}$/', $value) >= 1;
}

function validPhone($value)
{
    return preg_match('/^[0-9+]*$/', $value) >= 1;
}

function validateInsurer($insurer) {
    return validString($insurer['firstName'])
        && validString($insurer['lastName'])
        && validString($insurer['city'])
        && validStreet($insurer['street'])
        && validPostCode($insurer['postCode'])
        && validPhone($insurer['phone'])
        && validEmail($insurer['email']);
}

try {
    $data = $_POST;

    if (!validateInsurer($data['insurer'])) {
        throw new \Exception('Invalid request');
    }

    foreach($data['travelers'] as $traveler) {
        if (!validStreet($traveler['firstName']) || !validString($traveler['lastName'])) {
            throw new \Exception('Invalid request');
        }
    }

    if (
        !CreditCard::validateExpiry($data['card'])
        || !CreditCard::validateNumber($data['card']['number'])
    ) {
        throw new \Exception('Invalid request');
    }

    $xml = '<purchases>
    <purchase id="1">
        ' . ApiHelper::getQuoteContextXml($data) . '
        <policyHolder id="1">
            <title>' . $data['insurer']['title'] . '</title>
            <firstName>' . $data['insurer']['firstName'] . '</firstName>
            <lastName>' . $data['insurer']['lastName'] . '</lastName>
            <email>' . $data['insurer']['email'] . '</email>
            <phone type="home">' . $data['insurer']['phone'] . '</phone>
            <address type="home">
                <addressLine>' . $data['insurer']['street'] . '</addressLine>
                <city>' . $data['insurer']['postCode'] . ' ' . $data['insurer']['city'] . ', Bulgaria</city>
                <country code="BG"/>
            </address>
        </policyHolder>
        <selectedOffer code="' . $data['offer']['code'] . '"/>
        <insuredItems>
            <travelers>
                ' . ApiHelper::getTravelersXml($data) . '
            </travelers>
        </insuredItems>
    </purchase>
</purchases>
<paymentInformation>
    <paymentHolder>
        <title>' . $data['insurer']['title'] . '</title>
        <firstName>' . $data['insurer']['firstName'] . '</firstName>
        <lastName>' . $data['insurer']['lastName'] . '</lastName>
        <email>' . $data['insurer']['email'] . '</email>
    </paymentHolder>
    <paymentCard>
        <cardType code="' . CreditCard::getCCType($data['card']['number']) . '" />
        <cardHolderName>' . $data['card']['name'] . '</cardHolderName>
        <cardNumber>' . $data['card']['number'] . '</cardNumber>
        <cvc>' . $data['card']['cvc'] . '</cvc>
        <endValidity month="' . $data['card']['month'] . '" year="' . $data['card']['year'] . '" />
    </paymentCard>
</paymentInformation>
<totalGrossPremium currency="BGN">'. ($data['offer']['grossPremium']) .'</totalGrossPremium>';

    echo Api::Instance($env)->call('purchase', $xml);
} catch (\Exception $exception) {
    echo json_encode([
        'date' => DateTime::createFromFormat('d-m-Y', '01-' . '-0' . $data['card']['month'] . '-' . $data['card']['year']),
        'error' => $exception->getMessage(),
    ]);
}
