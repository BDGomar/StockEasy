<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use App\Models\Reference;
use Illuminate\Support\Facades\DB;

class ProductImportSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Données des 147 produits à partir des images
        $productsData = [
            // Premier lot d'images (56 produits)
            ['reference' => 'AMP015', 'name' => 'AMPOULE015', 'quantity' => 574, 'price' => 340, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'AMP030', 'name' => 'AMPOULE030', 'quantity' => 100, 'price' => 450, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'AMP060', 'name' => 'AMPOULE060', 'quantity' => 181, 'price' => 550, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'AMP_120R', 'name' => 'AMPOUL 120REGULETTE', 'quantity' => 25, 'price' => 1400, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'AMP_6612', 'name' => 'AMPOULE 6612', 'quantity' => 50, 'price' => 425, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'AMP_EUCE_30W', 'name' => 'AMPOULE EUCE 30W', 'quantity' => 9, 'price' => 1000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'AMP_REGULETTE', 'name' => 'AMPOULE REGULETTE 060', 'quantity' => 27, 'price' => 864, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'ATTACHE', 'name' => 'ATTACHE DE 8', 'quantity' => 25, 'price' => 225, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'ATTACHE_10', 'name' => 'ATTACHE DE 10', 'quantity' => 47, 'price' => 275, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'ATTACHE_12', 'name' => 'ATTACHE 12', 'quantity' => 38, 'price' => 500, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'BACHE', 'name' => 'BACHE BLEUE', 'quantity' => 2, 'price' => 22000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'BACHE_ORIGINAL', 'name' => 'BACHE ORIGINAL', 'quantity' => 4, 'price' => 46000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'BATTERITHUNDERMAXL', 'name' => 'BATTERI THUNDERMAX 100L', 'quantity' => 5, 'price' => 44500, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BATTERI_AGGLE_150', 'name' => 'BATTERI AEGLE 150', 'quantity' => 19, 'price' => 33020, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BATTE_THUDDERMAX60', 'name' => 'BATTERIE THUNDER MAX60', 'quantity' => 4, 'price' => 30000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BATTE_THUNDERMAX_75', 'name' => 'BATTERIE THUNDER MAX 75', 'quantity' => 5, 'price' => 35000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BATTE_THUNDERMAX70', 'name' => 'BATTERIE THUNDER MAX 70', 'quantity' => 4, 'price' => 32500, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BATTE_THUNDER_100G', 'name' => 'BATTERIE THUNDER 100 GRAND', 'quantity' => 1, 'price' => 43000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BATTE_THUNDER_100P', 'name' => 'BATTERIE THUNDER 100PETIT', 'quantity' => 5, 'price' => 42000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BAT_KYSUN180', 'name' => 'BATTERIE KYSUN 180', 'quantity' => 20, 'price' => 40000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BAT_KYSUN_150R', 'name' => 'BATTERIE KYSUN 150ROUGE', 'quantity' => 6, 'price' => 36000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BAT_VV_500', 'name' => 'BATTERIE VV 500', 'quantity' => 1, 'price' => 87500, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BAT_VV_ORG_200', 'name' => 'BATTERIE VV ORIGINALE 200', 'quantity' => 8, 'price' => 62000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BAT_VV_ORG_285', 'name' => 'BATTERIE VV ORIGINAL 285', 'quantity' => 5, 'price' => 76501, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BOITE_ROUGE', 'name' => 'BOITE ROUGE', 'quantity' => 16, 'price' => 4250, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'BT_ZQS4210', 'name' => 'BLUETOOTH ZQS4210', 'quantity' => 1, 'price' => 7000, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'CABLE', 'name' => 'CABLE', 'quantity' => 213, 'price' => 100, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'CHG_4USB_N', 'name' => 'CHARGEUR 4USB NOIR', 'quantity' => 148, 'price' => 400, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'CHG_500PCS', 'name' => 'CHARGEUR 500PCS', 'quantity' => 3, 'price' => 300, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'CHG_STETES', 'name' => 'CHARGEUR STETES', 'quantity' => 553, 'price' => 360, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'CONTACTSOLARDOUBL', 'name' => 'CONTACT SOLAIR DOUBLE', 'quantity' => 203, 'price' => -1574, 'category' => 'PANNEAUX SOLAIRES'],
            ['reference' => 'CONTACTSOLARSNMP', 'name' => 'CONTACT SOLAIR SIMPLE', 'quantity' => 243, 'price' => -294, 'category' => 'PANNEAUX SOLAIRES'],
            ['reference' => 'CONTACTVAETVIENDOU', 'name' => 'CONTACT VA ET VIEN DOUBLE', 'quantity' => 30, 'price' => 550, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'CONTACTVAETVIENSNM', 'name' => 'CONTACT VA ET VIEN SIMPLE', 'quantity' => 68, 'price' => 450, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'CONTACT_CLIMATISS', 'name' => 'CONTACT CLIMATIS', 'quantity' => 13, 'price' => 950, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'CONTACT_INSELEC_DO', 'name' => 'CONTACT INSELEC DO', 'quantity' => 40, 'price' => 550, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'CONTACT_INSELSNMP', 'name' => 'CONTACT INSELSNMP', 'quantity' => 30, 'price' => 550, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'CONV_1000', 'name' => 'CONVERTISSEUR 1000W', 'quantity' => 4, 'price' => 10000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'CONV_220W', 'name' => 'CONVERTISSEUR 220W', 'quantity' => 29, 'price' => 1800, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'CONV_300C', 'name' => 'CONVERTISSEUR 300CARRE', 'quantity' => 18, 'price' => 3750, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'CONV_500CARRE', 'name' => 'CONVERTISSEUR 500CARRE', 'quantity' => 8, 'price' => 5000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'FASO_MILK_NON_DAIR', 'name' => 'FASO MILK NON DAIRY', 'quantity' => 37, 'price' => 9500, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'FICHE_INSELEC', 'name' => 'FICHE INSELEC', 'quantity' => 170, 'price' => 550, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'FIL_2X1_5COURANT', 'name' => 'FIL 2X1.5 RIGIDE', 'quantity' => 8, 'price' => 18750, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'FIL_2X1.5ING', 'name' => 'FIL 2X1.5INGELEC SOUPLE', 'quantity' => 30, 'price' => 18762, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'FIL_2X10', 'name' => 'FIL 2X10', 'quantity' => 80, 'price' => 1000, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'FIL_2X10J', 'name' => 'FIL 2X10JAUNE', 'quantity' => 11, 'price' => 17500, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'FIL_2X2.5ING', 'name' => 'FIL 2X2.5INGELEC SOUPLE', 'quantity' => 21, 'price' => 28018, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'FIL_A', 'name' => 'FIL D ANTENNE', 'quantity' => 11, 'price' => 600, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'GLUE_99_250ML', 'name' => 'GLUE 99 250ML', 'quantity' => 15, 'price' => 13207, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'LAMPE_100W', 'name' => 'LAMPADAIRE CC2050 100W', 'quantity' => 5, 'price' => 13750, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMPE_60W', 'name' => 'LAMPADAIRE 60W', 'quantity' => 3, 'price' => 16000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMPE_788T', 'name' => 'LAMPADAIRE 788T', 'quantity' => 2, 'price' => 1050, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMP_200_7001', 'name' => 'LAMPADAIRE 7001 200W', 'quantity' => 7, 'price' => 26000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMP_3423', 'name' => 'LAMPADAIRE 3423', 'quantity' => 27, 'price' => 5000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMP_B013', 'name' => 'LAMPADAIRE B013', 'quantity' => 3, 'price' => 3000, 'category' => 'ÉCLAIRAGE'],
            
            // Deuxième lot d'images (57 produits)
            ['reference' => 'LAMP_CC6200_200W', 'name' => 'LAMPADAIRE CC6200 200W', 'quantity' => 8, 'price' => 23200, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMP_ZG', 'name' => 'LAMPADAIRE RUELLE ZGZ 881 120W 5730 280', 'quantity' => 4, 'price' => 15000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'MICRO_PHONE', 'name' => 'MICRO PHONE', 'quantity' => 16, 'price' => 3374, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'MP_NBS_11', 'name' => 'MP NBS11', 'quantity' => 5, 'price' => 5000, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'MP_S18', 'name' => 'MP S18', 'quantity' => 11, 'price' => 1000, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'OR_GAZ', 'name' => 'OR GAZ', 'quantity' => 40, 'price' => 400, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'PILE_1PC', 'name' => 'PILE 1PC', 'quantity' => 18, 'price' => 1750, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'PILE_5PCS', 'name' => 'PILE 5PCS', 'quantity' => 8, 'price' => 5500, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'PILE_6PCS', 'name' => 'PILE 6PCS', 'quantity' => 19, 'price' => 7000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'PLAQ_SIMP_SA_4038', 'name' => 'PLAQUE SIMPLE SA 4038', 'quantity' => 9, 'price' => 1500, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'PLAQ_100N', 'name' => 'PLAQUE 100NOIR MONDIAL', 'quantity' => 1, 'price' => 29000, 'category' => 'PANNEAUX SOLAIRES'],
            ['reference' => 'PLAQ_100_G', 'name' => 'PLAQUE 100 GERMANI', 'quantity' => 1, 'price' => 23000, 'category' => 'PANNEAUX SOLAIRES'],
            ['reference' => 'PLAQ_190W', 'name' => 'PLAQUE 190W', 'quantity' => 1, 'price' => 12750, 'category' => 'PANNEAUX SOLAIRES'],
            ['reference' => 'PLAQ_20P', 'name' => 'PLAQUE 20 PETIT', 'quantity' => 1, 'price' => 5000, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'PLAQ_20W', 'name' => 'PLAQUE 20W', 'quantity' => 49, 'price' => 8630, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'PLAQ_250W', 'name' => 'PLAQUE 250W', 'quantity' => 2, 'price' => 14190, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'PLAQ_30W', 'name' => 'PLAQUE 30W', 'quantity' => 26, 'price' => 10000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'PLAQ_50W', 'name' => 'PLAQUE 50W', 'quantity' => 43, 'price' => 14010, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'PRISECOURANT', 'name' => 'PRISE COURANT', 'quantity' => 3, 'price' => 450, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'PRISESOLAIR', 'name' => 'PRISE SOLAIR', 'quantity' => 1, 'price' => -108042, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'PROJ_218', 'name' => 'PROJECTEUR 218', 'quantity' => 30, 'price' => 709, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'RALONGE_INGEL', 'name' => 'RALONGE INGELEC 4 TROUX', 'quantity' => 41, 'price' => 850, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'RALONGE_INGELEC', 'name' => 'RALONGE INGELEC 5 TROUX', 'quantity' => 34, 'price' => 900, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'RECOR_FOYER', 'name' => 'RECOR FOYER', 'quantity' => 1, 'price' => 5000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'REGUL_10N', 'name' => 'REGULATEUR 10NUMERIQUE', 'quantity' => 84, 'price' => 1150, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_20B', 'name' => 'REGULATEUR 20BIC', 'quantity' => 3, 'price' => 5000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_20F', 'name' => 'REGULATEUR 20FER', 'quantity' => 16, 'price' => 4400, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_20_BL', 'name' => 'REGULATEUR 20NUMERIQUE BLEU BLANC', 'quantity' => 46, 'price' => 3077, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_30F', 'name' => 'REGULATEUR 30FER', 'quantity' => 10, 'price' => 4800, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_30N', 'name' => 'REGULATEUR 30NUMERIQUE BLEU BLANC', 'quantity' => 21, 'price' => 4500, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_MPPT_20A', 'name' => 'REGULATEUR MPPT 20A', 'quantity' => 23, 'price' => 8000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_RAGGIE30', 'name' => 'REGULATEUR RAGGIE30', 'quantity' => 18, 'price' => 9140, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_RAGGIE_20', 'name' => 'REGULATEUR RAGGIE 20', 'quantity' => 40, 'price' => 6750, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'SAC_205_N1', 'name' => 'SAC 205 N1', 'quantity' => 1, 'price' => 42500, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SAC_206_N2', 'name' => 'SAC 206 N2', 'quantity' => 1, 'price' => 45000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SAC_207_N3', 'name' => 'SAC 207 N3', 'quantity' => 1, 'price' => 60000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SAC_209_N5', 'name' => 'SAC 209 N5', 'quantity' => 1, 'price' => 67500, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SPOTCOURAN', 'name' => 'SPOTE COURAN', 'quantity' => 3, 'price' => 1000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'SUP_40_80', 'name' => 'SUPPORT 40 80', 'quantity' => 3, 'price' => 9000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SUP_FRIGO', 'name' => 'SUPPORT FRIGO', 'quantity' => 1, 'price' => 5000, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'SUP_ROTATIF', 'name' => 'SUPPORT ROTATIF', 'quantity' => 5, 'price' => 2250, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SUP_TELE', 'name' => 'SUPPORT TELE', 'quantity' => 55, 'price' => 701, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'TCH_1925', 'name' => 'TORCHE 1925', 'quantity' => 1, 'price' => 1000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'TCH_779', 'name' => 'TORCHE 779 VENTILO', 'quantity' => 5, 'price' => 1100, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'BACHE', 'name' => 'BACHE BLEUE', 'quantity' => 10, 'price' => 22000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'BACHE_ORIGINAL', 'name' => 'BACHE ORIGINAL', 'quantity' => 25, 'price' => 46000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'BAT_KYSUN_150R', 'name' => 'BATTERIE KYSUN 150ROUGE', 'quantity' => 60, 'price' => 36000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BAT_VV_ORG_285', 'name' => 'BATTERIE VV ORIGINAL 285', 'quantity' => 100, 'price' => 76000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'BOITE_ROUGE', 'name' => 'BOITE ROUGE', 'quantity' => 140, 'price' => 4250, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'CONTACTSOLAIROOUBL', 'name' => 'CONTACT SOLAIR DOUBLE', 'quantity' => 2400, 'price' => 225, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'CONTACTSOLAIRSIMP', 'name' => 'CONTACT SOLAIR/SIMPLE', 'quantity' => 3300, 'price' => 213, 'category' => 'CÂBLAGE & CONNEXION ÉLECTRIQUE'],
            ['reference' => 'LAMPE_200W', 'name' => 'LAMPADAIRE CC2080 200W', 'quantity' => 10, 'price' => 20000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMPE_KY5_200W', 'name' => 'LAMPADAIRE KY5 200W', 'quantity' => 5, 'price' => 15500, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMP_200_7001', 'name' => 'LAMPADAIRE 7001 200W', 'quantity' => 6, 'price' => 26000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMP_CC6200_200W', 'name' => 'LAMPADAIRE CC6200 200W', 'quantity' => 6, 'price' => 23000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'LAMP_ZG', 'name' => 'LAMPADAIRE RUELLE ZGZ 881 120W 5730 280', 'quantity' => 5, 'price' => 15000, 'category' => 'ÉCLAIRAGE'],
            ['reference' => 'PILE_1PC', 'name' => 'PILE 1PC', 'quantity' => 140, 'price' => 1750, 'category' => 'ÉNERGIE & ALIMENTATION'],
            
            // Troisième lot d'images (34 produits)
            ['reference' => 'PILE_2PCS', 'name' => 'PILE 2PCS', 'quantity' => 1, 'price' => 2750, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'PLAOMONOAUREVOIR', 'name' => 'PLAO MONO 275', 'quantity' => 23, 'price' => 19000, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'PLAO_100N', 'name' => 'PLAQUE 100NOIR MONDIAL', 'quantity' => 11, 'price' => 29000, 'category' => 'PANNEAUX SOLAIRES'],
            ['reference' => 'PLAO_20P', 'name' => 'PLAQUE 20 PETIT', 'quantity' => 24, 'price' => 5000, 'category' => 'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE'],
            ['reference' => 'PLAO_250W', 'name' => 'PLAQUE 250W', 'quantity' => 8, 'price' => 15500, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'PLAO_35W', 'name' => 'PLAQUE 35W', 'quantity' => 1, 'price' => 10500, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'REGUL_20F', 'name' => 'REGULATEUR 20FER', 'quantity' => 25, 'price' => 4400, 'category' => 'ÉNERGIE & ALIMENTATION'],
            ['reference' => 'SAC_205_N1', 'name' => 'SAC 205 N1', 'quantity' => 1, 'price' => 42500, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SAC_206_N2', 'name' => 'SAC 206 N2', 'quantity' => 1, 'price' => 45000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SAC_207_N3', 'name' => 'SAC 207 N3', 'quantity' => 6, 'price' => 65000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SAC_209_N5', 'name' => 'SAC 209 N5', 'quantity' => 1, 'price' => 80000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SUP_40_80', 'name' => 'SUPPORT 40 80', 'quantity' => 30, 'price' => 9000, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SUP_ROTATIF', 'name' => 'SUPPORT ROTATIF', 'quantity' => 140, 'price' => 2250, 'category' => 'DIVERS & FOURNITURES'],
            ['reference' => 'SUP_TELE', 'name' => 'SUPPORT TELE', 'quantity' => 200, 'price' => 700, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'VENTILO_AMANI_LUMI', 'name' => 'VENTILO AMANI LUMIERE', 'quantity' => 2, 'price' => 39000, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENTILO_AMANI_SIMP', 'name' => 'VENTILO AMANI SIMPLE', 'quantity' => 8, 'price' => 34000, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'TELE_18', 'name' => 'TELEVISION 18', 'quantity' => 10, 'price' => 17000, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'TELE_20HANSON', 'name' => 'TELEVISION 20 HANSON', 'quantity' => 6, 'price' => 19000, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'TELE_32_LG', 'name' => 'TELEVISION 32 LG', 'quantity' => 28, 'price' => 43000, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'TELE_43_LG', 'name' => 'TELEVISION 43 LG', 'quantity' => 1, 'price' => 67500, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'TELE_COMMADE_LED', 'name' => 'TELECOMMANDE LED', 'quantity' => 371, 'price' => -188, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'TRANFO_TELE', 'name' => 'TRANSFO TELE', 'quantity' => 71, 'price' => 1181, 'category' => 'AUDIO-VIDÉO & TÉLÉCOMMUNICATION'],
            ['reference' => 'VENTILOAMANIPROG', 'name' => 'VENTILO AMANI PROGRAMME', 'quantity' => 58, 'price' => 35862, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENTILOEVERNALSOLA', 'name' => 'VENTILO EVERNAL SOLAIR', 'quantity' => 7, 'price' => 40000, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENTILONEWPANA', 'name' => 'VENTILO NW PANASONIC', 'quantity' => 5, 'price' => 14500, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENTILO_AMANI_LUMI', 'name' => 'VENTILO AMANI LUMIERE', 'quantity' => 49, 'price' => 37500, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENTILO_AMANI_SIMP', 'name' => 'VENTILO AMANI SIMPLE', 'quantity' => 48, 'price' => 33000, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENTIL_BINATONE_D', 'name' => 'VENTILATEUR BINATONE DOUBLE', 'quantity' => 2, 'price' => 19000, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENTIL_ELICE_FER_C', 'name' => 'VENTILO ELICE FER AVEC COMMANDE', 'quantity' => 1, 'price' => 46000, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENTIL_TORNADO', 'name' => 'VENTILO TORNADO', 'quantity' => 9, 'price' => 10626, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENT_TOOM', 'name' => 'VENTILO TOOM', 'quantity' => 1, 'price' => 5000, 'category' => 'VENTILATION & CLIMATISATION'],
            ['reference' => 'VENT_ELICE_48_COMM', 'name' => 'VENTILO ELICE 48 COMMANDE', 'quantity' => 2, 'price' => 10000, 'category' => 'VENTILATION & CLIMATISATION'],
        ];

        // Récupérer les catégories existantes
        $categories = Category::all()->keyBy('name');
        
        // Créer un mapping des catégories
        $categoryMapping = [
            'ÉCLAIRAGE' => $categories->get('ÉCLAIRAGE')?->id,
            'ÉNERGIE & ALIMENTATION' => $categories->get('ÉNERGIE & ALIMENTATION')?->id,
            'VENTILATION & CLIMATISATION' => $categories->get('VENTILATION & CLIMATISATION')?->id,
            'CÂBLAGE & CONNEXION ÉLECTRIQUE' => $categories->get('CÂBLAGE & CONNEXION ÉLECTRIQUE')?->id,
            'AUDIO-VIDÉO & TÉLÉCOMMUNICATION' => $categories->get('AUDIO-VIDÉO & TÉLÉCOMMUNICATION')?->id,
            'COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE' => $categories->get('COMPOSANTS & PETIT MATÉRIEL ÉLECTRIQUE')?->id,
            'PANNEAUX SOLAIRES' => $categories->get('PANNEAUX SOLAIRES')?->id,
            'DIVERS & FOURNITURES' => $categories->get('DIVERS & FOURNITURES')?->id,
        ];

        // Vérifier que toutes les catégories existent
        foreach ($categoryMapping as $categoryName => $categoryId) {
            if (!$categoryId) {
                $this->command->error("Catégorie '$categoryName' non trouvée. Veuillez d'abord exécuter le seeder des catégories.");
                return;
            }
        }

        $this->command->info('Début de l\'importation des 147 produits...');

        $importedCount = 0;
        foreach ($productsData as $productData) {
            try {
                // Créer ou récupérer la référence
                $reference = Reference::firstOrCreate(
                    ['reference' => $productData['reference']],
                    [
                        'reference' => $productData['reference'],
                        'categorie_id' => $categoryMapping[$productData['category']]
                    ]
                );

                // Créer le produit
                $product = Product::create([
                    'name' => $productData['name'],
                    'price' => $productData['price'],
                    'quantity' => $productData['quantity'],
                    'reference_id' => $reference->id,
                    'category_id' => $categoryMapping[$productData['category']],
                    'fournisseur' => 'Import automatique',
                    'valeur' => $productData['price'] * $productData['quantity']
                ]);

                $importedCount++;
                $this->command->info("Produit {$importedCount}/147 créé: {$product->name} (Référence: {$productData['reference']})");

            } catch (\Exception $e) {
                $this->command->error("Erreur lors de la création du produit '{$productData['name']}': " . $e->getMessage());
            }
        }

        $this->command->info("Importation terminée! {$importedCount} produits importés sur 147.");
        $this->command->info('Total produits en base: ' . Product::count());
        $this->command->info('Total références en base: ' . Reference::count());
    }
}