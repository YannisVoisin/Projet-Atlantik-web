<?php
namespace App\Controllers;
use App\Models\ModeleClient;
use App\Models\ModeleLiaison;
use App\Models\ModeleTarifs;
use App\Models\ModeleSecteur;
use App\Models\ModeleTraversee;
use App\Models\ModeleContenir;
use App\Models\ModeleCategorie;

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

        foreach($data['TraverseeTarifs'] as $uneLigne)
        {
            if($this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype) == null)
            {
                $data['donneesAInserer'][$uneLigne->lettrecategorie . $uneLigne->notype] = 0;
            }else
            {
                $data['donneesAInserer'][$uneLigne->lettrecategorie . $uneLigne->notype] = $this->request->getPost('txt' . $uneLigne->lettrecategorie . $uneLigne->notype);
                $auMoinsUnChampRemplie = true;    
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
            return view('Templates/Header')
                . view('Client/vue_CompteRendueReservation', $data)
                . view('Templates/Footer');
        }
    }
}
?>