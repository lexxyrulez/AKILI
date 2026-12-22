<?php

namespace App\Support\Bank;

use App\Support\Bank\Maker as M;

class Physics
{
    public static function build(M $m): void
    {
        $m->at('lower', 'Measurement');
        $units = ['length' => 'metre (m)', 'mass' => 'kilogram (kg)', 'time' => 'second (s)', 'force' => 'newton (N)', 'energy' => 'joule (J)', 'power' => 'watt (W)', 'pressure' => 'pascal (Pa)',
            'electric current' => 'ampere (A)', 'potential difference' => 'volt (V)', 'resistance' => 'ohm (Ω)', 'frequency' => 'hertz (Hz)', 'electric charge' => 'coulomb (C)', 'temperature' => 'kelvin (K)', 'work' => 'joule (J)'];
        $m->both($units, 'What is the SI unit of %s?', 'Which quantity is measured in %s?');
        $tools = ['the length of a desk' => 'metre rule', 'the mass of a stone' => 'beam balance', 'the time of a race' => 'stopwatch', 'body temperature' => 'clinical thermometer',
            'electric current' => 'ammeter', 'potential difference' => 'voltmeter', 'the diameter of a thin wire' => 'micrometer screw gauge', 'the inside diameter of a test tube' => 'vernier caliper',
            'the weight of a bag' => 'spring balance', 'atmospheric pressure' => 'barometer', 'the volume of a liquid' => 'measuring cylinder'];
        $m->both($tools, 'Which instrument is best for measuring %s?');
        $m->at('lower', 'Measurement');
        $m->repeat(10, function () use ($m) {
            $cm = M::r(2, 900);

            return $m->num("Change $cm cm to metres.", $cm / 100, '100 cm = 1 m.', ' m', [$cm / 10, $cm / 1000]);
        });

        $m->at('lower', 'Speed');
        $m->repeat(20, function () use ($m) {
            [$v, $t] = [M::r(2, 40), M::r(2, 60)];

            return $m->num("A cyclist covers ".($v * $t)." m in $t s. What is the average speed?", $v, 'Speed = distance ÷ time.', ' m/s', [$v * $t * $t, $t]);
        });

        $m->at('lower', 'Density');
        $m->repeat(20, function () use ($m) {
            [$d, $v] = [M::any([1, 2, 3, 5, 8, 11, 13, 19]), M::r(2, 50)];

            return $m->num('A block has mass '.($d * $v)." g and volume $v cm³. What is its density?", $d, 'Density = mass ÷ volume.', ' g/cm³', [$d * $v * $v, $v]);
        });

        $m->at('lower', 'Forces');
        $m->repeat(15, function () use ($m) {
            $kg = M::r(2, 120);

            return $m->num("What is the weight of a $kg kg mass? (g = 10 N/kg)", $kg * 10, 'Weight = mass × g.', ' N', [$kg, $kg / 10]);
        });
        $m->repeat(15, function () use ($m) {
            [$p, $a] = [M::r(2, 50) * 10, M::any([2, 4, 5, 10, 20])];

            return $m->num('A force of '.($p * $a)." N acts on an area of $a m². What is the pressure?", $p, 'Pressure = force ÷ area.', ' Pa', [$p * $a * $a, $p * 10]);
        });
        $m->repeat(12, function () use ($m) {
            [$k, $x] = [M::r(1, 10) * 5, M::r(1, 12)];

            return $m->num("A spring stretches 1 cm for every $k N. How far does it stretch under ".($k * $x).' N?', $x, "Hooke's law: extension is proportional to force.", ' cm', [$k * $x * $k, $x * 2]);
        });
        $m->repeat(12, function () use ($m) {
            [$f1, $d1, $d2] = [M::r(1, 12) * 10, M::r(1, 6) * 10, M::r(1, 6) * 10];
            if (($f1 * $d1) % $d2 !== 0) {
                return false;
            }

            return $m->num("A $f1 N weight sits $d1 cm from the pivot of a balanced see-saw. What weight balances it $d2 cm from the pivot on the other side?", $f1 * $d1 / $d2, 'Clockwise moments = anticlockwise moments.', ' N', [$f1, $f1 * $d2 / $d1]);
        });

        $m->at('lower', 'Work, energy and power');
        $m->repeat(15, function () use ($m) {
            [$f, $d] = [M::r(2, 60) * 5, M::r(2, 20)];

            return $m->num("A force of $f N moves a box $d m in the direction of the force. How much work is done?", $f * $d, 'Work = force × distance.', ' J', [$f + $d, $f / $d * 1.0 === (float) intdiv($f, $d) ? $f / $d : $f * 2]);
        });
        $m->repeat(12, function () use ($m) {
            [$p, $t] = [M::r(2, 50) * 10, M::r(2, 30)];

            return $m->num('A machine does '.M::n($p * $t)." J of work in $t s. What is its power?", $p, 'Power = work ÷ time.', ' W', [$p * $t * $t, $t]);
        });
        $m->at('lower', 'Matter');
        $m->group('Which of these is a form of energy that comes from the Sun as light and heat?', '', ['solar energy'], ['nuclear energy', 'chemical energy', 'sound energy', 'elastic energy']);
        $changes = ['solid to liquid' => 'melting', 'liquid to gas' => 'evaporation', 'gas to liquid' => 'condensation', 'liquid to solid' => 'freezing', 'solid straight to gas' => 'sublimation'];
        $m->both($changes, 'What is the change from %s called?', 'What happens to a substance during %s?');

        $m->at('upper', 'Current electricity');
        $m->repeat(15, function () use ($m) {
            [$i, $r] = [M::r(1, 10), M::r(2, 24)];

            return $m->num("A current of $i A flows through a $r Ω resistor. What is the potential difference across it?", $i * $r, 'V = IR.', ' V', [$i + $r, $r]);
        });
        $m->repeat(15, function () use ($m) {
            [$i, $r] = [M::r(1, 10), M::r(2, 24)];

            return $m->num('A '.($i * $r)." V battery is connected to a $r Ω resistor. What current flows?", $i, 'I = V ÷ R.', ' A', [$i * $r * $r, $r]);
        });
        $m->repeat(12, function () use ($m) {
            [$a, $b, $c] = [M::r(1, 20), M::r(1, 20), M::r(0, 20)];
            $text = $c ? "Resistors of $a Ω, $b Ω and $c Ω are joined in series. What is the total resistance?" : "Resistors of $a Ω and $b Ω are joined in series. What is the total resistance?";

            return $m->num($text, $a + $b + $c, 'In series, resistances add.', ' Ω', [$a * $b, max($a, $b, $c)]);
        });
        foreach ([[6, 3], [12, 4], [6, 6], [20, 5], [12, 6], [10, 10], [30, 6], [4, 4], [24, 8], [15, 10], [60, 20], [40, 10]] as [$a, $b]) {
            $m->num("Resistors of $a Ω and $b Ω are joined in parallel. What is the combined resistance?", $a * $b / ($a + $b), '1/R = 1/R₁ + 1/R₂.', ' Ω', [$a + $b, ($a + $b) / 2]);
        }
        $m->repeat(12, function () use ($m) {
            [$v, $i] = [M::any([3, 6, 9, 12, 24, 230]), M::r(1, 10)];

            return $m->num("A device takes $i A from a $v V supply. What is its power?", $v * $i, 'P = VI.', ' W', [$v + $i, $v / $i * 1.0 === (float) intdiv($v, $i) ? $v / $i : $v * $i * 2]);
        });
        $m->repeat(15, function () use ($m) {
            [$w, $h, $price] = [M::any([100, 200, 500, 1000, 1500, 2000]), M::r(2, 10), M::any([100, 250, 350])];
            $kwh = $w * $h / 1000;

            return $m->num("A $w W heater is used for $h hours. Electricity costs TSh $price per kWh. What is the cost?", $kwh * $price, 'Energy (kWh) = kW × hours.', 'TSh ', [$w * $h * $price, $kwh]);
        });
        $m->repeat(10, function () use ($m) {
            [$i, $t] = [M::r(1, 10), M::r(2, 60)];

            return $m->num("A current of $i A flows for $t s. How much charge passes?", $i * $t, 'Q = It.', ' C', [$i + $t, $t]);
        });

        $m->at('upper', 'Waves');
        $m->repeat(20, function () use ($m) {
            [$f, $l] = [M::r(2, 50) * 10, M::any([0.5, 1, 1.5, 2, 3, 4, 5])];

            return $m->num("A wave has frequency $f Hz and wavelength $l m. What is its speed?", $f * $l, 'v = fλ.', ' m/s', [$f / $l, $f + $l]);
        });
        $m->repeat(10, function () use ($m) {
            $t = M::any([0.01, 0.02, 0.05, 0.1, 0.2, 0.25, 0.5, 2, 4, 5]);

            return $m->num("A wave has a period of $t s. What is its frequency?", 1 / $t, 'f = 1 ÷ T.', ' Hz', [$t * 10, $t]);
        });
        $spectrum = ['radio waves' => 'communication (radio and TV)', 'microwaves' => 'cooking and mobile phones', 'infrared' => 'TV remote controls', 'ultraviolet' => 'detecting fake bank notes', 'X-rays' => 'seeing broken bones', 'gamma rays' => 'killing cancer cells'];
        $m->both($spectrum, 'Which is a common use of %s?', 'Which electromagnetic waves are used for %s?');

        $m->at('upper', 'Motion');
        $m->repeat(15, function () use ($m) {
            [$u, $a, $t] = [M::r(0, 20), M::r(1, 6), M::r(2, 10)];

            return $m->num("A car moving at $u m/s speeds up to ".($u + $a * $t)." m/s in $t s. What is its acceleration?", $a, 'a = (v − u) ÷ t.', ' m/s²', [($u + $a * $t) / $t, $a * $t]);
        });
        $m->repeat(15, function () use ($m) {
            [$mass, $v] = [M::r(1, 20), M::r(1, 10) * 2];

            return $m->num("Find the kinetic energy of a $mass kg body moving at $v m/s.", $mass * $v * $v / 2, 'KE = ½mv².', ' J', [$mass * $v, $mass * $v * $v]);
        });
        $m->repeat(15, function () use ($m) {
            [$mass, $h] = [M::r(1, 50), M::r(1, 30)];

            return $m->num("A $mass kg box is lifted $h m. What potential energy does it gain? (g = 10 N/kg)", $mass * 10 * $h, 'PE = mgh.', ' J', [$mass * $h, $mass * 10 + $h]);
        });
        $m->repeat(10, function () use ($m) {
            [$in, $eff] = [M::r(1, 20) * 100, M::any([20, 25, 40, 50, 60, 75, 80, 90])];

            return $m->num("A machine is given $in J of energy and is $eff% efficient. How much useful energy does it give out?", $in * $eff / 100, 'Useful energy = efficiency × energy in.', ' J', [$in - $in * $eff / 100, $in * $eff]);
        });

        $m->at('upper', 'Heat');
        $m->repeat(12, function () use ($m) {
            [$mass, $dt] = [M::r(1, 5), M::r(5, 50)];

            return $m->num("How much heat raises $mass kg of water by $dt °C? (c = 4,200 J/kg°C)", $mass * 4200 * $dt, 'Q = mcΔθ.', ' J', [4200 * $dt, $mass * 4200]);
        });
        $m->repeat(10, function () use ($m) {
            $c = M::r(-50, 120);

            return $m->num("Change $c °C to kelvin.", $c + 273, 'K = °C + 273.', ' K', [$c - 273, $c + 100]);
        });

        $m->at('advanced', 'Mechanics');
        $m->repeat(15, function () use ($m) {
            [$mass, $a] = [M::r(1, 50), M::r(1, 12)];

            return $m->num("What resultant force gives a $mass kg body an acceleration of $a m/s²?", $mass * $a, 'F = ma.', ' N', [$mass + $a, $mass * $a * 10]);
        });
        $m->repeat(15, function () use ($m) {
            [$mass, $v] = [M::r(1, 2000), M::r(1, 40)];

            return $m->num("Find the momentum of a $mass kg body moving at $v m/s.", $mass * $v, 'p = mv.', ' kg m/s', [$mass * $v * $v / 2, $mass + $v]);
        });
        $m->repeat(15, function () use ($m) {
            $u = M::r(1, 10) * 10;

            return $m->num("A ball is thrown straight up at $u m/s. How high does it rise? (g = 10 m/s²)", $u * $u / 20, 'h = u² ÷ 2g.', ' m', [$u * $u / 10, $u / 10]);
        });
        $m->repeat(12, function () use ($m) {
            [$u, $a, $t] = [M::r(0, 10), M::r(1, 6) * 2, M::r(1, 10)];

            return $m->num("A body starts at $u m/s and accelerates at $a m/s² for $t s. How far does it travel?", $u * $t + $a * $t * $t / 2, 's = ut + ½at².', ' m', [$u * $t + $a * $t * $t, ($u + $a * $t) * $t]);
        });
        $m->repeat(12, function () use ($m) {
            [$mass, $v, $r] = [M::r(1, 10), M::r(1, 10) * 2, M::any([1, 2, 4, 5, 10])];

            return $m->num("A $mass kg mass moves in a circle of radius $r m at $v m/s. What centripetal force is needed?", $mass * $v * $v / $r, 'F = mv² ÷ r.', ' N', [$mass * $v / $r, $mass * $v * $v]);
        });

        $m->at('advanced', 'Gases');
        $m->repeat(15, function () use ($m) {
            [$p1, $v1, $k] = [M::r(1, 10) * 100, M::r(2, 12), M::any([2, 3, 4])];

            return $m->num("A gas at $p1 kPa has volume ".($v1 * $k)." L. At constant temperature it is squeezed to $v1 L. What is the new pressure?", $p1 * $k, "Boyle's law: P₁V₁ = P₂V₂.", ' kPa', [$p1 / $k, $p1 + $k]);
        });

        $m->at('advanced', 'Electromagnetism');
        $m->repeat(15, function () use ($m) {
            [$vp, $np, $k] = [M::any([240, 230, 120, 11000]), M::r(1, 20) * 100, M::any([2, 4, 5, 10, 20])];
            $ns = intdiv($np, $k);
            if ($np % $k !== 0) {
                return false;
            }

            return $m->num("A transformer has $np turns on the primary and $ns on the secondary. The input is ".M::n($vp).' V. What is the output voltage?', $vp / $k, 'Vs ÷ Vp = Ns ÷ Np.', ' V', [$vp * $k, $vp]);
        });

        $m->at('advanced', 'Atomic physics');
        $m->repeat(15, function () use ($m) {
            [$mass, $half, $n] = [M::any([80, 160, 320, 640, 1000]), M::r(2, 30), M::r(1, 4)];

            return $m->num("A radioactive sample has mass $mass g and a half-life of $half days. How much is left after ".($half * $n).' days?', $mass / 2 ** $n, 'Halve it once for every half-life.', ' g', [$mass / (2 * $n), $mass - $mass / 2 ** $n]);
        });
        $particles = ['alpha particle' => 'a helium nucleus', 'beta particle' => 'a fast electron', 'gamma ray' => 'an electromagnetic wave'];
        $m->both($particles, 'What is an %s?', 'Which radiation is %s?', null, ['a proton'], ['neutron radiation']);
        $m->repeat(12, function () use ($m) {
            $n = M::any([1.33, 1.5, 2, 2.4, 1.25]);

            return $m->num("Light travels at 300,000,000 m/s in air. How fast does it travel in a material with refractive index $n?", round(300000000 / $n), 'v = c ÷ n.', ' m/s', [round(300000000 * $n)]);
        });
    }
}
