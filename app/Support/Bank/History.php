<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class History
{
    /** [band, year, what happened] */
    public const EVENTS = [
        ['primary', 1961, 'Tanganyika became independent'],
        ['primary', 1964, 'Tanganyika and Zanzibar united to form Tanzania'],
        ['primary', 1967, 'the Arusha Declaration was announced'],
        ['primary', 1963, 'Zanzibar became independent from Britain'],
        ['primary', 1954, 'TANU was formed'],
        ['primary', 1977, 'CCM was formed'],
        ['primary', 1992, 'Tanzania brought back multi-party politics'],
        ['primary', 1973, 'the government decided to move the capital to Dodoma'],
        ['primary', 1959, 'Mary Leakey found the skull of Zinjanthropus at Olduvai Gorge'],
        ['primary', 1999, 'Mwalimu Julius Nyerere died'],
        ['lower', 1884, 'the Berlin Conference began'],
        ['lower', 1885, 'the Berlin Conference ended'],
        ['lower', 1905, 'the Maji Maji war began'],
        ['lower', 1888, 'the Abushiri resistance began'],
        ['lower', 1891, 'Mkwawa defeated the Germans at Lugalo'],
        ['lower', 1898, 'Chief Mkwawa died'],
        ['lower', 1919, 'Tanganyika was given to Britain to govern after the First World War'],
        ['lower', 1873, 'the slave market in Zanzibar was closed'],
        ['lower', 1840, 'Sultan Seyyid Said moved his capital from Oman to Zanzibar'],
        ['lower', 1498, 'Vasco da Gama reached the East African coast'],
        ['lower', 1952, 'the Mau Mau uprising led to a state of emergency in Kenya'],
        ['lower', 1890, 'the Heligoland Treaty was signed'],
        ['upper', 1957, 'Ghana became independent'],
        ['upper', 1960, 'Nigeria became independent'],
        ['upper', 1962, 'Uganda became independent'],
        ['upper', 1963, 'Kenya became independent'],
        ['upper', 1964, 'Zambia and Malawi became independent'],
        ['upper', 1963, 'the Organisation of African Unity (OAU) was formed'],
        ['upper', 2002, 'the African Union replaced the OAU'],
        ['upper', 1975, 'Mozambique and Angola became independent'],
        ['upper', 1980, 'Zimbabwe became independent'],
        ['upper', 1990, 'Namibia became independent'],
        ['upper', 1994, 'Nelson Mandela became president of South Africa'],
        ['upper', 1979, 'Tanzania defeated Idi Amin in the Kagera War'],
        ['upper', 1967, 'the first East African Community was formed'],
        ['upper', 1977, 'the first East African Community broke up'],
        ['upper', 2000, 'the present East African Community started again'],
        ['upper', 1980, 'SADCC, the body that became SADC, was formed'],
        ['upper', 1922, 'Egypt became independent from Britain'],
        ['upper', 1956, 'Sudan became independent'],
        ['advanced', 1914, 'the First World War began'],
        ['advanced', 1918, 'the First World War ended'],
        ['advanced', 1939, 'the Second World War began'],
        ['advanced', 1945, 'the Second World War ended'],
        ['advanced', 1945, 'the United Nations was formed'],
        ['advanced', 1789, 'the French Revolution began'],
        ['advanced', 1776, 'the American colonies declared independence'],
        ['advanced', 1917, 'the Russian Revolution took place'],
        ['advanced', 1929, 'the Great Depression began'],
        ['advanced', 1989, 'the Berlin Wall fell'],
        ['advanced', 1991, 'the Soviet Union broke up'],
        ['advanced', 1920, 'the League of Nations was formed'],
        ['advanced', 1869, 'the Suez Canal was opened'],
        ['advanced', 1807, 'Britain abolished the slave trade'],
        ['advanced', 1948, 'apartheid became the official policy of South Africa'],
        ['advanced', 1955, 'the Bandung Conference of Asian and African countries took place'],
        ['advanced', 1961, 'the Non-Aligned Movement was founded in Belgrade'],
        ['primary', 1985, 'Ali Hassan Mwinyi became president of Tanzania'],
        ['primary', 1995, 'Benjamin Mkapa became president of Tanzania'],
        ['primary', 2005, 'Jakaya Kikwete became president of Tanzania'],
        ['primary', 2015, 'John Magufuli became president of Tanzania'],
        ['primary', 2021, 'Samia Suluhu Hassan became president of Tanzania'],
        ['lower', 1907, 'the Maji Maji war ended'],
        ['upper', 1961, 'Sierra Leone became independent'],
        ['upper', 1962, 'Rwanda and Burundi became independent'],
        ['upper', 2011, 'South Sudan became independent'],
        ['upper', 1993, 'Eritrea became independent'],
        ['advanced', 1994, 'the genocide against the Tutsi took place in Rwanda'],
        ['advanced', 1963, 'Martin Luther King gave his "I have a dream" speech'],
        ['advanced', 1969, 'people first landed on the Moon'],
    ];

    public static function build(M $m): void
    {
        foreach (self::EVENTS as [$band, $year, $event]) {
            $m->at($band, 'Dates');
            $m->add("What year was it when $event?", (string) $year, array_map('strval', [$year + 1, $year - 1, $year + 10, $year - 3, $year + 4]));
            $m->at($band, 'Events');
            $others = array_values(array_map(fn ($row) => ucfirst($row[2]), array_filter(self::EVENTS, fn ($row) => abs($row[1] - $year) > 2)));
            $m->pick("Which of these happened in $year?", ucfirst($event), $others);
        }

        $m->at('lower', 'Timelines');
        $m->repeat(200, function () use ($m) {
            $picked = array_rand(self::EVENTS, 4);
            $rows = array_map(fn ($i) => self::EVENTS[$i], $picked);
            $years = array_column($rows, 1);
            if (count(array_unique($years)) < 4) {
                return false;
            }
            usort($rows, fn ($a, $b) => $a[1] <=> $b[1]);
            $band = max(array_map(fn ($row) => array_search($row[0], ['primary', 'lower', 'upper', 'advanced'], true), $rows));
            $m->at(['primary', 'lower', 'upper', 'advanced'][$band], 'Timelines');

            return $m->add('Which of these happened first?', ucfirst($rows[0][2]), array_map(fn ($row) => ucfirst($row[2]), array_slice($rows, 1)), ucfirst($rows[0][2]).' in '.$rows[0][1].'.');
        });
        $m->repeat(150, function () use ($m) {
            [$a, $b] = array_map(fn ($i) => self::EVENTS[$i], array_rand(self::EVENTS, 2));
            if ($a[1] === $b[1]) {
                return false;
            }
            [$first, $last] = $a[1] < $b[1] ? [$a, $b] : [$b, $a];
            $band = max(array_search($a[0], ['primary', 'lower', 'upper', 'advanced'], true), array_search($b[0], ['primary', 'lower', 'upper', 'advanced'], true));
            $m->at(['primary', 'lower', 'upper', 'advanced'][$band], 'Timelines');

            return $m->num("How many years passed between when {$first[2]} ({$first[1]}) and when {$last[2]} ({$last[1]})?", $last[1] - $first[1], null, ' years', [$last[1] - $first[1] + 1, $last[1] - $first[1] + 10]);
        });

        $m->at('primary', 'Centuries');
        $m->repeat(25, function () use ($m) {
            $year = M::r(1001, 2099);
            $century = intdiv($year - 1, 100) + 1;
            $name = fn (int $c) => $c.(in_array($c % 100, [11, 12, 13], true) ? 'th' : ([1 => 'st', 2 => 'nd', 3 => 'rd'][$c % 10] ?? 'th')).' century';

            return $m->add("In which century is the year $year?", $name($century), [$name($century - 1), $name($century + 1), $name($century + 2)], 'Years '.($century - 1)."01 to {$century}00 make the {$name($century)}.");
        });

        $m->at('primary', 'Leaders');
        $presidents = ['first' => 'Julius Kambarage Nyerere', 'second' => 'Ali Hassan Mwinyi', 'third' => 'Benjamin William Mkapa', 'fourth' => 'Jakaya Mrisho Kikwete', 'fifth' => 'John Pombe Joseph Magufuli', 'sixth' => 'Samia Suluhu Hassan'];
        $m->both($presidents, 'Who was the %s president of the United Republic of Tanzania?', 'Which president of Tanzania was %s?');
        $leaders = ['Julius Nyerere' => 'Tanganyika', 'Jomo Kenyatta' => 'Kenya', 'Milton Obote' => 'Uganda', 'Kwame Nkrumah' => 'Ghana', 'Kenneth Kaunda' => 'Zambia', 'Hastings Kamuzu Banda' => 'Malawi',
            'Samora Machel' => 'Mozambique', 'Agostinho Neto' => 'Angola', 'Sam Nujoma' => 'Namibia', 'Patrice Lumumba' => 'Congo', 'Léopold Sédar Senghor' => 'Senegal', 'Sékou Touré' => 'Guinea'];
        $m->at('upper', 'Leaders');
        $m->both($leaders, '%s led which country at its independence?', 'Who led %s at independence?');
        $m->at('lower', 'Resistance');
        $resistance = ['Chief Mkwawa' => 'the Hehe', 'Abushiri bin Salim' => 'the coast people', 'Kinjikitile Ngwale' => 'the Maji Maji fighters', 'Chief Isike' => 'the Nyamwezi of Unyanyembe', 'Chief Meli' => 'the Chagga of Moshi', 'Chief Machemba' => 'the Yao'];
        $m->both($resistance, '%s led the resistance of …', 'Who led the resistance of %s against the Germans?');
        $lower = [
            ['Which country colonised Tanganyika first?', 'Germany', ['Britain', 'Portugal', 'France']],
            ['Which country ruled Tanganyika after the First World War?', 'Britain', ['Germany', 'Portugal', 'Belgium']],
            ['Which company first took control of Tanganyika for Germany?', 'the German East Africa Company', ['the Imperial British East Africa Company', 'the Royal Niger Company', 'the British South Africa Company']],
            ['Which company took control of Kenya and Uganda for Britain?', 'the Imperial British East Africa Company', ['the German East Africa Company', 'the Royal Niger Company', 'the Dutch East India Company']],
            ['Which European explorer reached Lake Tanganyika with Burton in 1858?', 'John Speke', ['David Livingstone', 'Henry Stanley', 'Vasco da Gama']],
            ['Where did Henry Stanley meet David Livingstone in 1871?', 'Ujiji', ['Bagamoyo', 'Tabora', 'Kilwa']],
            ['What did the Maji Maji fighters believe would protect them from bullets?', 'holy water', ['amulets of gold', 'shields of iron', 'special clothes']],
            ['Which ancient city-state on the Tanzanian coast was famous for gold trade?', 'Kilwa', ['Tabora', 'Ujiji', 'Dodoma']],
            ['The long-distance trade in East Africa was mainly in ivory and …', 'slaves', ['coffee', 'sisal', 'cotton']],
            ['Which people were famous long-distance traders from western Tanzania?', 'the Nyamwezi', ['the Maasai', 'the Chagga', 'the Makonde']],
            ['Who was the founder of the Ngoni kingdoms that came to southern Tanzania?', 'Zwangendaba', ['Shaka', 'Mirambo', 'Mkwawa']],
            ['Which Nyamwezi leader built a strong state in the 19th century?', 'Mirambo', ['Mkwawa', 'Zwangendaba', 'Kinjikitile']],
            ['What was Tanganyika called under the Germans?', 'German East Africa', ['Tanganyika Territory', 'British East Africa', 'Azania']],
            ['Indirect rule in Tanganyika was brought in by …', 'Governor Donald Cameron', ['Governor Edward Twining', 'Carl Peters', 'Governor Richard Turnbull']],
            ['Which German founded the German East Africa Company?', 'Carl Peters', ['Otto von Bismarck', 'Hermann von Wissmann', 'Kaiser Wilhelm']],
        ];
        foreach ($lower as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('primary', 'Sources of history');
        $sources = [
            ['Stories passed from old people to young people are called …', 'oral traditions', ['archives', 'museums', 'archaeology']],
            ['A place where old objects are kept for people to see is a …', 'museum', ['archive', 'library', 'market']],
            ['A place where old government records are kept is an …', 'archive', ['museum', 'airport', 'office of education']],
            ['The study of the past by digging up old remains is called …', 'archaeology', ['geography', 'biology', 'astronomy']],
            ['Where is Olduvai Gorge?', 'in northern Tanzania', ['in Kenya', 'in southern Tanzania', 'in Zanzibar']],
            ['The early people who first made fire and tools lived during the …', 'Stone Age', ['Iron Age', 'Industrial Age', 'Space Age']],
            ['Which is the oldest stage in the history of tools?', 'Old Stone Age', ['Iron Age', 'Middle Stone Age', 'New Stone Age']],
            ['Who was the first prime minister of Tanganyika?', 'Julius Nyerere', ['Rashidi Kawawa', 'Edward Sokoine', 'Abeid Karume']],
            ['Who was the first president of Zanzibar after the revolution?', 'Abeid Amani Karume', ['Aboud Jumbe', 'Julius Nyerere', 'Ali Hassan Mwinyi']],
            ['Where was the Arusha Declaration announced?', 'Arusha', ['Dodoma', 'Dar es Salaam', 'Zanzibar']],
            ['What does Ujamaa mean?', 'familyhood', ['independence', 'freedom', 'hard work']],
            ['On which date is Union Day celebrated?', '26 April', ['9 December', '12 January', '7 July']],
            ['On which date is Independence Day (Uhuru Day) celebrated?', '9 December', ['26 April', '12 January', '1 May']],
            ['On which date is the Zanzibar Revolution remembered?', '12 January', ['26 April', '9 December', '7 July']],
            ['On which date is Nyerere Day remembered?', '14 October', ['9 December', '7 April', '26 April']],
            ['On which date is Karume Day remembered?', '7 April', ['14 October', '12 January', '1 May']],
        ];
        foreach ($sources as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('advanced', 'World history');
        $world = [
            ['Which event started the First World War?', 'the killing of Archduke Franz Ferdinand', ['the invasion of Poland', 'the attack on Pearl Harbor', 'the Russian Revolution']],
            ['Which event started the Second World War in Europe?', 'the German invasion of Poland', ['the killing of Archduke Franz Ferdinand', 'the fall of the Berlin Wall', 'the Great Depression']],
            ['Which treaty ended the First World War with Germany?', 'the Treaty of Versailles', ['the Treaty of Paris', 'the Heligoland Treaty', 'the Treaty of Rome']],
            ['Who led Germany during the Second World War?', 'Adolf Hitler', ['Benito Mussolini', 'Joseph Stalin', 'Kaiser Wilhelm II']],
            ['Who led Italy as a fascist dictator?', 'Benito Mussolini', ['Adolf Hitler', 'Francisco Franco', 'Winston Churchill']],
            ['Who led the Russian Revolution of 1917?', 'Vladimir Lenin', ['Joseph Stalin', 'Karl Marx', 'Leon Trotsky']],
            ['Which country first had the Industrial Revolution?', 'Britain', ['France', 'Germany', 'the United States']],
            ['The rivalry between the USA and the Soviet Union after 1945 was called the …', 'Cold War', ['Great War', 'Hundred Years War', 'Scramble for Africa']],
            ['The rush of European countries to take land in Africa is called the …', 'Scramble for Africa', ['Cold War', 'Industrial Revolution', 'Renaissance']],
            ['Where is the headquarters of the African Union?', 'Addis Ababa', ['Arusha', 'Nairobi', 'Accra']],
            ['Where is the headquarters of the East African Community?', 'Arusha', ['Nairobi', 'Kampala', 'Kigali']],
            ['Where is the headquarters of the United Nations?', 'New York', ['Geneva', 'Paris', 'London']],
            ['Which policy kept races apart by law in South Africa?', 'apartheid', ['indirect rule', 'assimilation', 'Ujamaa']],
            ['Which French policy tried to make Africans into French citizens in culture?', 'assimilation', ['indirect rule', 'apartheid', 'association']],
            ['Which British policy ruled through local chiefs?', 'indirect rule', ['assimilation', 'direct rule', 'apartheid']],
            ['Which country was never colonised and defeated Italy at Adwa in 1896?', 'Ethiopia', ['Liberia', 'Egypt', 'Ghana']],
            ['Which West African country was founded for freed slaves from America?', 'Liberia', ['Sierra Leone', 'Ghana', 'Nigeria']],
            ['Which country fought a long war of independence against France from 1954 to 1962?', 'Algeria', ['Morocco', 'Tunisia', 'Senegal']],
        ];
        foreach ($world as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
    }
}
