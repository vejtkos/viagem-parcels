# Viagem Parcel Map

Webová aplikace pro zobrazení katastrálních parcel
na mapě v okrese Jičín.

Aplikace používá data z ČÚZK a umožňuje zobrazovat
parcely podle aktuálního výřezu mapy.

## Funkce

- interaktivní mapa
- zobrazení katastrálních parcel
- načítání parcel podle aktuálního BBOX
- informace o parcele po kliknutí
- výměra parcely
- identifikátor parcely
- výběr katastrálního území
- Jičín
- Hořice v Podkrkonoší
- Sobotka
- Železnice
- omezení načítání parcel při velkém oddálení mapy
- rušení předchozího WFS požadavku při novém požadavku

## Technologie

- PHP 8.5
- JavaScript
- Leaflet
- OpenStreetMap
- ČÚZK WFS
- GeoJSON

## Požadavky

- PHP 8.x
- moderní webový prohlížeč
- připojení k internetu kvůli načítání dat z ČÚZK
  a mapových podkladů

Aplikace nevyžaduje databázi ani další PHP framework.

## Spuštění

1. Otevřete terminál v kořenové složce projektu.

2. Spusťte PHP development server:

php -S localhost:8000

3. V prohlížeči otevřete:

http://localhost:8000

## Jak aplikace funguje

Frontend používá Leaflet pro zobrazení interaktivní mapy.

Při změně výřezu mapy Leaflet zjistí aktuální
hranice mapy a vytvoří BBOX.

BBOX je následně odeslán do PHP backendu.

PHP vytvoří WFS požadavek na ČÚZK.

ČÚZK vrátí data parcel ve formátu XML/GML.

PHP tato data zpracuje a převede je do formátu GeoJSON.

GeoJSON následně zpracuje Leaflet a vykreslí
jednotlivé parcely na mapě.

Po kliknutí na parcelu se zobrazí její informace.

## Rozhodnutí

### WFS místo WMS

Pro práci s parcelami jsem zvolil WFS.

WMS je vhodnější pro získání mapového obrazu,
zatímco WFS poskytuje vektorové objekty a jejich
atributy.

V této aplikaci potřebuji s parcelami pracovat
jako s objekty a zobrazovat informace po kliknutí,
proto je WFS vhodnější.

### Živé načítání dat

Zvolil jsem živé načítání dat z ČÚZK místo
předem stažených dat.

Výhodou je aktuálnost dat a menší velikost
samotného projektu.

Nevýhodou je závislost na dostupnosti externí
služby a internetovém připojení.

### BBOX

Aby aplikace nemusela při každém požadavku
stahovat celý okres, posílá PHP pouze oblast,
kterou uživatel aktuálně vidí na mapě.

Tím se omezuje množství přenášených dat
a počet vykreslovaných objektů.

### GeoJSON

Data z ČÚZK jsou vrácena ve formátu XML/GML.
Pro vykreslení v Leafletu je převádím do GeoJSON.

GeoJSON je vhodný pro práci s geografickými
objekty v JavaScriptu a Leaflet jej přímo podporuje.

## Výkon

Při velkém oddálení mapy se parcely nenačítají,
aby nedocházelo k načítání příliš velkého množství
objektů.

Při změně výřezu mapy se také ruší předchozí
nedokončený požadavek, pokud už není aktuální.

Parcely se tak načítají pouze pro aktuálně
relevantní oblast.

## Co mě překvapilo

Největší komplikací byla práce se souřadnicemi.

ČÚZK používá souřadnicový systém a pořadí souřadnic,
které bylo potřeba správně převést do formátu,
který očekává GeoJSON a Leaflet.

Další komplikací bylo zpracování XML/GML
a práce s XML namespace.

## Co bych řešil s více časem

- lepší cache již načtených oblastí
- efektivnější stránkování výsledků WFS
- přesnější řízení velikosti BBOX
- další optimalizaci vykreslování velkého množství parcel
- vyhledávání konkrétní parcely
- detailnější informace o parcele
- případné ukládání často používaných dat