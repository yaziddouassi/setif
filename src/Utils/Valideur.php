<?php

namespace Setif\Setif\Utils;
use Setif\Setif\Utils\Rdvous;
use Setif\Setif\Models\RendezvousHoraire;
use Setif\Setif\Models\RendezvousClient;
use Carbon\Carbon ;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class Valideur {
 
   public function validation1(Request $request) {

         $rdvous = new Rdvous() ;
         $rdvous->initier($request->date);
       
         foreach($request->horaires as $key => $heureprise) {
               RendezvousHoraire::firstOrCreate(
                  [
                    'annee'  => $rdvous->getAnnee(),
                    'mois'   => $rdvous->getMois(),
                    'jour'   => $rdvous->getJour(),
                    'debut'  => $heureprise['debut'],
                  ],
                 [
                  'fin'         => $heureprise['fin'],
                 'journee'     => $rdvous->getJournee(),
                 'ladate'      => $rdvous->getDate(),
                 'userid'      => 0,
                 'usernom'     => null,
                 'usermail'    => null,
                 'useradresse' => null,
                 ]
                );
               }

            $rdvous->initData($request->date);

   }

   public function validation2(Request $request) {
       Session::put('setif_temoin','oui') ; 
       $heureajoute = RendezvousHoraire::find($request->hour['id']);

        if($heureajoute) {
           if($heureajoute->userid == 0) {
           $heureajoute->userid =  $request->client['user_id'] ;
           $heureajoute->usernom = $request->client['usernom'];
           $heureajoute->usermail = $request->client['usermail'];
           $heureajoute->userprenom = $request->client['userprenom'];
           $heureajoute->usertelephone = $request->client['usertelephone'];
           $heureajoute->useradresse = $request->client['useradresse'];
           $heureajoute->save();
           }
           else if($heureajoute->userid != 0) {
              Session::put('setif_temoin','non') ;
           }
         }


   }

   public function validation3(Request $request) {
        $heureajoute = RendezvousHoraire::find($request->hour['id']);
       
        if($heureajoute) {
           $heureajoute->userid =  $request->client['user_id'] ;
           $heureajoute->usernom = $request->client['usernom'];
           $heureajoute->usermail = $request->client['usermail'];
           $heureajoute->userprenom = $request->client['userprenom'];
           $heureajoute->usertelephone = $request->client['usertelephone'];
           $heureajoute->useradresse = $request->client['useradresse'];
           $heureajoute->save();
         }
   }

   public function validation4(Request $request) {

      Session::put('setif_temoin','oui') ;
      $heureajoute = RendezvousHoraire::find($request->hour['id']);

       if($heureajoute) {

       if($heureajoute->userid == 0) {
        RendezvousHoraire::destroy($request->hour['id']);
       }

       if($heureajoute->userid != 0) {
        Session::put('setif_temoin','non') ;
       }
     }


   }

   public function validation5(Request $request) {
     $heureajoute = RendezvousHoraire::find($request->hour['id']);
     if($heureajoute) {
        RendezvousHoraire::destroy($request->hour['id']);
     }
   }

    public function validation6(Request $request)
    {
      RendezvousHoraire::where('id', $request->hour['id'])
                       ->update(['userid' => 0 ,
                                 'usernom' => '',
                                 'usermail' => '',
                                 'userprenom' => '',
                                 'usertelephone' => '',
                                 'useradresse' => '',]);

    }
   

}
?> 