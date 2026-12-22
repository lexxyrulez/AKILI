<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Business
{
    public static function build(M $m): void
    {
        $m->at('primary', 'Buying and selling');
        $items = ['a bag of rice', 'a radio', 'a bicycle', 'a goat', 'a school bag', 'a pair of shoes', 'a sack of maize', 'a phone'];
        $m->repeat(45, function () use ($m, $items) {
            [$cp, $profit] = [M::r(5, 200) * 100, M::r(1, 50) * 100];
            $item = M::any($items);

            return $m->num("A trader buys $item for TSh ".M::n($cp).' and sells it for TSh '.M::n($cp + $profit).'. What is the profit?', $profit, 'Profit = selling price − cost price.', 'TSh ', [$cp + $profit + $cp, $cp]);
        });
        $m->repeat(30, function () use ($m, $items) {
            [$cp, $loss] = [M::r(20, 200) * 100, M::r(1, 15) * 100];

            return $m->num('A shopkeeper buys '.M::any($items).' for TSh '.M::n($cp).' but sells it for TSh '.M::n($cp - $loss).'. What is the loss?', $loss, 'Loss = cost price − selling price.', 'TSh ', [$cp, $cp - $loss]);
        });
        $m->repeat(30, function () use ($m) {
            [$p1, $q1, $p2, $q2] = [M::r(5, 50) * 100, M::r(2, 6), M::r(5, 50) * 100, M::r(2, 6)];

            return $m->num('Mama Neema buys '.$q1.' kg of sugar at TSh '.M::n($p1).' a kg and '.$q2.' kg of rice at TSh '.M::n($p2).' a kg. How much does she spend?', $p1 * $q1 + $p2 * $q2, null, 'TSh ', [$p1 + $p2, $p1 * $q1, ($p1 + $p2) * $q1]);
        });
        $primary = [
            ['A person who buys goods to use them is a …', 'consumer', ['producer', 'wholesaler', 'manufacturer']],
            ['A person who makes goods is a …', 'producer', ['consumer', 'customer', 'retailer']],
            ['A person who sells goods in small amounts to consumers is a …', 'retailer', ['wholesaler', 'manufacturer', 'importer']],
            ['A person who buys goods in large amounts and sells to retailers is a …', 'wholesaler', ['retailer', 'consumer', 'hawker']],
            ['A trader who moves from place to place selling goods is a …', 'hawker (machinga)', ['wholesaler', 'banker', 'importer']],
            ['Exchanging goods for goods without money is called …', 'barter trade', ['credit trade', 'retail trade', 'e-commerce']],
            ['Money kept in a bank to use later is called …', 'savings', ['a loan', 'a tax', 'a debt']],
            ['Money borrowed from a bank that must be paid back is a …', 'loan', ['saving', 'profit', 'gift']],
            ['Which of these is a want, not a need?', 'a video game', ['food', 'clean water', 'shelter']],
            ['Which of these is a basic need?', 'shelter', ['a television', 'a smartphone', 'jewellery']],
            ['A paper given to show that you have paid is a …', 'receipt', ['quotation', 'order', 'invoice']],
            ['Selling goods to another country is called …', 'exporting', ['importing', 'retailing', 'banking']],
            ['Buying goods from another country is called …', 'importing', ['exporting', 'producing', 'saving']],
        ];
        foreach ($primary as [$text, $right, $wrong]) {
            $m->add($text, $right, $wrong);
        }

        $m->at('lower', 'Percentages in business');
        $m->repeat(35, function () use ($m) {
            [$cp, $p] = [M::r(2, 100) * 1000, M::any([5, 10, 15, 20, 25, 30, 40, 50])];

            return $m->num('An item bought for TSh '.M::n($cp).' is sold for TSh '.M::n($cp * (100 + $p) / 100).'. What is the profit percentage?', $p, 'Profit % = profit ÷ cost price × 100.', '%', [round($p * 100 / (100 + $p), 1), $p * 2, 100 - $p]);
        });
        $m->repeat(30, function () use ($m) {
            [$price, $d] = [M::r(2, 100) * 1000, M::any([5, 10, 15, 20, 25, 30, 50])];

            return $m->num('A shirt marked TSh '.M::n($price)." is sold at a $d% discount. What is the selling price?", $price * (100 - $d) / 100, null, 'TSh ', [$price * $d / 100, $price * (100 + $d) / 100]);
        });
        $m->repeat(25, function () use ($m) {
            $price = M::r(2, 200) * 500;

            return $m->num('A good costs TSh '.M::n($price).' before VAT. VAT is 18%. What is the price including VAT?', $price * 1.18, 'Price with VAT = price × 1.18.', 'TSh ', [$price * 0.18, $price * 0.82, $price + 18]);
        });
        $m->repeat(10, function () use ($m) {
            [$sales, $rate] = [M::r(5, 200) * 10000, M::any([2, 3, 5, 10])];

            return $m->num('A salesperson gets '.$rate.'% commission on sales of TSh '.M::n($sales).'. How much is the commission?', $sales * $rate / 100, null, 'TSh ', [$sales * $rate / 10, $sales - $sales * $rate / 100]);
        });
        $factors = ['land' => 'rent', 'labour' => 'wages', 'capital' => 'interest', 'entrepreneur' => 'profit'];
        $m->both($factors, 'What is the reward for %s as a factor of production?', 'Which factor of production earns %s?');
        $types = ['sole proprietorship' => 'a business owned by one person', 'partnership' => 'a business owned by 2 to 20 people who share profits', 'limited company' => 'a business owned by shareholders',
            'cooperative society' => 'a business owned by members who join to help each other', 'public corporation' => 'a business owned and run by the government'];
        $m->both($types, 'What is a %s?', 'What do we call %s?');
        $documents = ['quotation' => 'tells a buyer the prices and terms of goods', 'order' => 'asks a seller to supply goods', 'invoice' => 'demands payment for goods supplied on credit', 'receipt' => 'shows that payment was received',
            'delivery note' => 'goes with the goods when they are delivered', 'credit note' => 'reduces the amount a buyer owes, for example for returned goods', 'debit note' => 'increases the amount a buyer owes when they were undercharged'];
        $m->both($documents, 'What does a %s do?', 'Which business document %s?');

        $m->at('upper', 'Accounts');
        $m->repeat(30, function () use ($m) {
            [$opening, $purchases, $closing] = [M::r(1, 50) * 10000, M::r(20, 200) * 10000, M::r(1, 50) * 10000];

            return $m->num('Opening stock TSh '.M::n($opening).', purchases TSh '.M::n($purchases).', closing stock TSh '.M::n($closing).'. Find the cost of goods sold.', $opening + $purchases - $closing, 'Cost of goods sold = opening stock + purchases − closing stock.', 'TSh ', [$opening + $purchases + $closing, $purchases - $closing]);
        });
        $m->repeat(25, function () use ($m) {
            [$sales, $cogs] = [M::r(50, 300) * 10000, M::r(20, 49) * 10000];

            return $m->num('Sales were TSh '.M::n($sales).' and the cost of goods sold was TSh '.M::n($cogs).'. What is the gross profit?', $sales - $cogs, null, 'TSh ', [$sales + $cogs, $cogs]);
        });
        $m->repeat(25, function () use ($m) {
            [$liabilities, $capital] = [M::r(1, 90) * 100000, M::r(1, 90) * 100000];

            return $m->num('A business has capital of TSh '.M::n($capital).' and liabilities of TSh '.M::n($liabilities).'. What are its total assets?', $capital + $liabilities, 'Assets = capital + liabilities.', 'TSh ', [abs($capital - $liabilities), $capital]);
        });
        $m->repeat(15, function () use ($m) {
            [$cost, $life, $scrap] = [M::r(10, 100) * 100000, M::any([2, 4, 5, 8, 10]), M::r(0, 9) * 100000];
            if ($scrap >= $cost) {
                return false;
            }

            return $m->num('A machine costs TSh '.M::n($cost).", lasts $life years and has a scrap value of TSh ".M::n($scrap).'. Find the yearly depreciation (straight line).', ($cost - $scrap) / $life, 'Depreciation = (cost − scrap value) ÷ years.', 'TSh ', [$cost / $life, ($cost + $scrap) / $life]);
        });
        $m->repeat(15, function () use ($m) {
            [$fixed, $price, $variable] = [M::r(1, 50) * 100000, M::r(10, 50) * 100, M::r(1, 9) * 100];
            if ($fixed % ($price - $variable) !== 0) {
                return false;
            }

            return $m->num('Fixed costs are TSh '.M::n($fixed).'. Each unit sells at TSh '.M::n($price).' and costs TSh '.M::n($variable).' to make. How many units must be sold to break even?', $fixed / ($price - $variable), 'Break-even = fixed costs ÷ (price − variable cost).', ' units', [intdiv($fixed, $price), intdiv($fixed, $variable)]);
        });
        $m->repeat(25, function () use ($m) {
            [$basic, $allowance, $tax] = [M::r(30, 200) * 10000, M::r(1, 20) * 10000, M::r(1, 30) * 5000];

            return $m->num('A worker has a basic salary of TSh '.M::n($basic).', allowances of TSh '.M::n($allowance).' and deductions of TSh '.M::n($tax).'. What is the net pay?', $basic + $allowance - $tax, 'Net pay = gross pay − deductions.', 'TSh ', [$basic + $allowance, $basic - $tax]);
        });
        $insurance = ['utmost good faith' => 'telling the insurer all the important facts', 'insurable interest' => 'losing money if the insured thing is damaged', 'indemnity' => 'being put back where you were before the loss, not better',
            'subrogation' => 'the insurer taking over the rights to what is left after paying a claim', 'contribution' => 'insurers sharing the payment when the same thing is insured with more than one', 'proximate cause' => 'the main cause of the loss must be a risk that was insured'];
        $m->both($insurance, 'In insurance, what does the principle of %s mean?', 'Which principle of insurance means %s?');
        $banking = ['current account' => 'an account for daily payments by cheque', 'savings account' => 'an account that earns interest on money saved', 'fixed deposit account' => 'an account where money stays for an agreed time for higher interest',
            'overdraft' => 'taking out more money than is in a current account, up to a limit', 'collateral' => 'property promised to a lender in case a loan is not repaid'];
        $m->both($banking, 'What is a %s?', 'What do we call %s?');

        $m->at('advanced', 'Ratios and economics');
        $m->repeat(15, function () use ($m) {
            [$ca, $cl] = [M::r(2, 40) * 50000, M::any([100000, 200000, 250000, 500000])];

            return $m->num('Current assets are TSh '.M::n($ca).' and current liabilities are TSh '.M::n($cl).'. What is the current ratio?', round($ca / $cl, 2), 'Current ratio = current assets ÷ current liabilities.', ' : 1', [round($cl / $ca, 2), round(($ca - $cl) / $cl, 2)]);
        });
        $m->repeat(15, function () use ($m) {
            [$sales, $gp] = [M::any([100000, 200000, 400000, 500000, 800000, 1000000]), M::any([10, 20, 25, 30, 40, 50])];

            return $m->num('Sales are TSh '.M::n($sales).' and gross profit is TSh '.M::n($sales * $gp / 100).'. What is the gross profit margin?', $gp, 'Margin = gross profit ÷ sales × 100.', '%', [100 - $gp, round($gp * 100 / (100 - $gp), 1)]);
        });
        $m->repeat(15, function () use ($m) {
            [$cogs, $stock] = [M::r(10, 100) * 100000, M::any([100000, 200000, 250000, 500000])];
            if ($cogs % $stock !== 0) {
                return false;
            }

            return $m->num('Cost of goods sold is TSh '.M::n($cogs).' and average stock is TSh '.M::n($stock).'. What is the rate of stock turnover?', $cogs / $stock, 'Stock turnover = cost of goods sold ÷ average stock.', ' times', [$stock / $cogs * 100, $cogs / $stock * 2]);
        });
        $m->repeat(15, function () use ($m) {
            [$p1, $q1, $dp, $dq] = [M::r(10, 50) * 100, M::r(10, 100) * 10, M::any([10, 20, 25, 50]), M::any([5, 10, 20, 30, 40, 50])];

            return $m->num("When price rises by $dp%, quantity demanded falls by $dq%. What is the price elasticity of demand (ignoring the minus sign)?", round($dq / $dp, 2), 'PED = % change in quantity ÷ % change in price.', '', [round($dp / $dq, 2), $dq - $dp]);
        });
        $m->repeat(10, function () use ($m) {
            [$profit, $capital] = [M::r(1, 30) * 100000, M::any([1000000, 2000000, 5000000, 10000000])];

            return $m->num('Net profit is TSh '.M::n($profit).' and capital employed is TSh '.M::n($capital).'. What is the return on capital employed?', round($profit * 100 / $capital, 2), 'ROCE = net profit ÷ capital employed × 100.', '%', [round($capital / $profit, 2), round($profit / $capital, 2)]);
        });
        $debit = ['an increase in an asset', 'an increase in an expense', 'a decrease in a liability', 'drawings by the owner'];
        $credit = ['an increase in a liability', 'an increase in capital', 'an increase in income', 'a decrease in an asset'];
        $m->group('In double entry, which of these is recorded as a debit?', 'In double entry, which of these is recorded as a credit?', $debit, $credit);
        $economics = ['inflation' => 'a general rise in prices', 'deflation' => 'a general fall in prices', 'monopoly' => 'a market with only one seller', 'demand' => 'the amount buyers are willing and able to buy at a price',
            'supply' => 'the amount sellers are willing to sell at a price', 'opportunity cost' => 'the next best choice given up', 'scarcity' => 'not having enough resources for all wants', 'tariff' => 'a tax on imported goods',
            'trial balance' => 'a list of all ledger balances to check that debits equal credits', 'balance sheet' => 'a statement of assets, liabilities and capital on a date'];
        $m->both($economics, 'What is meant by %s?', 'What is the word for %s?');
    }
}
