<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Kiswahili
{
    private const ONES = [1 => 'moja', 2 => 'mbili', 3 => 'tatu', 4 => 'nne', 5 => 'tano', 6 => 'sita', 7 => 'saba', 8 => 'nane', 9 => 'tisa'];

    private const TENS = [1 => 'kumi', 2 => 'ishirini', 3 => 'thelathini', 4 => 'arobaini', 5 => 'hamsini', 6 => 'sitini', 7 => 'sabini', 8 => 'themanini', 9 => 'tisini'];

    public static function build(M $m): void
    {
        $m->at('primary', 'Namba');
        $m->repeat(40, function () use ($m) {
            $x = M::r(11, 999);

            return $m->add('Namba '.$x.' huandikwa kwa maneno vipi?', self::words($x), [self::words($x + 1), self::words($x + 10 > 999 ? $x - 10 : $x + 10), self::words((int) strrev((string) $x) ?: $x + 2), self::words($x - 1)]);
        });
        $m->repeat(20, function () use ($m) {
            $x = M::r(11, 999);

            return $m->num('"'.ucfirst(self::words($x)).'" ni namba gani?', $x, null, '', [(int) strrev((string) $x) === $x ? $x + 2 : (int) strrev((string) $x), $x + 10, $x - 1]);
        });

        $m->at('primary', 'Siku na miezi');
        $days = ['Jumatatu', 'Jumanne', 'Jumatano', 'Alhamisi', 'Ijumaa', 'Jumamosi', 'Jumapili'];
        $english = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($days as $i => $day) {
            $m->pick("Siku inayofuata $day ni ipi?", $days[($i + 1) % 7], $days);
            $m->pick("Siku iliyotangulia $day ni ipi?", $days[($i + 6) % 7], $days);
            $m->pick("\"{$english[$i]}\" kwa Kiswahili ni …", $day, $days);
        }
        $months = ['Januari', 'Februari', 'Machi', 'Aprili', 'Mei', 'Juni', 'Julai', 'Agosti', 'Septemba', 'Oktoba', 'Novemba', 'Desemba'];
        foreach ($months as $i => $month) {
            $m->pick("Mwezi unaofuata $month ni upi?", $months[($i + 1) % 12], $months);
            $m->pick('Mwezi wa '.self::words($i + 1).' wa mwaka ni upi?', $month, $months);
        }

        $m->at('primary', 'Msamiati');
        $vocabulary = ['red' => 'nyekundu', 'white' => 'nyeupe', 'black' => 'nyeusi', 'green' => 'kijani', 'yellow' => 'njano', 'head' => 'kichwa', 'hand' => 'mkono', 'leg' => 'mguu', 'eye' => 'jicho', 'ear' => 'sikio',
            'nose' => 'pua', 'mouth' => 'mdomo', 'tooth' => 'jino', 'hair' => 'nywele', 'stomach' => 'tumbo', 'dog' => 'mbwa', 'cat' => 'paka', 'cow' => "ng'ombe", 'goat' => 'mbuzi', 'sheep' => 'kondoo', 'lion' => 'simba',
            'elephant' => 'tembo', 'chicken' => 'kuku', 'fish' => 'samaki', 'snake' => 'nyoka', 'mother' => 'mama', 'father' => 'baba', 'grandmother' => 'bibi', 'grandfather' => 'babu', 'child' => 'mtoto', 'book' => 'kitabu',
            'pen' => 'kalamu', 'teacher' => 'mwalimu', 'pupil' => 'mwanafunzi', 'school' => 'shule', 'chair' => 'kiti', 'table' => 'meza', 'door' => 'mlango', 'window' => 'dirisha', 'water' => 'maji', 'bread' => 'mkate',
            'milk' => 'maziwa', 'egg' => 'yai', 'meat' => 'nyama', 'salt' => 'chumvi', 'sugar' => 'sukari', 'banana' => 'ndizi', 'sun' => 'jua', 'moon' => 'mwezi', 'star' => 'nyota', 'rain' => 'mvua', 'tree' => 'mti',
            'river' => 'mto', 'mountain' => 'mlima', 'sea' => 'bahari', 'to eat' => 'kula', 'to drink' => 'kunywa', 'to sleep' => 'kulala', 'to read' => 'kusoma', 'to write' => 'kuandika', 'to run' => 'kukimbia',
            'to play' => 'kucheza', 'to sing' => 'kuimba', 'to go' => 'kwenda', 'to come' => 'kuja'];
        $m->both($vocabulary, 'Neno la Kiingereza "%s" kwa Kiswahili ni …', 'Neno "%s" kwa Kiingereza ni …');

        $m->at('primary', 'Umoja na wingi');
        $plural = ['mtoto' => 'watoto', 'mwalimu' => 'walimu', 'mti' => 'miti', 'mkono' => 'mikono', 'kitabu' => 'vitabu', 'kiti' => 'viti', 'jicho' => 'macho', 'jino' => 'meno', 'gari' => 'magari', 'yai' => 'mayai',
            'ukuta' => 'kuta', 'ufunguo' => 'funguo', 'mlango' => 'milango', 'chungwa' => 'machungwa', 'kisu' => 'visu', 'mgeni' => 'wageni', 'mtu' => 'watu', 'jambo' => 'mambo', 'darasa' => 'madarasa',
            'kiatu' => 'viatu', 'mji' => 'miji', 'ubao' => 'mbao', 'wimbo' => 'nyimbo', 'ulimi' => 'ndimi', 'kidole' => 'vidole', 'jiwe' => 'mawe', 'embe' => 'maembe', 'shamba' => 'mashamba', 'mnyama' => 'wanyama', 'kijiko' => 'vijiko'];
        $m->both($plural, 'Wingi wa "%s" ni …', 'Umoja wa "%s" ni …');

        $m->at('lower', 'Vinyume na visawe');
        $opposite = ['refu' => 'fupi', 'kubwa' => 'dogo', 'cheka' => 'lia', 'kaa' => 'simama', 'ingia' => 'toka', 'fungua' => 'funga', 'juu' => 'chini', 'mchana' => 'usiku', 'kweli' => 'uongo', 'tajiri' => 'maskini',
            'nunua' => 'uza', 'uliza' => 'jibu', 'anza' => 'maliza', 'sahau' => 'kumbuka', 'joto' => 'baridi', 'mbele' => 'nyuma', 'nzito' => 'nyepesi', 'safi' => 'chafu', 'panda' => 'shuka', 'lala' => 'amka',
            'karibu' => 'mbali', 'ndani' => 'nje', 'penda' => 'chukia', 'washa' => 'zima', 'kulia' => 'kushoto', 'shinda' => 'shindwa'];
        $m->both($opposite, 'Kinyume cha "%s" ni …');
        $same = ['furaha' => 'shangwe', 'haraka' => 'upesi', 'ugonjwa' => 'maradhi', 'hasira' => 'ghadhabu', 'kifo' => 'mauti', 'dunia' => 'ulimwengu', 'rafiki' => 'sahibu', 'adui' => 'hasimu',
            'samahani' => 'radhi', 'kazi' => 'ajira', 'uzuri' => 'urembo', 'zawadi' => 'tuzo'];
        $m->both($same, 'Kisawe cha "%s" ni …');

        $m->at('lower', 'Nyakati');
        $people = ['ni' => 'mimi', 'u' => 'wewe', 'a' => 'yeye', 'tu' => 'sisi', 'm' => 'ninyi', 'wa' => 'wao'];
        $tenses = ['li' => 'wakati uliopita', 'na' => 'wakati uliopo', 'ta' => 'wakati ujao', 'me' => 'hali timilifu'];
        $roots = ['soma', 'cheza', 'lima', 'imba', 'andika', 'pika', 'jenga', 'piga'];
        $m->repeat(45, function () use ($m, $people, $tenses, $roots) {
            [$p, $t, $root] = [array_rand($people), array_rand($tenses), M::any($roots)];

            return $m->pick('Neno "'.$p.$t.$root.'" liko katika wakati gani?', $tenses[$t], array_values($tenses));
        });
        $m->repeat(30, function () use ($m, $people, $tenses, $roots) {
            [$p, $t, $root] = [array_rand($people), array_rand($tenses), M::any($roots)];

            return $m->pick('Katika neno "'.$p.$t.$root.'", kiambishi cha nafsi kinamwonyesha nani?', $people[$p], array_values($people));
        });
        $negative = ['ni' => ['si', 'siku', 'sita'], 'u' => ['hu', 'huku', 'huta'], 'a' => ['ha', 'haku', 'hata'], 'tu' => ['hatu', 'hatuku', 'hatuta'], 'm' => ['ham', 'hamku', 'hamta'], 'wa' => ['hawa', 'hawaku', 'hawata']];
        $m->repeat(40, function () use ($m, $negative, $roots) {
            $p = array_rand($negative);
            $root = M::any($roots);
            $t = M::any(['na', 'li', 'ta']);
            [$present, $past, $future] = $negative[$p];
            $right = match ($t) { 'na' => $present.substr($root, 0, -1).'i', 'li' => $past.$root, default => $future.$root };
            $wrong = [$present.$root, $past.substr($root, 0, -1).'i', $future.substr($root, 0, -1).'i', 'si'.$p.$t.$root, $p.'ta'.$root];

            return $m->add('Kanusho la "'.$p.$t.$root.'" ni …', $right, $wrong);
        });

        $m->at('upper', 'Methali');
        $proverbs = ['Haraka haraka' => 'haina baraka', 'Asiyefunzwa na mamaye' => 'hufunzwa na ulimwengu', 'Bandu bandu' => 'huisha gogo', 'Mtaka cha mvunguni' => 'sharti ainame',
            'Haba na haba' => 'hujaza kibaba', 'Usipoziba ufa' => 'utajenga ukuta', 'Akili ni nywele' => 'kila mtu ana zake', 'Mchelea mwana kulia' => 'hulia yeye', 'Fimbo ya mbali' => 'haiui nyoka',
            'Maji yakimwagika' => 'hayazoleki', 'Dalili ya mvua' => 'ni mawingu', 'Penye nia' => 'pana njia', 'Umoja ni nguvu' => 'utengano ni udhaifu', 'Kidole kimoja' => 'hakivunji chawa',
            'Mwenda pole' => 'hajikwai', 'Ukiona vyaelea' => 'vimeundwa', 'Samaki mkunje' => 'angali mbichi', 'Asiyesikia la mkuu' => 'huvunjika guu', 'Chovya chovya' => 'humaliza buyu la asali',
            'Hakuna marefu' => 'yasiyo na ncha', 'Mtoto umleavyo' => 'ndivyo akuavyo', 'Mkono mmoja' => 'haulei mwana', 'Ngoja ngoja' => 'huumiza matumbo', 'Mwenye macho' => 'haambiwi tazama',
            'Heri kujikwaa kidole' => 'kuliko kujikwaa ulimi', 'Mvumilivu' => 'hula mbivu', 'Ahadi ni' => 'deni', 'Tamaa mbele' => 'mauti nyuma', 'Mgema akisifiwa' => 'tembo hulitia maji', 'Pole pole' => 'ndio mwendo',
            'Kuishi kwingi' => 'ni kuona mengi', 'Damu nzito' => 'kuliko maji', 'Siku za mwizi ni' => 'arobaini', 'Jogoo la shamba' => 'haliwiki mjini', 'Kila ndege huruka' => 'kwa ubawa wake', 'Njia ya mwongo' => 'ni fupi'];
        $m->both($proverbs, 'Kamilisha methali: "%s …"', 'Methali ipi inaishia na "… %s"?');

        $m->at('upper', 'Aina za maneno');
        $kinds = [
            'nomino' => ['mti', 'Juma', 'furaha', 'kitabu', 'Dodoma', 'shule'],
            'kitenzi' => ['soma', 'kimbia', 'imba', 'lala', 'andika'],
            'kivumishi' => ['mzuri', 'mrefu', 'kubwa', 'safi', 'hodari'],
            'kielezi' => ['haraka', 'polepole', 'jana', 'sana', 'kesho'],
            'kiunganishi' => ['lakini', 'au', 'kwa sababu', 'ingawa', 'pia'],
            'kihisishi' => ['lo!', 'ala!', 'ebo!', 'aisee!'],
            'kiwakilishi' => ['mimi', 'wewe', 'yeye', 'sisi', 'wao'],
        ];
        foreach ($kinds as $kind => $words) {
            $others = array_merge(...array_values(array_diff_key($kinds, [$kind => 1])));
            $m->group("Neno lipi kati ya haya ni $kind?", '', $words, $others);
            foreach ($words as $word) {
                $m->pick("Neno \"$word\" ni aina gani ya neno?", $kind, array_keys($kinds));
            }
        }

        $m->at('advanced', 'Kauli za vitenzi');
        $verbs = ['pika', 'soma', 'andika', 'piga', 'cheza', 'lima', 'jenga', 'funga', 'osha', 'tuma', 'shona', 'kata', 'penda', 'chora'];
        foreach ($verbs as $verb) {
            $stem = substr($verb, 0, -1);
            $mid = preg_match('/[eo][^aeiou]*$/', $stem) ? 'e' : 'i';
            $m->add("Kauli ya kutendwa ya \"$verb\" ni …", $stem.'wa', [$stem.$mid.'a', $stem.$mid.'sha', $stem.'ana']);
            $m->add("Kauli ya kutendea ya \"$verb\" ni …", $stem.$mid.'a', [$stem.'wa', $stem.$mid.'sha', $stem.'ana']);
            $m->add("Kauli ya kutendesha ya \"$verb\" ni …", $stem.$mid.'sha', [$stem.'wa', $stem.$mid.'a', $stem.'ika']);
        }
        $literature = ['methali' => 'semi fupi zenye mafunzo ya busara', 'kitendawili' => 'swali la fumbo linalohitaji jibu', 'nahau' => 'kifungu cha maneno chenye maana iliyojificha',
            'shairi' => 'utungo wenye mpangilio wa beti, vina na mizani', 'ubeti' => 'kifungu kimoja cha shairi', 'vina' => 'silabi zinazofanana mwishoni au katikati ya mistari ya shairi',
            'mizani' => 'idadi ya silabi katika mstari wa shairi', 'riwaya' => 'hadithi ndefu ya kubuni iliyoandikwa', 'tamthilia' => 'utungo wa kuigizwa jukwaani', 'ngonjera' => 'shairi la majibizano kati ya watu wawili au zaidi',
            'hadithi fupi' => 'masimulizi mafupi ya kubuni yenye tukio moja kuu', 'fasihi simulizi' => 'fasihi inayowasilishwa kwa mdomo'];
        $m->both($literature, '%s ni nini?', 'Ni utanzu au istilahi gani: %s?');
        $authors = ['Kinjeketile' => 'Ebrahim Hussein', 'Rosa Mistika' => 'Euphrase Kezilahabi', 'Kusadikika' => 'Shaaban Robert', 'Mashetani' => 'Ebrahim Hussein', 'Siku ya Watenzi Wote' => 'Shaaban Robert'];
        $m->both($authors, 'Nani aliandika "%s"?', null, null, ['Said Ahmed Mohamed', 'Mohammed Said Abdulla']);
    }

    public static function words(int $x): string
    {
        $parts = [];
        if ($x >= 100) {
            $parts[] = 'mia '.self::ONES[intdiv($x, 100)];
            $x %= 100;
        }
        if ($x >= 10) {
            $tens = self::TENS[intdiv($x, 10)];
            $parts[] = $x % 10 ? $tens.' na '.self::ONES[$x % 10] : $tens;
        } elseif ($x > 0) {
            $parts[] = ($parts ? 'na ' : '').self::ONES[$x];
        }

        return implode(' ', $parts);
    }
}
