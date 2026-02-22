<?php

namespace Database\Seeders;

use App\Models\Iso;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class IsoSeeder extends Seeder
{
    private $isos = [
        'AED' => ['name' => 'United Arab Emirates Dirham', 'numeric' => '784'],
        'AFN' => ['name' => 'Afghan Afghani', 'numeric' => '971'],
        'ALL' => ['name' => 'Albanian Lek', 'numeric' => '008'],
        'AMD' => ['name' => 'Armenian Dram', 'numeric' => '051'],
        'ANG' => ['name' => 'Netherlands Antillean Guilder', 'numeric' => '532'],
        'AOA' => ['name' => 'Angolan Kwanza', 'numeric' => '973'],
        'ARS' => ['name' => 'Argentine Peso', 'numeric' => '032'],
        'AUD' => ['name' => 'Australian Dollar', 'numeric' => '036'],
        'AWG' => ['name' => 'Aruban Florin', 'numeric' => '533'],
        'AZN' => ['name' => 'Azerbaijani Manat', 'numeric' => '944'],
        'BAM' => ['name' => 'Bosnia and Herzegovina Convertible Mark', 'numeric' => '977'],
        'BBD' => ['name' => 'Barbadian Dollar', 'numeric' => '052'],
        'BDT' => ['name' => 'Bangladeshi Taka', 'numeric' => '050'],
        'BGN' => ['name' => 'Bulgarian Lev', 'numeric' => '975'],
        'BHD' => ['name' => 'Bahraini Dinar', 'numeric' => '048'],
        'BIF' => ['name' => 'Burundian Franc', 'numeric' => '108'],
        'BMD' => ['name' => 'Bermudian Dollar', 'numeric' => '060'],
        'BND' => ['name' => 'Brunei Dollar', 'numeric' => '096'],
        'BOB' => ['name' => 'Bolivian Boliviano', 'numeric' => '068'],
        'BRL' => ['name' => 'Brazilian Real', 'numeric' => '986'],
        'BSD' => ['name' => 'Bahamian Dollar', 'numeric' => '044'],
        'BTN' => ['name' => 'Bhutanese Ngultrum', 'numeric' => '064'],
        'BWP' => ['name' => 'Botswana Pula', 'numeric' => '072'],
        'BYN' => ['name' => 'Belarusian Ruble', 'numeric' => '933'],
        'BZD' => ['name' => 'Belize Dollar', 'numeric' => '084'],
        'CAD' => ['name' => 'Canadian Dollar', 'numeric' => '124'],
        'CHF' => ['name' => 'Swiss Franc', 'numeric' => '756'],
        'CLP' => ['name' => 'Chilean Peso', 'numeric' => '152'],
        'CNY' => ['name' => 'Chinese Yuan Renminbi', 'numeric' => '156'],
        'COP' => ['name' => 'Colombian Peso', 'numeric' => '170'],
        'CRC' => ['name' => 'Costa Rican Colon', 'numeric' => '188'],
        'CUP' => ['name' => 'Cuban Peso', 'numeric' => '192'],
        'CZK' => ['name' => 'Czech Koruna', 'numeric' => '203'],
        'DKK' => ['name' => 'Danish Krone', 'numeric' => '208'],
        'DOP' => ['name' => 'Dominican Peso', 'numeric' => '214'],
        'DZD' => ['name' => 'Algerian Dinar', 'numeric' => '012'],
        'EGP' => ['name' => 'Egyptian Pound', 'numeric' => '818'],
        'EUR' => ['name' => 'Euro', 'numeric' => '978'],
        'FJD' => ['name' => 'Fijian Dollar', 'numeric' => '242'],
        'GBP' => ['name' => 'British Pound Sterling', 'numeric' => '826'],
        'GEL' => ['name' => 'Georgian Lari', 'numeric' => '981'],
        'GHS' => ['name' => 'Ghanaian Cedi', 'numeric' => '936'],
        'GTQ' => ['name' => 'Guatemalan Quetzal', 'numeric' => '320'],
        'HKD' => ['name' => 'Hong Kong Dollar', 'numeric' => '344'],
        'HNL' => ['name' => 'Honduran Lempira', 'numeric' => '340'],
        'HRK' => ['name' => 'Croatian Kuna', 'numeric' => '191'],
        'HUF' => ['name' => 'Hungarian Forint', 'numeric' => '348'],
        'IDR' => ['name' => 'Indonesian Rupiah', 'numeric' => '360'],
        'ILS' => ['name' => 'Israeli New Shekel', 'numeric' => '376'],
        'INR' => ['name' => 'Indian Rupee', 'numeric' => '356'],
        'ISK' => ['name' => 'Icelandic Krona', 'numeric' => '352'],
        'JPY' => ['name' => 'Japanese Yen', 'numeric' => '392'],
        'KRW' => ['name' => 'South Korean Won', 'numeric' => '410'],
        'MXN' => ['name' => 'Mexican Peso', 'numeric' => '484'],
        'NOK' => ['name' => 'Norwegian Krone', 'numeric' => '578'],
        'NZD' => ['name' => 'New Zealand Dollar', 'numeric' => '554'],
        'PEN' => ['name' => 'Peruvian Sol', 'numeric' => '604'],
        'PLN' => ['name' => 'Polish Zloty', 'numeric' => '985'],
        'RON' => ['name' => 'Romanian Leu', 'numeric' => '946'],
        'RUB' => ['name' => 'Russian Ruble', 'numeric' => '643'],
        'SAR' => ['name' => 'Saudi Riyal', 'numeric' => '682'],
        'SEK' => ['name' => 'Swedish Krona', 'numeric' => '752'],
        'SGD' => ['name' => 'Singapore Dollar', 'numeric' => '702'],
        'THB' => ['name' => 'Thai Baht', 'numeric' => '764'],
        'TRY' => ['name' => 'Turkish Lira', 'numeric' => '949'],
        'TWD' => ['name' => 'New Taiwan Dollar', 'numeric' => '901'],
        'UAH' => ['name' => 'Ukrainian Hryvnia', 'numeric' => '980'],
        'USD' => ['name' => 'US Dollar', 'numeric' => '840'],
        'UYU' => ['name' => 'Uruguayan Peso', 'numeric' => '858'],
        'VND' => ['name' => 'Vietnamese Dong', 'numeric' => '704'],
        'ZAR' => ['name' => 'South African Rand', 'numeric' => '710'],
    ];


    public function run(): void
    {
        foreach ($this->isos as $key => $data) {
            Iso::updateOrCreate([
                'iso' => $key,
                'pais' => $data['name'],
                'numero' => $data['numeric']
            ]);
        }
    }
}
