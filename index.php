<!DOCTYPE html>
<html lang="cs">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Viagem Parcel Map</title>

    <link
        rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
    >

    <link rel="stylesheet" href="style.css">
</head>

<body>

    <div id="controls">

        <label for="areaSelect">
            Katastrální území:
        </label>

        <select id="areaSelect">
            <option value="jicin">Jičín</option>
            <option value="horice">Hořice v Podkrkonoší</option>
            <option value="sobotka">Sobotka</option>
            <option value="zeleznice">Železnice</option>
        </select>

        <span id="status"></span>

    </div>


    <div id="map"></div>


    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="app.js"></script>

</body>
</html>