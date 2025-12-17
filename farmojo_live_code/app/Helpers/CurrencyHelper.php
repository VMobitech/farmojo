<?php

namespace App\Helpers;

class CurrencyHelper
{
    public static function getSymbolByCountryCode($countryCode)
    {
        $map = [
            '+91'  => '₹',   // India
            '+1'   => '$',   // USA, Canada
            '+44'  => '£',   // UK
            '+61'  => '$',   // Australia
            '+81'  => '¥',   // Japan
            '+49'  => '€',   // Germany
            '+33'  => '€',   // France
            '+86'  => '¥',   // China
            '+7'   => '₽',   // Russia
            '+39'  => '€',   // Italy
            '+34'  => '€',   // Spain
            '+55'  => 'R$',  // Brazil
            '+27'  => 'R',   // South Africa
            '+82'  => '₩',   // South Korea
            '+46'  => 'kr',  // Sweden
            '+64'  => '$',   // New Zealand
            '+31'  => '€',   // Netherlands
            '+48'  => 'zł',  // Poland
            '+32'  => '€',   // Belgium
            '+420' => 'Kč',  // Czech Republic
            '+351' => '€',   // Portugal
            '+36'  => 'Ft',  // Hungary
            '+354' => 'kr',  // Iceland
            '+352' => '€',   // Luxembourg
            '+359' => 'лв',  // Bulgaria
            '+385' => 'kn',  // Croatia
            '+386' => '€',   // Slovenia
            '+357' => '€',   // Cyprus
            '+90'  => '₺',   // Turkey
            '+62'  => 'Rp',  // Indonesia
            '+60'  => 'RM',  // Malaysia
            '+66'  => '฿',   // Thailand
            '+95'  => 'K',   // Myanmar
            '+971' => 'د.إ', // UAE
            '+973' => '.د.ب', // Bahrain
            '+974' => 'ر.ق', // Qatar
            '+966' => 'ر.س', // Saudi Arabia
            '+968' => 'ر.ع.', // Oman
            '+967' => '﷼',   // Yemen
            '+961' => 'ل.ل', // Lebanon
            '+962' => 'د.ا', // Jordan
            '+970' => '₪',   // Palestine
            '+212' => 'د.م.',// Morocco
            '+216' => 'د.ت', // Tunisia
            '+218' => 'د.ل', // Libya
            '+233' => '¢',   // Ghana
            '+234' => '₦',   // Nigeria
            '+254' => 'Sh',  // Kenya
            '+256' => 'Sh',  // Uganda
            '+250' => 'FRw', // Rwanda
            '+263' => '$',   // Zimbabwe
            '+268' => 'L',   // Eswatini
            '+227' => 'CFA', // Niger
            '+226' => 'CFA', // Burkina Faso
            '+225' => 'CFA', // Ivory Coast
            '+229' => 'CFA', // Benin
            '+20'  => '£E',  // Egypt
            '+213' => 'د.ج', // Algeria
            '+249' => 'ج.س', // Sudan
            '+211' => '£SS', // South Sudan
            '+98'  => '﷼',   // Iran
            '+964' => 'ع.د', // Iraq
            '+53'  => '₱',   // Cuba (CUP)
            '+58'  => 'Bs',  // Venezuela
            '+51'  => 'S/',  // Peru
            '+52'  => '$',   // Mexico
            '+57'  => '$',   // Colombia
            '+56'  => '$',   // Chile
            '+54'  => '$',   // Argentina
            '+591' => 'Bs',  // Bolivia
            '+598' => '$U',  // Uruguay
            '+505' => 'C$',  // Nicaragua
            '+502' => 'Q',   // Guatemala
            '+503' => '$',   // El Salvador
            '+504' => 'L',   // Honduras
            '+505' => 'C$',  // Nicaragua
            '+507' => 'B/.', // Panama
            '+591' => 'Bs',  // Bolivia
            '+855' => '៛',   // Cambodia
            '+856' => '₭',   // Laos
            '+84'  => '₫',   // Vietnam
            '+880' => '৳',   // Bangladesh
            '+92'  => '₨',   // Pakistan
            '+94'  => 'Rs',  // Sri Lanka
            '+977' => '₨',   // Nepal
            '+93'  => '؋',   // Afghanistan
            '+998' => 'soʻm',// Uzbekistan
            '+996' => 'с̲',  // Kyrgyzstan
            '+992' => 'ЅМ',  // Tajikistan
            '+994' => '₼',   // Azerbaijan
            '+995' => '₾',   // Georgia
            '+374' => '֏',   // Armenia
            '+380' => '₴',   // Ukraine
            '+375' => 'Br',  // Belarus
            '+372' => '€',   // Estonia
            '+371' => '€',   // Latvia
            '+370' => '€',   // Lithuania
            '+40'  => 'lei', // Romania
            '+30'  => '€',   // Greece
            '+41'  => 'CHF', // Switzerland
            '+43'  => '€',   // Austria
            '+45'  => 'kr',  // Denmark
            '+47'  => 'kr',  // Norway
            '+63'  => '₱',   // Philippines
        ];

        return $map[$countryCode] ?? '$'; // default $
    }
}
