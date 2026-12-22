<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Civics
{
    public static function build(M $m): void
    {
        $m->at('primary', 'National symbols');
        $flag = ['green' => 'the land and its plants', 'black' => 'the people of Tanzania', 'blue' => 'the lakes, rivers and Indian Ocean', 'yellow (gold)' => 'the minerals of the country'];
        $m->both($flag, 'What does the colour %s stand for on the Tanzanian flag?', 'Which colour on the Tanzanian flag stands for %s?');
        $primary = [
            ['What is the national anthem of Tanzania?', 'Mungu Ibariki Afrika', ['Tanzania Tanzania', 'Uhuru na Kazi', 'Mungu Ibariki Tanzania']],
            ['What is the national language of Tanzania?', 'Kiswahili', ['English', 'Arabic', 'French']],
            ['What is the currency of Tanzania?', 'Tanzanian shilling', ['Kenyan shilling', 'dollar', 'rand']],
            ['What is the motto of Tanzania on the coat of arms?', 'Uhuru na Umoja', ['Uhuru na Kazi', 'Haki na Amani', 'Umoja ni Nguvu']],
            ['What does the Uhuru Torch stand for?', 'freedom, hope and light', ['war and power', 'wealth and money', 'sport and games']],
            ['On which mountain was the Uhuru Torch first lit in 1961?', 'Mount Kilimanjaro', ['Mount Meru', 'Mount Hanang', 'Uluguru Mountains']],
            ['Which animal is the national animal of Tanzania?', 'giraffe', ['lion', 'elephant', 'zebra']],
            ['Who is the head of state of Tanzania?', 'the President', ['the Prime Minister', 'the Speaker', 'the Chief Justice']],
            ['Who leads government business in Parliament?', 'the Prime Minister', ['the Speaker', 'the Chief Justice', 'the Attorney General']],
            ['Who chairs the meetings of Parliament?', 'the Speaker', ['the President', 'the Prime Minister', 'the Chief Justice']],
            ['Who is the head of the Judiciary in Tanzania?', 'the Chief Justice', ['the Speaker', 'the President', 'the Prime Minister']],
            ['In which city does the Parliament of Tanzania meet?', 'Dodoma', ['Dar es Salaam', 'Arusha', 'Zanzibar']],
            ['Who leads a village government?', 'the village chairperson', ['the regional commissioner', 'the district commissioner', 'the Speaker']],
            ['Who leads a region on behalf of the President?', 'the regional commissioner', ['the village chairperson', 'the mayor', 'the ward councillor']],
            ['Who leads a district on behalf of the President?', 'the district commissioner', ['the regional commissioner', 'the village executive officer', 'the Speaker']],
            ['What is the name of the Parliament of Tanzania in Kiswahili?', 'Bunge', ['Baraza', 'Mahakama', 'Halmashauri']],
            ['Which group of people make laws in Tanzania?', 'members of Parliament', ['judges', 'police officers', 'teachers']],
            ['What should you do at a zebra crossing?', 'look both ways and cross carefully', ['run across quickly', 'play on the road', 'cross without looking']],
            ['What does a red traffic light mean?', 'stop', ['go', 'get ready', 'speed up']],
            ['What does a green traffic light mean?', 'go if the road is safe', ['stop', 'turn back', 'park']],
        ];
        foreach ($primary as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
        $rights = ['the right to education', 'the right to life', 'the right to own property', 'the right to vote', 'freedom of worship', 'freedom of expression', 'the right to health care', 'the right to work', 'the right to equality before the law'];
        $duties = ['paying taxes', 'obeying the laws', 'protecting public property', 'working hard', 'defending the nation', 'respecting other people', 'keeping the environment clean', 'taking part in community work'];
        $m->group('Which of these is a right of a citizen?', 'Which of these is not a right but a duty of a citizen?', $rights, $duties);
        $m->group('Which of these is a duty of a citizen?', '', $duties, $rights);

        $m->at('lower', 'Government');
        $arms = ['Parliament' => 'makes laws', 'the Executive' => 'puts laws into action', 'the Judiciary' => 'interprets laws and settles disputes'];
        $m->both($arms, 'What does %s do?', 'Which arm of government %s?', null, ['collects all the taxes', 'counts the votes in elections'], ['the Police Force', 'the Electoral Commission']);
        $bodies = ['the Cabinet' => 'the Executive', 'the courts' => 'the Judiciary', 'members of Parliament' => 'the Legislature', 'the President' => 'the Executive', 'the Court of Appeal' => 'the Judiciary',
            'the Speaker' => 'the Legislature', 'ministers' => 'the Executive', 'magistrates' => 'the Judiciary'];
        $m->both($bodies, 'To which arm of government do %s belong?', null, null, ['the Electoral Commission']);
        $lower = [
            ['In which year was the present Constitution of Tanzania made?', '1977', ['1961', '1964', '1992']],
            ['For how many years is the President of Tanzania elected?', '5 years', ['4 years', '7 years', '10 years']],
            ['What is the most number of terms a President of Tanzania can serve?', '2 terms', ['1 term', '3 terms', 'no limit']],
            ['At what age can a Tanzanian vote?', '18 years', ['16 years', '21 years', '25 years']],
            ['Which body runs general elections in Tanzania?', 'the Independent National Electoral Commission', ['the Police Force', 'the Court of Appeal', 'the Cabinet']],
            ['What is the highest law of the country called?', 'the Constitution', ['a by-law', 'a bill', 'a policy']],
            ['A proposed law that Parliament discusses is called a …', 'bill', ['act', 'constitution', 'verdict']],
            ['A bill that is passed and signed by the President becomes an …', 'act', ['amendment', 'agenda', 'election']],
            ['Laws made by a local council are called …', 'by-laws', ['acts of Parliament', 'treaties', 'decrees']],
            ['Who appoints the Prime Minister of Tanzania?', 'the President', ['the Speaker', 'the Chief Justice', 'the voters directly']],
            ['Who leads the Revolutionary Government of Zanzibar?', 'the President of Zanzibar', ['the Prime Minister', 'the Speaker', 'the Chief Minister']],
            ['What is the Zanzibar parliament called?', 'the House of Representatives', ['the Senate', 'the Assembly of Elders', 'the Bunge la Katiba']],
            ['Government by the people, for the people, is called …', 'democracy', ['dictatorship', 'monarchy', 'colonialism']],
            ['A country ruled by a king or queen is a …', 'monarchy', ['republic', 'democracy', 'federation']],
            ['Having more than one political party is called …', 'a multi-party system', ['a one-party system', 'a monarchy', 'a dictatorship']],
            ['Who pays for most government services?', 'tax payers', ['foreign tourists only', 'political parties', 'the courts']],
            ['Which body collects taxes in Tanzania?', 'the Tanzania Revenue Authority (TRA)', ['the Bank of Tanzania', 'the Police Force', 'NECTA']],
            ['Which body sets national examinations in Tanzania?', 'NECTA', ['TRA', 'TANESCO', 'TCRA']],
            ['Which is the central bank of Tanzania?', 'the Bank of Tanzania', ['CRDB Bank', 'NMB Bank', 'the World Bank']],
            ['Which body fights corruption in Tanzania?', 'PCCB (TAKUKURU)', ['TRA', 'TANESCO', 'NECTA']],
        ];
        foreach ($lower as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('upper', 'Life skills');
        $skills = ['self-awareness' => 'knowing your own strengths and weaknesses', 'empathy' => 'understanding how another person feels', 'assertiveness' => 'saying what you want clearly and respectfully',
            'decision making' => 'choosing the best action after thinking of the results', 'critical thinking' => 'looking at information carefully before believing it', 'negotiation' => 'reaching an agreement by discussion',
            'stress management' => 'dealing with worry and pressure in healthy ways', 'peer pressure' => 'being pushed by friends to do something'];
        $m->both($skills, 'What does %s mean?', 'Which word means %s?');
        $m->group('Which of these is a good way to resist bad peer pressure?', 'Which of these is not a good way to resist bad peer pressure?', ['saying no firmly', 'walking away', 'choosing good friends', 'talking to a trusted adult'], ['doing what everyone does', 'keeping quiet about it', 'trying it once', 'hiding from your parents']);
        $upper = [
            ['Treating people unfairly because they are male or female is called …', 'gender discrimination', ['gender equality', 'gender balance', 'empowerment']],
            ['Giving men and women equal chances is called …', 'gender equality', ['gender stereotyping', 'discrimination', 'patriarchy']],
            ['Fixed ideas about what men or women should do are called …', 'gender stereotypes', ['human rights', 'gender equality', 'gender roles in law']],
            ['Giving or taking a bribe is a form of …', 'corruption', ['democracy', 'good governance', 'transparency']],
            ['Being open about how public money is used is called …', 'transparency', ['corruption', 'nepotism', 'tribalism']],
            ['Giving jobs to your relatives instead of the best person is called …', 'nepotism', ['transparency', 'accountability', 'democracy']],
            ['Being answerable for your actions is called …', 'accountability', ['nepotism', 'tribalism', 'corruption']],
            ['Which disease is caused by HIV?', 'AIDS', ['malaria', 'cholera', 'tuberculosis']],
            ['Which of these spreads HIV?', 'sharing needles and razors', ['shaking hands', 'eating together', 'mosquito bites']],
            ['The use of drugs in a way that harms the body is called …', 'drug abuse', ['first aid', 'medication', 'immunisation']],
            ['Using force or threats against a member of the family is called …', 'domestic violence', ['family planning', 'peer support', 'counselling']],
            ['A person who gives advice and support to someone with problems is a …', 'counsellor', ['magistrate', 'auditor', 'councillor']],
            ['Which organisation of 193 countries works for world peace?', 'the United Nations', ['the African Union', 'the East African Community', 'SADC']],
            ['Which UN body looks after children?', 'UNICEF', ['WHO', 'UNESCO', 'FAO']],
            ['Which UN body looks after world health?', 'WHO', ['UNICEF', 'FAO', 'ILO']],
            ['Which UN body deals with education, science and culture?', 'UNESCO', ['WHO', 'UNHCR', 'IMF']],
            ['Which UN body helps refugees?', 'UNHCR', ['UNESCO', 'WHO', 'FAO']],
            ['Which UN body deals with food and farming?', 'FAO', ['WHO', 'ILO', 'UNICEF']],
            ['Which UN body deals with workers and jobs?', 'ILO', ['FAO', 'WHO', 'UNHCR']],
        ];
        foreach ($upper as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
        $members = ['Tanzania', 'Kenya', 'Uganda', 'Rwanda', 'Burundi', 'South Sudan', 'DR Congo', 'Somalia'];
        $notMembers = ['Zambia', 'Malawi', 'Ethiopia', 'Mozambique', 'Egypt', 'Nigeria', 'Ghana'];
        $m->group('Which of these countries is a member of the East African Community?', 'Which of these countries is not a member of the East African Community?', $members, $notMembers);

        $m->at('advanced', 'Development');
        $advanced = [
            ['Which measure adds up all goods and services a country produces in a year?', 'Gross Domestic Product (GDP)', ['inflation', 'balance of trade', 'literacy rate']],
            ['A general rise in prices over time is called …', 'inflation', ['deflation', 'devaluation', 'taxation']],
            ['The money a country owes to other countries and banks is called …', 'national debt', ['national income', 'foreign aid', 'revenue']],
            ['The difference between exports and imports of goods is the …', 'balance of trade', ['budget', 'GDP', 'inflation rate']],
            ['A plan of how the government will get and spend money in a year is the …', 'budget', ['constitution', 'census', 'manifesto']],
            ['Counting all the people in a country is called a …', 'census', ['budget', 'referendum', 'by-election']],
            ['A vote by all citizens on one important question is a …', 'referendum', ['census', 'by-election', 'caucus']],
            ['An election held to fill one empty seat in Parliament is a …', 'by-election', ['general election', 'referendum', 'primary election']],
            ['A written list of what a party promises to do if elected is a …', 'manifesto', ['constitution', 'budget', 'bill']],
            ['Development that meets today\'s needs without harming the future is called …', 'sustainable development', ['rapid development', 'urbanisation', 'industrialisation']],
            ['Which index combines life expectancy, education and income?', 'the Human Development Index', ['GDP per person', 'the inflation rate', 'the poverty line']],
            ['Using new ideas and tools to produce goods is called …', 'technology', ['tradition', 'culture', 'migration']],
            ['The spread of trade, ideas and culture across the whole world is called …', 'globalisation', ['colonialism', 'nationalism', 'regionalism']],
            ['Small businesses owned by people with little money are helped by …', 'microfinance', ['customs duties', 'tariffs', 'subsidies to big firms only']],
            ['Which court is the highest court in Tanzania?', 'the Court of Appeal', ['the High Court', 'the District Court', 'the Primary Court']],
            ['Which court is the lowest court in Tanzania?', 'the Primary Court', ['the District Court', 'the High Court', 'the Court of Appeal']],
            ['A person who is chosen to speak for an area in Parliament is a …', 'member of Parliament', ['magistrate', 'commissioner', 'chief justice']],
            ['Which commission looks after human rights and good governance in Tanzania?', 'CHRAGG (THBUB)', ['NEC', 'TRA', 'PCCB']],
        ];
        foreach ($advanced as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
        $m->at('primary', 'Citizenship');
        $holidays = ['1 January' => "New Year's Day", '12 January' => 'Zanzibar Revolution Day', '7 April' => 'Karume Day', '26 April' => 'Union Day', '1 May' => "Workers' Day", '7 July' => 'Saba Saba Day',
            '8 August' => 'Nane Nane (Farmers\' Day)', '14 October' => 'Nyerere Day', '9 December' => 'Independence Day', '25 December' => 'Christmas Day'];
        $m->both($holidays, 'Which public holiday is on %s in Tanzania?', 'On which date is %s in Tanzania?');
        $m->group('Which of these is how a good citizen behaves?', 'Which of these is not how a good citizen behaves?', ['voting in elections', 'reporting crime to the police', 'paying taxes on time', 'helping neighbours in trouble', 'caring for public toilets and taps', 'planting trees'],
            ['taking bribes', 'vandalising school desks', 'dodging taxes', 'throwing rubbish on the road', 'stealing electricity', 'cheating in exams']);
        $m->group('Which of these is a source of government revenue?', 'Which of these is government spending, not revenue?', ['income tax', 'VAT', 'customs duty', 'licence fees', 'court fines', 'grants from other countries'],
            ['paying teachers', 'building roads', 'buying medicine for hospitals', 'paying soldiers', 'building schools', 'paying back loans']);
        $m->group('Which of these is a right of a child?', 'Which of these is not a right of a child?', ['the right to play', 'the right to education', 'the right to a name and nationality', 'the right to health care', 'the right to be protected from abuse'],
            ['the right to drive a car', 'the right to vote', 'the right to marry at 12', 'the right to buy alcohol', 'the right to skip school']);
        $levels = ['village' => 'the village chairperson', 'ward' => 'the ward councillor', 'district council' => 'the council chairperson', 'municipal or city council' => 'the mayor', 'street (mtaa) in a town' => 'the mtaa chairperson'];
        $m->both($levels, 'Who is the elected leader of a %s?', 'Which level of local government is led by %s?');
        $civic = [
            ['In which year was the Universal Declaration of Human Rights adopted?', '1948', ['1945', '1961', '1977']],
            ['Which document lists the rights of all people in the world?', 'the Universal Declaration of Human Rights', ['the Arusha Declaration', 'the Treaty of Versailles', 'the Berlin Act']],
            ['Which charter protects the rights of children in Africa?', 'the African Charter on the Rights and Welfare of the Child', ['the Arusha Declaration', 'the Lagos Plan', 'the Berlin Act']],
            ['A family of a father, mother and their children is a …', 'nuclear family', ['extended family', 'single-parent family', 'clan']],
            ['A family with parents, children, grandparents, uncles and aunts is an …', 'extended family', ['nuclear family', 'single-parent family', 'adopted family']],
            ['A family where one parent lives with the children is a …', 'single-parent family', ['nuclear family', 'extended family', 'clan']],
            ['Respect, honesty and hard work are examples of good …', 'values', ['taxes', 'laws', 'rights']],
            ['The way of life of a group of people is their …', 'culture', ['constitution', 'economy', 'government']],
            ['Being proud of and loyal to your country is called …', 'patriotism', ['tribalism', 'corruption', 'racism']],
            ['Treating people badly because of their tribe is called …', 'tribalism', ['patriotism', 'democracy', 'accountability']],
            ['A road sign shaped like a triangle usually gives a …', 'warning', ['command to stop', 'direction to a town', 'parking place']],
            ['Which side of the road do vehicles drive on in Tanzania?', 'the left', ['the right', 'the middle', 'either side']],
            ['When walking on a road with no pavement, you should walk …', 'facing the oncoming traffic', ['with your back to the traffic', 'in the middle of the road', 'on the road markings']],
            ['Which number do you call for the police in Tanzania?', '112', ['911', '999', '100']],
            ['How many regions does mainland Tanzania have?', '26', ['21', '31', '30']],
            ['How many regions does the whole of Tanzania have?', '31', ['26', '21', '25']],
        ];
        foreach ($civic as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
        $m->at('lower', 'Community');
        $m->repeat(60, function () use ($m) {
            [$homes, $each] = [M::r(20, 400), M::r(1, 20) * 1000];

            return $m->num("Each of $homes households gives TSh ".M::n($each).' to build a village classroom. How much is collected?', $homes * $each, null, 'TSh ', [$homes + $each, $homes * $each / 10]);
        });
        $m->at('upper', 'Representation');
        $m->repeat(50, function () use ($m) {
            [$total, $women] = [M::any([100, 200, 250, 400, 500]), M::r(10, 60)];
            $count = intdiv($total * $women, 100);
            if (($total * $women) % 100 !== 0) {
                return false;
            }

            return $m->num("A council has $total members and ".M::n($count).' of them are women. What percentage are women?', $women, null, '%', [100 - $women, $women / 10]);
        });
        $m->at('advanced', 'Development');
        $m->repeat(50, function () use ($m) {
            [$budget, $part] = [M::r(10, 90) * 1000000, M::any([10, 20, 25, 30, 40, 50])];

            return $m->num('A district budget is TSh '.M::n($budget)." and $part% of it goes to education. How much goes to education?", $budget * $part / 100, null, 'TSh ', [$budget - $budget * $part / 100, $budget * $part / 10]);
        });
        $m->repeat(50, function () use ($m) {
            [$voters, $percent] = [M::r(20, 200) * 1000, M::any([40, 50, 60, 65, 70, 75, 80, 85, 90])];

            return $m->num('A district has '.M::n($voters)." registered voters and $percent% of them voted. How many people voted?", $voters * $percent / 100, null, '', [$voters - $voters * $percent / 100, $voters * $percent / 1000]);
        });
        $m->repeat(40, function () use ($m) {
            [$a, $b, $c] = [M::r(1000, 9000), M::r(1000, 9000), M::r(100, 3000)];
            if ($a === $b) {
                return false;
            }
            $total = $a + $b + $c;

            return $m->num('In a ward election candidate A got '.M::n($a).', B got '.M::n($b).' and C got '.M::n($c).' votes. By how many votes did the winner beat the runner-up?', max($a, $b, $c) - (array_sum([$a, $b, $c]) - max($a, $b, $c) - min($a, $b, $c)), null, '', [$total, max($a, $b, $c) - min($a, $b, $c)]);
        });
        $m->repeat(40, function () use ($m) {
            [$income, $rate] = [M::r(3, 50) * 100000, M::any([5, 10, 15, 18, 20, 25, 30])];

            return $m->num('A trader earns TSh '.M::n($income)." and pays $rate% of it as tax. How much tax is paid?", $income * $rate / 100, null, 'TSh ', [$income - $income * $rate / 100, $income * $rate / 10]);
        });
    }
}
