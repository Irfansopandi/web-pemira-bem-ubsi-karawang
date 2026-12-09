<?php

namespace App\Services;

class MathCaptchaService
{
    /**
     * Buat soal captcha matematika acak dengan hasil maksimal 10 (1..10).
     */
    public function generate(string $prefix): string
    {
        $useAddition = (bool) random_int(0, 1);

        if ($useAddition) {
            $a = random_int(1, 9);
            $b = random_int(1, 10 - $a);
            $answer = $a + $b;
            $question = "{$a} + {$b} = ?";
        } else {
            $a = random_int(2, 10);
            $b = random_int(1, $a - 1);
            $answer = $a - $b;
            $question = "{$a} - {$b} = ?";
        }

        session([
            "{$prefix}_answer" => $answer,
            "{$prefix}_question" => $question,
            "{$prefix}_verified" => false,
        ]);

        return $question;
    }

    /**
     * Verifikasi jawaban captcha matematika dari request JSON.
     *
     * @return array{verified: bool, status: int, message: string, question?: string}
     */
    public function verify(string $prefix, mixed $answer, string $successMessage): array
    {
        $expected = session("{$prefix}_answer");

        if ($expected === null) {
            return [
                'verified' => false,
                'status' => 422,
                'message' => 'Sesi verifikasi diperbarui. Silakan jawab soal baru.',
                'question' => $this->generate($prefix),
            ];
        }

        if ($answer !== null && $answer !== '' && is_numeric($answer) && (int) $answer === (int) $expected) {
            session(["{$prefix}_verified" => true]);

            return [
                'verified' => true,
                'status' => 200,
                'message' => $successMessage,
            ];
        }

        return [
            'verified' => false,
            'status' => 422,
            'message' => 'Jawaban kurang tepat. Silakan coba soal baru.',
            'question' => $this->generate($prefix),
        ];
    }

    /**
     * Periksa apakah captcha sudah terverifikasi di sesi atau cocok dengan input inline.
     */
    public function isSatisfied(string $prefix, mixed $inlineAnswer): bool
    {
        if (session("{$prefix}_verified") === true) {
            return true;
        }

        $expected = session("{$prefix}_answer");

        return $expected !== null
            && $inlineAnswer !== null
            && $inlineAnswer !== ''
            && is_numeric($inlineAnswer)
            && (int) $inlineAnswer === (int) $expected;
    }

    /**
     * Hapus status dan jawaban captcha dari sesi.
     */
    public function forget(string $prefix): void
    {
        session()->forget([
            "{$prefix}_verified",
            "{$prefix}_answer",
            "{$prefix}_question",
        ]);
    }
}
