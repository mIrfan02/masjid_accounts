<?php
namespace App\Support;

use App\Models\FundTransaction;
use App\Models\Person;
use App\Models\Student;
use App\Models\StudentFeeRecord;

/**
 * Urdu WhatsApp messages. Each method returns a wa.me link (null when there is no phone number).
 * Edit the wording here — every WhatsApp button in the system uses these.
 */
class WhatsAppMessage
{
    const MONTHS = [
        1 => 'جنوری', 2 => 'فروری', 3 => 'مارچ', 4 => 'اپریل', 5 => 'مئی', 6 => 'جون',
        7 => 'جولائی', 8 => 'اگست', 9 => 'ستمبر', 10 => 'اکتوبر', 11 => 'نومبر', 12 => 'دسمبر',
    ];

    const FUND_TYPES = [
        'friday'        => 'جمعہ فنڈ',
        'welfare'       => 'ویلفیئر فنڈ',
        'box'           => 'باکس فنڈ',
        'other'         => 'عطیہ',
        'ramadan_zakat' => 'رمضان / زکوٰۃ فنڈ',
        'monthly_fee'   => 'ماہانہ فیس',
    ];

    const ORGS = ['masjid' => 'مسجد', 'madrassa' => 'مدرسہ'];

    const PAYMENT_METHODS = [
        'cash'          => 'نقد',
        'bank_transfer' => 'بینک ٹرانسفر',
        'jazzcash'      => 'جاز کیش',
        'easypaisa'     => 'ایزی پیسہ',
        'cheque'        => 'چیک',
        'other'         => 'دیگر',
    ];

    public static function period(int $month, int $year): string
    {
        return (self::MONTHS[$month] ?? '') . ' ' . $year;
    }

    private static function rs($amount): string
    {
        return 'Rs. ' . number_format((float) $amount, 0);
    }

    // $org: 'masjid', 'madrassa', or null to sign with both names
    private static function link(?string $phone, array $lines, ?string $org = null): ?string
    {
        $lines[] = '';
        $lines[] = '— ' . org_name($org);
        return whatsapp_url($phone, implode("\n", $lines));
    }

    // ── Student fees ─────────────────────────────────────────────────────────

    public static function feeRecord(StudentFeeRecord $fee): ?string
    {
        $student = $fee->student;
        if (!$student) return null;

        $period = self::period($fee->month, $fee->year);
        $lines  = ["السلام علیکم {$student->guardian_name}،", ''];

        if ($fee->payment_status === 'paid') {
            $lines[] = "*{$student->student_name}* کی *{$period}* کی فیس موصول ہو گئی ہے اور سسٹم میں درج کر لی گئی ہے۔";
        } else {
            $lines[] = "یاد دہانی: *{$student->student_name}* کی *{$period}* کی فیس ابھی تک مکمل ادا نہیں ہوئی۔";
        }
        $lines[] = 'فیس: ' . self::rs($fee->amount_due);
        if ($fee->discount > 0)    $lines[] = 'رعایت: ' . self::rs($fee->discount);
        if ($fee->amount_paid > 0) $lines[] = 'ادا شدہ: ' . self::rs($fee->amount_paid);

        if ($fee->payment_status === 'paid') {
            $lines[] = '';
            $lines[] = 'جزاک اللہ خیراً';
        } else {
            $lines[] = '*بقایا رقم: ' . self::rs($fee->remaining_amount) . '*';
            $lines[] = '';
            $lines[] = 'براہ کرم جلد از جلد ادائیگی فرمائیں۔ جزاک اللہ خیراً';
        }
        return self::link($student->guardian_phone, $lines, 'madrassa');
    }

    // Month with no fee record at all
    public static function feeNotRecorded(Student $student, int $month, int $year): ?string
    {
        $period = self::period($month, $year);
        return self::link($student->guardian_phone, [
            "السلام علیکم {$student->guardian_name}،",
            '',
            "یاد دہانی: *{$student->student_name}* کی *{$period}* کی فیس ابھی تک ادا نہیں ہوئی۔",
            '*بقایا رقم: ' . self::rs($student->net_monthly_fee) . '*',
            '',
            'براہ کرم جلد از جلد ادائیگی فرمائیں۔ جزاک اللہ خیراً',
        ], 'madrassa');
    }

    // ── Donors ───────────────────────────────────────────────────────────────

    // Receipt for a single donation (fund transaction)
    public static function donationReceipt(FundTransaction $t): ?string
    {
        $person = $t->person;
        if (!$person) return null;

        $fund = self::FUND_TYPES[$t->fund_type] ?? 'عطیہ';
        $lines = [
            "السلام علیکم {$person->full_name}،",
            '',
            'آپ کی *' . org_name($t->organization_type) . "* کے {$fund} کی رقم *" . self::rs($t->amount) . '* موصول ہو گئی ہے اور سسٹم میں درج کر لی گئی ہے۔',
            'تاریخ: ' . $t->transaction_date->format('d-m-Y'),
        ];
        if ($t->month && $t->year)  $lines[] = 'مہینہ: ' . self::period($t->month, $t->year);
        if ($t->payment_method)     $lines[] = 'طریقہ ادائیگی: ' . (self::PAYMENT_METHODS[$t->payment_method] ?? $t->payment_method);
        $lines[] = '';
        $lines[] = 'اللہ تعالیٰ آپ کو جزائے خیر عطا فرمائے۔';
        return self::link($person->phone_number, $lines, $t->organization_type);
    }

    // Receipt for an event / project donation
    public static function otherDonationReceipt(?Person $person, $amount, string $forWhat, $date, ?string $method): ?string
    {
        if (!$person) return null;
        $lines = [
            "السلام علیکم {$person->full_name}،",
            '',
            "آپ کی *{$forWhat}* کے لیے رقم *" . self::rs($amount) . '* موصول ہو گئی ہے اور سسٹم میں درج کر لی گئی ہے۔',
            'تاریخ: ' . $date->format('d-m-Y'),
        ];
        if ($method) $lines[] = 'طریقہ ادائیگی: ' . (self::PAYMENT_METHODS[$method] ?? $method);
        $lines[] = '';
        $lines[] = 'اللہ تعالیٰ آپ کو جزائے خیر عطا فرمائے۔';
        return self::link($person->phone_number, $lines);
    }

    // Monthly status for a donor: thanks if they gave this month, otherwise a gentle reminder
    public static function donorMonthStatus(Person $person, float $paidThisMonth, int $month, int $year): ?string
    {
        $period = self::period($month, $year);
        if ($paidThisMonth > 0) {
            return self::link($person->phone_number, [
                "السلام علیکم {$person->full_name}،",
                '',
                "آپ کی *{$period}* کی رقم *" . self::rs($paidThisMonth) . '* موصول ہو گئی ہے اور سسٹم میں درج کر لی گئی ہے۔',
                '',
                'اللہ تعالیٰ آپ کو جزائے خیر عطا فرمائے۔',
            ]);
        }
        return self::link($person->phone_number, [
            "السلام علیکم {$person->full_name}،",
            '',
            "یاد دہانی: آپ کی *{$period}* کی ماہانہ رقم ابھی تک موصول نہیں ہوئی، یعنی بقایا ہے۔",
            '',
            'براہ کرم سہولت کے مطابق جلد ادائیگی فرمائیں۔ جزاک اللہ خیراً',
        ]);
    }
}
