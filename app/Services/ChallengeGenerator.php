<?php

namespace App\Services;

use InvalidArgumentException;
use LogicException;

class ChallengeGenerator
{
    private const QUESTION_COUNT = 20;

    /**
     * @return array<int, array{id: string, prompt: string, options: array<int, string>, answer: string}>
     */
    public function generate(string $subject, string $topic, int $level, array $manualQuestions = []): array
    {
        $topicData = config("learning.subjects.{$subject}.topics.{$topic}");

        if (! $topicData || $level < 1 || $level > $topicData['island_count']) {
            throw new InvalidArgumentException('Tantangan tidak ditemukan.');
        }

        shuffle($manualQuestions);
        $questions = array_slice($manualQuestions, 0, self::QUESTION_COUNT);
        $prompts = array_column($questions, 'prompt');
        $attempts = 0;

        while (count($questions) < self::QUESTION_COUNT && $attempts < 2000) {
            $attempts++;
            $question = match ($subject) {
                'matematika' => $this->mathQuestion($topic, $level),
                'sempoa' => $this->abacusQuestion((int) substr($topic, 6), $level),
                'english' => $this->englishQuestion($topicData, $level),
                'literasi', 'ipas', 'civic' => $this->factQuestion($topicData, $level),
                default => throw new InvalidArgumentException('Pelajaran tidak ditemukan.'),
            };

            if (in_array($question['prompt'], $prompts, true)) {
                continue;
            }

            $prompts[] = $question['prompt'];
            $question['id'] = 'q'.(count($questions) + 1);
            $questions[] = $question;
        }

        if (count($questions) !== self::QUESTION_COUNT) {
            throw new LogicException("Soal unik tidak dapat dibuat untuk {$subject}/{$topic}/{$level}.");
        }

        return $questions;
    }

    /**
     * @return array{prompt: string, options: array<int, string>, answer: string}
     */
    private function mathQuestion(string $topic, int $level): array
    {
        return match ($topic) {
            'penjumlahan' => $this->additionQuestion($level),
            'pengurangan' => $this->subtractionQuestion($level),
            'perkalian' => $this->multiplicationQuestion($level),
            'pembagian' => $this->divisionQuestion($level),
            'pecahan' => $this->fractionQuestion($level),
            'waktu' => $this->timeQuestion($level),
            'uang' => $this->moneyQuestion($level),
            default => throw new InvalidArgumentException('Topik matematika tidak ditemukan.'),
        };
    }

    private function additionQuestion(int $level): array
    {
        $limit = min(55, 5 + $level * 5);
        $first = random_int(0, $limit);
        $second = random_int(0, min($limit, 100 - $first));
        $answer = $first + $second;

        return $this->numericQuestion("{$first} + {$second} = ...", $answer);
    }

    private function subtractionQuestion(int $level): array
    {
        $limit = min(100, 10 + $level * 9);
        $first = random_int(0, $limit);
        $second = random_int(0, $first);
        $answer = $first - $second;

        return $this->numericQuestion("{$first} − {$second} = ...", $answer);
    }

    private function multiplicationQuestion(int $level): array
    {
        $first = random_int(1, min(5, 1 + (int) ceil($level / 2)));
        $second = random_int(1, min(10, 2 + $level));
        $answer = $first * $second;
        $prompt = [
            "{$first} × {$second} = ...",
            "Ada {$first} kelompok, masing-masing berisi {$second} benda. Jumlah semuanya?",
            "{$first} kali {$second} sama dengan ...",
            "Jika {$second} benda diulang sebanyak {$first} kelompok, berapa jumlahnya?",
        ][random_int(0, 3)];

        return $this->numericQuestion($prompt, $answer, 0, 50);
    }

    private function divisionQuestion(int $level): array
    {
        $divisor = random_int(2, min(5, 2 + intdiv($level, 3)));
        $quotient = random_int(2, min(10, 2 + $level));
        $dividend = $divisor * $quotient;
        $items = ['kue', 'apel', 'permen', 'kerang', 'biskuit', 'manik', 'jeruk', 'stiker', 'kelereng', 'bunga'][random_int(0, 9)];

        $prompt = [
            "{$dividend} {$items} dibagi rata ke {$divisor} piring. Tiap piring berisi ...",
            "Ada {$dividend} {$items} untuk {$divisor} anak. Setiap anak mendapat ...",
            "Bagikan {$dividend} {$items} sama banyak ke {$divisor} keranjang. Isi tiap keranjang ...",
            "{$dividend} {$items} dibagi sama rata untuk {$divisor} kelompok. Tiap kelompok mendapat ...",
        ][random_int(0, 3)];

        return $this->numericQuestion($prompt, $quotient, 0, 20);
    }

    private function fractionQuestion(int $level): array
    {
        $denominator = match (true) {
            $level <= 3 => 2,
            $level <= 6 => 3,
            default => 4,
        };
        $numerator = random_int(1, $denominator - 1);
        $object = ['pizza', 'kue', 'cokelat', 'roti', 'semangka', 'pie', 'keju', 'biskuit', 'martabak', 'apel'][random_int(0, 9)];
        $answer = "{$numerator}/{$denominator}";
        $options = match ($denominator) {
            2 => ['1/2', '1/3', '1/4', '3/4'],
            3 => ['1/3', '2/3', '1/2', '1/4'],
            default => ['1/4', '2/4', '3/4', '1/3'],
        };

        return [
            'prompt' => [
                "Satu {$object} dibagi {$denominator} bagian sama besar. {$numerator} bagian diwarnai. Pecahannya?",
                "Dari {$denominator} potong {$object}, {$numerator} diambil. Pecahan yang diambil?",
                "{$object} dipotong menjadi {$denominator} bagian. Jika ada {$numerator} bagian, tulis pecahannya.",
                "Ada {$denominator} bagian sama dari {$object}; {$numerator} bagian diberi warna. Berapa pecahannya?",
            ][random_int(0, 3)],
            'options' => $this->shuffledOptions($answer, $options),
            'answer' => $answer,
        ];
    }

    private function timeQuestion(int $level): array
    {
        $hour = random_int(1, 12);
        $halfHour = $level > 4 && random_int(0, 1) === 1;
        $minutes = $halfHour ? '30' : '00';
        $answer = sprintf('%02d:%s', $hour, $minutes);
        $prompt = $halfHour
            ? [
                "Jarum pendek di angka {$hour}, jarum panjang di angka 6. Pukul berapa?",
                "Jam menunjukkan setengah setelah pukul {$hour}. Tuliskan waktunya.",
                "Jarum panjang menunjuk 6 dan jarum pendek mendekati {$hour}. Jam berapa?",
                "Di jam dinding, jarum pendek di {$hour} dan jarum panjang di 6. Waktunya?",
            ][random_int(0, 3)]
            : [
                "Jarum pendek di angka {$hour}, jarum panjang di angka 12. Pukul berapa?",
                "Jam menunjukkan tepat pukul {$hour}. Tuliskan waktunya.",
                "Jarum panjang menunjuk 12 dan jarum pendek di {$hour}. Jam berapa?",
                "Di jam dinding, jarum pendek di {$hour} dan jarum panjang di 12. Waktunya?",
            ][random_int(0, 3)];
        $options = [
            sprintf('%02d:00', $hour),
            sprintf('%02d:30', $hour),
            sprintf('%02d:00', ($hour % 12) + 1),
            sprintf('%02d:30', ($hour % 12) + 1),
        ];

        return [
            'prompt' => $prompt,
            'options' => $this->shuffledOptions($answer, $options),
            'answer' => $answer,
        ];
    }

    private function moneyQuestion(int $level): array
    {
        $cap = min(9000, 1000 + $level * 800);
        $first = random_int(1, max(1, intdiv($cap, 1000))) * 1000;
        $second = random_int(1, max(1, intdiv($cap, 1000))) * 1000;
        $answer = $first + $second;
        $products = ['roti', 'susu', 'apel', 'pensil', 'buku', 'jeruk', 'biskuit', 'sabun', 'pisang', 'penghapus'];
        $firstProduct = $products[random_int(0, count($products) - 1)];
        $secondProduct = $products[random_int(0, count($products) - 1)];

        return [
            'prompt' => [
                'Harga '.$firstProduct.' Rp'.number_format($first, 0, ',', '.').' dan '.$secondProduct.' Rp'.number_format($second, 0, ',', '.').'. Total belanja?',
                'Beli '.$firstProduct.' seharga Rp'.number_format($first, 0, ',', '.').' serta '.$secondProduct.' Rp'.number_format($second, 0, ',', '.').'. Berapa semuanya?',
                'Uang untuk '.$firstProduct.' Rp'.number_format($first, 0, ',', '.').' dan '.$secondProduct.' Rp'.number_format($second, 0, ',', '.').'. Jumlah uangnya?',
                'Total harga '.$firstProduct.' (Rp'.number_format($first, 0, ',', '.').') dan '.$secondProduct.' (Rp'.number_format($second, 0, ',', '.').') adalah ...',
            ][random_int(0, 3)],
            'options' => array_map(
                fn (string $option) => 'Rp'.number_format((int) $option, 0, ',', '.'),
                $this->numericOptions($answer, 0, 20000, 1000),
            ),
            'answer' => 'Rp'.number_format($answer, 0, ',', '.'),
        ];
    }

    private function abacusQuestion(int $abacusLevel, int $islandLevel): array
    {
        return match ($abacusLevel) {
            1 => $this->abacusDigitQuestion($islandLevel),
            2 => $this->abacusTensQuestion($islandLevel),
            3 => $this->abacusOperationQuestion($islandLevel),
            4 => $this->abacusSmallFriendQuestion($islandLevel),
            5 => $this->abacusBigFriendQuestion($islandLevel),
            6 => $this->abacusSequenceQuestion($islandLevel, false),
            7 => $this->abacusSequenceQuestion($islandLevel, true),
            default => throw new InvalidArgumentException('Level sempoa tidak ditemukan.'),
        };
    }

    private function abacusDigitQuestion(int $level): array
    {
        $top = $level > 4 ? random_int(0, 1) : 0;
        $bottom = random_int(0, 4);
        $answer = ($top * 5) + $bottom;

        $prompt = [
            "Sempoa menunjukkan {$top} manik atas dan {$bottom} manik bawah. Angkanya?",
            "Hitung manik sempoa: {$top} manik atas dan {$bottom} manik bawah. Nilainya?",
            "Pada sempoa, manik atas bernilai {$top} × 5 dan manik bawah berjumlah {$bottom}. Angka yang terbentuk?",
            "Berapa angka pada sempoa dengan {$top} manik atas aktif dan {$bottom} manik bawah aktif?",
        ][random_int(0, 3)];

        return $this->numericQuestion($prompt, $answer, 0, 9);
    }

    private function abacusTensQuestion(int $level): array
    {
        $tens = random_int(1, min(9, 2 + $level));
        $ones = random_int(0, 9);
        $answer = ($tens * 10) + $ones;

        return $this->numericQuestion("{$tens} manik puluhan dan {$ones} manik satuan membentuk angka ...", $answer, 0, 99);
    }

    private function abacusOperationQuestion(int $level): array
    {
        $first = random_int(1, min(15, 3 + $level));
        $second = random_int(1, min(10, 2 + $level));
        $subtract = random_int(0, 1) === 1 && $first >= $second;
        $answer = $subtract ? $first - $second : $first + $second;
        $operator = $subtract ? '−' : '+';

        return $this->numericQuestion("{$first} {$operator} {$second} = ...", $answer, 0, 50);
    }

    private function abacusSmallFriendQuestion(int $level): array
    {
        $first = random_int(1, 4);
        $friend = 5 - $first;
        $second = random_int($friend, min(9, $friend + min(3, $level)));
        $answer = $first + $second;

        $prompt = [
            "Gunakan teman kecil: {$first} + {$second} = ...",
            "Dengan pasangan angka lima, hitung {$first} + {$second}.",
            "{$first} ditambah {$second}. Coba gunakan strategi teman kecil!",
            "Sempoa teman kecil: {$first} + {$second} menghasilkan ...",
        ][random_int(0, 3)];

        return $this->numericQuestion($prompt, $answer, 0, 15);
    }

    private function abacusBigFriendQuestion(int $level): array
    {
        $first = random_int(5, 9);
        $second = random_int(5, min(9, 5 + $level));
        $answer = $first + $second;
        $prompt = [
            "Gunakan teman besar: {$first} + {$second} = ...",
            "Dengan pasangan angka sepuluh, hitung {$first} + {$second}.",
            "{$first} ditambah {$second}. Coba gunakan strategi teman besar!",
            "Sempoa teman besar: {$first} + {$second} menghasilkan ...",
        ][random_int(0, 3)];

        return $this->numericQuestion($prompt, $answer, 0, 20);
    }

    private function abacusSequenceQuestion(int $level, bool $mental): array
    {
        $start = random_int(3, 10);
        $value = $start;
        $steps = [];

        for ($index = 0; $index < 3; $index++) {
            $change = random_int(1, min(5, 1 + $level));
            $subtract = $value > $change && random_int(0, 1) === 1;
            $value += $subtract ? -$change : $change;
            $steps[] = ($subtract ? '− ' : '+ ').$change;
        }

        $intro = $mental ? 'Bayangkan di sempoa:' : 'Hitung berurutan di sempoa:';
        $prompt = "{$intro} mulai dari {$start}, ".implode(', ', $steps).'. Hasil akhirnya?';

        return $this->numericQuestion($prompt, $value, 0, 40);
    }

    private function englishQuestion(array $topic, int $level): array
    {
        $words = $topic['words'];
        $english = array_keys($words);
        $offset = ($level - 1) % count($english);
        $english = array_merge(array_slice($english, $offset), array_slice($english, 0, $offset));
        $word = $english[random_int(0, count($english) - 1)];
        $translateToEnglish = random_int(0, 1) === 1;
        $answer = $translateToEnglish ? $word : $words[$word];
        $pool = $translateToEnglish ? $english : array_values($words);

        $prompt = $translateToEnglish
            ? [
                "Apa bahasa Inggris dari “{$words[$word]}”?",
                "Pilih kata bahasa Inggris untuk “{$words[$word]}”.",
                "Bagaimana menulis “{$words[$word]}” dalam bahasa Inggris?",
                "Terjemahkan ke bahasa Inggris: “{$words[$word]}”.",
            ][random_int(0, 3)]
            : [
                "Apa arti kata “{$word}”?",
                "Pilih arti bahasa Indonesia dari “{$word}”.",
                "Terjemahkan kata “{$word}” ke bahasa Indonesia.",
                "“{$word}” artinya apa dalam bahasa Indonesia?",
            ][random_int(0, 3)];

        return [
            'prompt' => $prompt,
            'options' => $this->shuffledOptions($answer, $pool),
            'answer' => $answer,
        ];
    }

    private function factQuestion(array $topic, int $level): array
    {
        $fact = $topic['facts'][random_int(0, count($topic['facts']) - 1)];
        $prompt = match (random_int(0, 3)) {
            0 => $fact['prompt'],
            1 => "Misi Pulau {$level}: {$fact['prompt']}",
            2 => "Coba pikirkan baik-baik. {$fact['prompt']}",
            default => "Saat menjelajah topik ini, {$fact['prompt']}",
        };
        $options = $fact['options'];
        shuffle($options);

        return [
            'prompt' => $prompt,
            'options' => $options,
            'answer' => $fact['answer'],
        ];
    }

    private function numericQuestion(string $prompt, int $answer, int $minimum = 0, int $maximum = 100): array
    {
        return [
            'prompt' => $prompt,
            'options' => array_map('strval', $this->numericOptions($answer, $minimum, $maximum)),
            'answer' => (string) $answer,
        ];
    }

    /**
     * @return array<int, int>
     */
    private function numericOptions(int $answer, int $minimum, int $maximum, int $step = 1): array
    {
        $options = [$answer];

        foreach ([$answer + $step, $answer - $step, $answer + (2 * $step), $answer - (2 * $step)] as $option) {
            if ($option >= $minimum && $option <= $maximum && ! in_array($option, $options, true)) {
                $options[] = $option;
            }

            if (count($options) === 4) {
                break;
            }
        }

        while (count($options) < 4) {
            $candidate = random_int($minimum, $maximum);
            if ($candidate % $step === 0 && ! in_array($candidate, $options, true)) {
                $options[] = $candidate;
            }
        }

        shuffle($options);

        return $options;
    }

    /**
     * @param  array<int, string>  $pool
     * @return array<int, string>
     */
    private function shuffledOptions(string $answer, array $pool): array
    {
        $options = array_values(array_unique([$answer, ...$pool]));

        while (count($options) > 4) {
            $candidate = $options[random_int(0, count($options) - 1)];
            if ($candidate !== $answer) {
                $options = array_values(array_diff($options, [$candidate]));
            }
        }

        shuffle($options);

        return $options;
    }
}
