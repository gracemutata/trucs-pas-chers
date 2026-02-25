<?php

class EtudiantModel{
    public function all(){
        return [
            [
                "id" => 1,
                "nom" => "David",
                "Promotion" => "L3 GL",
                "tel" => "09938485551"
            ],
            [
                "id" => 2,
                "nom" => "winny",
                "Promotion" => "L3 MSI",
                "tel" => "09938484434"
            ],
            [
                "id" => 3,
                "nom" => "Aris",
                "Promotion" => "L3 GL",
                "tel" => "0993846653"
            ],
            [
                "id" => 4,
                "nom" => "sarah",
                "Promotion" => "L3 MSI",
                "tel" => "0993846652"
            ],
            [
                "id" => 5,
                "nom" => "Marie",
                "Promotion" => "L3 MSI",
                "tel" => "0993846657"
            ]
        ];
    }

    public function find( $etudiant_id){
       
        foreach($this->all() as $etudiant){
            if ($etudiant['id'] == $etudiant_id)
            {
               return $etudiant;
            }
        }
        return null;
    }
}