<?php
namespace App\Controllers;
use App\Models\ModeleClient;
use App\Models\ModeleLiaison;
use App\Models\ModeleTarifs;
use App\Models\ModeleSecteur;
use App\Models\ModeleTraversee;
use App\Models\ModeleContenir;
use App\Models\ModeleCategorie;
use App\Models\ModeleReservation;
use App\Models\ModeleEnregistrer;

class Client extends BaseController
{
    public function CompteRendueReservation()
    {
        return view('Templates/Header')
        . view('Client/vue_Accueil')
        . view('Templates/Footer');
    }

    public function reserverTraversee($noliaison, $notraversee)
    {
        helper(['form']);
        $session = session();
        $data['infos'] = null;
        $modeleTraversee = new ModeleTraversee();
        $condition = ['notraversee'=>$notraversee];
        $traverseeRetourne = $modeleTraversee->where($condition)->first();
        $data['noliaison'] = $noliaison;
        $data['notraversee'] = $notraversee;
        $data['dateheure'] = $traverseeRetourne->DATEHEUREDEPART;

        $data['TraverseeTarifs'] = $modeleTraversee->getLesTarifsTraversees($notraversee);

            if (!$this->request->is('post')) {
        return view('Templates/Header') // Renvoi formulaire de connexion
        . view('Client/vue_ReserverTraversee', $data)
        . view('Templates/Footer');
        }
 
        $reglesValidation = [];
        foreach($data['TraverseeTarifs'] as $uneLigne)
        {
            $reglesValidation['txt' . $uneLigne->lettrecategorie . $uneLigne->notype] = 'numeric|permit_empty';
        }
        if (!$this->validate($reglesValidation)) {
            $data['infos'] = "Saisie incorrecte";
            return view('Templates/Header')
            . view('Client/vue_ReserverTraversee', $data)
            . view('Templates/Footer');
        }

        $auMoinsUnChampRemplie = false;
        $data['montanttotal'] = 0;
        foreach($data['TraverseeTarifs'] as $uneLigne)
        {
            if($this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype) != null)
            {
                $auMoinsUnChampRemplie = true;
                $data['montanttotal'] += $uneLigne->tarif;
            }
        }
        
        if(!$auMoinsUnChampRemplie)
        {
            $data['infos'] = "Aucune infos n'a été remplies";
            return view('Templates/Header')
                . view('Client/vue_ReserverTraversee', $data)
                . view('Templates/Footer');
        } else if(!$session->get('NOM'))
        {
            $data['infos'] = 'Vous devez vous connecter pour payer';
            return view('Templates/Header')
                . view('Client/vue_ReserverTraversee', $data)
                . view('Templates/Footer');
        } else
        {
            $donneesAInserer2 = array(
                'notraversee' => $notraversee,
                'noclient' => $session->get('NUMERO'),
                'DATEHEURE' => date("Y-m-d H:i:s"),
                'montanttotal' => $data['montanttotal'],
                'paye' => 1,
                'modereglement' => 'Carte Bancaire',
            );
            $modeleReservation = new ModeleReservation();
            $data['noreservation'] = $modeleReservation->insert($donneesAInserer2);
            $modeleEnregistrer = new ModeleEnregistrer();

            //$niveau = 0;
            $data['donneesAInserer'] = array();
            $tab = array();

            foreach($data['TraverseeTarifs'] as $uneLigne)
            {
                if($this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype) != null)
                {
                    $tab = array(
                        'noreservation' => $data['noreservation'],
                        'lettrecategorie' => $uneLigne->lettrecategorie,
                        'notype' => $uneLigne->notype,
                        'quantitereservee' => $this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype),
                        'quantiteembarquee' => 0,
                        );
                    $auMoinsUnChampRemplie = true;
                    $data['donneesAInserer'][$uneLigne->lettrecategorie . $uneLigne->notype] = $this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype);
                    $data['insertion'] = $modeleEnregistrer->insert($tab);
                    //$niveau += 1;
                } else{
                    $data['donneesAInserer'][$uneLigne->lettrecategorie . $uneLigne->notype] = null;
                }
            }

            return view('Templates/Header')
                . view('Client/vue_CompteRendueReservation', $data)
                . view('Templates/Footer');
        }
    }

}
?>