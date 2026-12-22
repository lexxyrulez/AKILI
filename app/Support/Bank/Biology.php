<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Biology
{
    public static function build(M $m): void
    {
        $m->at('lower', 'Cells');
        $organelles = ['nucleus' => 'controls the activities of the cell', 'mitochondrion' => 'releases energy by respiration', 'chloroplast' => 'carries out photosynthesis',
            'cell membrane' => 'controls what enters and leaves the cell', 'cell wall' => 'gives a plant cell its shape and support', 'ribosome' => 'makes proteins',
            'vacuole' => 'stores cell sap', 'cytoplasm' => 'is where most chemical reactions take place'];
        $m->both($organelles, 'What does the %s do?', 'Which part of the cell %s?');
        $m->group('Which of these is found in plant cells but not in animal cells?', 'Which of these is found in both plant and animal cells?', ['cell wall', 'chloroplast', 'large permanent vacuole'], ['nucleus', 'cell membrane', 'cytoplasm', 'mitochondrion', 'ribosome']);
        $m->repeat(35, function () use ($m) {
            [$actual, $mag] = [M::r(1, 50) / 10, M::any([10, 40, 100, 400])];
            $image = $actual * $mag;

            return $m->num("A drawing of a cell is $image mm long. The magnification is ×$mag. How long is the real cell?", $actual, 'Real size = image size ÷ magnification.', ' mm', [$image * $mag, $actual * 10]);
        });
        $m->repeat(15, function () use ($m) {
            [$actual, $image] = [M::any([0.1, 0.2, 0.5, 1, 2, 5]), M::any([10, 20, 40, 50, 100])];

            return $m->num("A specimen $actual mm long appears $image mm long in a drawing. What is the magnification?", $image / $actual, 'Magnification = image size ÷ real size.', '', [$actual / $image * 1000, $image * $actual]);
        });

        $m->at('lower', 'Classification');
        $classes = [
            'mammal' => ['cow', 'bat', 'whale', 'human', 'dolphin', 'elephant', 'rat', 'goat', 'lion'],
            'bird' => ['eagle', 'ostrich', 'penguin', 'hen', 'duck', 'owl', 'pigeon'],
            'reptile' => ['snake', 'lizard', 'crocodile', 'tortoise', 'chameleon'],
            'amphibian' => ['frog', 'toad', 'salamander'],
            'fish' => ['tilapia', 'shark', 'sardine', 'Nile perch'],
            'insect' => ['housefly', 'butterfly', 'bee', 'mosquito', 'grasshopper', 'ant'],
            'arachnid' => ['spider', 'scorpion', 'tick'],
        ];
        foreach ($classes as $class => $members) {
            $others = array_merge(...array_values(array_diff_key($classes, [$class => 1])));
            $m->group('Which of these animals is '.(in_array($class[0], ['a', 'e', 'i', 'o', 'u'], true) ? 'an' : 'a')." $class?", '', $members, $others);
        }
        foreach ($classes as $class => $members) {
            foreach ($members as $animal) {
                $m->pick("To which group does the $animal belong?", $class === 'fish' ? 'fish' : $class.'s', array_map(fn ($c) => $c === 'fish' ? 'fish' : $c.'s', array_keys($classes)));
            }
        }
        $kingdoms = ['mushroom' => 'Fungi', 'yeast' => 'Fungi', 'bread mould' => 'Fungi', 'amoeba' => 'Protoctista', 'paramecium' => 'Protoctista', 'bacteria' => 'Monera',
            'maize' => 'Plantae', 'fern' => 'Plantae', 'moss' => 'Plantae', 'earthworm' => 'Animalia', 'jellyfish' => 'Animalia'];
        $m->both($kingdoms, 'To which kingdom does %s belong?');
        $m->group('Which of these animals is an invertebrate?', 'Which of these animals is a vertebrate?', ['earthworm', 'snail', 'octopus', 'spider', 'housefly', 'jellyfish', 'starfish'], ['frog', 'shark', 'snake', 'eagle', 'goat', 'tilapia', 'bat']);

        $m->at('lower', 'Nutrition');
        $deficiency = ['vitamin A' => 'night blindness', 'vitamin C' => 'scurvy', 'vitamin D' => 'rickets', 'vitamin B1' => 'beriberi', 'iron' => 'anaemia', 'iodine' => 'goitre', 'protein' => 'kwashiorkor'];
        $m->both($deficiency, 'Lack of %s causes …', 'Which nutrient is lacking in a person with %s?');
        $tests = ['starch' => 'iodine solution turns blue-black', 'reducing sugar' => "Benedict's solution turns brick-red when heated", 'protein' => 'Biuret solution turns purple',
            'fat' => 'the ethanol emulsion test gives a milky white colour', 'vitamin C' => 'DCPIP loses its blue colour'];
        $m->both($tests, 'How is %s shown in a food test?', 'Which food substance is present if %s?');
        $enzymes = ['salivary amylase' => 'starch', 'pepsin' => 'protein', 'lipase' => 'fats', 'maltase' => 'maltose', 'trypsin' => 'protein', 'sucrase' => 'sucrose', 'lactase' => 'lactose'];
        $m->both($enzymes, 'What does the enzyme %s digest?');
        $teeth = ['incisors' => 'cutting and biting', 'canines' => 'tearing', 'molars' => 'grinding'];
        $m->both($teeth, 'What are %s used for?', null, null, ['tasting food']);
        $m->group('Which of these is a carbohydrate food?', 'Which of these is not mainly a carbohydrate food?', ['rice', 'maize flour', 'cassava', 'bread', 'potatoes', 'bananas (plantain)'], ['beans', 'fish', 'eggs', 'meat', 'groundnuts', 'milk']);

        $m->at('lower', 'Health');
        $diseases = ['malaria' => 'a protozoan (Plasmodium)', 'cholera' => 'a bacterium', 'tuberculosis' => 'a bacterium', 'HIV/AIDS' => 'a virus', 'measles' => 'a virus', 'ringworm' => 'a fungus',
            'typhoid' => 'a bacterium', 'sleeping sickness' => 'a protozoan (Trypanosoma)', 'bilharzia' => 'a worm (Schistosoma)', 'polio' => 'a virus', 'amoebic dysentery' => 'a protozoan (Entamoeba)'];
        foreach ($diseases as $disease => $cause) {
            $m->pick("What causes $disease?", $cause, ['a protozoan (Plasmodium)', 'a bacterium', 'a virus', 'a fungus', 'a worm (Schistosoma)', 'a protozoan (Trypanosoma)', 'lack of vitamins']);
        }
        $vectors = ['malaria' => 'female Anopheles mosquito', 'sleeping sickness' => 'tsetse fly', 'dengue fever' => 'Aedes mosquito', 'bilharzia' => 'freshwater snail', 'elephantiasis' => 'Culex mosquito', 'plague' => 'rat flea'];
        $m->both($vectors, 'Which animal spreads %s?', 'Which disease is spread by the %s?');
        $m->group('Which of these diseases is spread mainly through dirty water or food?', 'Which of these diseases is not spread mainly through dirty water or food?', ['cholera', 'typhoid', 'amoebic dysentery'], ['malaria', 'tuberculosis', 'HIV/AIDS', 'measles', 'sleeping sickness']);

        $m->at('upper', 'Human body');
        $organs = ['heart' => 'pumps blood around the body', 'lungs' => 'exchange oxygen and carbon dioxide', 'kidneys' => 'filter the blood and make urine', 'liver' => 'makes bile',
            'small intestine' => 'absorbs digested food', 'large intestine' => 'absorbs water from undigested food', 'brain' => 'controls and coordinates the body', 'stomach' => 'starts the digestion of protein',
            'skin' => 'helps control body temperature', 'pancreas' => 'makes insulin and digestive enzymes'];
        $m->both($organs, 'What is the main job of the %s?', 'Which organ %s?');
        $blood = ['red blood cells' => 'carry oxygen', 'white blood cells' => 'fight infection', 'platelets' => 'help blood to clot', 'plasma' => 'carries dissolved food, hormones and wastes'];
        $m->both($blood, 'What do %s do?', 'Which part of the blood does this: %s?');
        $vessels = ['arteries' => 'carry blood away from the heart', 'veins' => 'carry blood back to the heart', 'capillaries' => 'let substances pass between blood and cells'];
        $m->both($vessels, 'What do %s do?', 'Which blood vessels %s?', null, ['make red blood cells'], ['lymph nodes']);
        $hormones = ['insulin' => 'pancreas', 'adrenaline' => 'adrenal glands', 'thyroxine' => 'thyroid gland', 'growth hormone' => 'pituitary gland', 'testosterone' => 'testes', 'oestrogen' => 'ovaries'];
        $m->both($hormones, 'Which gland makes %s?', 'Which hormone is made by the %s?');
        $effects = ['insulin' => 'lowers the blood sugar level', 'adrenaline' => 'prepares the body for fight or flight', 'ADH' => 'makes the kidneys keep more water', 'thyroxine' => 'controls the rate of metabolism'];
        $m->both($effects, 'What does %s do?', 'Which hormone %s?');
        $groups = ['A' => ['A', 'O'], 'B' => ['B', 'O'], 'AB' => ['A', 'B', 'AB', 'O'], 'O' => ['O']];
        foreach ($groups as $recipient => $donors) {
            foreach (['A', 'B', 'AB', 'O'] as $donor) {
                $can = in_array($donor, $donors, true);
                $m->pick("Can a person with blood group $recipient safely receive blood from group $donor?", $can ? 'Yes' : 'No', ['Yes', 'No', 'Only once', 'Only if it is boiled']);
            }
        }
        $m->pick('Which blood group is called the universal donor?', 'O', ['A', 'B', 'AB', 'O']);
        $m->pick('Which blood group is called the universal recipient?', 'AB', ['A', 'B', 'AB', 'O']);

        $m->at('upper', 'Plants');
        $plant = ['xylem' => 'carries water and minerals', 'phloem' => 'carries food made in the leaves', 'stomata' => 'let gases in and out of the leaf', 'root hairs' => 'absorb water from the soil',
            'chlorophyll' => 'absorbs light for photosynthesis', 'guard cells' => 'open and close the stomata'];
        $m->both($plant, 'What do the %s do?', 'Which part of a plant %s?');
        $facts = [
            ['What are the raw materials of photosynthesis?', 'carbon dioxide and water', ['oxygen and glucose', 'oxygen and water', 'glucose and carbon dioxide']],
            ['Which gas is given off during photosynthesis?', 'oxygen', ['carbon dioxide', 'nitrogen', 'hydrogen']],
            ['What are the products of aerobic respiration?', 'carbon dioxide, water and energy', ['oxygen and glucose', 'lactic acid and energy', 'ethanol and carbon dioxide']],
            ['What does yeast produce in anaerobic respiration?', 'ethanol and carbon dioxide', ['lactic acid', 'oxygen and water', 'glucose and oxygen']],
            ['What builds up in human muscles during anaerobic respiration?', 'lactic acid', ['ethanol', 'glucose', 'oxygen']],
            ['What is the loss of water vapour from the leaves called?', 'transpiration', ['translocation', 'respiration', 'osmosis']],
            ['What is the movement of food in the phloem called?', 'translocation', ['transpiration', 'diffusion', 'excretion']],
            ['What is the movement of water through a partially permeable membrane called?', 'osmosis', ['diffusion', 'transpiration', 'active transport']],
            ['What is the transfer of pollen from anther to stigma called?', 'pollination', ['fertilisation', 'germination', 'dispersal']],
            ['Where does fertilisation take place in humans?', 'in the oviduct', ['in the uterus', 'in the ovary', 'in the vagina']],
            ['Where does a fertilised egg implant in humans?', 'in the wall of the uterus', ['in the oviduct', 'in the ovary', 'in the cervix']],
            ['How many chambers does the human heart have?', '4', ['2', '3', '6']],
            ['How many teeth does a full adult human set have?', '32', ['20', '28', '36']],
            ['Which blood vessel carries blood from the heart to the lungs?', 'pulmonary artery', ['pulmonary vein', 'aorta', 'vena cava']],
            ['Which is the largest artery in the body?', 'aorta', ['vena cava', 'pulmonary vein', 'carotid artery']],
            ['What is the basic unit of the kidney called?', 'nephron', ['neurone', 'alveolus', 'villus']],
            ['Where does gas exchange happen in the lungs?', 'in the alveoli', ['in the trachea', 'in the bronchi', 'in the diaphragm']],
            ['What is the basic unit of the nervous system?', 'neurone', ['nephron', 'alveolus', 'synapse']],
            ['Which part of the eye controls how much light enters?', 'iris', ['lens', 'retina', 'cornea']],
            ['Where are images formed in the eye?', 'on the retina', ['on the lens', 'on the iris', 'on the cornea']],
        ];
        foreach ($facts as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('upper', 'Ecology');
        $chains = [['grass', 'grasshopper', 'frog', 'snake', 'hawk'], ['algae', 'small fish', 'Nile perch', 'fish eagle'], ['maize', 'rat', 'snake', 'eagle'], ['grass', 'zebra', 'lion'],
            ['leaves', 'caterpillar', 'bird', 'cat'], ['phytoplankton', 'zooplankton', 'sardine', 'shark'], ['grass', 'gazelle', 'cheetah'], ['acacia leaves', 'giraffe', 'lion']];
        $levels = ['the producer', 'the primary consumer', 'the secondary consumer', 'the tertiary consumer'];
        foreach ($chains as $chain) {
            $text = implode(' → ', $chain);
            foreach ($chain as $i => $living) {
                if ($i < 4) {
                    $m->pick("In the food chain $text, which is {$levels[$i]}?", $living, [...$chain, 'the Sun', 'the soil']);
                }
            }
            $m->pick("In the food chain $text, which is the top consumer?", end($chain), [...$chain, 'the Sun', 'the soil']);
        }
        $m->group('Which of these is a producer?', 'Which of these is a consumer?', ['grass', 'maize plant', 'algae', 'mango tree', 'phytoplankton'], ['goat', 'grasshopper', 'lion', 'human', 'frog', 'mushroom']);
        $m->group('Which of these is a fungus?', 'Which of these is not a fungus?', ['mushroom', 'yeast', 'bread mould', 'toadstool'], ['fern', 'moss', 'amoeba', 'bacterium', 'alga']);
        $m->group('Which of these is a decomposer?', 'Which of these is not a decomposer?', ['mushroom', 'bread mould', 'soil bacteria'], ['grass', 'cow', 'eagle', 'snake', 'frog']);

        $m->at('advanced', 'Genetics');
        $traits = [['T', 'tall', 'short'], ['B', 'black fur', 'white fur'], ['R', 'round seeds', 'wrinkled seeds'], ['P', 'purple flowers', 'white flowers']];
        $crosses = [['XX', 'XX'], ['XX', 'Xx'], ['XX', 'xx'], ['Xx', 'Xx'], ['Xx', 'xx'], ['xx', 'xx']];
        foreach ($traits as [$letter, $dominant, $recessive]) {
            foreach ($crosses as [$a, $b]) {
                $a = strtr($a, ['X' => $letter, 'x' => strtolower($letter)]);
                $b = strtr($b, ['X' => $letter, 'x' => strtolower($letter)]);
                $children = [];
                foreach (str_split($a) as $x) {
                    foreach (str_split($b) as $y) {
                        $children[] = $x.$y;
                    }
                }
                $recessiveCount = count(array_filter($children, fn ($child) => $child === strtolower($letter).strtolower($letter)));
                $mixed = count(array_filter($children, fn ($child) => strtoupper($child) === $child ? false : strtolower($child) !== $child));
                $percent = [0 => '0%', 1 => '25%', 2 => '50%', 3 => '75%', 4 => '100%'];
                $m->pick("$dominant ($letter) is dominant over $recessive (".strtolower($letter)."). What percentage of the offspring of $a × $b will have $recessive?", $percent[$recessiveCount], array_values($percent), 'Draw a Punnett square: '.implode(', ', $children).'.');
                $m->pick("$dominant ($letter) is dominant over $recessive (".strtolower($letter)."). What percentage of the offspring of $a × $b will be heterozygous?", $percent[$mixed], array_values($percent), 'Draw a Punnett square: '.implode(', ', $children).'.');
            }
        }
        $terms = ['genotype' => 'the genes an organism has', 'phenotype' => 'the features an organism shows', 'allele' => 'a different form of the same gene', 'homozygous' => 'having two identical alleles',
            'heterozygous' => 'having two different alleles', 'mutation' => 'a sudden change in a gene or chromosome', 'gene' => 'a part of DNA that controls a feature'];
        $m->both($terms, 'What does %s mean?', 'What is the word for %s?');
        $m->add('How many chromosomes are there in a normal human body cell?', '46', ['23', '44', '48']);
        $m->add('How many chromosomes are there in a human sperm cell?', '23', ['46', '22', '92']);
        $m->add('Which sex chromosomes does a human male have?', 'XY', ['XX', 'YY', 'XO']);
        $m->add('What is the chance that a baby is a boy?', '50%', ['25%', '75%', '100%']);
        $m->add('Which type of cell division makes gametes?', 'meiosis', ['mitosis', 'binary fission', 'budding']);
        $m->add('Which type of cell division is used for growth and repair?', 'mitosis', ['meiosis', 'fertilisation', 'pollination']);

        $m->at('advanced', 'Evolution and ecology');
        $evolution = [
            ['Who proposed the theory of evolution by natural selection?', 'Charles Darwin', ['Gregor Mendel', 'Louis Pasteur', 'Jean-Baptiste Lamarck']],
            ['Who is known as the father of genetics?', 'Gregor Mendel', ['Charles Darwin', 'Robert Hooke', 'Alexander Fleming']],
            ['Who discovered penicillin?', 'Alexander Fleming', ['Louis Pasteur', 'Edward Jenner', 'Robert Koch']],
            ['Who made the first vaccine, against smallpox?', 'Edward Jenner', ['Alexander Fleming', 'Charles Darwin', 'Robert Hooke']],
            ['Who first described cells, using a microscope?', 'Robert Hooke', ['Gregor Mendel', 'Edward Jenner', 'Charles Darwin']],
            ['What are the remains of organisms preserved in rocks called?', 'fossils', ['minerals', 'sediments', 'crystals']],
            ['Bacteria that are no longer killed by antibiotics are said to be …', 'resistant', ['immune', 'extinct', 'dormant']],
            ['All the organisms of one species living in an area form a …', 'population', ['community', 'ecosystem', 'habitat']],
            ['All the populations living in an area form a …', 'community', ['population', 'biome', 'species']],
            ['The place where an organism lives is its …', 'habitat', ['niche', 'community', 'population']],
            ['Which gas is mainly blamed for the greenhouse effect?', 'carbon dioxide', ['oxygen', 'nitrogen', 'argon']],
            ['Bacteria in the root nodules of beans fix …', 'nitrogen', ['oxygen', 'carbon', 'phosphorus']],
            ['Cutting down forests on a large scale is called …', 'deforestation', ['afforestation', 'irrigation', 'eutrophication']],
            ['Planting trees where there were none before is called …', 'afforestation', ['deforestation', 'erosion', 'pollination']],
            ['Too much fertiliser washing into a lake causes …', 'eutrophication', ['desertification', 'afforestation', 'transpiration']],
        ];
        foreach ($evolution as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }
        $m->repeat(25, function () use ($m) {
            [$marked, $caught, $recaught] = [M::r(2, 10) * 10, M::r(2, 10) * 10, M::any([5, 10, 20, 25])];
            if (($marked * $caught) % $recaught !== 0 || $recaught > $caught) {
                return false;
            }

            return $m->num("$marked grasshoppers are marked and let go. Later $caught are caught and $recaught of them are marked. Estimate the population.", $marked * $caught / $recaught, 'Population = (first catch × second catch) ÷ marked in second catch.', '', [$marked + $caught, $marked * $recaught / $caught * 10]);
        });
    }
}
