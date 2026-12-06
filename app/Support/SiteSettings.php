<?php

namespace App\Support;

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Editable site-wide settings (contact details, social links, homepage text…),
 * stored as key/value rows in `site_settings` and edited from Admin › Site Settings.
 *
 * Every key has a default, so the site renders normally even before the table exists.
 */
class SiteSettings
{
    const TABLE = 'site_settings';

    /** @var array<string,string>|null */
    protected static $values;

    /**
     * All editable settings, grouped for the admin form.
     * type: text | textarea | email | url | image
     */
    public static function definitions(): array
    {
        return [
            'Contact Details' => [
                'contact_email'  => ['label' => 'Contact email', 'type' => 'email', 'default' => 'contact@grspublisher.com'],
                'director_email' => ['label' => 'Director email', 'type' => 'email', 'default' => 'director@grspublisher.com'],
                'contact_phone'  => ['label' => 'Phone', 'type' => 'text', 'default' => '+91 7099839494'],
                'whatsapp'       => ['label' => 'WhatsApp number', 'type' => 'text', 'default' => '+91 93952 92864', 'help' => 'Shown as typed; the WhatsApp link uses the digits only.'],
                'address'        => ['label' => 'Address', 'type' => 'textarea', 'default' => 'Ambari, Hojai, Assam 782445 (India)'],
            ],
            'Social Links' => [
                'social_facebook'  => ['label' => 'Facebook URL', 'type' => 'url', 'default' => ''],
                'social_linkedin'  => ['label' => 'LinkedIn URL', 'type' => 'url', 'default' => ''],
                'social_youtube'   => ['label' => 'YouTube URL', 'type' => 'url', 'default' => ''],
                'social_x'         => ['label' => 'X (Twitter) URL', 'type' => 'url', 'default' => ''],
                'social_instagram' => ['label' => 'Instagram URL', 'type' => 'url', 'default' => ''],
            ],
            'Homepage Banner' => [
                'hero_image'     => ['label' => 'Banner background image', 'type' => 'image', 'default' => ''],
                'hero_welcome'   => ['label' => 'Small heading', 'type' => 'text', 'default' => 'Welcome to'],
                'hero_highlight' => ['label' => 'Title (gold part)', 'type' => 'text', 'default' => 'GRS'],
                'hero_title'     => ['label' => 'Title (white part)', 'type' => 'text', 'default' => 'Publisher'],
                'hero_subtitle'  => ['label' => 'Subtitle', 'type' => 'textarea', 'default' => "A Leading Academic Publisher\nfor Global Research Community"],
                'hero_quote'     => ['label' => 'Right-side quote', 'type' => 'textarea', 'default' => "Empowering Knowledge,\nAdvancing Research"],
            ],
            'Homepage Sections' => [
                'journals_heading'    => ['label' => 'Journals heading', 'type' => 'text', 'default' => 'Our Journals'],
                'journals_subheading' => ['label' => 'Journals subheading', 'type' => 'text', 'default' => 'Quality Publications for a Better Tomorrow'],
                'cfp_title'           => ['label' => 'Call for Papers title', 'type' => 'text', 'default' => 'Call for Papers'],
                'cfp_text'            => ['label' => 'Call for Papers text', 'type' => 'textarea', 'default' => 'Submit your research today and be a part of our growing research community.'],
                'stats_tagline'       => ['label' => 'Stats band tagline', 'type' => 'textarea', 'default' => "Together for a\nKnowledge-Driven World"],
                'mission'             => ['label' => 'Our Mission', 'type' => 'textarea', 'default' => 'To publish rigorous, peer-reviewed scholarly work that contributes to the advancement of science, education, and society, while maintaining the highest standards of integrity and quality.'],
                'vision'              => ['label' => 'Our Vision', 'type' => 'textarea', 'default' => 'A world where knowledge is freely accessible to all, empowering researchers, students, and the public to engage with and contribute to the global dialogue of ideas.'],
            ],
            'Branding & Footer' => [
                'brand_tagline'    => ['label' => 'Logo tagline', 'type' => 'text', 'default' => 'Research • Innovation • Global Impact'],
                'footer_about'     => ['label' => 'Footer description', 'type' => 'textarea', 'default' => 'Global Research Society Publisher – publishing peer-reviewed, open access research for the global academic community.'],
                'meta_description' => ['label' => 'Search engine description', 'type' => 'textarea', 'default' => 'GRS Publisher – peer-reviewed, open access academic journals.', 'help' => 'Shown by Google under the site name. Keep it under 160 characters.'],
            ],
            'Payment Amounts' => [
                'payment_amounts_inr' => ['label' => 'Indian payment amounts (comma separated)', 'type' => 'text', 'default' => '500,1000,1500,2000'],
                'payment_amounts_usd' => ['label' => 'International payment amounts (comma separated)', 'type' => 'text', 'default' => '10,20,30,50,75,100,150,200'],
                'payment_tax_percent' => ['label' => 'Tax percentage', 'type' => 'text', 'default' => '0'],
            ],
            'PayPal' => [
                'paypal_enabled' => ['label' => 'PayPal status', 'type' => 'select', 'options' => ['no' => 'Disabled', 'yes' => 'Enabled'], 'default' => 'no'],
                'paypal_mode' => ['label' => 'PayPal environment', 'type' => 'select', 'options' => ['sandbox' => 'Sandbox (testing)', 'live' => 'Live'], 'default' => 'sandbox'],
                'paypal_client_id' => ['label' => 'PayPal client ID', 'type' => 'text', 'default' => ''],
                'paypal_client_secret' => ['label' => 'PayPal client secret', 'type' => 'text', 'default' => ''],
            ],
            'Razorpay' => [
                'razorpay_enabled' => ['label' => 'Razorpay status', 'type' => 'select', 'options' => ['no' => 'Disabled', 'yes' => 'Enabled'], 'default' => 'no'],
                'razorpay_key_id' => ['label' => 'Razorpay key ID', 'type' => 'text', 'default' => ''],
                'razorpay_key_secret' => ['label' => 'Razorpay key secret', 'type' => 'text', 'default' => ''],
                'razorpay_webhook_secret' => ['label' => 'Razorpay webhook secret', 'type' => 'text', 'default' => ''],
            ],
            'Bank Transfer' => [
                'bank_name' => ['label' => 'Bank name', 'type' => 'text', 'default' => ''],
                'bank_account_name' => ['label' => 'Account holder', 'type' => 'text', 'default' => ''],
                'bank_account_number' => ['label' => 'Account number', 'type' => 'text', 'default' => ''],
                'bank_ifsc' => ['label' => 'IFSC code', 'type' => 'text', 'default' => ''],
                'bank_swift' => ['label' => 'SWIFT code', 'type' => 'text', 'default' => ''],
                'bank_instructions' => ['label' => 'Bank transfer instructions', 'type' => 'textarea', 'default' => ''],
                'payment_qr' => ['label' => 'Payment QR image', 'type' => 'image', 'default' => ''],
            ],
            'Payment Instructions' => [
                'payment_instructions' => ['label' => 'Payment instructions', 'type' => 'textarea', 'default' => 'Include your manuscript ID and name in the payment reference.'],
            ],
        ];
    }

    /** Flat key => definition map. */
    public static function fields(): array
    {
        return array_merge(...array_values(static::definitions()));
    }

    public static function secureValue(string $key, $default = null)
    {
        return static::all()[$key] ?? $default ?? (static::fields()[$key]['default'] ?? null);
    }

    /** Saved values (empty array if the table doesn't exist yet). */
    public static function all(): array
    {
        if (static::$values === null) {
            try {
                static::$values = DB::table(static::TABLE)->pluck('value', 'key')->all();
            } catch (\Throwable $e) {
                static::$values = [];
            }
        }
        return static::$values;
    }

    /** A setting's value, falling back to its default when empty. */
    public static function get(string $key, $default = null)
    {
        $value = static::all()[$key] ?? null;
        if ($value === null || $value === '') {
            return $default ?? (static::fields()[$key]['default'] ?? null);
        }
        return $value;
    }

    /** Escaped value with line breaks turned into <br>. */
    public static function html(string $key): string
    {
        return nl2br(e((string) static::get($key)));
    }

    /** Digits-only version of a phone setting, for wa.me / tel: links. */
    public static function digits(string $key): string
    {
        return preg_replace('/\D+/', '', (string) static::get($key));
    }

    public static function ensureTable(): void
    {
        if (!Schema::hasTable(static::TABLE)) {
            Schema::create(static::TABLE, function (Blueprint $table) {
                $table->id();
                $table->string('key', 100)->unique();
                $table->text('value')->nullable();
                $table->timestamps();
            });
        }
    }

    /** Save key => value pairs (unknown keys are ignored). */
    public static function save(array $values): void
    {
        static::ensureTable();
        $known = static::fields();
        foreach ($values as $key => $value) {
            if (!array_key_exists($key, $known)) {
                continue;
            }
            DB::table(static::TABLE)->updateOrInsert(
                ['key' => $key],
                ['value' => $value, 'updated_at' => now(), 'created_at' => now()]
            );
        }
        static::$values = null;
    }
}
