<?php
class ApiHelper
{
    // private static $AGE_MINIMUMS = [
    //     'senior3' => 85,
    //     'senior2' => 65,
    //     'senior1' => 30,
    //     'adult' => 21,
    //     'youth' => 0,
    // ];

    // public static function getQuoteContextXml($data)
    // {
    //     return '<quoteContext>
    //         <language code="bg"/>
    //         <quoteCurrency currency="BGN"/>
    //         <quoteContextDetails>
    //             <travel>
    //                 <startDate>'.date('Y-m-d', strtotime($data['startDate'])).'</startDate>
    //                 ' . self::generateEndDate($data) . '
    //                 ' . self::generateTripType($data). '
    //                 <originLocation>
    //                     <country code="BG"/>
    //                 </originLocation>
    //                 <destinationLocation>
    //                     <country code="'.$data['destination'].'"/>
    //                 </destinationLocation>
    //                 ' . self::generateTravelPurchaseDate($data) . '
    //                 ' . self::generateTotalTravelPrice($data) . '
    //             </travel>
    //         </quoteContextDetails>
    //     </quoteContext>';
    // }

    // public static function getTravelQuotesXml($data)
    // {
    //     $xml = '';
    //     $travelerTypes = [];

    //     foreach (self::$AGE_MINIMUMS as $type => $AGE_MINIMUM) {
    //         $travelerTypes[$type] = [
    //             'price' => 0,
    //             'count' => 0,
    //         ];
    //     }

    //     foreach ($data['travelers'] as $traveler) {
    //         $ageType = self::getAgeTypeByBirth($traveler['birthDate']);

    //         $travelerTypes[$ageType]['count'] += 1;
    //         $travelerTypes[$ageType]['price'] += isset($traveler['travelPrice']) ? $traveler['travelPrice'] : 0;
    //     }

    //     foreach ($travelerTypes as $type => $travelerData) {
    //         if ($travelerData['count'] > 0) {
    //             $xml .= '
    //             <travelerQuote>
    //                 <ageBand code="' . $type . '" nb="' . $travelerData['count'] . '"/>
    //                 ' . (
    //                 $travelerData['price'] > 0
    //                     ? '<individualTravelPrice currency="BGN">' . $travelerData['price'] . '</individualTravelPrice>'
    //                     : ''
    //                 ) . '
    //             </travelerQuote>';
    //         }
    //     }

    //     return $xml;
    // }

    // public static function getTravelersXml($data)
    // {
    //     $xml = '';

    //     $index = 1;
    //     foreach ($data['travelers'] as $traveler) {
    //         $date = DateTime::createFromFormat('d.m.Y', $traveler['birthDate'])->format('Y-m-d');
    //         $xml .= '<travelerPurchase id="' . $index++ . '"' . (self::isTravelerPolicyHolder($traveler, $data['insurer']) ? ' role="policyHolder"' : '') . '>
    //                     <firstName>' . $traveler['firstName'] . '</firstName>
    //                     <lastName>' . $traveler['lastName'] . '</lastName>
    //                     <dateOfBirth>' . $date . '</dateOfBirth>
    //                     ' . ( isset($traveler['travelPrice']) && !empty($traveler['travelPrice']) ? '<individualTravelPrice currency="BGN">'.$traveler['travelPrice'].'</individualTravelPrice>' : '') . '
    //                 </travelerPurchase>';
    //     }

    //     return $xml;
    // }

    // private static function isTravelerPolicyHolder($traveler, $insurer)
    // {
    //     return $traveler['firstName'] == $insurer['firstName']
    //         && $traveler['lastName'] == $insurer['lastName']
    //         && $traveler['birthDate'] == $insurer['birthDate'];
    // }

    // private static function getAgeTypeByBirth($birthDate)
    // {
    //     $now = new DateTime();
    //     $dob = new DateTime($birthDate);

    //     $age = $now->diff($dob)->y;

    //     foreach (self::$AGE_MINIMUMS as $type => $AGE_MINIMUM) {
    //         if ($age >= $AGE_MINIMUM) {
    //             return $type;
    //         }
    //     }
    // }

    // private static function generateEndDate($data)
    // {
    //     if (isset($data['endDate'])) {
    //         return '<endDate>'.date('Y-m-d', strtotime($data['endDate'])).'</endDate>';
    //     }

    //     return '<endDate>'.date('Y-m-d', strtotime($data['startDate'] . " + 365 day")).'</endDate>';
    // }

    // private static function generateTravelPurchaseDate($data)
    // {
    //     if (isset($data['travelPurchaseDate'])) {
    //         return '<travelPurchaseDate>'.date('Y-m-d', strtotime($data['travelPurchaseDate'])).'</travelPurchaseDate>';
    //     }

    //     return '';
    // }

    // private static function generateTripType($data)
    // {
    //     if (isset($data['tripType']) && $data['tripType'] === 'single') {
    //         return '<tripType code="one-way-trip"/>';
    //     }

    //     return '';
    // }

    // private static function generateTotalTravelPrice($data)
    // {
    //     $total = 0;

    //     foreach ($data['travelers'] as $traveler) {
    //         if (isset($traveler['travelPrice']) && !empty($traveler['travelPrice'])) {
    //             $total += $traveler['travelPrice'];
    //         }
    //     }

    //     if ($total > 0) {
    //         return '<totalTravelPrice currency="BGN">'.$total.'</totalTravelPrice>';
    //     }

    //     return '';
    // }
}
