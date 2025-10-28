<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Participant;

class ParticipantSeeder extends Seeder
{
    public function run()
    {
        $participants = [
            // HOR
            ['name' => 'HON. ELIAS C. BULUT, JR.', 'position' => 'Chairperson, RDC-CAR', 'office_agency' => 'Province of Apayao', 'sex' => 'Male', 'category' => 'HOR', 'display_order' => 1],
            ['name' => 'MS. EDNA C. TABANDA', 'position' => 'Co-Chairperson, RDC-CAR', 'office_agency' => 'Igorot Global Organization, Philippines', 'sex' => 'Female', 'category' => 'HOR', 'display_order' => 2],
            ['name' => 'DIR. APOLLO EDWIN S. PAGANO', 'position' => 'Vice-Chairperson, RDC-CAR', 'office_agency' => 'NEDA-CAR', 'sex' => 'Male', 'category' => 'HOR', 'display_order' => 3],
            ['name' => 'ARD JOSE H. DADO, JR.', 'position' => 'Secretary, RDC-CAR', 'office_agency' => 'NEDA-CAR', 'sex' => 'Male', 'category' => 'HOR', 'display_order' => 4],
            
            // Representatives
            ['name' => 'HON. MENCHIE B. BERNOS', 'position' => 'Representative', 'office_agency' => 'Lone District of Abra', 'sex' => 'Female', 'category' => 'Representatives', 'display_order' => 5],
            ['name' => 'HON. ELEANOR C. BULUT-BEGTANG', 'position' => 'Representative', 'office_agency' => 'Lone District of Apayao', 'sex' => 'Female', 'category' => 'Representatives', 'display_order' => 6],
            
            // LGUs
            ['name' => 'HON. MELCHOR D. DICLAS', 'position' => 'Governor', 'office_agency' => 'Province of Benguet', 'sex' => 'Male', 'category' => 'LGUs', 'display_order' => 10],
            ['name' => 'HON. BENJAMIN B. MAGALONG', 'position' => 'Mayor', 'office_agency' => 'City of Baguio', 'sex' => 'Male', 'category' => 'LGUs', 'display_order' => 11],
            
            // RLAs/NGAs
            ['name' => 'DIR. MARY LOU G. GAMBOA', 'position' => 'Acting Regional Director', 'office_agency' => 'BLGF -- CAR', 'sex' => 'Female', 'category' => 'RLAs/NGAs', 'display_order' => 20],
            ['name' => 'DIR. JENNILYN M. DAWAYAN', 'position' => 'Regional Executive Director', 'office_agency' => 'DA -- CAR', 'sex' => 'Female', 'category' => 'RLAs/NGAs', 'display_order' => 21],
            ['name' => 'DIR. ESTELA L. CARIÑO', 'position' => 'Regional Director', 'office_agency' => 'DepEd -- CAR', 'sex' => 'Female', 'category' => 'RLAs/NGAs', 'display_order' => 22],
        ];

        foreach ($participants as $participant) {
            Participant::create($participant);
        }
    }
}