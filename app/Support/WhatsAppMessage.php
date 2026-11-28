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

    // Opening lines used in every donor message
    private static function donorGreeting(string $name): array
    {
        return [
            'السلام علیکم ورحمۃ اللہ وبرکاتہ!',
            "محترم {$name} صاحب!",
        ];
    }

    private const DONOR_DUA = 'اللہ تعالیٰ آپ کی عمر و رزق میں برکت عطا فرمائے۔ جزاکم اللہ خیراً';

    // Real name + phone of whoever gave a fund transaction (registered person or a typed-in donor)
    private static function donorContact(FundTransaction $t): ?array
    {
        if ($t->person) return [$t->person->full_name, $t->person->phone_number];
        if ($t->manual_donor_name || $t->manual_donor_phone) return [$t->manual_donor_name ?: 'معاون', $t->manual_donor_phone];
        return null;
    }

    private static function donationLine(FundTransaction $t): string
    {
        $fund = self::FUND_TYPES[$t->fund_type] ?? 'عطیہ';
        return '• *' . org_name($t->organization_type) . "* — {$fund}: *" . self::rs($t->amount) . '*';
    }

    // Receipt for a single donation (fund transaction)
    public static function donationReceipt(FundTransaction $t): ?string
    {
        $contact = self::donorContact($t);
        if (!$contact) return null;
        [$name, $phone] = $contact;

        $fund  = self::FUND_TYPES[$t->fund_type] ?? 'عطیہ';
        $lines = self::donorGreeting($name);
        $lines[] = 'آپ کی *' . org_name($t->organization_type) . "* کے {$fund} کی رقم *" . self::rs($t->amount) . '* موصول ہو گئی ہے اور سسٹم میں درج کر لی گئی ہے۔';
        $lines[] = 'تاریخ: ' . $t->transaction_date->format('d-m-Y');
        if ($t->month && $t->year)  $lines[] = 'مہینہ: ' . self::period($t->month, $t->year);
        if ($t->payment_method)     $lines[] = 'طریقہ ادائیگی: ' . (self::PAYMENT_METHODS[$t->payment_method] ?? $t->payment_method);
        $lines[] = '';
        $lines[] = self::DONOR_DUA;
        return self::link($phone, $lines, $t->organization_type);
    }

    /**
     * One receipt for a donor who gave to both Masjid and Madrassa at the same time.
     * @param FundTransaction[] $transactions
     */
    public static function combinedReceipt(array $transactions): ?string
    {
        $transactions = array_values(array_filter($transactions));
        if (count($transactions) === 0) return null;
        if (count($transactions) === 1) return self::donationReceipt($transactions[0]);

        $first   = $transactions[0];
        $contact = self::donorContact($first);
        if (!$contact) return null;
        [$name, $phone] = $contact;

        $total = array_sum(array_map(fn ($t) => (float) $t->amount, $transactions));
        $lines = self::donorGreeting($name);
        $lines[] = 'آپ کی درج ذیل رقوم موصول ہو گئی ہیں اور سسٹم میں درج کر لی گئی ہیں:';
        foreach ($transactions as $t) {
            $lines[] = self::donationLine($t);
        }
        $lines[] = '*کل رقم: ' . self::rs($total) . '*';
        $lines[] = 'تاریخ: ' . $first->transaction_date->format('d-m-Y');
        if ($first->month && $first->year) $lines[] = 'مہینہ: ' . self::period($first->month, $first->year);
        if ($first->payment_method)        $lines[] = 'طریقہ ادائیگی: ' . (self::PAYMENT_METHODS[$first->payment_method] ?? $first->payment_method);
        $lines[] = '';
        $lines[] = self::DONOR_DUA;
        return self::link($phone, $lines);
    }

    // Receipt for an event / project donation
    public static function otherDonationReceipt(?Person $person, $amount, string $forWhat, $date, ?string $method): ?string
    {
        if (!$person) return null;
        $lines = self::donorGreeting($person->full_name);
        $lines[] = "آپ کی *{$forWhat}* کے لیے رقم *" . self::rs($amount) . '* موصول ہو گئی ہے اور سسٹم میں درج کر لی گئی ہے۔';
        $lines[] = 'تاریخ: ' . $date->format('d-m-Y');
        if ($method) $lines[] = 'طریقہ ادائیگی: ' . (self::PAYMENT_METHODS[$method] ?? $method);
        $lines[] = '';
        $lines[] = self::DONOR_DUA;
        return self::link($person->phone_number, $lines);
    }

    // Monthly status for a donor: thanks if they gave this month, otherwise a gentle reminder
    public static function donorMonthStatus(Person $person, float $paidThisMonth, int $month, int $year): ?string
    {
        $period = self::period($month, $year);
        $lines  = self::donorGreeting($person->full_name);

        if ($paidThisMonth > 0) {
            $lines[] = "آپ کا *{$period}* کا ماہانہ فنڈ *" . self::rs($paidThisMonth) . '* موصول ہو گیا ہے اور سسٹم میں درج کر لیا گیا ہے۔';
            $lines[] = 'خدمتِ دین و قرآن کے اس عظیم مشن میں جامعہ کا ساتھ دینے پر آپ کا تہہ دل سے شکریہ۔';
        } else {
            $lines[] = "ایک محبت بھری یاد دہانی: آپ کا {$period} کا ماہانہ فنڈ تاحال موصول نہیں ہوا۔";
            $lines[] = 'براہ کرم اپنی سہولت کے مطابق جلد ادائیگی فرما کر خدمتِ دین و قرآن کے اس عظیم مشن میں جامعہ کے دست و بازو بنیے';
        }
        $lines[] = '';
        $lines[] = self::DONOR_DUA;
        return self::link($person->phone_number, $lines);
    }
}
