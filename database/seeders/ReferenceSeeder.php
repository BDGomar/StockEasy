<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Reference;
use App\Models\Category;

class ReferenceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les catégories
        $categories = Category::all()->keyBy('name');
        
        $references = [
            // CÂBLAGE & CONNEXION ÉLECTRIQUE
            'CÂBLAGE & CONNEXION ÉLECTRIQUE' => [
                'AMP015', 'AMP030', 'AMP060', 'AMP_120R', 'AMP_6612', 'AMP_ELICE_30W', 'AMP_REGULETTE',
                'ATTACHE', 'ATTACHE_10', 'ATTACHE_12', 'CABLE', 'CONV_1000', 'CONV_220W', 'CONV_300C',
                'CONV_500CARRE', 'FIL_2X1.5COURANT', 'FIL_2X1.5ING', 'FIL_2X10', 'FIL_2X10J', 'FIL_2X2.5ING',
                'FIL_A', 'PRISECOURANT', 'PRISESOLAIR', 'RALONGE_INGEL', 'RALONGE_INGELEC', 'SPOTCOURAN',
                'TRANFO_TELE'
            ],
            
            // ÉNERGIE & ALIMENTATION
            'ÉNERGIE & ALIMENTATION' => [
                'BATTERITHUNDERMAXL', 'BATTERI_AGGLE_150', 'BATTE_THUDEERMAX60', 'BATTE_THUNDEMAX_75',
                'BATTE_THUNDERMAX70', 'BATTE_THUNDER_100G', 'BATTE_THUNDER_100P', 'BATT_KYSUN180',
                'BAT_KYSUN_150R', 'BAT_VV_500', 'BAT_VV_ORG_200', 'BAT_VV_ORG_285', 'BT_ZQS4210',
                'PILE_1PC', 'PILE_2PCS', 'PILE_5PCS', 'PILE_6PCS'
            ],
            
            // COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE
            'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE' => [
                'CONTACTSOLAIRDOUBL', 'CONTACTSOLAIRSIMP', 'CONTACTVAETVIENDOU', 'CONTACTVAETVIENSIM',
                'CONTACT_CLIMATISS', 'CONTACT_INSELEC_DO', 'CONTACT_INSELSIMP', 'FIGHE_INSELEC',
                'REGUL_10N', 'REGUL_20B', 'REGUL_20F', 'REGUL_20_BL_', 'REGUL_30F', 'REGUL_30N',
                'REGUL_MPPT_20A', 'REGUL_RAGGIE30', 'REGUL_RAGGIE_20'
            ],
            
            // ÉCLAIRAGE
            'ÉCLAIRAGE' => [
                'LAMPE_100W', 'LAMPE_200W', 'LAMPE_60W', 'LAMPE_788T', 'LAMPE_KY5_200W', 'LAMP_200_7001',
                'LAMP_3423', 'LAMP_B013', 'LAMP_CC6200_200W', 'LAMP_ZG', 'PLAQU_SIMP_SA_4038', 'PLAQ_100N',
                'PLAQ_100_G', 'PLAQ_190W', 'PLAQ_20P', 'PLAQ_20W', 'PLAQ_250W', 'PLAQ_30W', 'PLAQ_35W',
                'PLAQ_50W', 'PLAQMONOAUREVOIR', 'PROJ_218', 'TELE_COMMADE_LED'
            ],
            
            // DIVERS & FOURNITURES
            'DIVERS & FOURNITURES' => [
                'BACHE', 'BACHE_ORIGINAL', 'BOITE_ROUGE_', 'CHG_4USB_N', 'CHG_500PCS', 'CHG_STETES',
                'FASO_MILK_NON_DAIR', 'GLUE_99_250ML', 'MICRO_PHONE', 'MP_NBS_11', 'MP_S18', 'OR_GAZ',
                'RECOR_FOYER', 'SAC_205_N1', 'SAC_206_N2', 'SAC_207_N3', 'SAC_209_N5', 'SUP_40_80',
                'SUP_FRIGO', 'SUP_ROTATIF', 'SUP_TELE', 'TCH_1925', 'TCH_779'
            ],
            
            // AUDIO-VIDÉO & TÉLÉCOMMUNICATION
            'AUDIO-VIDÉO & TÉLÉCOMMUNICATION' => [
                'TELE_18', 'TELE_20HANSON', 'TELE_32 LG', 'TELE_43 LG'
            ],
            
            // VENTILATION & CLIMATISATION
            'VENTILATION & CLIMATISATION' => [
                'VENTILOAMANIPROG', 'VENTILOEVERNALSOLA', 'VENTILONEWPANA', 'VENTILO_AMANI_LUMI',
                'VENTILO_AMANI_SIMP', 'VENTIL_BINATONE_D', 'VENTIL_ELICE_FER_C', 'VENTIL_TORNADO',
                'VENT_700M', 'VENT_ELICE_48_COMM'
            ]
        ];
        
        foreach ($references as $categoryName => $refs) {
            $category = $categories->get($categoryName);
            if ($category) {
                foreach ($refs as $reference) {
                    Reference::create([
                        'reference' => $reference,
                        'categorie_id' => $category->id
                    ]);
                }
            }
        }
    }
}