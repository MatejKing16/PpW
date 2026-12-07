# Čtení dat z cizího webu

Program načte automaticky generovanou odpověď služby Open-Meteo a na jejím základě zobrazí teplotu a rychlost větru v Praze. Zadání dovoluje zobrazit údaje, takže obrázek ani graf nejsou potřeba.

## Spuštění

1. Zkopíruj složku `cteni-webu` do `C:\xampp\htdocs`.
2. V XAMPP zapni **Apache**. MySQL není potřeba.
3. Otevři **http://localhost/cteni-webu/**.
4. Zobrazí se teplota ve °C a vítr v km/h. Při obnovení stránky PHP znovu načte data z internetu. Hodnoty se nemusí pokaždé změnit.

Potřebuješ internet. V PHP musí být zapnuté `allow_url_fopen`, což je v tvém XAMPP nyní zapnuté. Ukázka pro jednoduchost předpokládá dostupnou službu a platnou odpověď.

## Co odevzdat

Stačí **index.php**. Žádné přihlašování, API klíč, databáze ani další soubory nejsou potřeba.

## Co říct při vysvětlování

„PHP stáhne data z cizího webu pomocí file_get_contents. Web vrací JSON, tedy text s pojmenovanými hodnotami. Pomocí json_decode ho převedu na PHP pole. Z pole vyberu teplotu a rychlost větru a příkazem echo je vypíšu na stránku.“

## Vysvětlení příkazů

| Zápis | Co znamená |
| --- | --- |
| `$url` | Proměnná s adresou, odkud čteme data. |
| `latitude=50.08&longitude=14.44` | Souřadnice místa, zde Prahy. Znak `&` odděluje parametry adresy. |
| `current=temperature_2m,wind_speed_10m` | Žádáme aktuální teplotu ve výšce 2 metrů a rychlost větru ve výšce 10 metrů. |
| `timezone=Europe%2FPrague` | Časové pásmo Praha. `%2F` je lomítko zapsané pro URL. |
| `file_get_contents($url)` | Stáhne obsah adresy do textového řetězce. |
| `json_decode($text, true)` | Převede JSON text na pole, ze kterého můžeme číst hodnoty podle názvů. |
| `$data["current"]["temperature_2m"]` | V části current najde hodnotu temperature_2m. |
| `echo $teplota` | Vypíše hodnotu proměnné do HTML. |

Zjednodušený příklad odpovědi webu (nejde o pevná data programu):

```json
{"current": {"temperature_2m": 12.5, "wind_speed_10m": 8.2}}
```

Z této odpovědi by program zobrazil 12.5 °C a 8.2 km/h. Výchozí jednotky služby jsou °C a km/h.

API je rozhraní webu pro programy. Místo běžné stránky s nadpisy a obrázky poskytuje strukturovaná data. Jde o automaticky generovaný webový obsah. Údaje pocházejí z meteorologických modelů; nejsou to přímá měření z teploměru u školy.

PHP se provádí na serveru. Prohlížeč dostane až HTML s vypsanými hodnotami. Na rozdíl od předchozí databázové úlohy tu data čteme z internetu.
