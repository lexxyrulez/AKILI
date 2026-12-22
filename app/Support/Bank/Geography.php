<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Geography
{
    public const EAST_AFRICA = ['Tanzania' => 'Dodoma', 'Kenya' => 'Nairobi', 'Uganda' => 'Kampala', 'Rwanda' => 'Kigali', 'Burundi' => 'Gitega', 'South Sudan' => 'Juba', 'DR Congo' => 'Kinshasa', 'Somalia' => 'Mogadishu', 'Ethiopia' => 'Addis Ababa'];

    public const AFRICA = [
        'Algeria' => 'Algiers', 'Angola' => 'Luanda', 'Benin' => 'Porto-Novo', 'Botswana' => 'Gaborone', 'Burkina Faso' => 'Ouagadougou', 'Cameroon' => 'Yaoundé', 'Cape Verde' => 'Praia',
        'Central African Republic' => 'Bangui', 'Chad' => "N'Djamena", 'Comoros' => 'Moroni', 'Republic of the Congo' => 'Brazzaville', 'Egypt' => 'Cairo', 'Equatorial Guinea' => 'Malabo',
        'Eritrea' => 'Asmara', 'Gabon' => 'Libreville', 'The Gambia' => 'Banjul', 'Ghana' => 'Accra', 'Guinea' => 'Conakry', 'Lesotho' => 'Maseru', 'Liberia' => 'Monrovia', 'Libya' => 'Tripoli',
        'Madagascar' => 'Antananarivo', 'Malawi' => 'Lilongwe', 'Mali' => 'Bamako', 'Mauritania' => 'Nouakchott', 'Mauritius' => 'Port Louis', 'Morocco' => 'Rabat', 'Mozambique' => 'Maputo',
        'Namibia' => 'Windhoek', 'Niger' => 'Niamey', 'Nigeria' => 'Abuja', 'Senegal' => 'Dakar', 'Seychelles' => 'Victoria', 'Sierra Leone' => 'Freetown', 'Sudan' => 'Khartoum',
        'Togo' => 'Lomé', 'Zambia' => 'Lusaka', 'Zimbabwe' => 'Harare',
    ];

    public const WORLD = [
        'United Kingdom' => 'London', 'France' => 'Paris', 'Germany' => 'Berlin', 'Italy' => 'Rome', 'Spain' => 'Madrid', 'Portugal' => 'Lisbon', 'Russia' => 'Moscow', 'China' => 'Beijing',
        'Japan' => 'Tokyo', 'India' => 'New Delhi', 'Pakistan' => 'Islamabad', 'Saudi Arabia' => 'Riyadh', 'United Arab Emirates' => 'Abu Dhabi', 'Brazil' => 'Brasília', 'Argentina' => 'Buenos Aires',
        'United States of America' => 'Washington, D.C.', 'Canada' => 'Ottawa', 'Australia' => 'Canberra', 'Turkey' => 'Ankara', 'Iran' => 'Tehran', 'South Korea' => 'Seoul', 'Belgium' => 'Brussels',
        'Netherlands' => 'Amsterdam', 'Norway' => 'Oslo', 'Sweden' => 'Stockholm', 'Greece' => 'Athens', 'Oman' => 'Muscat', 'Qatar' => 'Doha', 'Cuba' => 'Havana', 'Peru' => 'Lima',
        'Chile' => 'Santiago', 'Thailand' => 'Bangkok', 'Vietnam' => 'Hanoi', 'Poland' => 'Warsaw', 'Switzerland' => 'Bern', 'Ireland' => 'Dublin', 'Philippines' => 'Manila',
    ];

    public const REGIONS = ['Kagera' => 'Bukoba', 'Katavi' => 'Mpanda', 'Kilimanjaro' => 'Moshi', 'Manyara' => 'Babati', 'Mara' => 'Musoma', 'Pwani' => 'Kibaha', 'Rukwa' => 'Sumbawanga',
        'Ruvuma' => 'Songea', 'Simiyu' => 'Bariadi', 'Songwe' => 'Vwawa', 'Pemba North' => 'Wete', 'Pemba South' => 'Chake Chake', 'Unguja North' => 'Mkokotoni', 'Unguja South' => 'Koani'];

    public static function build(M $m): void
    {
        $m->at('primary', 'Our country');
        $m->both(self::EAST_AFRICA, 'What is the capital city of %s?', '%s is the capital city of which country?');
        $m->both(self::REGIONS, 'What is the headquarters (main town) of %s Region?', '%s is the headquarters of which region?');
        $primary = [
            ['What is the capital city of Tanzania?', 'Dodoma', ['Dar es Salaam', 'Arusha', 'Mwanza']],
            ['What is the highest mountain in Africa?', 'Mount Kilimanjaro', ['Mount Kenya', 'Mount Meru', 'Mount Elgon']],
            ['What is the largest lake in Africa?', 'Lake Victoria', ['Lake Tanganyika', 'Lake Nyasa', 'Lake Chad']],
            ['What is the deepest lake in Africa?', 'Lake Tanganyika', ['Lake Victoria', 'Lake Nyasa', 'Lake Rukwa']],
            ['What is the longest river in Africa?', 'River Nile', ['River Congo', 'River Zambezi', 'River Niger']],
            ['Which is the longest river found only inside Tanzania?', 'Rufiji', ['Pangani', 'Ruvuma', 'Kagera']],
            ['Which ocean is on the coast of Tanzania?', 'Indian Ocean', ['Atlantic Ocean', 'Pacific Ocean', 'Arctic Ocean']],
            ['What are the two main islands of Zanzibar?', 'Unguja and Pemba', ['Mafia and Pemba', 'Unguja and Mafia', 'Ukerewe and Pemba']],
            ['Which river forms part of the border between Tanzania and Mozambique?', 'River Ruvuma', ['River Rufiji', 'River Kagera', 'River Pangani']],
            ['Which large crater is found in northern Tanzania?', 'Ngorongoro', ['Serengeti', 'Mikumi', 'Tarangire']],
            ['How many continents are there?', '7', ['5', '6', '8']],
            ['What is the largest continent?', 'Asia', ['Africa', 'Europe', 'Australia']],
            ['What is the largest ocean?', 'Pacific Ocean', ['Atlantic Ocean', 'Indian Ocean', 'Arctic Ocean']],
            ['What is the largest hot desert in the world?', 'Sahara', ['Kalahari', 'Namib', 'Gobi']],
            ['The imaginary line at 0° latitude is called the …', 'Equator', ['Prime Meridian', 'Tropic of Cancer', 'International Date Line']],
            ['The imaginary line at 0° longitude is called the …', 'Prime Meridian', ['Equator', 'Tropic of Capricorn', 'Arctic Circle']],
            ['In which direction does the Sun rise?', 'east', ['west', 'north', 'south']],
            ['Which instrument shows direction?', 'compass', ['thermometer', 'barometer', 'rain gauge']],
        ];
        foreach ($primary as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
        $weather = ['rainfall' => 'rain gauge', 'temperature' => 'thermometer', 'wind direction' => 'wind vane', 'wind speed' => 'anemometer', 'air pressure' => 'barometer',
            'humidity' => 'hygrometer', 'hours of sunshine' => 'sunshine recorder'];
        $m->both($weather, 'Which instrument measures %s?', 'What does a %s measure?');
        $parks = ['Mikumi' => 'Morogoro', 'Ruaha' => 'Iringa', 'Tarangire' => 'Manyara', 'Gombe' => 'Kigoma', 'Katavi' => 'Katavi'];
        $m->both($parks, 'In which region is %s National Park?');

        $m->at('lower', 'Africa');
        $m->both(self::AFRICA, 'What is the capital city of %s?', '%s is the capital city of which country?');
        $features = [
            ['Which river has the Victoria Falls?', 'Zambezi', ['Nile', 'Congo', 'Limpopo']],
            ['Which river flows out of Lake Victoria?', 'White Nile', ['Kagera', 'Blue Nile', 'Congo']],
            ['In which country does the Blue Nile begin?', 'Ethiopia', ['Sudan', 'Uganda', 'Egypt']],
            ['Which desert is in southern Africa?', 'Kalahari', ['Sahara', 'Gobi', 'Arabian']],
            ['Which long valley runs from the Red Sea through East Africa?', 'the Great Rift Valley', ['the Congo Basin', 'the Nile Delta', 'the Atlas Valley']],
            ['Which mountains are in north-west Africa?', 'Atlas Mountains', ['Drakensberg', 'Ruwenzori', 'Usambara']],
            ['Which mountains are in South Africa and Lesotho?', 'Drakensberg', ['Atlas', 'Ruwenzori', 'Ethiopian Highlands']],
            ['Lake Nyasa is shared by Tanzania, Mozambique and …', 'Malawi', ['Zambia', 'Kenya', 'Burundi']],
            ['Lake Victoria is shared by Tanzania, Kenya and …', 'Uganda', ['Rwanda', 'Burundi', 'Malawi']],
            ['Which canal joins the Mediterranean Sea and the Red Sea?', 'Suez Canal', ['Panama Canal', 'Kiel Canal', 'Nile Canal']],
            ['Which is the largest country in Africa by area?', 'Algeria', ['Nigeria', 'DR Congo', 'Sudan']],
            ['Which African country has the most people?', 'Nigeria', ['Ethiopia', 'Egypt', 'DR Congo']],
            ['Which large basin in central Africa has thick rainforest?', 'Congo Basin', ['Chad Basin', 'Kalahari Basin', 'Nile Basin']],
            ['Which lake in Tanzania is very salty and has many flamingos?', 'Lake Natron', ['Lake Victoria', 'Lake Tanganyika', 'Lake Nyasa']],
            ['Lake Tanganyika is an example of a …', 'rift valley lake', ['crater lake', 'man-made lake', 'ox-bow lake']],
            ['Lake Nyumba ya Mungu is an example of a …', 'man-made lake', ['crater lake', 'rift valley lake', 'ox-bow lake']],
        ];
        foreach ($features as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
        $minerals = ['Geita' => 'gold', 'Mererani' => 'tanzanite', 'Mwadui' => 'diamonds', 'Songo Songo' => 'natural gas', 'Kiwira' => 'coal', 'Uvinza' => 'salt'];
        $m->both($minerals, 'Which mineral is mined or produced at %s?', 'Where in Tanzania is %s mainly found?');
        $m->repeat(35, function () use ($m) {
            [$scale, $cm] = [M::any([10000, 20000, 25000, 50000, 100000, 250000]), M::r(2, 20)];

            return $m->num("On a map with scale 1:".M::n($scale).", two places are $cm cm apart. What is the real distance?", $cm * $scale / 100000, "1 cm on the map is ".M::n($scale / 100000).' km.', ' km', [$cm * $scale / 1000, $cm * $scale / 10000, $cm * $scale / 1000000]);
        });
        $m->repeat(15, function () use ($m) {
            $km = M::r(2, 30);
            $scale = M::any([50000, 100000, 200000]);

            return $m->num("Two towns are $km km apart. How far apart are they on a map with scale 1:".M::n($scale).'?', $km * 100000 / $scale, null, ' cm', [$km * 100000 / $scale * 10, $km / 10]);
        });

        $m->at('upper', 'World');
        $m->both(self::WORLD, 'What is the capital city of %s?', '%s is the capital city of which country?');
        $m->repeat(45, function () use ($m) {
            [$a, $b] = [M::r(-12, 12) * 15, M::r(-12, 12) * 15];
            if ($a === $b) {
                return false;
            }
            $hour = M::r(6, 18);
            $local = ($hour + ($b - $a) / 15 + 48) % 24;
            $name = fn (int $deg) => abs($deg).'°'.($deg >= 0 ? 'E' : 'W');
            $clock = fn (int $h) => sprintf('%d:00 %s', ($h % 12) ?: 12, $h < 12 ? 'a.m.' : 'p.m.');

            return $m->add("It is {$clock($hour)} at a place on longitude {$name($a)}. What is the local time at longitude {$name($b)}?", $clock($local), [$clock(($hour - ($b - $a) / 15 + 48) % 24), $clock(($local + 1) % 24), $clock(($local + 23) % 24), $clock(($hour + 12) % 24), $clock(($local + 2) % 24), $clock(($local + 22) % 24)], 'Time changes by 1 hour for every 15° of longitude; it is later to the east.');
        });
        $rocks = ['granite' => 'igneous', 'basalt' => 'igneous', 'sandstone' => 'sedimentary', 'limestone' => 'sedimentary', 'shale' => 'sedimentary', 'coal' => 'sedimentary',
            'marble' => 'metamorphic', 'slate' => 'metamorphic', 'quartzite' => 'metamorphic', 'gneiss' => 'metamorphic'];
        foreach ($rocks as $rock => $kind) {
            $m->pick("What type of rock is $rock?", $kind, ['igneous', 'sedimentary', 'metamorphic', 'volcanic ash']);
        }
        $changed = ['limestone' => 'marble', 'shale' => 'slate', 'sandstone' => 'quartzite', 'granite' => 'gneiss'];
        $m->both($changed, 'Heat and pressure change %s into …', 'Which rock changes into %s under heat and pressure?');
        $world = [
            ['At what latitude is the Tropic of Cancer?', '23½°N', ['23½°S', '66½°N', '0°']],
            ['At what latitude is the Tropic of Capricorn?', '23½°S', ['23½°N', '66½°S', '45°S']],
            ['Which line is at 180° longitude?', 'International Date Line', ['Prime Meridian', 'Equator', 'Arctic Circle']],
            ['How long does the Earth take to turn once on its axis?', 'about 24 hours', ['about 365 days', 'about 30 days', 'about 12 hours']],
            ['How long does the Earth take to go once around the Sun?', 'about 365¼ days', ['24 hours', '28 days', '100 days']],
            ['What causes day and night?', 'the rotation of the Earth', ['the revolution of the Earth', 'the Moon', 'the tilt of the Sun']],
            ['What causes the seasons?', 'the tilt of the Earth as it goes round the Sun', ['the rotation of the Earth', 'the distance of the Moon', 'clouds']],
            ['Which layer of the Earth do we live on?', 'the crust', ['the mantle', 'the outer core', 'the inner core']],
            ['Hot melted rock under the ground is called …', 'magma', ['lava', 'basalt', 'ash']],
            ['Melted rock that comes out of a volcano is called …', 'lava', ['magma', 'granite', 'sediment']],
            ['The breaking down of rocks where they are is called …', 'weathering', ['erosion', 'deposition', 'transportation']],
            ['The wearing away and carrying of rock by water, wind or ice is called …', 'erosion', ['weathering', 'deposition', 'folding']],
            ['Which type of rainfall is common near Lake Victoria in the afternoon?', 'convectional rainfall', ['relief rainfall', 'frontal rainfall', 'cyclonic rainfall']],
            ['Rain on the windward side of a mountain is called …', 'relief rainfall', ['convectional rainfall', 'frontal rainfall', 'acid rain']],
            ['The dry side of a mountain is called the …', 'leeward side', ['windward side', 'rain side', 'summit']],
            ['Which climate has rain all year and high temperatures?', 'equatorial climate', ['desert climate', 'Mediterranean climate', 'tundra climate']],
            ['Which vegetation covers much of central Tanzania?', 'savanna woodland (miombo)', ['tropical rainforest', 'tundra', 'coniferous forest']],
            ['Which kind of farming grows one crop on a large estate for sale?', 'plantation farming', ['shifting cultivation', 'subsistence farming', 'pastoralism']],
            ['Moving with herds of animals to find water and pasture is called …', 'nomadic pastoralism', ['plantation farming', 'mixed farming', 'horticulture']],
            ['Which crop is grown on the slopes of Mount Kilimanjaro for export?', 'coffee', ['sisal', 'cotton', 'cashew nuts']],
            ['Which crop is grown mostly in Mtwara and Lindi for export?', 'cashew nuts', ['tea', 'pyrethrum', 'coffee']],
            ['Which crop is grown mostly in Shinyanga and Simiyu?', 'cotton', ['tea', 'cloves', 'cashew nuts']],
            ['Which spice is Pemba famous for?', 'cloves', ['vanilla', 'pepper', 'cinnamon']],
            ['Which crop was grown on large estates in Tanga for making ropes?', 'sisal', ['cotton', 'tea', 'coffee']],
        ];
        foreach ($world as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('advanced', 'Statistics and maps');
        $months = ['January', 'February', 'March', 'April', 'May', 'June'];
        $m->repeat(20, function () use ($m, $months) {
            $temps = array_map(fn () => M::r(14, 34), $months);
            if (array_sum($temps) % 6 !== 0) {
                return false;
            }

            return $m->num('The mean monthly temperatures (°C) from January to June were '.implode(', ', $temps).'. What is the mean temperature?', array_sum($temps) / 6, 'Add them and divide by 6.', ' °C', [max($temps) - min($temps), max($temps)]);
        });
        $m->repeat(20, function () use ($m, $months) {
            $temps = array_map(fn () => M::r(10, 35), $months);

            return $m->num('The monthly temperatures (°C) were '.implode(', ', $temps).'. What is the annual range for these months?', max($temps) - min($temps), 'Range = highest − lowest.', ' °C', [max($temps) + min($temps), max($temps), round(array_sum($temps) / 6)]);
        });
        $m->repeat(15, function () use ($m) {
            $rain = array_map(fn () => M::r(0, 30) * 10, range(1, 6));

            return $m->num('Rainfall (mm) for six months was '.implode(', ', $rain).'. What is the total rainfall?', array_sum($rain), null, ' mm', [array_sum($rain) / 6, max($rain)]);
        });
        $m->repeat(20, function () use ($m) {
            [$density, $area] = [M::r(5, 400), M::r(2, 90) * 100];

            return $m->num('A district has '.M::n($density * $area).' people on '.M::n($area).' km². What is the population density?', $density, 'Density = people ÷ area.', ' people per km²', [$density * 10, $area]);
        });
        $m->repeat(15, function () use ($m) {
            [$births, $deaths] = [M::r(20, 50), M::r(5, 20)];

            return $m->num("A country has a birth rate of $births per 1,000 and a death rate of $deaths per 1,000. What is its natural increase per 1,000?", $births - $deaths, 'Natural increase = birth rate − death rate.', '', [$births + $deaths, $births]);
        });
        $m->repeat(15, function () use ($m) {
            [$interval, $count] = [M::any([10, 20, 50, 100]), M::r(2, 9)];
            $base = M::r(5, 30) * 100;

            return $m->num("A contour map has a contour interval of $interval m. A hill top is $count contour lines above the ".M::n($base).' m contour. About how high is it?', $base + $interval * $count, null, ' m', [$base + $interval, $interval * $count]);
        });
        $advanced = [
            ['Which energy source comes from hot rocks deep underground, as at Olkaria in Kenya?', 'geothermal energy', ['solar energy', 'wind energy', 'nuclear energy']],
            ['What is the dam built on the Rufiji River for electricity called?', 'Julius Nyerere Hydropower Station', ['Kidatu', 'Mtera', 'Owen Falls']],
            ['A map that shows heights with lines joining places of equal height uses …', 'contours', ['isobars', 'isotherms', 'isohyets']],
            ['Lines on a map joining places with equal rainfall are …', 'isohyets', ['isobars', 'isotherms', 'contours']],
            ['Lines on a map joining places with equal temperature are …', 'isotherms', ['isohyets', 'isobars', 'contours']],
            ['Lines on a map joining places with equal air pressure are …', 'isobars', ['isotherms', 'isohyets', 'contours']],
            ['Moving from the countryside to towns is called …', 'rural–urban migration', ['emigration', 'immigration', 'urbanisation of villages']],
            ['A large city that has grown to join nearby towns is a …', 'conurbation', ['village', 'hamlet', 'township']],
            ['Which gas makes up most of the air?', 'nitrogen', ['oxygen', 'carbon dioxide', 'argon']],
            ['The layer of air closest to the Earth is the …', 'troposphere', ['stratosphere', 'mesosphere', 'thermosphere']],
            ['The ozone layer is mainly in the …', 'stratosphere', ['troposphere', 'mesosphere', 'ionosphere']],
            ['Which wind system brings the long and short rains to East Africa?', 'the monsoon winds', ['the westerlies', 'the polar easterlies', 'the harmattan']],
            ['A large bend in a river that may later form a lake is a …', 'meander', ['delta', 'waterfall', 'gorge']],
            ['A flat area of deposited mud at the mouth of a river is a …', 'delta', ['meander', 'levee', 'gorge']],
            ['Which method of farming on slopes helps to stop soil erosion?', 'terracing', ['overgrazing', 'monoculture', 'burning']],
        ];
        foreach ($advanced as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
    }
}
