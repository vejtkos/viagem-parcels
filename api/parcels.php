<?php

// Získáme BBOX z URL
$bbox = $_GET['bbox'] ?? '';

if ($bbox === '') {
    http_response_code(400);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'error' => 'Chybí parametr bbox.'
    ]);

    exit;
}


// BBOX z Leafletu:
// minLon, minLat, maxLon, maxLat
$parts = explode(',', $bbox);

if (count($parts) !== 4) {
    http_response_code(400);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'error' => 'BBOX musí mít formát minLon,minLat,maxLon,maxLat.'
    ]);

    exit;
}


$minLon = (float) $parts[0];
$minLat = (float) $parts[1];
$maxLon = (float) $parts[2];
$maxLat = (float) $parts[3];


// ČÚZK používá pro EPSG:4258 pořadí:
// latitude, longitude
//
// Proto zde obracíme pořadí oproti Leafletu.
$cuzkBbox =
    $minLat . ',' .
    $minLon . ',' .
    $maxLat . ',' .
    $maxLon;


// Parametry WFS požadavku
$params = [
    'service' => 'WFS',
    'version' => '2.0.0',
    'request' => 'GetFeature',
    'typeNames' => 'CadastralParcel',
    'srsName' => 'http://www.opengis.net/def/crs/EPSG/0/4258',
    'BBOX' => $cuzkBbox,
    'count' => 1000
];


// Sestavení URL
$url = 'https://services.cuzk.gov.cz/wfs/inspire-cp-wfs.asp?'
     . http_build_query($params);


// Požádáme ČÚZK o data
$xml = simplexml_load_file($url);


// Kontrola, jestli ČÚZK odpověděl správně
if ($xml === false) {

    http_response_code(500);

    header('Content-Type: application/json; charset=utf-8');

    echo json_encode([
        'error' => 'ČÚZK nevrátil platná data.'
    ]);

    exit;
}


// Připravíme seznam parcel
$features = [];


// Najdeme všechny CadastralParcel
$parcels = $xml->xpath(
    '//*[local-name()="CadastralParcel"]'
);


// Projdeme jednotlivé parcely
foreach ($parcels as $parcel) {


    // -------------------------
    // ČÍSLO PARCELY
    // -------------------------

    $label = $parcel->xpath(
        './/*[local-name()="label"]'
    );

    $label = $label
        ? trim((string) $label[0])
        : '';


    // -------------------------
    // VÝMĚRA
    // -------------------------

    $area = $parcel->xpath(
        './/*[local-name()="areaValue"]'
    );

    $area = $area
        ? (float) $area[0]
        : null;


    // -------------------------
    // NÁRODNÍ IDENTIFIKÁTOR
    // -------------------------

    $nationalReference = $parcel->xpath(
        './/*[local-name()="nationalCadastralReference"]'
    );

    $nationalReference = $nationalReference
        ? trim((string) $nationalReference[0])
        : '';


    // -------------------------
    // INSPIRE LOCAL ID
    // -------------------------

    $localId = $parcel->xpath(
        './/*[local-name()="localId"]'
    );

    $localId = $localId
        ? trim((string) $localId[0])
        : '';


    // -------------------------
    // GEOMETRIE PARCELY
    // -------------------------

    $posLists = $parcel->xpath(
        './/*[local-name()="exterior"]//*[local-name()="posList"]'
    );

    $coordinates = [];


    if ($posLists) {

        $values = preg_split(
            '/\s+/',
            trim((string) $posLists[0])
        );


        // ČÚZK:
        // latitude, longitude
        //
        // GeoJSON:
        // longitude, latitude

        for (
            $i = 0;
            $i < count($values) - 1;
            $i += 2
        ) {

            $lat = (float) $values[$i];
            $lon = (float) $values[$i + 1];

            // GeoJSON používá [longitude, latitude]
            $coordinates[] = [
                $lon,
                $lat
            ];
        }
    }


    // -------------------------
    // GEOJSON FEATURE
    // -------------------------

    $features[] = [

        'type' => 'Feature',

        'properties' => [

            'parcel' => $label,

            'area' => $area,

            'nationalReference' =>
                $nationalReference,

            'localId' =>
                $localId
        ],

        'geometry' => [

            'type' => 'Polygon',

            'coordinates' => [
                $coordinates
            ]
        ]
    ];
}


// -------------------------
// ODEŠLEME GEOJSON
// -------------------------

header(
    'Content-Type: application/json; charset=utf-8'
);


echo json_encode(
    [
        'type' => 'FeatureCollection',

        'features' => $features
    ],

    JSON_PRETTY_PRINT |
    JSON_UNESCAPED_UNICODE
);