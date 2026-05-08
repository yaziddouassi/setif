<?php

namespace Setif\Setif\Utils;
use Carbon\Carbon ;
use Setif\Setif\Models\RendezvousHoraire;
use Setif\Setif\Models\RendezvousJouractif;

class Rdvous {
 
    public $jour ;
    public $mois ;
    public $annee ;
    public $journee ;
    public $ladate ;
    public $redirection ;
    
    public function getJour() {
        return $this->jour;
    }

    public function getMois() {
        return $this->mois;
    }

    public function getAnnee() {
        return $this->annee;
    }

    public function getJournee() {
        return $this->journee;
    }

    public function getDate() {
        return $this->ladate;
    }


    public function initier($madate) {

        $this->redirection = false;
        $date = explode("-",$madate);

        $count = count($date) ;

        if($count != 3) {

        $this->redirection = true;
        }

        $jour = $date[2] ;
        $mois = $date[1] ;
        $annee = $date[0] ;

        

        if (!is_numeric($jour) or !is_numeric($mois) or !is_numeric($annee)) {
         $this->redirection = true;
        }

        $verife =  checkdate ( $mois, $jour, $annee );

      
        if($verife == false) {
          $this->redirection = true;
        }

        if($jour[0] == 0) {
           $this->redirection = true;
        }
 
        if($mois[0] == 0) {
           $this->redirection = true;
        }


        $now =  Carbon::create($annee,$mois ,$jour,23,59,59, 'Europe/Paris' );

        $day = $now->dayOfWeek ;

        $weekMap = [
            0 => 'Dimanche',
            1 => 'Lundi',
            2 => 'Mardi',
            3 => 'Mercredi',
            4 => 'Jeudi',
            5 => 'Vendredi',
            6 => 'Samedi',
        ];

        $weekday = $weekMap[$day];


        $month = $now->month ;

        $monthMap = [

            1 => 'janvier',
            2 => 'février',
            3 => 'mars',
            4 => 'avril',
            5 => 'mai',
            6 => 'juin',
            7 => 'juillet',
            8 => 'aout',
            9 => 'septembre',
            10 => 'octobre',
            11 => 'novembre',
            12 => 'décembre',
        ] ;

        $monthday =  $monthMap[$month];

        $journee = $weekday .' '. $jour .' '. $monthday . ' ' . $annee ;

       $this->jour = $jour ;
       $this->mois = $mois ;
       $this->annee = $annee ;
       $this->journee = $journee ;

       $this->ladate = Carbon::create($this->annee,$this->mois,
                              $this->jour,23,59,59, 'Europe/Paris');
        
    }

    public function  initData($madate) {

     $this->initier($madate);
     $baseQuery = fn() => RendezvousHoraire::where('annee', $this->annee)
                                        ->where('mois',  $this->mois)
                                        ->where('jour',  $this->jour);

     $count1 = $baseQuery()->where('userid', 0)->count();
     $count2 = $baseQuery()->where('userid', '!=', 0)->count();

     $jourActifQuery = fn() => RendezvousJouractif::where('annee', $this->annee)
                                               ->where('mois',  $this->mois)
                                               ->where('jour',  $this->jour);

     $existingJouractif = $jourActifQuery()->first();

        if ($existingJouractif) {
          // Il existe déjà → on met à jour sans toucher au status
          $existingJouractif->update([
           'nbheuredispo' => $count1,
           'nbheureserve' => $count2,
           ]);
          } else {
            // Il n'existe pas encore → on le crée avec status = 'non'
         RendezvousJouractif::create([
           'annee'        => $this->annee,
           'mois'         => $this->mois,
           'jour'         => $this->jour,
           'journee'      => $this->journee,
           'ladate'       => $this->ladate,
           'nbheuredispo' => $count1,
           'nbheureserve' => $count2,
           'status'       => 'non',
          ]);
            }

          }

    }
?>