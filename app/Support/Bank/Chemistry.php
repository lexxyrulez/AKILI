<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Chemistry
{
    /** [symbol, name, atomic number, relative atomic mass] */
    public const ELEMENTS = [
        ['H', 'hydrogen', 1, 1], ['He', 'helium', 2, 4], ['Li', 'lithium', 3, 7], ['Be', 'beryllium', 4, 9], ['B', 'boron', 5, 11], ['C', 'carbon', 6, 12], ['N', 'nitrogen', 7, 14],
        ['O', 'oxygen', 8, 16], ['F', 'fluorine', 9, 19], ['Ne', 'neon', 10, 20], ['Na', 'sodium', 11, 23], ['Mg', 'magnesium', 12, 24], ['Al', 'aluminium', 13, 27], ['Si', 'silicon', 14, 28],
        ['P', 'phosphorus', 15, 31], ['S', 'sulphur', 16, 32], ['Cl', 'chlorine', 17, 35.5], ['Ar', 'argon', 18, 40], ['K', 'potassium', 19, 39], ['Ca', 'calcium', 20, 40],
        ['Fe', 'iron', 26, 56], ['Cu', 'copper', 29, 64], ['Zn', 'zinc', 30, 65], ['Ag', 'silver', 47, 108], ['Au', 'gold', 79, 197], ['Pb', 'lead', 82, 207], ['Hg', 'mercury', 80, 201],
        ['Sn', 'tin', 50, 119], ['I', 'iodine', 53, 127], ['Br', 'bromine', 35, 80], ['Mn', 'manganese', 25, 55], ['Ba', 'barium', 56, 137], ['Ni', 'nickel', 28, 59],
    ];

    public const COMPOUNDS = [
        'H2O' => 'water', 'CO2' => 'carbon dioxide', 'NaCl' => 'sodium chloride', 'H2SO4' => 'sulphuric acid', 'HCl' => 'hydrochloric acid', 'NaOH' => 'sodium hydroxide',
        'CaCO3' => 'calcium carbonate', 'NH3' => 'ammonia', 'CH4' => 'methane', 'MgO' => 'magnesium oxide', 'CaO' => 'calcium oxide', 'KOH' => 'potassium hydroxide',
        'HNO3' => 'nitric acid', 'Na2CO3' => 'sodium carbonate', 'NaHCO3' => 'sodium hydrogencarbonate', 'CuSO4' => 'copper(II) sulphate', 'CuO' => 'copper(II) oxide',
        'Fe2O3' => 'iron(III) oxide', 'Al2O3' => 'aluminium oxide', 'SO2' => 'sulphur dioxide', 'CO' => 'carbon monoxide', 'KCl' => 'potassium chloride', 'KNO3' => 'potassium nitrate',
        'Ca(OH)2' => 'calcium hydroxide', 'Mg(OH)2' => 'magnesium hydroxide', '(NH4)2SO4' => 'ammonium sulphate', 'NH4Cl' => 'ammonium chloride', 'C6H12O6' => 'glucose',
        'ZnO' => 'zinc oxide', 'AgNO3' => 'silver nitrate', 'BaSO4' => 'barium sulphate', 'H3PO4' => 'phosphoric acid', 'MgCl2' => 'magnesium chloride', 'CaCl2' => 'calcium chloride',
        'Na2SO4' => 'sodium sulphate', 'Al(OH)3' => 'aluminium hydroxide', 'H2O2' => 'hydrogen peroxide', 'C2H6' => 'ethane', 'C2H5OH' => 'ethanol', 'SO3' => 'sulphur trioxide', 'NO2' => 'nitrogen dioxide',
        'ZnSO4' => 'zinc sulphate', 'FeSO4' => 'iron(II) sulphate', 'MgSO4' => 'magnesium sulphate', 'CaSO4' => 'calcium sulphate', 'CuCO3' => 'copper(II) carbonate', 'PbO' => 'lead(II) oxide',
    ];

    public static function build(M $m): void
    {
        $bySymbol = [];
        $mass = [];
        foreach (self::ELEMENTS as [$symbol, $name, $z, $ar]) {
            $bySymbol[$symbol] = $name;
            $mass[$symbol] = $ar;
        }

        $m->at('lower', 'Elements and symbols');
        $m->both($bySymbol, 'Which element has the symbol %s?', 'What is the chemical symbol for %s?');

        $m->at('lower', 'Atomic structure');
        foreach (array_slice(self::ELEMENTS, 0, 20) as [$symbol, $name, $z]) {
            $m->num("What is the atomic number of $name?", $z, null, '', [$z + 1, $z - 1, $z * 2]);
            $m->add("What is the electron arrangement of $name (atomic number $z)?", self::shells($z), array_map(fn ($x) => self::shells($x), array_values(array_filter([$z - 1, $z + 1, $z + 2, $z - 2, $z + 3, $z - 3], fn ($x) => $x > 0 && $x <= 20))));
            $m->num("How many protons are there in an atom of $name?", $z, 'The number of protons equals the atomic number.', '', [$z + 1, (int) $mass[$symbol] - $z ?: $z + 2]);
        }
        foreach (array_slice(self::ELEMENTS, 0, 20) as [$symbol, $name, $z]) {
            $shells = explode(', ', self::shells($z));
            $m->at('lower', 'Periodic table');
            $m->num("In which period of the periodic table is $name?", count($shells), 'The period is the number of occupied shells.', '', [count($shells) + 1, (int) end($shells)]);
            $valence = (int) end($shells);
            if ($z !== 2) {
                $m->num("How many electrons are in the outer shell of $name?", $valence, null, '', [$valence + 1, $valence + 2, count($shells)]);
            }
        }

        $m->at('lower', 'Laboratory');
        $apparatus = ['measuring a fixed volume of liquid exactly' => 'pipette', 'adding a liquid drop by drop and reading the volume' => 'burette', 'heating substances strongly' => 'crucible',
            'holding a test tube while heating it' => 'test-tube holder', 'giving a flame for heating' => 'Bunsen burner', 'separating a solid from a liquid' => 'filter funnel', 'holding liquids while they are mixed or heated' => 'beaker',
            'evaporating a solution' => 'evaporating dish', 'grinding solids into powder' => 'mortar and pestle', 'measuring the temperature of a liquid' => 'thermometer'];
        $m->both($apparatus, 'Which apparatus is used for %s?', 'What is a %s used for?');
        $separation = ['getting salt from salt water' => 'evaporation', 'getting sand out of muddy water' => 'filtration', 'getting pure water from sea water' => 'distillation',
            'separating the colours in ink' => 'chromatography', 'separating iron filings from sulphur' => 'using a magnet', 'separating ethanol from water' => 'fractional distillation',
            'separating oil from water' => 'using a separating funnel', 'separating ammonium chloride from salt' => 'sublimation'];
        $m->both($separation, 'Which method is best for %s?');

        $m->at('lower', 'Matter');
        $metals = ['iron', 'copper', 'zinc', 'aluminium', 'sodium', 'magnesium', 'gold', 'silver', 'lead', 'calcium', 'potassium', 'tin'];
        $nonMetals = ['sulphur', 'carbon', 'oxygen', 'nitrogen', 'chlorine', 'phosphorus', 'iodine', 'neon', 'helium', 'fluorine'];
        $m->group('Which of these elements is a metal?', 'Which of these elements is not a metal?', $metals, $nonMetals);
        $mixtures = ['air', 'sea water', 'soil', 'milk', 'brass', 'ink', 'blood', 'smoke'];
        $pure = ['distilled water', 'oxygen', 'sodium chloride', 'gold', 'carbon dioxide', 'copper', 'glucose'];
        $m->group('Which of these is a mixture?', 'Which of these is a pure substance?', $mixtures, $pure);

        $m->at('lower', 'Acids and bases');
        $acids = ['lemon juice', 'vinegar', 'sour milk', 'hydrochloric acid', 'orange juice', 'sulphuric acid'];
        $bases = ['soap solution', 'sodium hydroxide', 'toothpaste', 'wood ash solution', 'ammonia solution', 'milk of magnesia'];
        $m->group('Which of these is acidic?', 'Which of these is not acidic?', $acids, $bases);
        foreach (range(0, 14) as $ph) {
            $kind = $ph < 7 ? 'acidic' : ($ph === 7 ? 'neutral' : 'alkaline');
            $m->pick("A solution has pH $ph. It is …", $kind, ['acidic', 'neutral', 'alkaline', 'a salt']);
        }
        $indicators = ['litmus in an acid' => 'red', 'litmus in an alkali' => 'blue', 'phenolphthalein in an alkali' => 'pink', 'phenolphthalein in an acid' => 'colourless', 'methyl orange in an acid' => 'red'];
        $m->both($indicators, 'What colour is %s?');

        $m->at('upper', 'Atomic structure');
        foreach (self::ELEMENTS as [$symbol, $name, $z, $ar]) {
            if (is_int($ar)) {
                $m->num("An atom of $name has atomic number $z and mass number $ar. How many neutrons does it have?", $ar - $z, 'Neutrons = mass number − atomic number.', '', [$ar, $ar + $z, $z]);
            }
        }

        $m->at('upper', 'Formulae');
        $m->both(self::COMPOUNDS, 'What is the name of the compound %s?', 'What is the chemical formula of %s?');

        $m->at('upper', 'The mole');
        foreach (self::COMPOUNDS as $formula => $name) {
            $mr = self::mr($formula, $mass);
            $m->num("Find the relative formula mass of $formula. (".self::massesFor($formula, $mass).')', $mr, null, '', [$mr + 16, $mr - 1, $mr + 2]);
        }
        foreach (self::COMPOUNDS as $formula => $name) {
            $mr = self::mr($formula, $mass);
            $moles = M::any([0.1, 0.2, 0.25, 0.5, 2, 3, 4]);
            $m->num('How many moles are in '.M::n($mr * $moles)." g of $formula? (Mr = ".M::n($mr).')', $moles, 'Moles = mass ÷ Mr.', ' mol', [$moles * 2, $mr * $moles * $mr]);
        }
        $m->repeat(15, function () use ($m) {
            $moles = M::any([0.1, 0.2, 0.25, 0.5, 1.5, 2, 3]);

            return $m->num("What volume do $moles moles of a gas take up at s.t.p.? (molar volume = 22.4 dm³)", $moles * 22.4, 'Volume = moles × 22.4 dm³.', ' dm³', [$moles * 24, 22.4 / $moles]);
        });
        $m->repeat(15, function () use ($m) {
            [$moles, $v] = [M::any([0.1, 0.2, 0.5, 1, 2]), M::any([100, 200, 250, 500])];

            return $m->num("$moles mol of a solute is dissolved to make $v cm³ of solution. What is the concentration?", $moles * 1000 / $v, 'Concentration = moles ÷ volume in dm³.', ' mol/dm³', [$moles / $v, $moles * $v / 1000]);
        });

        $m->at('advanced', 'Organic chemistry');
        $prefixes = [1 => 'meth', 2 => 'eth', 3 => 'prop', 4 => 'but', 5 => 'pent', 6 => 'hex', 7 => 'hept', 8 => 'oct', 9 => 'non', 10 => 'dec'];
        foreach ($prefixes as $n => $prefix) {
            $formula = 'C'.($n > 1 ? $n : '').'H'.(2 * $n + 2);
            $m->add("What is the molecular formula of {$prefix}ane?", $formula, ['C'.($n > 1 ? $n : '').'H'.(2 * $n), 'C'.($n > 1 ? $n : '').'H'.(2 * $n - 2), 'C'.($n + 1).'H'.(2 * $n + 4), 'C'.($n > 1 ? $n : '').'H'.(2 * $n + 1).'OH'], 'Alkanes are CₙH₂ₙ₊₂.');
            $m->pick("Which alkane has the formula $formula?", "{$prefix}ane", array_map(fn ($p) => $p.'ane', array_values($prefixes)));
            if ($n >= 2) {
                $m->add("What is the molecular formula of {$prefix}ene?", 'C'.$n.'H'.(2 * $n), ['C'.$n.'H'.(2 * $n + 2), 'C'.$n.'H'.(2 * $n - 2), 'C'.$n.'H'.(2 * $n + 1).'OH'], 'Alkenes are CₙH₂ₙ.');
            }
            $m->add("What is the formula of {$prefix}anol?", 'C'.($n > 1 ? $n : '').'H'.(2 * $n + 1).'OH', ['C'.($n > 1 ? $n : '').'H'.(2 * $n + 2), 'C'.($n > 1 ? $n : '').'H'.(2 * $n).'O', 'C'.($n + 1).'H'.(2 * $n + 3).'OH'], 'Alcohols are CₙH₂ₙ₊₁OH.');
        }
        $groups = ['−OH' => 'alcohols', '−COOH' => 'carboxylic acids', 'C=C' => 'alkenes', '−COO−' => 'esters', '−NH₂' => 'amines', '−CHO' => 'aldehydes'];
        $m->both($groups, 'Compounds with the functional group %s are called …', 'Which functional group do %s have?');

        $m->at('advanced', 'Redox');
        $oxidation = ['Mn in KMnO₄' => '+7', 'Cr in K₂Cr₂O₇' => '+6', 'S in H₂SO₄' => '+6', 'N in HNO₃' => '+5', 'C in CO₂' => '+4', 'Fe in Fe₂O₃' => '+3', 'Cl in NaClO₃' => '+5',
            'S in SO₂' => '+4', 'N in NH₃' => '−3', 'O in H₂O₂' => '−1', 'Cu in CuO' => '+2', 'Cl in HCl' => '−1', 'P in H₃PO₄' => '+5', 'C in CH₄' => '−4', 'S in H₂S' => '−2', 'Mn in MnO₂' => '+4'];
        foreach ($oxidation as $what => $value) {
            $m->pick("What is the oxidation number of $what?", $value, ['+7', '+6', '+5', '+4', '+3', '+2', '−1', '−2', '−3', '−4']);
        }

        $m->at('advanced', 'Calculations');
        $m->repeat(15, function () use ($m) {
            [$c1, $v1, $k] = [M::any([0.5, 1, 2]), M::any([10, 20, 25, 50]), M::any([2, 4, 5, 10])];

            return $m->num("$v1 cm³ of $c1 mol/dm³ acid is diluted to ".($v1 * $k).' cm³. What is the new concentration?', $c1 / $k, 'C₁V₁ = C₂V₂.', ' mol/dm³', [$c1 * $k, $c1]);
        });
        foreach (['H2O' => 'H', 'CO2' => 'C', 'NaCl' => 'Na', 'CaCO3' => 'Ca', 'NH3' => 'N', 'CH4' => 'C', 'MgO' => 'Mg', 'SO2' => 'S', 'Fe2O3' => 'Fe', 'C6H12O6' => 'C', 'NaOH' => 'Na', 'H2SO4' => 'S'] as $formula => $element) {
            $mr = self::mr($formula, $mass);
            $count = self::atoms($formula)[$element];
            $value = round(100 * $count * $mass[$element] / $mr, 1);
            $m->num("What is the percentage by mass of $element in $formula? (".self::massesFor($formula, $mass).')', $value, null, '%', [round(100 * $mass[$element] / $mr, 1) === $value ? round($value / 2, 1) : round(100 * $mass[$element] / $mr, 1), round(100 - $value, 1)]);
        }
        $m->repeat(10, function () use ($m) {
            [$moles, $ratio] = [M::any([0.5, 1, 2, 3]), M::any([[1, 2], [2, 1], [1, 1], [1, 3], [2, 3]])];

            return $m->num("In a reaction, A and B react in the mole ratio {$ratio[0]} : {$ratio[1]}. How many moles of B react with $moles mol of A?", $moles * $ratio[1] / $ratio[0], null, ' mol', [$moles * $ratio[0] / $ratio[1], $moles]);
        });
    }

    public static function shells(int $z): string
    {
        $out = [];
        foreach ([2, 8, 8, 2] as $size) {
            if ($z <= 0) {
                break;
            }
            $out[] = min($size, $z);
            $z -= $size;
        }

        return implode(', ', $out);
    }

    /**
     * @return array<string, int>
     */
    public static function atoms(string $formula): array
    {
        $formula = str_replace('C2H5OH', 'C2H6O', $formula);
        $stack = [[]];
        preg_match_all('/([A-Z][a-z]?|\(|\))(\d*)/', $formula, $tokens, PREG_SET_ORDER);
        foreach ($tokens as [, $token, $count]) {
            $count = $count === '' ? 1 : (int) $count;
            if ($token === '(') {
                $stack[] = [];
            } elseif ($token === ')') {
                $group = array_pop($stack);
                foreach ($group as $element => $n) {
                    $stack[count($stack) - 1][$element] = ($stack[count($stack) - 1][$element] ?? 0) + $n * $count;
                }
            } else {
                $stack[count($stack) - 1][$token] = ($stack[count($stack) - 1][$token] ?? 0) + $count;
            }
        }

        return $stack[0];
    }

    /**
     * @param  array<string, int|float>  $mass
     */
    public static function mr(string $formula, array $mass): float|int
    {
        $total = 0;
        foreach (self::atoms($formula) as $element => $count) {
            $total += $mass[$element] * $count;
        }

        return $total;
    }

    /**
     * @param  array<string, int|float>  $mass
     */
    private static function massesFor(string $formula, array $mass): string
    {
        return implode(', ', array_map(fn ($element) => $element.' = '.$mass[$element], array_keys(self::atoms($formula))));
    }
}
