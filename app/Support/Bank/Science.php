<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Science
{
    public static function build(M $m): void
    {
        $m->at('primary', 'Living things');
        $m->group('Which of these is a living thing?', 'Which of these is a non-living thing?', ['tree', 'goat', 'mushroom', 'grass', 'fish', 'bird', 'baby', 'ant', 'maize plant', 'frog'], ['stone', 'water', 'car', 'chair', 'book', 'air', 'pencil', 'soil', 'cloud', 'shoe']);
        $m->group('Which of these animals is a mammal?', 'Which of these animals is not a mammal?', ['cow', 'goat', 'dog', 'bat', 'whale', 'rabbit', 'monkey'], ['hen', 'snake', 'frog', 'tilapia', 'butterfly', 'eagle', 'lizard']);
        $m->group('Which of these animals is an insect?', 'Which of these animals is not an insect?', ['housefly', 'bee', 'ant', 'butterfly', 'mosquito', 'cockroach'], ['spider', 'snail', 'earthworm', 'frog', 'scorpion', 'centipede']);
        $m->group('Which of these animals is a bird?', '', ['hen', 'duck', 'ostrich', 'owl', 'pigeon', 'parrot'], ['bat', 'butterfly', 'snake', 'cat', 'fish']);
        $m->group('Which of these animals eats only plants?', 'Which of these animals does not eat only plants?', ['cow', 'goat', 'zebra', 'giraffe', 'rabbit', 'sheep'], ['lion', 'leopard', 'hyena', 'eagle', 'crocodile', 'cat']);
        $m->group('Which of these animals eats only meat?', '', ['lion', 'leopard', 'eagle', 'crocodile', 'cheetah'], ['cow', 'goat', 'zebra', 'rabbit', 'sheep']);
        $m->group('Which of these animals eats both plants and meat?', '', ['human', 'pig', 'baboon', 'hen', 'rat'], ['lion', 'cow', 'zebra', 'leopard', 'giraffe']);
        $m->group('Which of these is a domestic animal?', 'Which of these is a wild animal?', ['cow', 'goat', 'dog', 'cat', 'donkey', 'sheep', 'hen'], ['lion', 'zebra', 'elephant', 'giraffe', 'leopard', 'hyena', 'buffalo']);
        $m->group('Which of these animals has a backbone?', 'Which of these animals has no backbone?', ['frog', 'fish', 'snake', 'cow', 'hen', 'lizard'], ['earthworm', 'snail', 'spider', 'housefly', 'octopus', 'jellyfish']);
        $m->group('Which of these is a flowering plant?', 'Which of these is a non-flowering plant?', ['maize', 'bean', 'mango tree', 'hibiscus', 'orange tree', 'sunflower'], ['fern', 'moss', 'pine tree', 'cycad']);
        $legs = ['an insect' => '6', 'a spider' => '8', 'a hen' => '2', 'a cow' => '4', 'a snake' => '0'];
        foreach ($legs as $animal => $count) {
            $m->pick("How many legs does $animal have?", $count, ['0', '2', '4', '6', '8', '10']);
        }
        $plant = ['roots' => 'hold the plant in the soil and absorb water', 'stem' => 'holds up the plant and carries water and food', 'leaves' => 'make food for the plant', 'flower' => 'makes seeds',
            'fruit' => 'protects the seeds', 'seed' => 'grows into a new plant'];
        $m->both($plant, 'What is the job of the %s of a plant?', 'Which part of a plant does this: %s?');
        $germination = [
            ['Which three things does a seed need to germinate?', 'water, air and warmth', ['soil, light and water', 'sunlight, salt and air', 'fertiliser, light and soil']],
            ['What do green plants need to make their own food?', 'sunlight, water and carbon dioxide', ['soil, salt and oxygen', 'darkness and water', 'only soil']],
            ['Which gas do plants give off when they make food?', 'oxygen', ['carbon dioxide', 'smoke', 'nitrogen']],
            ['Which gas do we breathe out?', 'carbon dioxide', ['oxygen', 'hydrogen', 'nitrogen only']],
            ['Which gas do we need to breathe in to live?', 'oxygen', ['carbon dioxide', 'carbon monoxide', 'smoke']],
            ['What is the green colour in leaves called?', 'chlorophyll', ['haemoglobin', 'starch', 'cellulose']],
        ];
        foreach ($germination as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('primary', 'Our bodies');
        $senses = ['eyes' => 'seeing', 'ears' => 'hearing', 'nose' => 'smelling', 'tongue' => 'tasting', 'skin' => 'feeling touch'];
        $m->both($senses, 'Which sense do we use the %s for?', 'Which sense organ is used for %s?');
        $body = ['heart' => 'pumps blood', 'lungs' => 'help us breathe', 'stomach' => 'helps digest food', 'brain' => 'controls the whole body', 'kidneys' => 'clean the blood and make urine', 'skull' => 'protects the brain',
            'ribs' => 'protect the heart and lungs', 'teeth' => 'cut and chew food', 'muscles' => 'help us move', 'bones' => 'support the body'];
        $m->both($body, 'What is the main job of the %s?', 'Which part of the body %s?');
        $teeth = ['incisors' => 'cut food', 'canines' => 'tear food', 'molars' => 'grind food'];
        $m->both($teeth, 'What do %s do?', null, null, ['taste food']);
        $food = [
            'energy-giving' => ['rice', 'maize flour', 'cassava', 'sweet potatoes', 'bread', 'sugar cane'],
            'body-building' => ['beans', 'fish', 'eggs', 'meat', 'milk', 'peas'],
            'protective' => ['oranges', 'mangoes', 'carrots', 'spinach', 'pawpaw', 'tomatoes'],
        ];
        foreach ($food as $kind => $items) {
            $others = array_merge(...array_values(array_diff_key($food, [$kind => 1])));
            $m->group("Which of these is mainly a $kind food?", '', $items, $others);
            foreach ($items as $item) {
                $m->pick("To which food group does $item mainly belong?", "$kind food", ['energy-giving food', 'body-building food', 'protective food', 'drinking food']);
            }
        }
        $health = [
            ['Which disease is spread by mosquitoes?', 'malaria', ['cholera', 'tuberculosis', 'ringworm']],
            ['What is the best way to avoid mosquito bites at night?', 'sleeping under a treated mosquito net', ['eating more sugar', 'keeping windows open', 'sleeping on the floor']],
            ['Which disease comes from drinking dirty water?', 'cholera', ['malaria', 'measles', 'polio']],
            ['How can we make drinking water safe at home?', 'boiling it', ['adding sugar', 'putting it in the sun for one minute', 'stirring it']],
            ['When must we wash our hands with soap?', 'after using the toilet and before eating', ['only on Sundays', 'only after eating', 'never']],
            ['Which vaccine protects children against tuberculosis?', 'BCG', ['polio drops', 'measles vaccine', 'tetanus vaccine']],
            ['Which disease is prevented by drops given in the mouth to babies?', 'polio', ['malaria', 'cholera', 'ringworm']],
            ['What should you do first for a small cut that is bleeding?', 'press it with a clean cloth', ['put soil on it', 'leave it open in the dust', 'rub salt in it']],
            ['What should you do if someone has a burn?', 'cool it under clean running water', ['put butter on it', 'cover it with soil', 'burst the blisters']],
            ['What should you do for a nosebleed?', 'sit up, lean forward and pinch the soft part of the nose', ['lie flat on the back', 'tilt the head far back', 'blow the nose hard']],
            ['Which of these spreads HIV?', 'sharing razor blades and needles', ['shaking hands', 'sharing a classroom', 'hugging']],
            ['How often should we brush our teeth?', 'at least twice a day', ['once a week', 'once a month', 'only when they hurt']],
        ];
        foreach ($health as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('primary', 'Matter');
        $states = [
            'solid' => ['stone', 'ice', 'wood', 'salt', 'iron nail', 'sugar'],
            'liquid' => ['water', 'milk', 'kerosene', 'juice', 'cooking oil'],
            'gas' => ['air', 'oxygen', 'steam', 'carbon dioxide', 'cooking gas'],
        ];
        foreach ($states as $state => $items) {
            $others = array_merge(...array_values(array_diff_key($states, [$state => 1])));
            $m->group("Which of these is a $state?", '', $items, $others);
            foreach ($items as $item) {
                $m->pick("In what state of matter is $item at room temperature?", $state, ['solid', 'liquid', 'gas', 'plasma']);
            }
        }
        $m->group('Which of these floats on water?', 'Which of these sinks in water?', ['wood', 'cork', 'empty plastic bottle', 'dry leaf', 'feather'], ['stone', 'iron nail', 'coin', 'key', 'glass marble']);
        $m->group('Which of these dissolves in water?', 'Which of these does not dissolve in water?', ['salt', 'sugar', 'instant coffee'], ['sand', 'small stones', 'cooking oil', 'chalk dust']);
        $changes = ['ice turns into water' => 'melting', 'water turns into steam' => 'boiling (evaporation)', 'steam turns into water drops' => 'condensation', 'water turns into ice' => 'freezing'];
        $m->both($changes, 'What is it called when %s?');

        $m->at('primary', 'Energy and forces');
        $m->group('Which of these materials conducts electricity?', 'Which of these materials does not conduct electricity?', ['copper', 'iron', 'aluminium', 'steel spoon', 'silver', 'graphite (pencil lead)'], ['plastic', 'rubber', 'dry wood', 'glass', 'paper', 'cloth']);
        $m->group('Which of these is attracted by a magnet?', 'Which of these is not attracted by a magnet?', ['iron nail', 'steel pin', 'nickel coin', 'iron filings', 'steel paper clip'], ['wood', 'plastic', 'copper wire', 'aluminium can', 'glass', 'rubber', 'paper']);
        $m->group('Which of these is a renewable source of energy?', 'Which of these is not a renewable source of energy?', ['sunlight', 'wind', 'running water', 'firewood from planted trees', 'biogas'], ['coal', 'petrol', 'natural gas', 'kerosene', 'diesel']);
        $m->group('Which of these gives out its own light?', 'Which of these does not give out its own light?', ['the Sun', 'a candle flame', 'a burning torch bulb', 'a fire', 'a star', 'a firefly'], ['the Moon', 'a mirror', 'a book', 'a window', 'a wall', 'a spoon']);
        $machines = ['see-saw' => 'lever', 'crowbar' => 'lever', 'pulley on a flagpole' => 'pulley', 'ramp for a wheelbarrow' => 'inclined plane', 'axe' => 'wedge', 'knife' => 'wedge', 'screw jar lid' => 'screw', 'wheel of a cart' => 'wheel and axle'];
        foreach ($machines as $thing => $machine) {
            $m->pick("What kind of simple machine is a $thing?", $machine, ['lever', 'pulley', 'inclined plane', 'wedge', 'screw', 'wheel and axle']);
        }
        $energy = [
            ['What kind of energy does a moving car have?', 'kinetic energy', ['potential energy', 'sound energy', 'chemical energy only']],
            ['What kind of energy is stored in food?', 'chemical energy', ['kinetic energy', 'light energy', 'sound energy']],
            ['What does a torch change electrical energy into?', 'light energy', ['sound energy', 'chemical energy', 'magnetic energy']],
            ['What does a radio change electrical energy into?', 'sound energy', ['light energy', 'chemical energy', 'heat only']],
            ['What do solar panels change sunlight into?', 'electricity', ['sound', 'water', 'wind']],
            ['Which force pulls things down to the ground?', 'gravity', ['friction', 'magnetism', 'air resistance']],
            ['Which force makes it hard to slide a box on the floor?', 'friction', ['gravity', 'magnetism', 'upthrust']],
            ['Through which does sound travel fastest?', 'solids', ['liquids', 'gases', 'a vacuum']],
            ['Through which can sound not travel?', 'a vacuum (empty space)', ['water', 'air', 'wood']],
            ['What is formed when light is blocked by an object?', 'a shadow', ['a rainbow', 'an echo', 'a reflection']],
            ['What is a sound that bounces back called?', 'an echo', ['a shadow', 'a vibration', 'a note']],
            ['A complete path for electricity to flow is called a …', 'circuit', ['switch', 'cell', 'fuse']],
            ['Which part of a circuit opens and closes it?', 'switch', ['bulb', 'cell', 'wire']],
            ['Which part of a torch stores the electrical energy?', 'the battery (dry cells)', ['the bulb', 'the switch', 'the case']],
            ['Which poles of two magnets attract each other?', 'unlike poles (north and south)', ['like poles', 'north and north', 'south and south']],
        ];
        foreach ($energy as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('primary', 'Earth and space');
        $planets = ['Mercury', 'Venus', 'Earth', 'Mars', 'Jupiter', 'Saturn', 'Uranus', 'Neptune'];
        $ordinals = ['first', 'second', 'third', 'fourth', 'fifth', 'sixth', 'seventh', 'eighth'];
        foreach ($planets as $i => $planet) {
            $m->pick("Which planet is the {$ordinals[$i]} from the Sun?", $planet, $planets);
            if ($i < 7) {
                $m->pick("Which planet comes after $planet in order from the Sun?", $planets[$i + 1], $planets);
            }
        }
        $space = [
            ['Which is the largest planet?', 'Jupiter', ['Saturn', 'Earth', 'Neptune']],
            ['Which planet is called the red planet?', 'Mars', ['Venus', 'Jupiter', 'Mercury']],
            ['Which planet is best known for its bright rings?', 'Saturn', ['Mars', 'Earth', 'Mercury']],
            ['Which planet is the hottest?', 'Venus', ['Mercury', 'Mars', 'Jupiter']],
            ['How many planets go round the Sun?', '8', ['7', '9', '12']],
            ['What is the Sun?', 'a star', ['a planet', 'a moon', 'a comet']],
            ['What goes round the Earth?', 'the Moon', ['the Sun', 'Mars', 'Venus']],
            ['What causes day and night?', 'the Earth spinning on its axis', ['the Moon moving', 'clouds', 'the Sun going round the Earth']],
            ['What is it called when the Moon blocks the Sun?', 'a solar eclipse', ['a lunar eclipse', 'a full moon', 'a rainbow']],
            ['Which instrument measures rainfall?', 'rain gauge', ['thermometer', 'wind vane', 'barometer']],
            ['Which instrument shows wind direction?', 'wind vane', ['rain gauge', 'thermometer', 'hygrometer']],
            ['Which instrument measures temperature?', 'thermometer', ['barometer', 'anemometer', 'rain gauge']],
            ['Which instrument measures wind speed?', 'anemometer', ['wind vane', 'thermometer', 'barometer']],
            ['What is it called when water from seas and rivers turns into vapour?', 'evaporation', ['condensation', 'precipitation', 'freezing']],
            ['What is it called when water vapour cools to form clouds?', 'condensation', ['evaporation', 'melting', 'transpiration']],
            ['What is rain, snow and hail falling from clouds called?', 'precipitation', ['evaporation', 'condensation', 'infiltration']],
            ['Which soil holds the most water?', 'clay soil', ['sandy soil', 'loam soil', 'gravel']],
            ['Which soil drains water the fastest?', 'sandy soil', ['clay soil', 'loam soil', 'black cotton soil']],
            ['Which soil is best for growing most crops?', 'loam soil', ['sandy soil', 'clay soil', 'stony soil']],
            ['What is the washing away of soil by rain called?', 'soil erosion', ['irrigation', 'germination', 'pollination']],
            ['Which of these helps to stop soil erosion?', 'planting trees and grass', ['cutting down trees', 'burning bushes', 'overgrazing']],
            ['Which of these pollutes the air?', 'smoke from burning rubbish', ['planting trees', 'riding a bicycle', 'solar power']],
        ];
        foreach ($space as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('primary', 'Measurement');
        $m->repeat(25, function () use ($m) {
            $l = M::r(2, 20);

            return $m->num("How many millilitres are there in $l litres?", $l * 1000, '1 litre = 1,000 ml.', ' ml', [$l * 100, $l * 10]);
        });
        $m->repeat(25, function () use ($m) {
            $metres = M::r(2, 50);

            return $m->num("How many centimetres are there in $metres metres?", $metres * 100, '1 m = 100 cm.', ' cm', [$metres * 10, $metres * 1000]);
        });
        $m->repeat(25, function () use ($m) {
            $km = M::r(2, 30);

            return $m->num("How many metres are there in $km kilometres?", $km * 1000, '1 km = 1,000 m.', ' m', [$km * 100, $km * 10]);
        });
        $m->repeat(30, function () use ($m) {
            [$morning, $rise] = [M::r(12, 22), M::r(3, 15)];

            return $m->num("A thermometer showed $morning °C in the morning and ".($morning + $rise).' °C at noon. By how much did the temperature rise?', $rise, null, ' °C', [$morning + $rise + $morning, $morning]);
        });
        $m->repeat(15, function () use ($m) {
            [$start, $weekly, $weeks] = [M::r(2, 10), M::r(1, 5), M::r(2, 8)];

            return $m->num("A bean plant was $start cm tall. It grew $weekly cm every week. How tall was it after $weeks weeks?", $start + $weekly * $weeks, null, ' cm', [$weekly * $weeks, $start * $weeks]);
        });
        $m->repeat(15, function () use ($m) {
            $days = array_map(fn () => M::r(0, 9) * 5, range(1, 5));

            return $m->num('A rain gauge collected '.implode(', ', $days).' mm of rain on five days. What was the total?', array_sum($days), null, ' mm', [max($days), array_sum($days) + 5]);
        });
    }
}
