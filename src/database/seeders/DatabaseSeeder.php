<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\{Administrative, Level, Gender, Visitor, Nacionality, Pvc, Progress, Police_rank, Status, Document, Direction, Floor, Department,  Section, User, Thing};
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run()
    {
       
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
        //$this->call(UsersTableSeeder::class);

        //$this->call(NacionalityTableSeeder::class);

        /*  DB::table('levels')->insert([
                'name' => 'superadmin'
        ]); */


        




        Thing::create(['name' => 'GUARDANDO PERTENCES']);
        Thing::create(['name' => 'ENTREGUEI OS PERTENCES']);
        Thing::create(['name' => 'UTENTE SEM PERTENCES']);

        /* THING */
        Level::create(['name' => 'superadmin']);
        Level::create(['name' => 'admin']);
        Level::create(['name' => 'useradmin']);
        Level::create(['name' => 'user']);

        /* gender */
        Gender::create(['name' => 'Femenino']);
        Gender::create(['name' => 'Masculino']);

        /* Floor */
        Floor::create(['name' => '4º Andar']);
        Floor::create(['name' => '3º Andar']);
        Floor::create(['name' => '2º Andar']);
        Floor::create(['name' => '1º Andar']);
        Floor::create(['name' => 'Rés-do-chão']);



       

        Nacionality::create(['name' => 'Afeganistão', 'iso' => 'AFG']);
        Nacionality::create(['name' => 'África do Sul', 'iso' => 'ZAF']);
        Nacionality::create(['name' => 'Albânia', 'iso' => 'ALB']);
        Nacionality::create(['name' => 'Alemanha', 'iso' => 'DEU']);
        Nacionality::create(['name' => 'Andorra', 'iso' => 'AND']);
        Nacionality::create(['name' => 'Angola', 'iso' => 'AGO']);
        Nacionality::create(['name' => 'Anguilla', 'iso' => 'AIA']);
        Nacionality::create(['name' => 'Antígua e Barbuda', 'iso' => 'ATG']);
        Nacionality::create(['name' => 'Arábia Saudita', 'iso' => 'SAU']);
        Nacionality::create(['name' => 'Argélia', 'iso' => 'DZA']);
        Nacionality::create(['name' => 'Argentina', 'iso' => 'ARG']);
        Nacionality::create(['name' => 'Armênia', 'iso' => 'ARM']);
        Nacionality::create(['name' => 'Aruba', 'iso' => 'ABW']);
        Nacionality::create(['name' => 'Austrália', 'iso' => 'AUS']);
        Nacionality::create(['name' => 'Áustria', 'iso' => 'AUT']);
        Nacionality::create(['name' => 'Azerbaijão', 'iso' => 'AZE']);
        Nacionality::create(['name' => 'Bahamas', 'iso' => 'BHS']);
        Nacionality::create(['name' => 'Bahrein', 'iso' => 'BHR']);
        Nacionality::create(['name' => 'Bangladesh', 'iso' => 'BGD']);
        Nacionality::create(['name' => 'Barbados', 'iso' => 'BRB']);
        Nacionality::create(['name' => 'Bélgica', 'iso' => 'BEL']);
        Nacionality::create(['name' => 'Belize', 'iso' => 'BLZ']);
        Nacionality::create(['name' => 'Benin', 'iso' => 'BEN']);
        Nacionality::create(['name' => 'Bermudas', 'iso' => 'BMU']);
        Nacionality::create(['name' => 'Bielorrússia', 'iso' => 'BLR']);
        Nacionality::create(['name' => 'Bolívia', 'iso' => 'BOL']);
        Nacionality::create(['name' => 'Bósnia e Herzegovina', 'iso' => 'BIH']);
        Nacionality::create(['name' => 'Botsuana', 'iso' => 'BWA']);
        Nacionality::create(['name' => 'Brasil', 'iso' => 'BRA']);
        Nacionality::create(['name' => 'Brunei', 'iso' => 'BRN']);
        Nacionality::create(['name' => 'Bulgária', 'iso' => 'BGR']);
        Nacionality::create(['name' => 'Burkina Faso', 'iso' => 'BFA']);
        Nacionality::create(['name' => 'Burundi', 'iso' => 'BDI']);
        Nacionality::create(['name' => 'Butão', 'iso' => 'BTN']);
        Nacionality::create(['name' => 'Cabo Verde', 'iso' => 'CPV']);
        Nacionality::create(['name' => 'Camarões', 'iso' => 'CMR']);
        Nacionality::create(['name' => 'Camboja', 'iso' => 'KHM']);
        Nacionality::create(['name' => 'Canadá', 'iso' => 'CAN']);
        Nacionality::create(['name' => 'Catar', 'iso' => 'QAT']);
        Nacionality::create(['name' => 'Cazaquistão', 'iso' => 'KAZ']);
        Nacionality::create(['name' => 'Chade', 'iso' => 'TCD']);
        Nacionality::create(['name' => 'Chile', 'iso' => 'CHL']);
        Nacionality::create(['name' => 'China', 'iso' => 'CHN']);
        Nacionality::create(['name' => 'Chipre', 'iso' => 'CYP']);
        Nacionality::create(['name' => 'Cingapura', 'iso' => 'SGP']);
        Nacionality::create(['name' => 'Colômbia', 'iso' => 'COL']);
        Nacionality::create(['name' => 'Comores', 'iso' => 'COM']);
        Nacionality::create(['name' => 'Congo', 'iso' => 'COG']);
        Nacionality::create(['name' => 'Congo (República Democrática do)', 'iso' => 'COD']);
        Nacionality::create(['name' => 'Coreia do Norte', 'iso' => 'PRK']);
        Nacionality::create(['name' => 'Coreia do Sul', 'iso' => 'KOR']);
        Nacionality::create(['name' => 'Costa do Marfim', 'iso' => 'CIV']);
        Nacionality::create(['name' => 'Costa Rica', 'iso' => 'CRI']);
        Nacionality::create(['name' => 'Croácia', 'iso' => 'HRV']);
        Nacionality::create(['name' => 'Cuba', 'iso' => 'CUB']);
        Nacionality::create(['name' => 'Dinamarca', 'iso' => 'DNK']);
        Nacionality::create(['name' => 'Djibouti', 'iso' => 'DJI']);
        Nacionality::create(['name' => 'Dominica', 'iso' => 'DMA']);
        Nacionality::create(['name' => 'Egito', 'iso' => 'EGY']);
        Nacionality::create(['name' => 'El Salvador', 'iso' => 'SLV']);
        Nacionality::create(['name' => 'Emirados Árabes Unidos', 'iso' => 'ARE']);
        Nacionality::create(['name' => 'Equador', 'iso' => 'ECU']);
        Nacionality::create(['name' => 'Eritreia', 'iso' => 'ERI']);
        Nacionality::create(['name' => 'Eslováquia', 'iso' => 'SVK']);
        Nacionality::create(['name' => 'Eslovênia', 'iso' => 'SVN']);
        Nacionality::create(['name' => 'Espanha', 'iso' => 'ESP']);
        Nacionality::create(['name' => 'Estados Unidos', 'iso' => 'USA']);
        Nacionality::create(['name' => 'Estônia', 'iso' => 'EST']);
        Nacionality::create(['name' => 'Etiópia', 'iso' => 'ETH']);
        Nacionality::create(['name' => 'Fiji', 'iso' => 'FJI']);
        Nacionality::create(['name' => 'Filipinas', 'iso' => 'PHL']);
        Nacionality::create(['name' => 'Finlândia', 'iso' => 'FIN']);
        Nacionality::create(['name' => 'França', 'iso' => 'FRA']);
        Nacionality::create(['name' => 'Gabão', 'iso' => 'GAB']);
        Nacionality::create(['name' => 'Gâmbia', 'iso' => 'GMB']);
        Nacionality::create(['name' => 'Gana', 'iso' => 'GHA']);
        Nacionality::create(['name' => 'Geórgia', 'iso' => 'GEO']);
        Nacionality::create(['name' => 'Gibraltar', 'iso' => 'GIB']);
        Nacionality::create(['name' => 'Granada', 'iso' => 'GRD']);
        Nacionality::create(['name' => 'Grécia', 'iso' => 'GRC']);
        Nacionality::create(['name' => 'Groenlândia', 'iso' => 'GRL']);
        Nacionality::create(['name' => 'Guadalupe', 'iso' => 'GLP']);
        Nacionality::create(['name' => 'Guam', 'iso' => 'GUM']);
        Nacionality::create(['name' => 'Guatemala', 'iso' => 'GTM']);
        Nacionality::create(['name' => 'Guiana', 'iso' => 'GUY']);
        Nacionality::create(['name' => 'Guiana Francesa', 'iso' => 'GUF']);
        Nacionality::create(['name' => 'Guiné', 'iso' => 'GIN']);
        Nacionality::create(['name' => 'Guiné Equatorial', 'iso' => 'GNQ']);
        Nacionality::create(['name' => 'Guiné-Bissau', 'iso' => 'GNB']);
        Nacionality::create(['name' => 'Haiti', 'iso' => 'HTI']);
        Nacionality::create(['name' => 'Honduras', 'iso' => 'HND']);
        Nacionality::create(['name' => 'Hong Kong', 'iso' => 'HKG']);
        Nacionality::create(['name' => 'Hungria', 'iso' => 'HUN']);
        Nacionality::create(['name' => 'Iêmen', 'iso' => 'YEM']);
        Nacionality::create(['name' => 'Ilhas Caimã', 'iso' => 'CYM']);
        Nacionality::create(['name' => 'Ilhas Cook', 'iso' => 'COK']);
        Nacionality::create(['name' => 'Ilhas Faroe', 'iso' => 'FRO']);
       // Nacionality::create(['name' => 'Ilhas Fiji', 'iso' => 'FJI']);
        Nacionality::create(['name' => 'Ilhas Malvinas (Falkland)', 'iso' => 'FLK']);
        Nacionality::create(['name' => 'Ilhas Marianas do Norte', 'iso' => 'MNP']);
        Nacionality::create(['name' => 'Ilhas Marshall', 'iso' => 'MHL']);
        Nacionality::create(['name' => 'Ilhas Salomão', 'iso' => 'SLB']);
        Nacionality::create(['name' => 'Ilhas Turks e Caicos', 'iso' => 'TCA']);
        Nacionality::create(['name' => 'Ilhas Virgens (Britânicas)', 'iso' => 'VGB']);
        Nacionality::create(['name' => 'Ilhas Virgens (EUA)', 'iso' => 'VIR']);
        Nacionality::create(['name' => 'Ilhas Wallis e Futuna', 'iso' => 'WLF']);
        Nacionality::create(['name' => 'Índia', 'iso' => 'IND']);
        Nacionality::create(['name' => 'Indonésia', 'iso' => 'IDN']);
        Nacionality::create(['name' => 'Irã', 'iso' => 'IRN']);
        Nacionality::create(['name' => 'Iraque', 'iso' => 'IRQ']);
        Nacionality::create(['name' => 'Irlanda', 'iso' => 'IRL']);
        Nacionality::create(['name' => 'Islândia', 'iso' => 'ISL']);
        Nacionality::create(['name' => 'Israel', 'iso' => 'ISR']);
        Nacionality::create(['name' => 'Itália', 'iso' => 'ITA']);
        Nacionality::create(['name' => 'Jamaica', 'iso' => 'JAM']);
        Nacionality::create(['name' => 'Japão', 'iso' => 'JPN']);
        Nacionality::create(['name' => 'Jordânia', 'iso' => 'JOR']);
        Nacionality::create(['name' => 'Kiribati', 'iso' => 'KIR']);
        Nacionality::create(['name' => 'Kuwait', 'iso' => 'KWT']);
        Nacionality::create(['name' => 'Laos', 'iso' => 'LAO']);
        Nacionality::create(['name' => 'Letônia', 'iso' => 'LVA']);
        Nacionality::create(['name' => 'Líbano', 'iso' => 'LBN']);
        Nacionality::create(['name' => 'Libéria', 'iso' => 'LBR']);
        Nacionality::create(['name' => 'Líbia', 'iso' => 'LBY']);
        Nacionality::create(['name' => 'Liechtenstein', 'iso' => 'LIE']);
        Nacionality::create(['name' => 'Lituânia', 'iso' => 'LTU']);
        Nacionality::create(['name' => 'Luxemburgo', 'iso' => 'LUX']);
        Nacionality::create(['name' => 'Macau', 'iso' => 'MAC']);
        Nacionality::create(['name' => 'Macedônia do Norte', 'iso' => 'MKD']);
        Nacionality::create(['name' => 'Madagascar', 'iso' => 'MDG']);
        Nacionality::create(['name' => 'Malásia', 'iso' => 'MYS']);
        Nacionality::create(['name' => 'Malaui', 'iso' => 'MWI']);
        Nacionality::create(['name' => 'Maldivas', 'iso' => 'MDV']);
        Nacionality::create(['name' => 'Mali', 'iso' => 'MLI']);
        Nacionality::create(['name' => 'Malta', 'iso' => 'MLT']);
        Nacionality::create(['name' => 'Marrocos', 'iso' => 'MAR']);
        Nacionality::create(['name' => 'Martinica', 'iso' => 'MTQ']);
        Nacionality::create(['name' => 'Maurícia', 'iso' => 'MUS']);
        Nacionality::create(['name' => 'Mauritânia', 'iso' => 'MRT']);
        Nacionality::create(['name' => 'México', 'iso' => 'MEX']);
        Nacionality::create(['name' => 'Mianmar', 'iso' => 'MMR']);
        Nacionality::create(['name' => 'Micronésia', 'iso' => 'FSM']);
        Nacionality::create(['name' => 'Moçambique', 'iso' => 'MOZ']);
        Nacionality::create(['name' => 'Moldávia', 'iso' => 'MDA']);
        Nacionality::create(['name' => 'Mônaco', 'iso' => 'MCO']);
        Nacionality::create(['name' => 'Mongólia', 'iso' => 'MNG']);
        Nacionality::create(['name' => 'Montenegro', 'iso' => 'MNE']);
        Nacionality::create(['name' => 'Montserrat', 'iso' => 'MSR']);
        Nacionality::create(['name' => 'Nepal', 'iso' => 'NPL']);
        Nacionality::create(['name' => 'Nicarágua', 'iso' => 'NIC']);
        Nacionality::create(['name' => 'Níger', 'iso' => 'NER']);
        Nacionality::create(['name' => 'Nigéria', 'iso' => 'NGA']);
        Nacionality::create(['name' => 'Noruega', 'iso' => 'NOR']);
        Nacionality::create(['name' => 'Nova Caledônia', 'iso' => 'NCL']);
        Nacionality::create(['name' => 'Nova Zelândia', 'iso' => 'NZL']);
        Nacionality::create(['name' => 'Omã', 'iso' => 'OMN']);
        Nacionality::create(['name' => 'Países Baixos', 'iso' => 'NLD']);
        Nacionality::create(['name' => 'Palau', 'iso' => 'PLW']);
        Nacionality::create(['name' => 'Palestina', 'iso' => 'PSE']);
        Nacionality::create(['name' => 'Panamá', 'iso' => 'PAN']);
        Nacionality::create(['name' => 'Papua Nova Guiné', 'iso' => 'PNG']);
        Nacionality::create(['name' => 'Paquistão', 'iso' => 'PAK']);
        Nacionality::create(['name' => 'Paraguai', 'iso' => 'PRY']);
        Nacionality::create(['name' => 'Peru', 'iso' => 'PER']);
        Nacionality::create(['name' => 'Polinésia Francesa', 'iso' => 'PYF']);
        Nacionality::create(['name' => 'Polônia', 'iso' => 'POL']);
        Nacionality::create(['name' => 'Porto Rico', 'iso' => 'PRI']);
        Nacionality::create(['name' => 'Portugal', 'iso' => 'PRT']);
        Nacionality::create(['name' => 'Quênia', 'iso' => 'KEN']);
        Nacionality::create(['name' => 'Quirguistão', 'iso' => 'KGZ']);
        Nacionality::create(['name' => 'Reino Unido', 'iso' => 'GBR']);
        Nacionality::create(['name' => 'República Centro-Africana', 'iso' => 'CAF']);
        Nacionality::create(['name' => 'República Checa', 'iso' => 'CZE']);
        Nacionality::create(['name' => 'República Dominicana', 'iso' => 'DOM']);
        Nacionality::create(['name' => 'Reunião', 'iso' => 'REU']);
        Nacionality::create(['name' => 'Romênia', 'iso' => 'ROU']);
        Nacionality::create(['name' => 'Ruanda', 'iso' => 'RWA']);
        Nacionality::create(['name' => 'Rússia', 'iso' => 'RUS']);
        Nacionality::create(['name' => 'Saara Ocidental', 'iso' => 'ESH']);
        Nacionality::create(['name' => 'Saint-Pierre e Miquelon', 'iso' => 'SPM']);
        Nacionality::create(['name' => 'Samoa', 'iso' => 'WSM']);
        Nacionality::create(['name' => 'Santa Helena', 'iso' => 'SHN']);
        Nacionality::create(['name' => 'Santa Lúcia', 'iso' => 'LCA']);
        Nacionality::create(['name' => 'São Bartolomeu', 'iso' => 'BLM']);
        Nacionality::create(['name' => 'São Cristóvão e Nevis', 'iso' => 'KNA']);
        Nacionality::create(['name' => 'São Martinho', 'iso' => 'MAF']);
        Nacionality::create(['name' => 'São Tomé e Príncipe', 'iso' => 'STP']);
        Nacionality::create(['name' => 'São Vicente e Granadinas', 'iso' => 'VCT']);
        Nacionality::create(['name' => 'Seicheles', 'iso' => 'SYC']);
        Nacionality::create(['name' => 'Senegal', 'iso' => 'SEN']);
        Nacionality::create(['name' => 'Serra Leoa', 'iso' => 'SLE']);
        Nacionality::create(['name' => 'Sérvia', 'iso' => 'SRB']);
        Nacionality::create(['name' => 'Síria', 'iso' => 'SYR']);
        Nacionality::create(['name' => 'Somália', 'iso' => 'SOM']);
        Nacionality::create(['name' => 'Sri Lanka', 'iso' => 'LKA']);
        Nacionality::create(['name' => 'Sudão', 'iso' => 'SDN']);
        Nacionality::create(['name' => 'Sudão do Sul', 'iso' => 'SSD']);
        Nacionality::create(['name' => 'Suécia', 'iso' => 'SWE']);
        Nacionality::create(['name' => 'Suíça', 'iso' => 'CHE']);
        Nacionality::create(['name' => 'Suriname', 'iso' => 'SUR']);
        Nacionality::create(['name' => 'Tailândia', 'iso' => 'THA']);
        Nacionality::create(['name' => 'Taiwan', 'iso' => 'TWN']);
        Nacionality::create(['name' => 'Tajiquistão', 'iso' => 'TJK']);
        Nacionality::create(['name' => 'Tanzânia', 'iso' => 'TZA']);
        Nacionality::create(['name' => 'Timor-Leste', 'iso' => 'TLS']);
        Nacionality::create(['name' => 'Togo', 'iso' => 'TGO']);
        Nacionality::create(['name' => 'Tonga', 'iso' => 'TON']);
        Nacionality::create(['name' => 'Trinidad e Tobago', 'iso' => 'TTO']);
        Nacionality::create(['name' => 'Tunísia', 'iso' => 'TUN']);
        Nacionality::create(['name' => 'Turcomenistão', 'iso' => 'TKM']);
        Nacionality::create(['name' => 'Turquia', 'iso' => 'TUR']);
        Nacionality::create(['name' => 'Tuvalu', 'iso' => 'TUV']);
        Nacionality::create(['name' => 'Ucrânia', 'iso' => 'UKR']);
        Nacionality::create(['name' => 'Uganda', 'iso' => 'UGA']);
        Nacionality::create(['name' => 'Uruguai', 'iso' => 'URY']);
        Nacionality::create(['name' => 'Uzbequistão', 'iso' => 'UZB']);
        Nacionality::create(['name' => 'Vanuatu', 'iso' => 'VUT']);
        Nacionality::create(['name' => 'Vaticano', 'iso' => 'VAT']);
        Nacionality::create(['name' => 'Venezuela', 'iso' => 'VEN']);
        Nacionality::create(['name' => 'Vietnã', 'iso' => 'VNM']);
        Nacionality::create(['name' => 'Zâmbia', 'iso' => 'ZMB']);
        Nacionality::create(['name' => 'Zimbábue', 'iso' => 'ZWE']);





        /* Pvc */

        Pvc::create(['number_pvc' => '001']);
        Pvc::create(['number_pvc' => '002']);
        Pvc::create(['number_pvc' => '003']);
        Pvc::create(['number_pvc' => '004']);
        Pvc::create(['number_pvc' => '005']);



        Progress::create(['name' => 'Pendente']);
        Progress::create(['name' => 'Aprovado']);
        Progress::create(['name' => 'Recusado']);



        Document::create(['name' => 'Passporte']);
        Document::create(['name' => 'Cartao de residente']);
        Document::create(['name' => 'Cartao de Refugiados']);
        Document::create(['name' => 'Bilhete de Identidade']);

        Document::create(['name' => 'Nenhum']);



        Police_rank::create(['name' => 'Agente de 1º classe']);
        Police_rank::create(['name' => 'Agente de 2º classe']);
        Police_rank::create(['name' => 'Agente de 3º classe']);
        Police_rank::create(['name' => 'Sub-chefe de 1º classe']);
        Police_rank::create(['name' => 'Sub-chefe de 2º classe']);
        Police_rank::create(['name' => 'Sub-chefe de 3º classe']);
        Police_rank::create(['name' => 'Sub-inspector']);
        Police_rank::create(['name' => 'Inspector']);
        Police_rank::create(['name' => 'Inspector chefe']);
        Police_rank::create(['name' => 'Intendente']);
        Police_rank::create(['name' => 'Super-intendente']);
        Police_rank::create(['name' => 'Super-intendente chefe']);
        Police_rank::create(['name' => 'Sub-comissario']);
        Police_rank::create(['name' => 'Comissario']);
        Police_rank::create(['name' => 'Comissario Geral']);




        Status::create(['name' => 'Activo']);
        Status::create(['name' => 'Inactivo']);


        /* visitor */
        Visitor::create([
            'name' => 'Mohamed akhil',
            'birthday' =>  "08-08-1989",
            'image' => '',
            'doc_number' => '0321LA03',
            'doc_emition' => '02-03-2020',
            'affiliation' => 'samir akhil',
            'phone_number' => '925858489',
            'gender_id' => '1',
            'nacionality_id' => '3',
            'document_id' => '2',
        ]);


        Visitor::create([
            'name' => 'lira assis',
            'birthday' =>  "08-08-1990",
            'image' => '',
            'doc_number' => '0321LA001',
            'doc_emition' => '02-03-2020',
            'affiliation' => 'carlos assis',
            'phone_number' => '925858401',
            'gender_id' => '2',
            'nacionality_id' => '6',
            'document_id' => '3',
        ]);


        Visitor::create([
            'name' => 'Chris coelho',
            'birthday' =>  "08-08-1989",
            'image' => '',
            'doc_number' => '0321LA004',
            'doc_emition' => '02-03-2020',
            'affiliation' => 'paulo coelho',
            'phone_number' => '925858404',
            'gender_id' => '2',
            'nacionality_id' => '5',
            'document_id' => '1',
        ]);


        Visitor::create([
            'name' => 'Fernando nunes',
            'birthday' =>  "08-08-1989",
            'image' => '',
            'doc_number' => '0321LA05',
            'doc_emition' => '02-03-2020',
            'affiliation' => 'augusto nunes',
            'phone_number' => '925858406',
            'gender_id' => '1',
            'nacionality_id' => '7',
            'document_id' => '2',
        ]);

        Visitor::create([
            'name' => 'Edgar Manuel',
            'birthday' =>  "08-08-1989",
            'image' => '',
            'doc_number' => '0321LA09',
            'doc_emition' => '02-03-2020',
            'affiliation' => 'Domingos mussumar',
            'phone_number' => '925858477',
            'gender_id' => '1',
            'nacionality_id' => '3',
            'document_id' => '2',
        ]);


        


        Direction::create(
            [

                'name' => 'Gabinete do Director Geral',
                
                
            ]
        );

        

       

       

    


        


        

      



        Direction::create(
            [

                'name' => 'Direcção Provincial do Kwanza-Norte',
                
                
            ]
        );

        

        Department::create([

            'name' => 'Secção Administrativa da DPL',
            'direction_id' => '1',
            

        ]);

       
        /* section */


        Section::create([

            'name' => 'Secção Administrativa do CDEII ',

            'department_id' => '1',
           
        ]);


       // Cria um administrativo
       Administrative::create([
        'name' => 'Administrativo 1',
        'direction_id' => 1, // Uma direção específica
        'extention' =>  "105",
        'floor_id' => 1,
    ]);

   
 
        User::create([

            'first_name' => 'Austin',
            'last_name' => 'Edmar ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512501',
            'police_rank_id' => '1',
            'level_id' => '1',
            'administrative_id' => '1',
            'gender_id' => '1',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'austin@gmail.com',
            'password' => Hash::make('Password1')

        ]);


        User::create([

            'first_name' => 'Azevedo ',
            'last_name' => 'Dias ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512502',
            'police_rank_id' => '2',
            'level_id' => '3',
            'administrative_id' => '1',
            'gender_id' => '1',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'azevedo@gmail.com',
            'password' => Hash::make('Password1')

        ]);


        User::create([

            'first_name' => 'felgueiras',
            'last_name' => 'Silva ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512503',
            'police_rank_id' => '3',
            'level_id' => '1',
            'administrative_id' => '1',
           
            'gender_id' => '1',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'felgueiras@gmail.com',
            'password' => Hash::make('Password1')

        ]);

        User::create([

            'first_name' => 'Dombaxe',
            'last_name' => 'Quanssambo ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512504',
            'police_rank_id' => '3',
            'level_id' => '3',
             'administrative_id' => '1',
            
            'gender_id' => '1',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'dombaxi@gmail.com ',
            'password' => Hash::make('Password1')

        ]);


        User::create([

            'first_name' => 'Rui',
            'last_name' => 'Gomes ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512506',
            'police_rank_id' => '3',

            'level_id' => '4',

            'administrative_id' => '1',
            
            'gender_id' => '2',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'rui@gmail.com',
            'password' => Hash::make('Password1')

        ]);

        User::create([

            'first_name' => 'Marlene',
            'last_name' => 'chefe ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512506',
            'police_rank_id' => '3',

            'level_id' => '3',// area admin

            'administrative_id' => '1',
            
            'gender_id' => '2',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'marlene@gmail.com',
            'password' => Hash::make('Password1')

        ]);

        User::create([

            'first_name' => 'Andreia',
            'last_name' => 'Capalo ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512506',
            'police_rank_id' => '3',
            'level_id' => '4',

            'administrative_id' => '1',
            
            'gender_id' => '2',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'andreia@gmail.com',
            'password' => Hash::make('Password1')

        ]);

        User::create([

            'first_name' => 'Edson',
            'last_name' => 'Somavi ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512506',
            'police_rank_id' => '3',

            'level_id' => '4',

            'administrative_id' => '1',
           
            'gender_id' => '2',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'somavi@gmail.com',
            'password' => Hash::make('Password1')

        ]);
        User::create([

            'first_name' => 'Xcroto',
            'last_name' => 'Capalo ',
            'birthday' =>  "08-08-1989",
            'phone_number' => '9238512506',
            'police_rank_id' => '3',

            'level_id' => '4',

            'administrative_id' => '1',
           
            'gender_id' => '2',
            'status_id' => '1',
            'confirmation_token' => Str::random(60),
            'email' => 'xcroto@gmail.com',
            'password' => Hash::make('Password1')

        ]);



        


        /* fim users */



   
}

}