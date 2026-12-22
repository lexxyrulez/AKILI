<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class English
{
    public static function build(M $m): void
    {
        $m->at('primary', 'Plurals');
        $plurals = ['child' => 'children', 'man' => 'men', 'woman' => 'women', 'tooth' => 'teeth', 'foot' => 'feet', 'mouse' => 'mice', 'goose' => 'geese', 'ox' => 'oxen', 'sheep' => 'sheep',
            'box' => 'boxes', 'baby' => 'babies', 'knife' => 'knives', 'leaf' => 'leaves', 'potato' => 'potatoes', 'city' => 'cities', 'bus' => 'buses', 'wife' => 'wives', 'church' => 'churches',
            'lady' => 'ladies', 'tomato' => 'tomatoes', 'loaf' => 'loaves', 'person' => 'people', 'fish' => 'fish', 'glass' => 'glasses', 'key' => 'keys', 'toy' => 'toys', 'wolf' => 'wolves', 'dish' => 'dishes'];
        foreach ($plurals as $one => $many) {
            $m->add("What is the plural of \"$one\"?", $many, array_unique([$one.'s', $one.'es', $one === $many ? $one.'ies' : $many.'s', substr($one, 0, -1).'ies', $one.'en']));
        }

        $m->at('primary', 'Opposites');
        $opposites = ['big' => 'small', 'hot' => 'cold', 'tall' => 'short', 'happy' => 'sad', 'fast' => 'slow', 'open' => 'close', 'light' => 'dark', 'early' => 'late', 'rich' => 'poor', 'clean' => 'dirty',
            'strong' => 'weak', 'full' => 'empty', 'young' => 'old', 'push' => 'pull', 'buy' => 'sell', 'come' => 'go', 'day' => 'night', 'up' => 'down', 'inside' => 'outside', 'win' => 'lose',
            'begin' => 'end', 'thick' => 'thin', 'wet' => 'dry', 'heavy' => 'light (in weight)', 'easy' => 'difficult', 'true' => 'false', 'remember' => 'forget', 'friend' => 'enemy', 'arrive' => 'leave', 'cheap' => 'expensive'];
        $m->both($opposites, 'What is the opposite of "%s"?');

        $m->at('primary', 'Articles');
        $an = ['apple', 'egg', 'orange', 'umbrella', 'hour', 'elephant', 'ant', 'honest boy', 'ice cream', 'old man', 'island', 'onion'];
        $a = ['banana', 'university', 'uniform', 'house', 'one-way street', 'European', 'table', 'cat', 'useful book', 'horse', 'mango', 'year'];
        foreach ($an as $word) {
            $m->add("Choose the right word: I saw ___ $word.", 'an', ['a', 'the many', 'some many']);
        }
        foreach ($a as $word) {
            $m->add("Choose the right word: I saw ___ $word.", 'a', ['an', 'the many', 'some many']);
        }

        $m->at('primary', 'Animals');
        $young = ['cat' => 'kitten', 'dog' => 'puppy', 'cow' => 'calf', 'goat' => 'kid', 'sheep' => 'lamb', 'hen' => 'chick', 'horse' => 'foal', 'lion' => 'cub', 'pig' => 'piglet', 'duck' => 'duckling', 'frog' => 'tadpole', 'butterfly' => 'caterpillar'];
        $m->both($young, 'What is the young one of a %s called?', 'A %s is the young one of which animal?');
        $homes = ['bird' => 'nest', 'bee' => 'hive', 'dog' => 'kennel', 'horse' => 'stable', 'pig' => 'sty', 'lion' => 'den', 'spider' => 'web', 'hen' => 'coop', 'rabbit' => 'burrow'];
        $m->both($homes, 'Where does a %s live?', 'Which animal lives in a %s?');
        $groups = ['a ___ of cows' => 'herd', 'a ___ of sheep' => 'flock', 'a ___ of fish' => 'school', 'a ___ of bees' => 'swarm', 'a ___ of lions' => 'pride', 'a ___ of wolves' => 'pack', 'a ___ of keys' => 'bunch', 'a ___ of grapes' => 'bunch', 'a ___ of soldiers' => 'troop', 'a ___ of books' => 'pile'];
        $m->both($groups, 'Complete: %s');
        $days = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday'];
        foreach ($days as $i => $day) {
            $m->pick("Which day comes after $day?", $days[($i + 1) % 7], $days);
            $m->pick("Which day comes before $day?", $days[($i + 6) % 7], $days);
        }
        $months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
        foreach ($months as $i => $month) {
            $m->pick("Which month comes after $month?", $months[($i + 1) % 12], $months);
            $m->pick('Which is month number '.($i + 1).' of the year?', $month, $months);
        }

        $m->at('lower', 'Verbs');
        $verbs = ['go' => ['went', 'gone'], 'eat' => ['ate', 'eaten'], 'write' => ['wrote', 'written'], 'see' => ['saw', 'seen'], 'take' => ['took', 'taken'], 'give' => ['gave', 'given'],
            'speak' => ['spoke', 'spoken'], 'break' => ['broke', 'broken'], 'drink' => ['drank', 'drunk'], 'sing' => ['sang', 'sung'], 'swim' => ['swam', 'swum'], 'begin' => ['began', 'begun'],
            'run' => ['ran', 'run'], 'come' => ['came', 'come'], 'buy' => ['bought', 'bought'], 'bring' => ['brought', 'brought'], 'think' => ['thought', 'thought'], 'teach' => ['taught', 'taught'],
            'catch' => ['caught', 'caught'], 'fly' => ['flew', 'flown'], 'know' => ['knew', 'known'], 'grow' => ['grew', 'grown'], 'throw' => ['threw', 'thrown'], 'choose' => ['chose', 'chosen'],
            'forget' => ['forgot', 'forgotten'], 'hide' => ['hid', 'hidden'], 'ride' => ['rode', 'ridden'], 'steal' => ['stole', 'stolen'], 'wear' => ['wore', 'worn'], 'tear' => ['tore', 'torn'],
            'sleep' => ['slept', 'slept'], 'feel' => ['felt', 'felt'], 'leave' => ['left', 'left'], 'keep' => ['kept', 'kept'], 'sell' => ['sold', 'sold'], 'tell' => ['told', 'told'],
            'find' => ['found', 'found'], 'stand' => ['stood', 'stood'], 'understand' => ['understood', 'understood'], 'cut' => ['cut', 'cut'], 'put' => ['put', 'put'], 'fall' => ['fell', 'fallen'],
            'draw' => ['drew', 'drawn'], 'drive' => ['drove', 'driven'], 'shake' => ['shook', 'shaken'], 'freeze' => ['froze', 'frozen'], 'lend' => ['lent', 'lent'], 'pay' => ['paid', 'paid']];
        foreach ($verbs as $verb => [$past, $participle]) {
            $m->add("What is the past tense of \"$verb\"?", $past, array_unique([$verb.'ed', $verb.'s', $participle !== $past ? $participle : $verb.'ing', rtrim($verb, 'e').'ed']));
            if ($participle !== $past) {
                $m->add("Complete: She has ___ (\"$verb\").", $participle, [$past, $verb.'ed', $verb.'ing']);
            }
        }
        $m->at('lower', 'Comparison');
        $comparison = ['good' => ['better', 'best'], 'bad' => ['worse', 'worst'], 'big' => ['bigger', 'biggest'], 'happy' => ['happier', 'happiest'], 'tall' => ['taller', 'tallest'],
            'beautiful' => ['more beautiful', 'most beautiful'], 'far' => ['farther', 'farthest'], 'little' => ['less', 'least'], 'many' => ['more', 'most'], 'hot' => ['hotter', 'hottest'],
            'easy' => ['easier', 'easiest'], 'important' => ['more important', 'most important'], 'thin' => ['thinner', 'thinnest'], 'clever' => ['cleverer', 'cleverest'], 'expensive' => ['more expensive', 'most expensive']];
        foreach ($comparison as $word => [$more, $most]) {
            $m->add("What is the comparative form of \"$word\"?", $more, [$most, $word.'er', $word.'est', 'more '.$word, 'most '.$word, $word.'ier']);
            $m->add("What is the superlative form of \"$word\"?", $most, [$more, $word.'est', $word.'er', 'most '.$word, 'more '.$word, $word.'iest']);
        }
        $m->at('lower', 'Prepositions');
        $prepositions = [
            ['The book is ___ the table.', 'on'], ['She was born ___ 2012.', 'in'], ['We will meet ___ Monday.', 'on'], ['The lesson starts ___ eight o\'clock.', 'at'], ['He is good ___ mathematics.', 'at'],
            ['They are afraid ___ snakes.', 'of'], ['I have lived here ___ 2020.', 'since'], ['I have lived here ___ five years.', 'for'], ['The cat jumped ___ the wall.', 'over'], ['She divided the cake ___ the two children.', 'between'],
            ['He shared the sweets ___ all the pupils.', 'among'], ['We travelled ___ bus.', 'by'], ['The shop is ___ the bank and the school.', 'between'], ['She is interested ___ music.', 'in'], ['He apologised ___ being late.', 'for'],
            ['I agree ___ you.', 'with'], ['The train arrived ___ Dodoma at noon.', 'in'], ['The plane flew ___ the clouds.', 'above'], ['Put the letter ___ the envelope.', 'into'], ['He is married ___ my cousin.', 'to'],
        ];
        $all = ['on', 'in', 'at', 'of', 'since', 'for', 'over', 'between', 'among', 'by', 'with', 'above', 'into', 'to', 'from', 'under'];
        foreach ($prepositions as [$sentence, $right]) {
            $m->pick("Choose the right word: $sentence", $right, $all);
        }

        $m->at('lower', 'Word building');
        $prefixed = ['happy' => 'un', 'possible' => 'im', 'honest' => 'dis', 'regular' => 'ir', 'legal' => 'il', 'kind' => 'un', 'correct' => 'in', 'agree' => 'dis', 'visible' => 'in', 'polite' => 'im',
            'fair' => 'un', 'tidy' => 'un', 'like' => 'dis', 'active' => 'in', 'responsible' => 'ir', 'literate' => 'il', 'common' => 'un', 'appear' => 'dis', 'patient' => 'im', 'complete' => 'in', 'logical' => 'il', 'obey' => 'dis', 'perfect' => 'im', 'relevant' => 'ir'];
        foreach ($prefixed as $word => $prefix) {
            $m->add("Which word means the opposite of \"$word\"?", $prefix.$word, array_map(fn ($p) => $p.$word, array_diff(['un', 'im', 'dis', 'in', 'ir', 'il'], [$prefix])));
        }

        $m->at('lower', 'Homophones');
        $homophones = ['sea' => 'see', 'son' => 'sun', 'write' => 'right', 'hear' => 'here', 'flour' => 'flower', 'knight' => 'night', 'mail' => 'male', 'meat' => 'meet', 'pair' => 'pear', 'road' => 'rode',
            'sail' => 'sale', 'tail' => 'tale', 'week' => 'weak', 'hole' => 'whole', 'blue' => 'blew', 'dear' => 'deer', 'eight' => 'ate', 'made' => 'maid', 'peace' => 'piece', 'plain' => 'plane',
            'steal' => 'steel', 'waist' => 'waste', 'threw' => 'through', 'buy' => 'by', 'wood' => 'would'];
        $m->both($homophones, 'Which word sounds the same as "%s"?', 'Which word sounds the same as "%s"?');

        $m->at('upper', 'Grammar');
        $tags = [
            ['She is a teacher', "isn't she"], ['They are coming', "aren't they"], ['He can swim', "can't he"], ['You will help me', "won't you"], ['We have finished', "haven't we"], ['It was raining', "wasn't it"],
            ['I am late', "aren't I"], ['She isn\'t ready', 'is she'], ['They can\'t drive', 'can they'], ['He didn\'t come', 'did he'], ['You like mangoes', "don't you"], ['She plays football', "doesn't she"],
            ['They went home', "didn't they"], ['Let\'s go', 'shall we'], ['Nobody called', 'did they'], ['You should rest', "shouldn't you"], ['He has a bicycle', "doesn't he"], ['We won\'t be late', 'will we'],
            ['There is a problem', "isn't there"], ['Juma never smokes', 'does he'],
        ];
        $tagPool = array_column($tags, 1);
        foreach ($tags as [$sentence, $tag]) {
            $m->pick("Choose the right question tag: $sentence, ___?", $tag, $tagPool);
        }
        $parts = [
            ['quickly', 'She ran quickly to school.', 'adverb'], ['beautiful', 'They live in a beautiful house.', 'adjective'], ['happiness', 'Money cannot buy happiness.', 'noun'], ['under', 'The ball is under the bed.', 'preposition'],
            ['and', 'Juma and Asha are friends.', 'conjunction'], ['they', 'They arrived early.', 'pronoun'], ['wow', 'Wow! What a goal!', 'interjection'], ['swims', 'The fish swims fast.', 'verb'],
            ['Dodoma', 'Dodoma is the capital city.', 'noun'], ['very', 'The tea is very hot.', 'adverb'], ['because', 'He stayed home because he was sick.', 'conjunction'], ['tall', 'My brother is tall.', 'adjective'],
            ['her', 'I gave her a pen.', 'pronoun'], ['wrote', 'Asha wrote a letter.', 'verb'], ['slowly', 'The old man walked slowly.', 'adverb'], ['honesty', 'Honesty is the best policy.', 'noun'],
            ['but', 'It was cheap but strong.', 'conjunction'], ['on', 'The cup is on the shelf.', 'preposition'], ['green', 'She has a green dress.', 'adjective'], ['ouch', 'Ouch! That hurts.', 'interjection'],
        ];
        $kinds = ['noun', 'pronoun', 'verb', 'adjective', 'adverb', 'preposition', 'conjunction', 'interjection'];
        foreach ($parts as [$word, $sentence, $kind]) {
            $m->pick("In the sentence \"$sentence\", what part of speech is \"$word\"?", $kind, $kinds);
        }
        $synonyms = ['big' => 'large', 'begin' => 'start', 'happy' => 'glad', 'quick' => 'fast', 'little' => 'small', 'brave' => 'courageous', 'end' => 'finish', 'shut' => 'close', 'clever' => 'intelligent',
            'buy' => 'purchase', 'help' => 'assist', 'enough' => 'sufficient', 'answer' => 'reply', 'gift' => 'present', 'rich' => 'wealthy', 'angry' => 'furious', 'difficult' => 'hard', 'silent' => 'quiet',
            'famous' => 'well-known', 'error' => 'mistake', 'ancient' => 'very old', 'humble' => 'modest', 'permit' => 'allow', 'reveal' => 'show', 'vanish' => 'disappear', 'weary' => 'tired',
            'courteous' => 'polite', 'abundant' => 'plentiful', 'commence' => 'begin', 'reside' => 'live', 'obtain' => 'get', 'precise' => 'exact', 'frequently' => 'often', 'rapid' => 'fast'];
        $m->both($synonyms, 'Which word means the same as "%s"?');

        $m->at('advanced', 'Literature');
        $devices = ['simile' => 'comparing two things using "like" or "as"', 'metaphor' => 'saying one thing is another to compare them', 'personification' => 'giving human qualities to non-human things',
            'hyperbole' => 'exaggerating for effect', 'alliteration' => 'repeating the same first sound in nearby words', 'onomatopoeia' => 'words that sound like what they mean', 'irony' => 'saying the opposite of what is meant or expected',
            'oxymoron' => 'putting two opposite words together', 'euphemism' => 'a gentle word used instead of a harsh one', 'rhyme' => 'words that end with the same sound'];
        $m->both($devices, 'What is %s?', 'Which literary device is %s?');
        $examples = ['She is as brave as a lion.' => 'simile', 'The classroom was a zoo.' => 'metaphor', 'The wind whispered through the trees.' => 'personification', 'I have told you a million times!' => 'hyperbole',
            'Peter Piper picked a peck of pickled peppers.' => 'alliteration', 'The bees buzzed and the clock went tick-tock.' => 'onomatopoeia', 'a deafening silence' => 'oxymoron', 'He passed away last year.' => 'euphemism',
            'He ran like the wind.' => 'simile', 'Time is a thief.' => 'metaphor', 'The sun smiled down on us.' => 'personification', 'bittersweet' => 'oxymoron'];
        foreach ($examples as $example => $device) {
            $m->pick("Which literary device is used here: \"$example\"", $device, array_keys($devices));
        }
        $idioms = ['break the ice' => 'start a conversation in a friendly way', 'a piece of cake' => 'something very easy', 'hit the books' => 'study hard', 'under the weather' => 'feeling sick',
            'cost an arm and a leg' => 'be very expensive', 'once in a blue moon' => 'very rarely', 'let the cat out of the bag' => 'tell a secret by mistake', 'spill the beans' => 'reveal a secret',
            'burn the midnight oil' => 'work late into the night', 'call it a day' => 'stop working for the day', 'see eye to eye' => 'agree with someone', 'a blessing in disguise' => 'something good that seemed bad at first',
            'hit the nail on the head' => 'say exactly the right thing', 'on cloud nine' => 'very happy'];
        $m->both($idioms, 'What does the idiom "%s" mean?', 'Which idiom means "%s"?');
        $writers = ['Things Fall Apart' => 'Chinua Achebe', 'Weep Not, Child' => 'Ngũgĩ wa Thiong\'o', 'The River Between' => 'Ngũgĩ wa Thiong\'o', 'Romeo and Juliet' => 'William Shakespeare',
            'Macbeth' => 'William Shakespeare', 'Animal Farm' => 'George Orwell', 'The Lion and the Jewel' => 'Wole Soyinka', 'Song of Lawino' => 'Okot p\'Bitek', 'Paradise' => 'Abdulrazak Gurnah', 'Long Walk to Freedom' => 'Nelson Mandela'];
        $m->both($writers, 'Who wrote "%s"?');
        $confusing = [
            ['The new rules will ___ everyone.', 'affect', ['effect', 'infect', 'afect']], ['The medicine had a good ___.', 'effect', ['affect', 'efect', 'afect']], ['___ going to school tomorrow.', "They're", ['Their', 'There', 'Theyre']],
            ['The pupils left ___ bags in class.', 'their', ['there', "they're", 'thier']], ['Put the box over ___.', 'there', ['their', "they're", 'thare']], ['___ is your pen?', 'Whose', ['Who\'s', 'Whom', 'Who']],
            ['The dog wagged ___ tail.', 'its', ["it's", 'its\'', 'it']], ['___ raining outside.', "It's", ['Its', 'Its\'', 'It']], ['She is taller ___ her brother.', 'than', ['then', 'that', 'thin']],
            ['Please ___ me your book.', 'lend', ['borrow', 'lent', 'borrowed']], ['Can I ___ your pencil?', 'borrow', ['lend', 'lent', 'borrowing']], ['He gave me some good ___.', 'advice', ['advise', 'advices', 'adviced']],
            ['I ___ you to rest.', 'advise', ['advice', 'adviced', 'advices']], ['There were ___ people than yesterday.', 'fewer', ['less', 'lesser', 'few']], ['We need ___ water.', 'less', ['fewer', 'lesser', 'little more']],
        ];
        foreach ($confusing as [$text, $right, $wrong]) {
            $m->add("Choose the right word: $text", $right, $wrong);
        }
    }
}
